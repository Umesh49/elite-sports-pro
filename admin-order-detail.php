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

// Get order ID
$order_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($order_id == 0) {
    $_SESSION['error'] = 'Invalid order ID';
    header('Location: admin-orders.php');
    exit();
}

// Get order details
$order_sql = "SELECT o.*, u.first_name, u.last_name, u.email as user_email, u.phone as user_phone
              FROM orders o
              LEFT JOIN users u ON o.user_id = u.user_id
              WHERE o.order_id = $order_id";
$order_result = query($order_sql);

if (mysqli_num_rows($order_result) == 0) {
    $_SESSION['error'] = 'Order not found';
    header('Location: admin-orders.php');
    exit();
}

$order = fetch_row($order_result);

// Fetch allowed order statuses dynamically from the DB schema
$status_options = get_order_status_options();
if (empty($status_options)) {
    // Fallback to a sensible default if schema introspection fails
    $status_options = ['pending', 'confirmed', 'processing', 'shipped', 'delivered', 'completed', 'cancelled'];
}

// Get order items
$items_sql = "SELECT oi.*, p.main_image
              FROM order_items oi
              LEFT JOIN products p ON oi.product_id = p.product_id
              WHERE oi.order_id = $order_id";
$items_result = query($items_sql);
$order_items = fetch_all($items_result);

