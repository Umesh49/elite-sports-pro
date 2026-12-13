<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';
require_once 'includes/product_functions.php';

// Check if admin
if (!is_admin()) {
    header('Location: login.php');
    exit();
}

// Get all orders with user and order details
$orders_sql = "SELECT o.*, u.first_name, u.last_name, u.email as user_email,
               (SELECT COUNT(*) FROM order_items WHERE order_id = o.order_id) as item_count
               FROM orders o
               LEFT JOIN users u ON o.user_id = u.user_id
               ORDER BY o.created_at DESC";
$orders_result = query($orders_sql);
$orders = fetch_all($orders_result);

// Get summary stats
$total_orders = count($orders);
$pending_orders = 0;
$completed_orders = 0;
$total_revenue = 0;

foreach ($orders as $order) {
    $total_revenue += $order['total'];
    if ($order['status'] == 'pending') $pending_orders++;
    if ($order['status'] == 'completed') $completed_orders++;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Orders - Admin Dashboard</title>

  <link rel="stylesheet" href="css/reset.css">
  <link rel="stylesheet" href="css/variables.css">
  <link rel="stylesheet" href="css/global.css">
  <link rel="stylesheet" href="css/components.css">
  <link rel="stylesheet" href="css/layout.css">
  <link rel="stylesheet" href="css/pages.css">
  <link rel="stylesheet" href="css/responsive.css">
  <link rel="stylesheet" href="css/admin.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="admin-theme">
  <a href="#main-content" class="skip-to-main">Skip to main content</a>

  <!-- Admin Header -->
  <header class="header">
    <div class="header-main">
      <div class="container">
        <div class="header-content">
          <a href="admin.php" class="logo">
            <div class="logo-icon">ES</div>
            <span>Admin Panel</span>
          </a>

          <div class="header-actions">
 
            <a href="index.php" class="header-action" aria-label="View Site">
              <i class="fas fa-external-link-alt"></i>
              <div class="header-action-label">View Site</div>
            </a>
            <a href="logout.php" class="header-action" aria-label="Logout">
              <i class="fas fa-sign-out-alt"></i>
              <div class="header-action-label">Logout</div>
            </a>
          </div>
        </div>
      </div>
    </div>

    <nav class="nav" aria-label="Admin navigation">
      <div class="container">
        <ul class="nav-list">
          <li class="nav-item">
            <a href="admin.php" class="nav-link">Products</a>
          </li>
          <li class="nav-item">
            <a href="admin-orders.php" class="nav-link active">Orders</a>
          </li>
          <li class="nav-item">
            <a href="admin-customers.php" class="nav-link">Customers</a>
          </li>
          <li class="nav-item">
            <a href="admin-analytics.php" class="nav-link">Analytics</a>
          </li>
        </ul>
      </div>
    </nav>
  </header>

  <main id="main-content">
    <section class="admin-section">
      <div class="container">
        <!-- Page Header -->
        <div class="admin-section-header">
          <h1 class="admin-page-title">
            <i class="fas fa-shopping-cart"></i> Orders Management
          </h1>
          <p class="admin-page-subtitle">View and manage all customer orders</p>
        </div>

        <!-- Summary Cards -->
        <div class="admin-stats-grid admin-mb-2xl">
          <div class="admin-stat-card admin-gradient-purple">
            <div class="admin-stat-card-content">
              <div>
                <p class="admin-stat-label">Total Orders</p>
                <p class="admin-stat-value"><?php echo $total_orders; ?></p>
              </div>
              <div class="admin-stat-icon">
                <i class="fas fa-shopping-bag"></i>
              </div>
            </div>
          </div>

          <div class="admin-stat-card admin-gradient-pink">
            <div class="admin-stat-card-content">
              <div>
                <p class="admin-stat-label">Pending</p>
                <p class="admin-stat-value"><?php echo $pending_orders; ?></p>
              </div>
              <div class="admin-stat-icon">
                <i class="fas fa-clock"></i>
              </div>
            </div>
          </div>

          <div class="admin-stat-card admin-gradient-blue">
            <div class="admin-stat-card-content">
              <div>
                <p class="admin-stat-label">Completed</p>
                <p class="admin-stat-value"><?php echo $completed_orders; ?></p>
              </div>
              <div class="admin-stat-icon">
                <i class="fas fa-check-circle"></i>
              </div>
            </div>
          </div>

          <div class="admin-stat-card admin-gradient-green">
            <div class="admin-stat-card-content">
              <div>
                <p class="admin-stat-label">Total Revenue</p>
                <p class="admin-stat-value"><?php echo format_price($total_revenue); ?></p>
              </div>
              <div class="admin-stat-icon">
                <i class="fas fa-pound-sign"></i>
              </div>
            </div>
          </div>
        </div>

        <!-- Orders Table -->
        <div class="admin-card">
          <div class="admin-card-header">
            <h2 class="admin-card-title">
              <i class="fas fa-list"></i> All Orders
            </h2>
          </div>

          <div class="admin-table-container">
            <table class="admin-table">
              <thead>
                <tr>
                  <th>Order #</th>
                  <th>Customer</th>
                  <th>Email</th>
                  <th>Items</th>
                  <th>Total</th>
                  <th>Status</th>
                  <th>Date</th>
                  <th class="admin-text-center">Actions</th>
                </tr>
              </thead>
              <tbody>
                <?php if (count($orders) > 0): ?>
                  <?php foreach ($orders as $order): ?>
                    <tr>
                      <td class="admin-text-primary font-semibold">
                        #<?php echo htmlspecialchars($order['order_number']); ?>
                      </td>
                      <td class="admin-text-primary">
                        <?php echo htmlspecialchars($order['first_name'] . ' ' . $order['last_name']); ?>
                      </td>
                      <td class="admin-text-secondary">
                        <?php echo htmlspecialchars($order['email']); ?>
                      </td>
                      <td class="admin-text-primary">
                        <?php echo $order['item_count']; ?> items
                      </td>
                      <td class="admin-text-primary font-semibold">
                        <?php echo format_price($order['total']); ?>
                      </td>
                      <td>
                        <?php
                        $status = $order['status'];
                        $status_config = [
                            'pending' => [
                                'color' => '#f59e0b',
                                'icon' => 'fa-clock',
                                'label' => 'Pending'
                            ],
                            'confirmed' => [
                                'color' => '#10b981',
                                'icon' => 'fa-check-double',
                                'label' => 'Confirmed'
                            ],
                            'processing' => [
                                'color' => '#3b82f6',
                                'icon' => 'fa-spinner',
                                'label' => 'Processing'
                            ],
                            'shipped' => [
                                'color' => '#8b5cf6',
                                'icon' => 'fa-truck',
                                'label' => 'Shipped'
                            ],
                            'delivered' => [
                                'color' => '#10b981',
                                'icon' => 'fa-box-open',
                                'label' => 'Delivered'
                            ],
                            'completed' => [
                                'color' => '#10b981',
                                'icon' => 'fa-check-circle',
                                'label' => 'Completed'
                            ],
                            'cancelled' => [
                                'color' => '#ef4444',
                                'icon' => 'fa-times-circle',
                                'label' => 'Cancelled'
                            ]
                        ];
                        $config = isset($status_config[$status]) ? $status_config[$status] : [
                            'color' => '#6b7280',
                            'icon' => 'fa-question-circle',
                            'label' => ucfirst($status)
                        ];
                        $status_class = 'admin-plain-badge';
                        if (isset($status_config[$status])) {
                            $status_class = 'admin-badge-' . $status;
                        }
                        ?>
                        <span class="admin-badge <?php echo $status_class; ?>">
                          <i class="fas <?php echo $config['icon']; ?>"></i>
                          <span><?php echo htmlspecialchars($config['label']); ?></span>
                        </span>
                      </td>
                      <td class="admin-text-secondary">
                        <?php echo date('M d, Y', strtotime($order['created_at'])); ?>
                      </td>
                      <td class="text-center">
                        <a href="admin-order-detail.php?id=<?php echo $order['order_id']; ?>" class="btn btn-sm btn-primary">
                          <i class="fas fa-eye"></i> View
                        </a>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                <?php else: ?>
                  <tr>
                    <td colspan="8" class="admin-table-empty">
                      <i class="fas fa-inbox font-5xl opacity-50 mb-md"></i>
                      <p class="font-lg">No orders found</p>
                    </td>
                  </tr>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </section>
  </main>
</body>
</html>
