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

// Get overall statistics
$total_revenue_sql = "SELECT COALESCE(SUM(total), 0) as total_revenue FROM orders";
$total_revenue_result = query($total_revenue_sql);
$total_revenue = fetch_row($total_revenue_result)['total_revenue'];

$monthly_revenue_sql = "SELECT COALESCE(SUM(total), 0) as monthly_revenue
                        FROM orders
                        WHERE MONTH(created_at) = MONTH(CURRENT_DATE())
                        AND YEAR(created_at) = YEAR(CURRENT_DATE())";
$monthly_revenue_result = query($monthly_revenue_sql);
$monthly_revenue = fetch_row($monthly_revenue_result)['monthly_revenue'];

$total_orders_sql = "SELECT COUNT(*) as total_orders FROM orders";
$total_orders_result = query($total_orders_sql);
$total_orders = fetch_row($total_orders_result)['total_orders'];

$total_customers_sql = "SELECT COUNT(*) as total_customers FROM users";
$total_customers_result = query($total_customers_sql);
$total_customers = fetch_row($total_customers_result)['total_customers'];

// Get order status breakdown
$status_breakdown_sql = "SELECT status, COUNT(*) as count FROM orders GROUP BY status";
$status_breakdown_result = query($status_breakdown_sql);
$status_breakdown = fetch_all($status_breakdown_result);

// Calculate percentages for status breakdown
$status_data = [];
foreach ($status_breakdown as $status) {
    $percentage = $total_orders > 0 ? round(($status['count'] / $total_orders) * 100, 1) : 0;
    $status_data[] = [
        'status' => $status['status'],
        'count' => $status['count'],
        'percentage' => $percentage
    ];
}

// Get top selling products
$top_products_sql = "SELECT p.product_name, p.main_image, p.price,
                     COALESCE(SUM(oi.quantity), 0) as total_sold,
                     COALESCE(SUM(oi.total), 0) as revenue
                     FROM products p
                     LEFT JOIN order_items oi ON p.product_id = oi.product_id
                     GROUP BY p.product_id
                     ORDER BY total_sold DESC
                     LIMIT 5";
$top_products_result = query($top_products_sql);
$top_products = fetch_all($top_products_result);

// Get category performance
$category_performance_sql = "SELECT c.category_id, c.category_name,
                             COUNT(DISTINCT p.product_id) as product_count,
                             COALESCE(SUM(oi.quantity), 0) as items_sold,
                             COALESCE(SUM(oi.total), 0) as revenue
                             FROM categories c
                             LEFT JOIN products p ON c.category_id = p.category_id
                             LEFT JOIN order_items oi ON p.product_id = oi.product_id
                             GROUP BY c.category_id
                             ORDER BY revenue DESC";
$category_performance_result = query($category_performance_sql);
$category_performance = fetch_all($category_performance_result);

// Get recent customer signups (last 30 days)
$recent_customers_sql = "SELECT COUNT(*) as new_customers
                         FROM users
                         WHERE created_at >= DATE_SUB(CURRENT_DATE(), INTERVAL 30 DAY)";
$recent_customers_result = query($recent_customers_sql);
$new_customers = fetch_row($recent_customers_result)['new_customers'];

// Get recent orders (last 7 days)
$recent_orders_sql = "SELECT COUNT(*) as recent_orders
                      FROM orders
                      WHERE created_at >= DATE_SUB(CURRENT_DATE(), INTERVAL 7 DAY)";
$recent_orders_result = query($recent_orders_sql);
$recent_orders = fetch_row($recent_orders_result)['recent_orders'];

