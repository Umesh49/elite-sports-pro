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

// Get dashboard statistics
$stats = get_dashboard_stats();

// Get filter parameters
$filter_category = isset($_GET['category']) ? clean_input($_GET['category']) : '';
$filter_stock = isset($_GET['stock']) ? clean_input($_GET['stock']) : '';
$filter_price = isset($_GET['price']) ? clean_input($_GET['price']) : '';
$filter_sort = isset($_GET['sort']) ? clean_input($_GET['sort']) : 'newest';
$search = isset($_GET['search']) ? clean_input($_GET['search']) : '';

// Pagination
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$per_page = 8;
$offset = ($page - 1) * $per_page;

// Build filter array for get_products function
$filters = ['admin' => true]; // Show all products in admin panel

if ($filter_category) {
    $filters['category'] = $filter_category;
}

if ($search) {
    $filters['search'] = $search;
}

// Get sort column and direction
switch ($filter_sort) {
    case 'oldest':
        $filters['order_by'] = 'created_at';
        $filters['order_dir'] = 'ASC';
        break;
    case 'name-asc':
        $filters['order_by'] = 'product_name';
        $filters['order_dir'] = 'ASC';
        break;
    case 'name-desc':
        $filters['order_by'] = 'product_name';
        $filters['order_dir'] = 'DESC';
        break;
    case 'price-low':
        $filters['order_by'] = 'price';
        $filters['order_dir'] = 'ASC';
        break;
    case 'price-high':
        $filters['order_by'] = 'price';
        $filters['order_dir'] = 'DESC';
        break;
    default: // newest
        $filters['order_by'] = 'created_at';
        $filters['order_dir'] = 'DESC';
}

// Get all products with filters
$all_products = get_products($filters);

// Apply stock filter (if needed)
if ($filter_stock) {
    $all_products = array_filter($all_products, function($product) use ($filter_stock) {
        $stock = $product['stock_quantity'];
        switch ($filter_stock) {
            case 'in-stock':
                return $stock >= 10;
            case 'low-stock':
                return $stock > 0 && $stock < 10;
            case 'out-of-stock':
                return $stock <= 0;
            default:
                return true;
        }
    });
}

// Apply price filter (if needed)
if ($filter_price) {
    $all_products = array_filter($all_products, function($product) use ($filter_price) {
        $price = $product['price'];
        switch ($filter_price) {
            case '0-50':
                return $price >= 0 && $price <= 50;
            case '50-100':
                return $price > 50 && $price <= 100;
            case '100-200':
                return $price > 100 && $price <= 200;
            case '200+':
                return $price > 200;
            default:
                return true;
        }
    });
}

// Get total count before pagination
$total_products = count($all_products);
$total_pages = ceil($total_products / $per_page);

// Apply pagination
$products = array_slice($all_products, $offset, $per_page);

