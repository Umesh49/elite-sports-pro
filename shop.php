<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';
require_once 'includes/product_functions.php';

// Require login to access site
if (!is_logged_in()) {
    $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'];
    header('Location: login.php');
    exit();
}

// Get filters from URL
$filters = [];

// Brand filter
if (isset($_GET['brand'])) {
    $filters['brand'] = $_GET['brand'];
}

// Category filter
if (isset($_GET['category'])) {
    $filters['category'] = $_GET['category'];
}

// Product type filter
if (isset($_GET['type'])) {
    $filters['type'] = $_GET['type'];
}

// Rating filter
if (isset($_GET['rating'])) {
    $filters['rating'] = $_GET['rating'];
}

// Stock filter
if (isset($_GET['stock'])) {
    $filters['stock'] = $_GET['stock'];
}

// Price range filter
if (isset($_GET['price'])) {
    $filters['price'] = $_GET['price'];
}

// Featured products
if (isset($_GET['featured'])) {
    $filters['featured'] = true;
}

// Sale products
if (isset($_GET['sale'])) {
    $filters['sale'] = true;
}

// Get products with filters
$products = get_products($filters);
$cart_count = get_cart_count();

// Debug: Check how many products we got
error_log("=== SHOP.PHP DEBUG ===");
error_log("Total products loaded: " . count($products));
error_log("Filters applied: " . print_r($filters, true));
if (!empty($products)) {
    $product_ids = array_map(function($p) { return $p['product_id']; }, $products);
    error_log("Product IDs loaded: " . implode(', ', $product_ids));
}

// Get all categories for filter
$categories = get_categories();

// Check for order success
$order_success = isset($_SESSION['order_success']) ? $_SESSION['order_success'] : null;
$show_success_modal = isset($_GET['order_success']) && $order_success;

