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

// Get all customers with order stats
$customers_sql = "SELECT u.*,
                  COUNT(DISTINCT o.order_id) as total_orders,
                  COALESCE(SUM(o.total), 0) as total_spent,
                  MAX(o.created_at) as last_order_date
                  FROM users u
                  LEFT JOIN orders o ON u.user_id = o.user_id
                  GROUP BY u.user_id
                  ORDER BY total_spent DESC, u.created_at DESC";
$customers_result = query($customers_sql);
$customers = fetch_all($customers_result);

// Get summary stats
$total_customers = count($customers);
$admin_count = 0;
$regular_customers = 0;
$customers_with_orders = 0;

foreach ($customers as $customer) {
    if ($customer['is_admin'] == 1) {
        $admin_count++;
    } else {
        $regular_customers++;
    }
    if ($customer['total_orders'] > 0) {
        $customers_with_orders++;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Customers - Admin Dashboard</title>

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
            <a href="admin-orders.php" class="nav-link">Orders</a>
          </li>
          <li class="nav-item">
            <a href="admin-customers.php" class="nav-link active">Customers</a>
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
            <i class="fas fa-users"></i> Customer Management
          </h1>
          <p class="admin-page-subtitle">View and manage customer accounts</p>
        </div>

        <!-- Summary Cards -->
        <div class="admin-stats-grid admin-mb-2xl">
          <div class="admin-stat-card admin-gradient-purple">
            <div class="admin-stat-card-content">
              <div>
                <p class="admin-stat-label">Total Customers</p>
                <p class="admin-stat-value"><?php echo $total_customers; ?></p>
              </div>
              <div class="admin-stat-icon">
                <i class="fas fa-users"></i>
              </div>
            </div>
          </div>

          <div class="admin-stat-card admin-gradient-blue">
            <div class="admin-stat-card-content">
              <div>
                <p class="admin-stat-label">Regular Users</p>
                <p class="admin-stat-value"><?php echo $regular_customers; ?></p>
              </div>
              <div class="admin-stat-icon">
                <i class="fas fa-user"></i>
              </div>
            </div>
          </div>

          <div class="admin-stat-card admin-gradient-green">
            <div class="admin-stat-card-content">
              <div>
                <p class="admin-stat-label">Active Buyers</p>
                <p class="admin-stat-value"><?php echo $customers_with_orders; ?></p>
              </div>
              <div class="admin-stat-icon">
                <i class="fas fa-shopping-cart"></i>
              </div>
            </div>
          </div>

          <div class="admin-stat-card admin-gradient-pink">
            <div class="admin-stat-card-content">
              <div>
                <p class="admin-stat-label">Administrators</p>
                <p class="admin-stat-value"><?php echo $admin_count; ?></p>
              </div>
              <div class="admin-stat-icon">
                <i class="fas fa-user-shield"></i>
              </div>
            </div>
          </div>
        </div>

        <!-- Customers Table -->
        <div class="admin-card">
          <div class="admin-card-header">
            <h2 class="admin-card-title">
              <i class="fas fa-list"></i> All Customers
            </h2>
          </div>

          <div class="admin-table-wrapper">
            <table class="admin-table">
              <thead>
                <tr>
                  <th>ID</th>
                  <th>Name</th>
                  <th>Email</th>
                  <th>Phone</th>
                  <th class="text-center">Orders</th>
                  <th>Total Spent</th>
                  <th>Last Order</th>
                  <th>Role</th>
                  <th>Joined</th>
                </tr>
              </thead>
              <tbody>
                <?php if (count($customers) > 0): ?>
                  <?php foreach ($customers as $customer): ?>
                    <tr>
                      <td class="admin-text-secondary">
                        #<?php echo $customer['user_id']; ?>
                      </td>
                      <td class="admin-text-primary font-semibold">
                        <?php echo htmlspecialchars($customer['first_name'] . ' ' . $customer['last_name']); ?>
                      </td>
                      <td class="admin-text-secondary">
                        <?php echo htmlspecialchars($customer['email']); ?>
                      </td>
                      <td class="admin-text-secondary">
                        <?php echo $customer['phone'] ? htmlspecialchars($customer['phone']) : '—'; ?>
                      </td>
                      <td class="admin-text-primary font-semibold text-center">
                        <?php echo $customer['total_orders']; ?>
                      </td>
                      <td class="admin-text-primary font-semibold">
                        <?php echo format_price($customer['total_spent']); ?>
                      </td>
                      <td class="admin-text-secondary">
                        <?php echo $customer['last_order_date'] ? date('M d, Y', strtotime($customer['last_order_date'])) : 'Never'; ?>
                      </td>
                      <td>
                        <?php if ($customer['is_admin'] == 1): ?>
                          <span class="admin-badge admin-badge-pending">
                            <i class="fas fa-crown"></i> Admin
                          </span>
                        <?php else: ?>
                          <span class="admin-badge admin-plain-badge">
                            Customer
                          </span>
                        <?php endif; ?>
                      </td>
                      <td class="admin-text-secondary">
                        <?php echo date('M d, Y', strtotime($customer['created_at'])); ?>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                <?php else: ?>
                  <tr>
                    <td colspan="9" class="admin-table-empty">
                      <i class="fas fa-user-slash font-5xl opacity-50 mb-md"></i>
                      <p class="font-lg">No customers found</p>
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