// Handle status update
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_status'])) {
    // Validate status field
    if (!isset($_POST['status']) || empty($_POST['status'])) {
        $_SESSION['error'] = 'Please select a valid status.';
        error_log("Order status update failed: Status field is empty");
    } else {
        $new_status = escape(trim($_POST['status']));

        // Validate status is one of the allowed values
        $allowed_statuses = $status_options;

        if (!in_array($new_status, $allowed_statuses)) {
            $_SESSION['error'] = 'Invalid status selected: "' . $new_status . '". Allowed: ' . implode(', ', $allowed_statuses);
            error_log("Order status update failed: Invalid status - " . $new_status);
        } else {
            // Get current order status before update
            $current_status = $order['status'];

            // Update the order status
            $update_sql = "UPDATE orders SET status = '$new_status' WHERE order_id = $order_id";
            $result = query($update_sql);

            if ($result) {
                global $conn;
                $affected_rows = mysqli_affected_rows($conn);

                if ($affected_rows > 0) {
                    $_SESSION['success'] = 'Order status updated successfully from "' . ucfirst($current_status) . '" to "' . ucfirst($new_status) . '"';
                } else {
                    $_SESSION['info'] = 'Order status is already set to "' . ucfirst($new_status) . '"';
                }
            } else {
                global $conn;
                $error = mysqli_error($conn);
                $_SESSION['error'] = 'Failed to update order status. Database error: ' . $error;
                error_log("Order status update failed: " . $error);
            }
        }
    }

    // Redirect to refresh the page with updated data
    header("Location: admin-order-detail.php?id=$order_id");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Order #<?php echo htmlspecialchars($order['order_number']); ?> - Admin Dashboard</title>

  <link rel="stylesheet" href="css/reset.css">
  <link rel="stylesheet" href="css/variables.css">
  <link rel="stylesheet" href="css/global.css">
  <link rel="stylesheet" href="css/components.css">
  <link rel="stylesheet" href="css/layout.css">
  <link rel="stylesheet" href="css/pages.css">
  <link rel="stylesheet" href="css/responsive.css">
  <link rel="stylesheet" href="css/admin.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <script src="js/custom-alerts.js"></script>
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
    <section class="py-3xl admin-bg-dark">
      <div class="container">
        <!-- Back Button -->
        <div class="mb-xl">
          <a href="admin-orders.php" class="btn btn-secondary flex-center gap-sm">
            <i class="fas fa-arrow-left"></i> Back to Orders
          </a>
        </div>

        <!-- Success/Error/Info Messages -->
        <?php if (isset($_SESSION['success'])): ?>
          <div class="alert alert-success">
            <i class="fas fa-check-circle alert-icon"></i>
            <span><?php echo $_SESSION['success']; unset($_SESSION['success']); ?></span>
          </div>
        <?php endif; ?>

        <?php if (isset($_SESSION['error'])): ?>
          <div class="alert alert-error">
            <i class="fas fa-exclamation-circle alert-icon"></i>
            <span><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></span>
          </div>
        <?php endif; ?>

        <?php if (isset($_SESSION['info'])): ?>
          <div class="alert admin-alert-info">
            <i class="fas fa-info-circle alert-icon"></i>
            <span><?php echo $_SESSION['info']; unset($_SESSION['info']); ?></span>
          </div>
        <?php endif; ?>

        <!-- Page Header -->
        <div class="mb-2xl">
          <div class="admin-order-header">
            <div>
              <h1 class="font-4xl admin-text-primary mb-sm">
                Order #<?php echo htmlspecialchars($order['order_number']); ?>
              </h1>
              <p class="admin-text-secondary font-md">
                <i class="fas fa-calendar"></i> <?php echo date('F d, Y \a\t g:i A', strtotime($order['created_at'])); ?>
              </p>
            </div>
            <div>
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
                      'icon' => 'fa-check-circle',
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
              ?>
              <?php
              $status_class = 'admin-plain-badge';
              if (isset($status_config[$status])) {
                  $status_class = 'admin-badge-' . $status;
              }
              ?>
              <span class="admin-badge-lg admin-badge <?php echo $status_class; ?>">
                <i class="fas <?php echo $config['icon']; ?>"></i>
                <span><?php echo htmlspecialchars($config['label']); ?></span>
              </span>
            </div>
          </div>
        </div>

        <!-- Main Content Grid -->
        <div class="admin-detail-grid">
          <!-- Customer Information -->
          <div class="card admin-card-dark">
            <div class="p-xl admin-border-bottom">
              <h2 class="font-2xl admin-text-primary m-0">
                <i class="fas fa-user"></i> Customer Information
              </h2>
            </div>
            <div class="p-xl">
              <div class="admin-info-row">
                <p class="admin-info-label">Name</p>
                <p class="admin-info-value font-semibold">
                  <?php echo htmlspecialchars($order['first_name'] . ' ' . $order['last_name']); ?>
                </p>
              </div>
              <div class="admin-info-row">
                <p class="admin-info-label">Email</p>
                <p class="admin-info-value">
                  <a href="mailto:<?php echo htmlspecialchars($order['email']); ?>" class="admin-info-link">
                    <?php echo htmlspecialchars($order['email']); ?>
                  </a>
                </p>
              </div>
              <div>
                <p class="admin-info-label">Phone</p>
                <p class="admin-info-value">
                  <?php echo $order['phone'] ? htmlspecialchars($order['phone']) : '—'; ?>
                </p>
              </div>
            </div>
          </div>

          <!-- Shipping Information -->
          <div class="card admin-card-dark">
            <div class="p-xl admin-border-bottom">
              <h2 class="font-2xl admin-text-primary m-0">
                <i class="fas fa-shipping-fast"></i> Shipping Information
              </h2>
            </div>
            <div class="p-xl">
              <div class="admin-info-row">
                <p class="admin-info-label">Shipping Address</p>
                <p class="admin-info-value line-height-16">
                  <?php echo htmlspecialchars($order['shipping_address']); ?><br>
                  <?php echo htmlspecialchars($order['shipping_city']); ?>, <?php echo htmlspecialchars($order['shipping_state']); ?> <?php echo htmlspecialchars($order['shipping_zip']); ?>
                </p>
              </div>
              <div>
                <p class="admin-info-label">Shipping Method</p>
                <p class="admin-info-value text-capitalize">
                  <?php echo htmlspecialchars(str_replace('-', ' ', $order['shipping_method'])); ?>
                </p>
              </div>
            </div>
          </div>

          <!-- Payment Information -->
          <div class="card admin-card-dark">
            <div class="p-xl admin-border-bottom">
              <h2 class="font-2xl admin-text-primary m-0">
                <i class="fas fa-credit-card"></i> Payment Information
              </h2>
            </div>
            <div class="p-xl">
              <div class="admin-info-row">
                <p class="admin-info-label">Payment Method</p>
                <p class="admin-info-value text-capitalize">
                  <?php echo htmlspecialchars(str_replace('-', ' ', $order['payment_method'])); ?>
                </p>
              </div>
              <div class="admin-info-row">
                <p class="admin-info-label">Subtotal</p>
                <p class="admin-info-value">
                  <?php echo format_price($order['subtotal']); ?>
                </p>
              </div>
              <div class="admin-info-row">
                <p class="admin-info-label">Shipping</p>
                <p class="admin-info-value">
                  <?php echo format_price($order['shipping_cost']); ?>
                </p>
              </div>
              <div class="admin-info-row">
                <p class="admin-info-label">Tax</p>
                <p class="admin-info-value">
                  <?php echo format_price($order['tax']); ?>
                </p>
              </div>
              <div class="border-top-dark">
                <p class="admin-info-label">Total</p>
                <p class="admin-info-value-lg">
                  <?php echo format_price($order['total']); ?>
                </p>
              </div>
            </div>
          </div>
        </div>

        <!-- Update Order Status -->
        <div class="card admin-card-dark mb-2xl">
          <div class="p-xl admin-border-bottom">
            <h2 class="font-2xl admin-text-primary m-0">
              <i class="fas fa-sync-alt"></i> Update Order Status
            </h2>
          </div>
          <div class="p-xl">
            <form method="POST" action="admin-order-detail.php?id=<?php echo $order_id; ?>" class="flex-wrap gap-md flex-end">
              <input type="hidden" name="order_id" value="<?php echo $order_id; ?>">
              <input type="hidden" name="update_status" value="1">

              <div class="flex-min-250">
                <label for="status-select" class="admin-info-label mb-xs d-block">
                  Current Status: <strong class="admin-text-primary text-capitalize"><?php echo htmlspecialchars($order['status']); ?></strong>
                </label>
                <label class="admin-info-label d-block mt-sm mb-xs">
                  Select New Status
                </label>
                <select id="status-select" name="status" required class="admin-status-select">
                  <?php
                  // Define emoji/icon mappings for each status
                  $status_display = [
                    'pending' => '⏱️ Pending',
                    'confirmed' => '✅ Confirmed',
                    'processing' => '🔄 Processing',
                    'shipped' => '🚚 Shipped',
                    'delivered' => '📦 Delivered',
                    'completed' => '✅ Completed',
                    'cancelled' => '❌ Cancelled'
                  ];

                  // Dynamically generate options from database-fetched status options
                  foreach ($status_options as $status_value):
                    $display_text = isset($status_display[$status_value])
                      ? $status_display[$status_value]
                      : ucfirst(str_replace('-', ' ', $status_value));
                    $selected = ($order['status'] == $status_value) ? 'selected' : '';
                  ?>
                    <option value="<?php echo htmlspecialchars($status_value); ?>" <?php echo $selected; ?>>
                      <?php echo htmlspecialchars($display_text); ?>
                    </option>
                  <?php endforeach; ?>
                </select>
              </div>
              <button type="submit" class="admin-btn-update">
                <i class="fas fa-save"></i> Update Status
              </button>
            </form>

            <!-- Status History Info -->
            <div class="admin-tip-box">
              <p class="admin-text-secondary font-sm">
                <i class="fas fa-info-circle"></i> <strong>Tip:</strong> Changing the order status will update the order record and can be tracked for customer communication.
              </p>
            </div>
          </div>
        </div>

        <!-- Order Items -->
        <div class="card admin-card-dark">
          <div class="p-xl admin-border-bottom">
            <h2 class="font-2xl admin-text-primary m-0">
              <i class="fas fa-shopping-bag"></i> Order Items (<?php echo count($order_items); ?>)
            </h2>
          </div>
          <div class="p-xl">
            <?php foreach ($order_items as $item): ?>
              <div class="admin-item-card">
                <!-- Product Image -->
                <div class="flex-shrink-0">
                  <?php if ($item['main_image']): ?>
                    <img src="<?php echo htmlspecialchars(get_image_url($item['main_image'])); ?>"
                         alt="<?php echo htmlspecialchars($item['product_name']); ?>"
                         class="admin-item-image">
                  <?php else: ?>
                    <div class="admin-item-placeholder">
                      <i class="fas fa-image font-2xl admin-text-secondary"></i>
                    </div>
                  <?php endif; ?>
                </div>

                <!-- Product Details -->
                <div class="flex-1 min-w-0">
                  <h3 class="admin-text-primary font-lg font-bold mb-sm">
                    <?php echo htmlspecialchars($item['product_name']); ?>
                  </h3>
                  <div class="flex-wrap gap-lg mb-sm">
                    <?php if ($item['selected_size']): ?>
                      <p class="admin-text-secondary font-sm">
                        <strong>Size:</strong> <?php echo htmlspecialchars($item['selected_size']); ?>
                      </p>
                    <?php endif; ?>
                    <?php if ($item['selected_color']): ?>
                      <p class="admin-text-secondary font-sm">
                        <strong>Color:</strong> <?php echo htmlspecialchars($item['selected_color']); ?>
                      </p>
                    <?php endif; ?>
                    <p class="admin-text-secondary font-sm">
                      <strong>Quantity:</strong> <?php echo $item['quantity']; ?>
                    </p>
                  </div>
                  <p class="admin-text-primary font-md">
                    <strong>Price:</strong> <?php echo format_price($item['price']); ?> × <?php echo $item['quantity']; ?> =
                    <span class="text-highlight-green"><?php echo format_price($item['total']); ?></span>
                  </p>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    </section>
  </main>

  <script>
    document.addEventListener('DOMContentLoaded', function() {
      const form = document.querySelector('form[method="POST"]');
      const statusSelect = document.getElementById('status-select');
      const submitButton = form.querySelector('button[type="submit"]');
      const originalStatus = '<?php echo $order['status']; ?>';

      // Add confirmation on form submit
      form.addEventListener('submit', function(e) {
        const newStatus = statusSelect.value;

        // Check if status value is empty
        if (!newStatus || newStatus === '') {
          e.preventDefault();
          showWarning('Please select a status from the dropdown.');
          return false;
        }

        if (newStatus === originalStatus) {
          e.preventDefault();
          showInfo('The selected status is the same as the current status. Please select a different status to update.');
          return false;
        }

        const statusNames = {
          'pending': 'Pending',
          'confirmed': 'Confirmed',
          'processing': 'Processing',
          'shipped': 'Shipped',
          'delivered': 'Delivered',
          'completed': 'Completed',
          'cancelled': 'Cancelled'
        };

        const currentLabel = statusNames[originalStatus] || originalStatus;
        const newLabel = statusNames[newStatus] || newStatus;
        const confirmMessage = `Are you sure you want to change the order status from "${currentLabel}" to "${newLabel}"?`;

        e.preventDefault();

        // Use custom confirm dialog
        showConfirm(confirmMessage, 'Update Status', 'Cancel').then(confirmed => {
          if (confirmed) {
            // Show loading state
            submitButton.disabled = true;
            submitButton.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Updating...';
            // Submit the form
            form.submit();
          }
        });
      });

      // Highlight when status changes
      statusSelect.addEventListener('change', function() {
        if (this.value !== originalStatus) {
          this.style.borderColor = '#667eea';
          this.style.boxShadow = '0 0 0 2px rgba(102, 126, 234, 0.2)';
          submitButton.style.transform = 'scale(1.05)';
        } else {
          this.style.borderColor = '#3d3d3d';
          this.style.boxShadow = 'none';
          submitButton.style.transform = 'scale(1)';
        }
      });

      // Auto-dismiss success/error messages after 5 seconds
      const alerts = document.querySelectorAll('[style*="background: #10b981"], [style*="background: #ef4444"], [style*="background: #3b82f6"]');
      alerts.forEach(function(alert) {
        setTimeout(function() {
          alert.style.transition = 'opacity 0.5s ease';
          alert.style.opacity = '0';
          setTimeout(function() {
            alert.remove();
          }, 500);
        }, 5000);
      });
    });
  </script>
</body>
</html>