// Clear order success from session after capturing it
if ($order_success) {
    unset($_SESSION['order_success']);
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description"
    content="Browse premium sports equipment by training zone. Find the perfect gear for your sport.">
  <title>Training Zones - Elite Sports</title>

  <link rel="stylesheet" href="css/reset.css">
  <link rel="stylesheet" href="css/variables.css">
  <link rel="stylesheet" href="css/global.css">
  <link rel="stylesheet" href="css/components.css">
  <link rel="stylesheet" href="css/layout.css">
  <link rel="stylesheet" href="css/pages.css">
  <link rel="stylesheet" href="css/responsive.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>
  <!-- Order Success Modal -->
  <?php if ($show_success_modal && $order_success): ?>
  <div id="orderSuccessModal" class="modal-overlay">
    <div class="modal-container">
      <div class="modal-header">
        <div class="success-icon">
          <i class="fas fa-check-circle"></i>
        </div>
        <h2 class="modal-title">Order Confirmation</h2>
        <button class="modal-close" onclick="closeModal()">
          <i class="fas fa-times"></i>
        </button>
      </div>

      <div class="modal-body">
        <p class="modal-message">
          Thank you for your purchase! Your order has been successfully placed.
        </p>

        <div class="order-details-box">
          <div class="order-detail-row">
            <span class="detail-label">Order Number:</span>
            <span class="detail-value"><?php echo htmlspecialchars($order_success['order_number']); ?></span>
          </div>
          <div class="order-detail-row">
            <span class="detail-label">Status:</span>
            <span class="detail-value status-badge">Order Confirmation</span>
          </div>
          <div class="order-detail-row">
            <span class="detail-label">Email:</span>
            <span class="detail-value"><?php echo htmlspecialchars($order_success['email']); ?></span>
          </div>
          <div class="order-detail-row">
            <span class="detail-label">Shipping To:</span>
            <span class="detail-value"><?php echo htmlspecialchars($order_success['shipping_address']); ?></span>
          </div>
          <div class="order-detail-row total-row">
            <span class="detail-label">Total Amount:</span>
            <span class="detail-value total-amount"><?php echo format_price($order_success['total']); ?></span>
          </div>
        </div>

        <p class="confirmation-note">
          <i class="fas fa-envelope"></i>
          A confirmation email has been sent to your email address.
        </p>
      </div>

      <div class="modal-footer">
        <button onclick="closeModal()" class="btn btn-primary btn-lg">
          <i class="fas fa-shopping-bag"></i> Continue Shopping
        </button>
      </div>
    </div>
  </div>

  <?php endif; ?>

  <!-- Skip to Main Content -->
  <a href="#main-content" class="skip-to-main">Skip to main content</a>

  <!-- Header -->
  <header class="header">
    <!-- Header Top Bar -->
    <div class="header-top">
      <div class="container">
        <div class="header-announcement">
          <i class="fas fa-truck"></i>
          <span>Free Shipping on Orders Over £50</span>
        </div>
        <div class="header-links">
          <?php if (is_logged_in()): ?>
            <?php if (is_admin()): ?>
              <a href="admin.php" class="header-link">
                <i class="fas fa-user-shield"></i> <?php echo htmlspecialchars($_SESSION['user_first_name']); ?>
              </a>
              <span>|</span>
            <?php else: ?>
              <span class="header-link header-link-disabled">
                <i class="fas fa-user"></i> <?php echo htmlspecialchars($_SESSION['user_first_name']); ?>
              </span>
              <span>|</span>
            <?php endif; ?>
            <a href="logout.php" class="header-link">Logout</a>
          <?php else: ?>
            <a href="login.php" class="header-link">Sign In</a>
            <span>|</span>
            <a href="register.php" class="header-link">Register</a>
          <?php endif; ?>
        </div>
      </div>
    </div>

    <!-- Header Main -->
    <div class="header-main">
      <div class="container">
        <div class="header-content">
          <!-- Logo -->
          <a href="index.php" class="logo">
            <div class="logo-icon">ES</div>
            <span>Elite Sports</span>
          </a>

          <!-- Search Bar -->
          <div class="header-search">
            <form action="search.php" method="GET" class="search-bar">
              <svg class="search-icon" width="20" height="20" viewBox="0 0 24 24" fill="none"
                xmlns="http://www.w3.org/2000/svg">
                <path
                  d="M21 21L16.514 16.506L21 21ZM19 10.5C19 15.194 15.194 19 10.5 19C5.806 19 2 15.194 2 10.5C2 5.806 5.806 2 10.5 2C15.194 2 19 5.806 19 10.5Z"
                  stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
              </svg>
              <input type="search" name="q" class="search-input" placeholder="Search products..." aria-label="Search products" required>
            </form>
          </div>

          <!-- Header Actions -->
          <div class="header-actions">
            <a href="cart.php" class="header-action" aria-label="Shopping Cart">
              <i class="fas fa-shopping-bag"></i>
              <div class="header-action-label">Cart</div>
              <?php if ($cart_count > 0): ?>
                <span class="cart-badge"><?php echo $cart_count; ?></span>
              <?php endif; ?>
            </a>
          </div>

          <!-- Mobile Menu Toggle -->
          <input type="checkbox" id="mobile-menu-toggle" aria-label="Toggle mobile menu">
          <label for="mobile-menu-toggle" class="mobile-menu-toggle">
            <span class="hamburger-line"></span>
            <span class="hamburger-line"></span>
            <span class="hamburger-line"></span>
          </label>
        </div>
      </div>
    </div>

    <!-- Navigation -->
    <nav class="nav" aria-label="Main navigation">
      <div class="container">
        <ul class="nav-list">
          <li class="nav-item">
            <a href="index.php" class="nav-link">Home</a>
          </li>
          <li class="nav-item">
            <a href="shop.php" class="nav-link active">Products</a>
          </li>
          <li class="nav-item">
            <a href="cart.php" class="nav-link">Cart</a>
          </li>
          <?php if (!is_logged_in()): ?>
          <li class="nav-item">
            <a href="login.php" class="nav-link">Login</a>
          </li>
          <?php endif; ?>
          <?php if (is_admin()): ?>
          <li class="nav-item">
            <a href="admin.php" class="nav-link">Admin</a>
          </li>
          <?php endif; ?>
        </ul>
      </div>
    </nav>

    <!-- Mobile Menu -->
    <label for="mobile-menu-toggle" class="mobile-overlay"></label>
    <div class="mobile-menu">
      <div class="mobile-menu-header">
        <div class="logo">
          <div class="logo-icon">SG</div>
          <span>Elite Sports</span>
        </div>
        <label for="mobile-menu-toggle" class="mobile-menu-close">&times;</label>
      </div>
      <ul class="mobile-nav-list">
        <li class="mobile-nav-item"><a href="index.php" class="mobile-nav-link">Home</a></li>
        <li class="mobile-nav-item"><a href="shop.php" class="mobile-nav-link">Shop</a></li>
        <li class="mobile-nav-item"><a href="contact.php" class="mobile-nav-link">Contact</a></li>
        <?php if (is_admin()): ?>
        <li class="mobile-nav-item"><a href="admin.php" class="mobile-nav-link">Admin</a></li>
        <?php endif; ?>
        <li class="mobile-nav-item"><a href="cart.php" class="mobile-nav-link">Cart</a></li>
        <?php if (is_logged_in()): ?>
        <li class="mobile-nav-item"><a href="logout.php" class="mobile-nav-link">Logout</a></li>
        <?php else: ?>
        <li class="mobile-nav-item"><a href="login.php" class="mobile-nav-link">Sign In</a></li>
        <li class="mobile-nav-item"><a href="register.php" class="mobile-nav-link">Register</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </header>

  <main id="main-content">
    <!-- Page Header -->
    <div class="page-header">
      <div class="container">
        <h1 class="page-title">Shop</h1>
        <p class="page-subtitle">Discover premium equipment for every sport</p>
      </div>
    </div>



    <!-- Products Section -->
    <section class="products-section">
      <div class="container">
        <div class="layout-sidebar">
          <!-- Filters Sidebar -->
          <aside class="sidebar" aria-label="Product filters">
            <div class="sidebar-section">
              <div class="sidebar-section-header">
                <h3 class="sidebar-title sidebar-title-no-margin">Filters</h3>
                <button id="clear-filters-btn" class="btn btn-secondary btn-clear-filters">
                  <i class="fas fa-times"></i> Clear All
                </button>
              </div>

              <!-- Category Filter -->
              <div class="filter-group">
                <input type="checkbox" id="filter-category" class="filter-toggle" checked>
                <label for="filter-category" class="filter-label">Category</label>
                <div class="filter-content">
                  <div class="filter-options">
                    <?php foreach ($categories as $cat): ?>
                    <label class="form-checkbox">
                      <input type="checkbox" name="category" value="<?php echo htmlspecialchars($cat['category_slug']); ?>">
                      <span class="checkbox-custom"></span>
                      <span><?php echo htmlspecialchars($cat['category_name']); ?></span>
                    </label>
                    <?php endforeach; ?>
                  </div>
                </div>
              </div>

              <!-- Price Range Filter -->
              <div class="filter-group">
                <input type="checkbox" id="filter-price" class="filter-toggle" checked>
                <label for="filter-price" class="filter-label">Price Range</label>
                <div class="filter-content">
                  <div class="filter-options">
                    <label class="form-radio">
                      <input type="radio" name="price" value="all" checked>
                      <span class="radio-custom"></span>
                      <span>All Prices</span>
                    </label>
                    <label class="form-radio">
                      <input type="radio" name="price" value="0-50">
                      <span class="radio-custom"></span>
                      <span>Under £50</span>
                    </label>
                    <label class="form-radio">
                      <input type="radio" name="price" value="50-100">
                      <span class="radio-custom"></span>
                      <span>£50 - £100</span>
                    </label>
                    <label class="form-radio">
                      <input type="radio" name="price" value="100-200">
                      <span class="radio-custom"></span>
                      <span>£100 - £200</span>
                    </label>
                    <label class="form-radio">
                      <input type="radio" name="price" value="200+">
                      <span class="radio-custom"></span>
                      <span>£200+</span>
                    </label>
                  </div>
                </div>
              </div>

              <!-- Product Type Filter -->
              <div class="filter-group">
                <input type="checkbox" id="filter-type" class="filter-toggle" checked>
                <label for="filter-type" class="filter-label">Product Type</label>
                <div class="filter-content">
                  <div class="filter-options">
                    <label class="form-checkbox">
                      <input type="checkbox" name="type" value="featured">
                      <span class="checkbox-custom"></span>
                      <span>Featured</span>
                    </label>
                    <label class="form-checkbox">
                      <input type="checkbox" name="type" value="new">
                      <span class="checkbox-custom"></span>
                      <span>New Arrivals</span>
                    </label>
                    <label class="form-checkbox">
                      <input type="checkbox" name="type" value="sale">
                      <span class="checkbox-custom"></span>
                      <span>On Sale</span>
                    </label>
                  </div>
                </div>
              </div>

              <!-- Rating Filter -->
              <div class="filter-group">
                <input type="checkbox" id="filter-rating" class="filter-toggle" checked>
                <label for="filter-rating" class="filter-label">Customer Rating</label>
                <div class="filter-content">
                  <div class="filter-options">
                    <label class="form-checkbox">
                      <input type="checkbox" name="rating" value="4">
                      <span class="checkbox-custom"></span>
                      <span>★★★★ 4 Stars & Up</span>
                    </label>
                    <label class="form-checkbox">
                      <input type="checkbox" name="rating" value="3">
                      <span class="checkbox-custom"></span>
                      <span>★★★ 3 Stars & Up</span>
                    </label>
                    <label class="form-checkbox">
                      <input type="checkbox" name="rating" value="2">
                      <span class="checkbox-custom"></span>
                      <span>★★ 2 Stars & Up</span>
                    </label>
                  </div>
                </div>
              </div>

              <!-- Stock Status Filter -->
              <div class="filter-group">
                <input type="checkbox" id="filter-stock" class="filter-toggle" checked>
                <label for="filter-stock" class="filter-label">Availability</label>
                <div class="filter-content">
                  <div class="filter-options">
                    <label class="form-checkbox">
                      <input type="checkbox" name="stock" value="in-stock">
                      <span class="checkbox-custom"></span>
                      <span>In Stock</span>
                    </label>
                    <label class="form-checkbox">
                      <input type="checkbox" name="stock" value="low-stock">
                      <span class="checkbox-custom"></span>
                      <span>Low Stock</span>
                    </label>
                  </div>
                </div>
              </div>
            </div>
          </aside>
          <!-- Featured Products Section -->
          <section class="elite-selection">
            <div class="container">
              <h2 class="section-title">All <span class="gradient-text">Products</span></h2>
              <div class="product-carousel">
                <?php foreach ($products as $product):
                  $stock_status = get_stock_status($product['stock_quantity']);
                ?>
                <article class="product-card card">
                  <div class="product-card-image">
                    <img src="<?php echo htmlspecialchars(get_image_url($product['main_image'])); ?>"
                         alt="<?php echo htmlspecialchars($product['product_name']); ?>" loading="lazy">
                    <div class="product-card-overlay">
                      <a href="product.php?id=<?php echo $product['product_id']; ?>" class="btn btn-primary btn-icon" aria-label="Quick view">
                        <i class="fas fa-eye"></i>
                      </a>
                    </div>
                    <?php if ($product['is_new']): ?>
                      <span class="badge badge-new">New</span>
                    <?php elseif ($product['is_on_sale'] && $product['compare_price']): ?>
                      <span class="badge badge-sale">-<?php echo discount_percentage($product['compare_price'], $product['price']); ?>%</span>
                    <?php elseif ($product['is_featured']): ?>
                      <span class="badge badge-featured">Featured</span>
                    <?php endif; ?>
                  </div>
                  <div class="product-card-content">
                    <h3 class="product-card-title"><?php echo htmlspecialchars($product['product_name']); ?></h3>
                    <div class="product-meta">
                      <span class="stock-dot stock-dot-<?php echo $stock_status['status'] == 'in-stock' ? 'success' : 'warning'; ?>"></span>
                      <span class="badge <?php echo $stock_status['class']; ?>"><?php echo $stock_status['label']; ?></span>
                    </div>
                    <p class="product-card-price">
                      <?php echo format_price($product['price']); ?>
                      <?php if ($product['compare_price']): ?>
                        <span class="price-old"><?php echo format_price($product['compare_price']); ?></span>
                      <?php endif; ?>
                    </p>
                    <div class="product-card-footer">
                      <a href="product.php?id=<?php echo $product['product_id']; ?>" class="btn btn-primary">View Product</a>
                    </div>
                  </div>
                </article>
                <?php endforeach; ?>
              </div>
            </div>
          </section>

        </div>
      </div>
    </section>
  </main>

  <!-- Footer -->
  <footer class="footer">
    <div class="container">
      <div class="footer-content">
        <div class="footer-column">
          <div class="logo">
            <div class="logo-icon">ES</div>
            <span>Elite Sports</span>
          </div>
          <p class="footer-description">Your trusted partner for premium sports equipment and gear. Elevate your
            performance with our elite selection.</p>
          <div class="footer-social">
            <a href="#" class="social-icon" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
            <a href="#" class="social-icon" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
            <a href="#" class="social-icon" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
            <a href="#" class="social-icon" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
          </div>
        </div>

        <!-- Quick Links -->
        <div class="footer-column">
          <h4>Quick Links</h4>
          <ul class="footer-list">
            <li><a href="shop.php" class="footer-link">Shop</a></li>
            <li><a href="shop.php?featured=true" class="footer-link">Featured Products</a></li>
            <li><a href="shop.php?sale=true" class="footer-link">Sale</a></li>
            <li><a href="contact.php" class="footer-link">Contact Us</a></li>
          </ul>
        </div>

        <!-- Customer Service -->
        <div class="footer-column">
          <h4>Customer Service</h4>
          <ul class="footer-list">
            <li><a href="contact.php" class="footer-link">Contact Us</a></li>
            <li><a href="#" class="footer-link">Shipping Info</a></li>
            <li><a href="#" class="footer-link">Returns</a></li>
            <li><a href="#" class="footer-link">FAQ</a></li>
          </ul>
        </div>

        <!-- My Account -->
        <div class="footer-column">
          <h4>My Account</h4>
          <ul class="footer-list">
             
            <li><a href="orders.php" class="footer-link">Order History</a></li>
            <li><a href="cart.php" class="footer-link">Shopping Cart</a></li>
          </ul>
        </div>
      </div>

      <div class="footer-bottom">
        <div class="footer-bottom-content">
          <p>&copy; 2025 Elite Sports. All rights reserved.</p>
          <div class="footer-payment-icons">
            <span>We Accept:</span>
            <div class="payment-icon">VISA</div>
            <div class="payment-icon">MC</div>
            <div class="payment-icon">AMEX</div>
            <div class="payment-icon">PP</div>
          </div>
        </div>
      </div>
    </div>
  </footer>

  <script>
    // Dynamic Filter Functionality
    document.addEventListener('DOMContentLoaded', function() {
      // Prevent filter sections from collapsing when clicking inside them
      document.querySelectorAll('.filter-content').forEach(content => {
        content.addEventListener('click', function(e) {
          e.stopPropagation();
        });
      });

      // Get all filter inputs
      const filterCheckboxes = document.querySelectorAll('.filter-options input[type="checkbox"]');
      const filterRadios = document.querySelectorAll('.filter-options input[type="radio"]');

      // Function to apply filters
      function applyFilters() {
        const urlParams = new URLSearchParams();

        // Collect all checked checkboxes by category
        const categoryFilters = [];
        const typeFilters = [];
        const ratingFilters = [];
        const stockFilters = [];

        document.querySelectorAll('.filter-options input[type="checkbox"]:checked').forEach(checkbox => {
          const name = checkbox.getAttribute('name');
          const value = checkbox.value;

          switch(name) {
            case 'category':
              categoryFilters.push(value);
              break;
            case 'type':
              typeFilters.push(value);
              break;
            case 'rating':
              ratingFilters.push(value);
              break;
            case 'stock':
              stockFilters.push(value);
              break;
          }
        });

        // Add multi-value filters to URL
        if (categoryFilters.length > 0) {
          urlParams.append('category', categoryFilters.join(','));
        }
        if (typeFilters.length > 0) {
          urlParams.append('type', typeFilters.join(','));
        }
        if (ratingFilters.length > 0) {
          urlParams.append('rating', ratingFilters.join(','));
        }
        if (stockFilters.length > 0) {
          urlParams.append('stock', stockFilters.join(','));
        }

        // Get selected price range (radio button)
        const selectedPrice = document.querySelector('.filter-options input[name="price"]:checked');
        if (selectedPrice && selectedPrice.value !== 'all') {
          urlParams.append('price', selectedPrice.value);
        }

        // Reload page with new filters
        const newUrl = window.location.pathname + (urlParams.toString() ? '?' + urlParams.toString() : '');
        window.location.href = newUrl;
      }

      // Add event listeners to all checkboxes
      filterCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', applyFilters);
      });

      // Add event listeners to all radio buttons
      filterRadios.forEach(radio => {
        radio.addEventListener('change', applyFilters);
      });

      // Pre-select filters based on URL parameters
      const urlParams = new URLSearchParams(window.location.search);

      // Pre-select category filters
      if (urlParams.has('category')) {
        const categories = urlParams.get('category').split(',');
        categories.forEach(category => {
          const checkbox = document.querySelector(`input[name="category"][value="${category}"]`);
          if (checkbox) checkbox.checked = true;
        });
      }

      // Pre-select type filters
      if (urlParams.has('type')) {
        const types = urlParams.get('type').split(',');
        types.forEach(type => {
          const checkbox = document.querySelector(`input[name="type"][value="${type}"]`);
          if (checkbox) checkbox.checked = true;
        });
      }

      // Pre-select rating filters
      if (urlParams.has('rating')) {
        const ratings = urlParams.get('rating').split(',');
        ratings.forEach(rating => {
          const checkbox = document.querySelector(`input[name="rating"][value="${rating}"]`);
          if (checkbox) checkbox.checked = true;
        });
      }

      // Pre-select stock filters
      if (urlParams.has('stock')) {
        const stockOptions = urlParams.get('stock').split(',');
        stockOptions.forEach(stock => {
          const checkbox = document.querySelector(`input[name="stock"][value="${stock}"]`);
          if (checkbox) checkbox.checked = true;
        });
      }

      // Pre-select price filter
      if (urlParams.has('price')) {
        const price = urlParams.get('price');
        const radio = document.querySelector(`input[name="price"][value="${price}"]`);
        if (radio) radio.checked = true;
      }

      // Show/hide "Clear All" button based on active filters
      const clearFiltersBtn = document.getElementById('clear-filters-btn');

      function checkActiveFilters() {
        const hasFilters = urlParams.toString().length > 0;
        if (hasFilters) {
          clearFiltersBtn.style.display = 'inline-block';
        } else {
          clearFiltersBtn.style.display = 'none';
        }
      }

      checkActiveFilters();

      // Clear all filters functionality
      clearFiltersBtn.addEventListener('click', function(e) {
        e.preventDefault();
        // Uncheck all checkboxes
        document.querySelectorAll('.filter-options input[type="checkbox"]').forEach(checkbox => {
          checkbox.checked = false;
        });
        // Reset price radio to "all"
        const allPriceRadio = document.querySelector('input[name="price"][value="all"]');
        if (allPriceRadio) allPriceRadio.checked = true;

        // Reload page without any URL parameters
        window.location.href = window.location.pathname;
      });
    });

    // Order Success Modal Functions
    function closeModal() {
      const modal = document.getElementById('orderSuccessModal');
      if (modal) {
        // Restore body scroll
        document.body.style.overflow = '';

        modal.style.opacity = '0';
        setTimeout(() => {
          // Remove the order_success parameter from URL
          const url = new URL(window.location);
          url.searchParams.delete('order_success');
          window.history.replaceState({}, '', url);
          modal.remove();
        }, 300);
      }
    }

    // Close modal on overlay click
    document.addEventListener('DOMContentLoaded', function() {
      const modal = document.getElementById('orderSuccessModal');
      if (modal) {
        const overlay = modal;
        const container = modal.querySelector('.modal-container');

        overlay.addEventListener('click', function(e) {
          if (e.target === overlay) {
            closeModal();
          }
        });

        // Prevent body scroll when modal is open
        document.body.style.overflow = 'hidden';

        // Close on escape key
        document.addEventListener('keydown', function(e) {
          if (e.key === 'Escape') {
            closeModal();
          }
        });
      }
    });
  </script>
</body>

</html>