// Get all categories for filter dropdown
$categories_sql = "SELECT * FROM categories ORDER BY category_name ASC";
$categories_result = query($categories_sql);
$categories = fetch_all($categories_result);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Admin Dashboard - Manage Products">
  <title>Admin Dashboard - Elite Sports</title>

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

          <div class="header-search">
            <form action="admin.php" method="GET" class="search-bar">
              <svg class="search-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M21 21L16.514 16.506L21 21ZM19 10.5C19 15.194 15.194 19 10.5 19C5.806 19 2 15.194 2 10.5C2 5.806 5.806 2 10.5 2C15.194 2 19 5.806 19 10.5Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
              </svg>
              <input type="search" name="search" class="search-input" placeholder="Search products..." aria-label="Search products" value="<?php echo htmlspecialchars($search); ?>">
            </form>
          </div>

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

          <input type="checkbox" id="mobile-menu-toggle" aria-label="Toggle mobile menu">
          <label for="mobile-menu-toggle" class="mobile-menu-toggle">
            <span class="hamburger-line"></span>
            <span class="hamburger-line"></span>
            <span class="hamburger-line"></span>
          </label>
        </div>
      </div>
    </div>

    <nav class="nav" aria-label="Admin navigation">
      <div class="container">
        <ul class="nav-list">
          <li class="nav-item">
            <a href="admin.php" class="nav-link active">Products</a>
          </li>
          <li class="nav-item">
            <a href="admin-orders.php" class="nav-link">Orders</a>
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

    <div class="mobile-overlay"></div>
    <div class="mobile-menu">
      <div class="mobile-menu-header">
        <div class="logo">
          <div class="logo-icon">SG</div>
          <span>Admin Panel</span>
        </div>
        <label for="mobile-menu-toggle" class="mobile-menu-close">&times;</label>
      </div>
      <ul class="mobile-nav-list">
        <li class="mobile-nav-item"><a href="admin.php" class="mobile-nav-link">Products</a></li>
        <li class="mobile-nav-item"><a href="admin-orders.php" class="mobile-nav-link">Orders</a></li>
        <li class="mobile-nav-item"><a href="admin-customers.php" class="mobile-nav-link">Customers</a></li>
        <li class="mobile-nav-item"><a href="admin-analytics.php" class="mobile-nav-link">Analytics</a></li>
        <li class="mobile-nav-item"><a href="database_manager.php" class="mobile-nav-link">Database Manager</a></li>
        <li class="mobile-nav-item"><a href="index.php" class="mobile-nav-link">View Site</a></li>
        <li class="mobile-nav-item"><a href="logout.php" class="mobile-nav-link">Logout</a></li>
      </ul>
    </div>
  </header>

  <main id="main-content">
    <div class="container pt-xl">
        <?php if (isset($_SESSION['admin_success'])): ?>
            <div class="alert-success-light">
                <i class="fas fa-check-circle"></i>
                <?php echo htmlspecialchars($_SESSION['admin_success']); ?>
                <?php unset($_SESSION['admin_success']); ?>
            </div>
        <?php endif; ?>

        <?php if (isset($_SESSION['admin_error'])): ?>
            <div class="alert-error-light">
                <i class="fas fa-exclamation-circle"></i>
                <?php echo htmlspecialchars($_SESSION['admin_error']); ?>
                <?php unset($_SESSION['admin_error']); ?>
            </div>
        <?php endif; ?>
    </div>

    <!-- Dashboard Stats -->
    <section class="admin-section">
      <div class="container">
        <div class="admin-stats-grid admin-mb-2xl">
          <div class="admin-stat-card admin-gradient-purple">
            <div class="admin-stat-card-content">
              <div>
                <p class="admin-stat-label">Total Products</p>
                <p class="admin-stat-value"><?php echo $stats['total_products']; ?></p>
              </div>
              <div class="admin-stat-icon">
                <i class="fas fa-box"></i>
              </div>
            </div>
          </div>
          <div class="admin-stat-card admin-gradient-orange">
            <div class="admin-stat-card-content">
              <div>
                <p class="admin-stat-label">Low Stock Items</p>
                <p class="admin-stat-value"><?php echo $stats['low_stock']; ?></p>
              </div>
              <div class="admin-stat-icon">
                <i class="fas fa-exclamation-triangle"></i>
              </div>
            </div>
          </div>
          <div class="admin-stat-card admin-gradient-blue">
            <div class="admin-stat-card-content">
              <div>
                <p class="admin-stat-label">Total Orders</p>
                <p class="admin-stat-value"><?php echo $stats['total_orders']; ?></p>
              </div>
              <div class="admin-stat-icon">
                <i class="fas fa-shopping-bag"></i>
              </div>
            </div>
          </div>
          <div class="admin-stat-card admin-gradient-green">
            <div class="admin-stat-card-content">
              <div>
                <p class="admin-stat-label">Revenue This Month</p>
                <p class="admin-stat-value"><?php echo format_price($stats['monthly_revenue']); ?></p>
              </div>
              <div class="admin-stat-icon">
                <i class="fas fa-pound-sign"></i>
              </div>
            </div>
          </div>
        </div>

        <!-- Section Header -->
        <div class="admin-flex-between admin-mb-xl admin-flex-wrap admin-gap-md">
          <div>
            <h1 class="admin-page-title">Product Management</h1>
            <p class="admin-page-subtitle">
              Manage your product inventory
              <?php if ($filter_category || $filter_stock || $filter_price || $search): ?>
                <a href="admin.php" class="admin-text-accent admin-ml-sm">
                  <i class="fas fa-times-circle"></i> Clear Filters
                </a>
              <?php endif; ?>
            </p>
          </div>
          <a href="admin-add-product.php" class="admin-btn admin-btn-primary">
            <i class="fas fa-plus"></i> Add New Product
          </a>
        </div>

        <!-- Filters & Search -->
        <div class="admin-filter-panel">
          <form id="filterForm" method="GET" action="admin.php">
            <input type="hidden" name="search" value="<?php echo htmlspecialchars($search); ?>">
            <div class="grid-filters">
              <div class="form-group mb-0">
                <label class="form-label">Category</label>
                <select name="category" class="form-select filter-select">
                  <option value="">All Categories</option>
                  <?php foreach ($categories as $cat): ?>
                    <option value="<?php echo htmlspecialchars($cat['category_id']); ?>"
                            <?php echo ($filter_category == $cat['category_id']) ? 'selected' : ''; ?>>
                      <?php echo htmlspecialchars($cat['category_name']); ?>
                    </option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="form-group mb-0">
                <label class="form-label">Stock Status</label>
                <select name="stock" class="form-select filter-select">
                  <option value="">All Status</option>
                  <option value="in-stock" <?php echo ($filter_stock == 'in-stock') ? 'selected' : ''; ?>>In Stock</option>
                  <option value="low-stock" <?php echo ($filter_stock == 'low-stock') ? 'selected' : ''; ?>>Low Stock</option>
                  <option value="out-of-stock" <?php echo ($filter_stock == 'out-of-stock') ? 'selected' : ''; ?>>Out of Stock</option>
                </select>
              </div>
              <div class="form-group mb-0">
                <label class="form-label">Price Range</label>
                <select name="price" class="form-select filter-select">
                  <option value="">All Prices</option>
                  <option value="0-50" <?php echo ($filter_price == '0-50') ? 'selected' : ''; ?>>£0 - £50</option>
                  <option value="50-100" <?php echo ($filter_price == '50-100') ? 'selected' : ''; ?>>£50 - £100</option>
                  <option value="100-200" <?php echo ($filter_price == '100-200') ? 'selected' : ''; ?>>£100 - £200</option>
                  <option value="200+" <?php echo ($filter_price == '200+') ? 'selected' : ''; ?>>£200+</option>
                </select>
              </div>
              <div class="form-group mb-0">
                <label class="form-label">Sort By</label>
                <select name="sort" class="form-select filter-select">
                  <option value="newest" <?php echo ($filter_sort == 'newest') ? 'selected' : ''; ?>>Newest First</option>
                  <option value="oldest" <?php echo ($filter_sort == 'oldest') ? 'selected' : ''; ?>>Oldest First</option>
                  <option value="name-asc" <?php echo ($filter_sort == 'name-asc') ? 'selected' : ''; ?>>Name (A-Z)</option>
                  <option value="name-desc" <?php echo ($filter_sort == 'name-desc') ? 'selected' : ''; ?>>Name (Z-A)</option>
                  <option value="price-low" <?php echo ($filter_sort == 'price-low') ? 'selected' : ''; ?>>Price: Low to High</option>
                  <option value="price-high" <?php echo ($filter_sort == 'price-high') ? 'selected' : ''; ?>>Price: High to Low</option>
                </select>
              </div>
            </div>
          </form>
        </div>

        <!-- Products Grid -->
        <div class="product-grid">
          <?php if (!empty($products)): ?>
            <?php foreach ($products as $product): ?>
              <?php $stock_status = get_stock_status($product['stock_quantity']); ?>
              <article class="product-card card">
                <div class="product-card-image">
                  <img src="<?php echo htmlspecialchars(get_image_url($product['main_image'])); ?>" alt="<?php echo htmlspecialchars($product['product_name']); ?>" loading="lazy">
                  <?php if ($product['is_new']): ?>
                    <span class="badge badge-new">New</span>
                  <?php elseif ($product['is_on_sale']): ?>
                    <span class="badge badge-sale">Sale</span>
                  <?php elseif ($product['is_featured']): ?>
                    <span class="badge badge-featured">Featured</span>
                  <?php endif; ?>
                </div>
                <div class="product-card-content">
                  <h3 class="product-card-title"><?php echo htmlspecialchars($product['product_name']); ?></h3>
                  <div class="flex-between-center my-sm">
                    <span class="admin-text-secondary font-sm"><?php echo htmlspecialchars($product['category_name']); ?></span>
                    <span class="badge <?php echo $stock_status['class']; ?>"><?php echo $stock_status['label']; ?></span>
                  </div>
                  <p class="product-card-price"><?php echo format_price($product['price']); ?></p>
                  <div class="admin-text-secondary font-sm mb-md">
                    <i class="fas fa-box"></i> Stock: <strong class="admin-text-primary"><?php echo $product['stock_quantity']; ?> units</strong>
                  </div>
                  <div class="flex-center gap-sm">
                    <a href="admin-edit-product.php?id=<?php echo $product['product_id']; ?>" class="btn btn-secondary flex-1">
                      <i class="fas fa-edit"></i> Edit
                    </a>
                    <a href="admin/delete_product.php?id=<?php echo $product['product_id']; ?>"
                       class="btn btn-accent delete-product-btn flex-1"
                       data-product-name="<?php echo htmlspecialchars($product['product_name']); ?>">
                      <i class="fas fa-trash"></i> Delete
                    </a>
                  </div>
                </div>
              </article>
            <?php endforeach; ?>
          <?php else: ?>
            <div class="col-full text-center py-3xl admin-text-secondary">
              <i class="fas fa-box-open font-4rem mb-lg"></i>
              <h3 class="admin-text-primary mb-sm">No products found</h3>
              <?php if ($filter_category || $filter_stock || $filter_price || $search): ?>
                <p>Try adjusting your filters or <a href="admin.php" class="text-accent decoration-none">clear all filters</a></p>
              <?php else: ?>
                <p>Start by adding your first product</p>
              <?php endif; ?>
            </div>
          <?php endif; ?>
        </div>

        <!-- Pagination -->
        <?php if ($total_pages > 1): ?>
        <div class="flex-between-center py-xl">
          <div class="admin-text-secondary">
            Showing <strong class="admin-text-primary"><?php echo $offset + 1; ?>-<?php echo min($offset + $per_page, $total_products); ?></strong> of <strong class="admin-text-primary"><?php echo $total_products; ?></strong> products
          </div>

          <div class="flex-center gap-sm">
            <?php if ($page > 1): ?>
              <a href="?page=<?php echo $page - 1; ?><?php echo $filter_category ? '&category=' . $filter_category : ''; ?><?php echo $filter_stock ? '&stock=' . $filter_stock : ''; ?><?php echo $filter_price ? '&price=' . $filter_price : ''; ?><?php echo $filter_sort != 'newest' ? '&sort=' . $filter_sort : ''; ?><?php echo $search ? '&search=' . urlencode($search) : ''; ?>"
                 class="btn btn-secondary admin-pad-button">
                <i class="fas fa-chevron-left"></i> Previous
              </a>
            <?php endif; ?>

            <div class="flex-center gap-xs">
              <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                <?php if ($i == $page): ?>
                  <span class="admin-pagination-active">
                    <?php echo $i; ?>
                  </span>
                <?php elseif ($i == 1 || $i == $total_pages || abs($i - $page) <= 2): ?>
                  <a href="?page=<?php echo $i; ?><?php echo $filter_category ? '&category=' . $filter_category : ''; ?><?php echo $filter_stock ? '&stock=' . $filter_stock : ''; ?><?php echo $filter_price ? '&price=' . $filter_price : ''; ?><?php echo $filter_sort != 'newest' ? '&sort=' . $filter_sort : ''; ?><?php echo $search ? '&search=' . urlencode($search) : ''; ?>"
                     class="admin-pagination-link">
                    <?php echo $i; ?>
                  </a>
                <?php elseif (abs($i - $page) == 3): ?>
                  <span class="admin-pagination-dots">...</span>
                <?php endif; ?>
              <?php endfor; ?>
            </div>

            <?php if ($page < $total_pages): ?>
              <a href="?page=<?php echo $page + 1; ?><?php echo $filter_category ? '&category=' . $filter_category : ''; ?><?php echo $filter_stock ? '&stock=' . $filter_stock : ''; ?><?php echo $filter_price ? '&price=' . $filter_price : ''; ?><?php echo $filter_sort != 'newest' ? '&sort=' . $filter_sort : ''; ?><?php echo $search ? '&search=' . urlencode($search) : ''; ?>"
                 class="btn btn-secondary admin-pad-button">
                Next <i class="fas fa-chevron-right"></i>
              </a>
            <?php endif; ?>
          </div>
        </div>
        <?php else: ?>
        <div class="text-center py-xl admin-text-secondary">
          <p>Showing <strong class="admin-text-primary"><?php echo $total_products; ?></strong> product<?php echo $total_products != 1 ? 's' : ''; ?></p>
        </div>
        <?php endif; ?>
      </div>
    </section>
  </main>

  <!-- Footer -->
  <footer class="footer">
    <div class="container">
      <div class="footer-bottom admin-footer-bottom">
        <div class="footer-bottom-content">
          <p>&copy; 2025 Elite Sports - Admin Panel. All rights reserved.</p>
          <div>
            <a href="index.php" class="admin-footer-link admin-mr-md">Back to Store</a>
            <a href="#" class="admin-footer-link">Help & Support</a>
          </div>
        </div>
      </div>
    </div>
  </footer>

  <script>
    // Auto-submit filter form when any filter changes
    document.addEventListener('DOMContentLoaded', function() {
      const filterSelects = document.querySelectorAll('.filter-select');
      const filterForm = document.getElementById('filterForm');

      filterSelects.forEach(function(select) {
        select.addEventListener('change', function() {
          filterForm.submit();
        });
      });

      // Handle search form submission
      const searchForm = document.querySelector('.search-bar');
      if (searchForm) {
        searchForm.addEventListener('submit', function(e) {
          e.preventDefault();
          const searchInput = searchForm.querySelector('input[name="search"]');
          const searchValue = searchInput.value.trim();

          // Build URL with current filters
          const urlParams = new URLSearchParams(window.location.search);
          if (searchValue) {
            urlParams.set('search', searchValue);
          } else {
            urlParams.delete('search');
          }

          window.location.href = 'admin.php?' + urlParams.toString();
        });
      }

      // Handle delete product buttons with custom confirm dialog
      const deleteButtons = document.querySelectorAll('.delete-product-btn');
      deleteButtons.forEach(function(btn) {
        btn.addEventListener('click', async function(e) {
          e.preventDefault();
          const productName = this.getAttribute('data-product-name') || 'this product';
          const deleteUrl = this.getAttribute('href');

          const confirmed = await showConfirm(
            `Are you sure you want to delete "${productName}"? This action cannot be undone.`,
            'Delete',
            'Cancel'
          );

          if (confirmed) {
            window.location.href = deleteUrl;
          }
        });
      });
    });
  </script>
</body>
</html>