// Get average order value
$avg_order_value_sql = "SELECT AVG(total) as avg_value FROM orders";
$avg_order_value_result = query($avg_order_value_sql);
$avg_order_value = fetch_row($avg_order_value_result)['avg_value'] ?? 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Analytics - Admin Dashboard</title>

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
            <a href="admin-customers.php" class="nav-link">Customers</a>
          </li>
          <li class="nav-item">
            <a href="admin-analytics.php" class="nav-link active">Analytics</a>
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
            <i class="fas fa-chart-line"></i> Analytics Dashboard
          </h1>
          <p class="admin-page-subtitle">Business insights and performance metrics</p>
        </div>

        <!-- Summary Cards -->
        <div class="admin-stats-grid admin-mb-2xl">
          <div class="admin-stat-card admin-gradient-purple">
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

          <div class="admin-stat-card admin-gradient-green">
            <div class="admin-stat-card-content">
              <div>
                <p class="admin-stat-label">Monthly Revenue</p>
                <p class="admin-stat-value"><?php echo format_price($monthly_revenue); ?></p>
              </div>
              <div class="admin-stat-icon">
                <i class="fas fa-calendar-alt"></i>
              </div>
            </div>
          </div>

          <div class="admin-stat-card admin-gradient-pink">
            <div class="admin-stat-card-content">
              <div>
                <p class="admin-stat-label">Avg Order Value</p>
                <p class="admin-stat-value"><?php echo format_price($avg_order_value); ?></p>
              </div>
              <div class="admin-stat-icon">
                <i class="fas fa-receipt"></i>
              </div>
            </div>
          </div>

          <div class="admin-stat-card admin-gradient-blue">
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
        </div>

        <!-- Recent Activity Cards -->
        <div class="admin-summary-grid mb-2xl">
          <div class="card admin-card-dark">
            <div class="p-xl">
              <div class="flex-between-center">
                <div>
                  <p class="admin-text-secondary font-sm mb-xs">New Customers (30 days)</p>
                  <p class="admin-text-primary font-3xl font-bold"><?php echo $new_customers; ?></p>
                </div>
                <div class="stat-icon-circle bg-gradient-purple">
                  <i class="fas fa-user-plus font-xl text-white"></i>
                </div>
              </div>
            </div>
          </div>

          <div class="card admin-card-dark">
            <div class="p-xl">
              <div class="flex-between-center">
                <div>
                  <p class="admin-text-secondary font-sm mb-xs">Recent Orders (7 days)</p>
                  <p class="admin-text-primary font-3xl font-bold"><?php echo $recent_orders; ?></p>
                </div>
                <div class="stat-icon-circle bg-gradient-green">
                  <i class="fas fa-clock font-xl text-white"></i>
                </div>
              </div>
            </div>
          </div>

          <div class="card admin-card-dark">
            <div class="p-xl">
              <div class="flex-between-center">
                <div>
                  <p class="admin-text-secondary font-sm mb-xs">Total Customers</p>
                  <p class="admin-text-primary font-3xl font-bold"><?php echo $total_customers; ?></p>
                </div>
                <div class="stat-icon-circle bg-gradient-pink">
                  <i class="fas fa-users font-xl text-white"></i>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Two Column Layout -->
        <!-- Two Column Layout -->
        <div class="admin-detail-grid">
          <!-- Order Status Breakdown -->
          <div class="card admin-card-dark">
            <div class="p-xl admin-border-bottom">
              <h2 class="font-2xl admin-text-primary m-0">
                <i class="fas fa-pie-chart"></i> Order Status
              </h2>
            </div>
            <div class="p-xl">
              <?php if (count($status_data) > 0): ?>
                <?php
                // (Status config array remains same as before)
                $status_icons = [
                  'pending' => 'fa-clock',
                  'confirmed' => 'fa-check-double',
                  'processing' => 'fa-spinner',
                  'shipped' => 'fa-truck',
                  'delivered' => 'fa-box-open',
                  'completed' => 'fa-check-circle',
                  'cancelled' => 'fa-times-circle'
                ];
                $status_colors_chart = [
                  'pending' => '#f59e0b',
                  'confirmed' => '#10b981',
                  'processing' => '#3b82f6',
                  'shipped' => '#8b5cf6',
                  'delivered' => '#10b981',
                  'completed' => '#10b981',
                  'cancelled' => '#ef4444'
                ];
                $status_labels = [
                  'pending' => 'Pending',
                  'confirmed' => 'Confirmed',
                  'processing' => 'Processing',
                  'shipped' => 'Shipped',
                  'delivered' => 'Delivered',
                  'completed' => 'Completed',
                  'cancelled' => 'Cancelled'
                ];
                foreach ($status_data as $status):
                  $icon = $status_icons[$status['status']] ?? 'fa-question-circle';
                  // Map status to class suffix
                  $status_class_suffix = $status['status']; // Assuming status keys match our classes
                  $label = $status_labels[$status['status']] ?? ucfirst($status['status']);
                  
                  // Generate a unique ID for the progress bar to style it internally
                  $progress_id = 'progress-' . $status['status'];
                ?>
                  <!-- Internal Style Block for this item -->
                  <style>
                    #<?php echo $progress_id; ?> { width: <?php echo $status['percentage']; ?>%; }
                  </style>

                  <div class="mb-lg">
                    <div class="flex-between-center mb-xs">
                      <span class="admin-text-primary font-semibold flex-center gap-sm">
                        <i class="fas <?php echo $icon; ?> status-icon text-status-<?php echo $status_class_suffix; ?>"></i>
                        <?php echo htmlspecialchars($label); ?>
                      </span>
                      <span class="admin-text-secondary">
                        <?php echo $status['count']; ?> orders (<?php echo $status['percentage']; ?>%)
                      </span>
                    </div>
                    <div class="admin-progress-bg">
                      <div id="<?php echo $progress_id; ?>" class="admin-progress-fill bg-status-<?php echo $status_class_suffix; ?>"></div>
                    </div>
                  </div>
                <?php endforeach; ?>
              <?php else: ?>
                <p class="admin-text-secondary text-center p-xl">No order data available</p>
              <?php endif; ?>
            </div>
          </div>

          <!-- Top Selling Products -->
          <div class="card admin-card-dark">
            <div class="p-xl admin-border-bottom">
              <h2 class="font-2xl admin-text-primary m-0">
                <i class="fas fa-fire"></i> Top Selling Products
              </h2>
            </div>
            <div class="p-xl">
              <?php if (count($top_products) > 0): ?>
                <?php foreach ($top_products as $index => $product): ?>
                  <div class="flex-center gap-md p-md mb-sm admin-list-stripe">
                    <div class="stat-icon-circle bg-gradient-purple font-lg font-bold text-white flex-shrink-0 size-50">
                      #<?php echo $index + 1; ?>
                    </div>
                    <div class="flex-1 min-w-0">
                      <div class="admin-text-primary font-semibold mb-xs text-truncate">
                        <?php echo htmlspecialchars($product['product_name']); ?>
                      </div>
                      <div class="admin-text-secondary font-sm">
                        <?php echo $product['total_sold']; ?> sold • <?php echo format_price($product['revenue']); ?>
                      </div>
                    </div>
                  </div>
                <?php endforeach; ?>
              <?php else: ?>
                <p class="admin-text-secondary text-center p-xl">No product data available</p>
              <?php endif; ?>
            </div>
          </div>
        </div>

        <!-- Category Performance -->
        <div class="card admin-card-dark">
          <div class="p-xl admin-border-bottom">
            <h2 class="font-2xl admin-text-primary m-0">
              <i class="fas fa-tags"></i> Category Performance
            </h2>
          </div>
          <div class="admin-table-wrapper">
            <table class="admin-table">
              <thead>
                <tr>
                  <th>Category</th>
                  <th class="text-center">Products</th>
                  <th class="text-center">Items Sold</th>
                  <th>Revenue</th>
                  <th>Performance</th>
                </tr>
              </thead>
              <tbody>
                <?php if (count($category_performance) > 0): ?>
                  <?php
                  $max_category_revenue = max(array_column($category_performance, 'revenue'));
                  foreach ($category_performance as $category):
                    $performance_percentage = $max_category_revenue > 0 ? ($category['revenue'] / $max_category_revenue) * 100 : 0;
                    $cat_progress_id = 'cat-progress-' . $category['category_id'];
                  ?>
                    <!-- Internal Style Block for category -->
                    <style>
                      #<?php echo $cat_progress_id; ?> { width: <?php echo $performance_percentage; ?>%; }
                    </style>

                    <tr>
                      <td class="admin-text-primary font-semibold">
                        <?php echo htmlspecialchars($category['category_name']); ?>
                      </td>
                      <td class="admin-text-secondary text-center">
                        <?php echo $category['product_count']; ?>
                      </td>
                      <td class="admin-text-primary font-semibold text-center">
                        <?php echo $category['items_sold']; ?>
                      </td>
                      <td class="admin-text-primary font-semibold">
                        <?php echo format_price($category['revenue']); ?>
                      </td>
                      <td class="min-w-200">
                        <div class="flex-center gap-sm">
                          <div class="flex-1 admin-progress-bg">
                            <div id="<?php echo $cat_progress_id; ?>" class="admin-progress-fill-gradient"></div>
                          </div>
                          <span class="admin-text-secondary font-sm pct-label">
                            <?php echo round($performance_percentage); ?>%
                          </span>
                        </div>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                <?php else: ?>
                  <tr>
                    <td colspan="5" class="admin-table-empty">
                      No category data available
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
