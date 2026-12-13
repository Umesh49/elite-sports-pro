<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

// Require login to access cart
if (!is_logged_in()) {
    $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'];
    header('Location: login.php');
    exit();
}

// Get cart items from session
$cart_items = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];

// Update stock quantities from database for each cart item
require_once 'includes/product_functions.php';
foreach ($cart_items as $key => &$item) {
    if (isset($item['product_id'])) {
        $product = get_product($item['product_id']);
        if ($product) {
            $item['stock_quantity'] = $product['stock_quantity'];
            // Update the session cart with latest stock
            $_SESSION['cart'][$key]['stock_quantity'] = $product['stock_quantity'];
        }
    }
}
unset($item); // Break reference

$cart_count = get_cart_count();
$subtotal = get_cart_total();
$shipping = calculate_shipping($subtotal);
$tax = calculate_tax($subtotal);
$total = $subtotal + $shipping + $tax;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="View your Cart and proceed to checkout.">
  <title>Cart - Elite Sports</title>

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
  <a href="#main-content" class="skip-to-main">Skip to main content</a>

  <!-- Header -->
  <header class="header">
    <div class="header-top">
      <div class="container">
        <div class="header-announcement">
          <i class="fas fa-truck"></i>
          <span>Free Shipping on Orders Over £75</span>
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

    <div class="header-main">
      <div class="container">
        <div class="header-content">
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
            <a href="shop.php" class="nav-link">Products</a>
          </li>
          <li class="nav-item">
            <a href="cart.php" class="nav-link active">Cart</a>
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
        <h1 class="page-title">Your Cart</h1>
        <p class="page-subtitle">Review your items before checkout</p>
      </div>
    </div>

    <!-- Cart Section -->
    <section class="cart-section">
      <div class="container">
        <?php if (!empty($cart_items)): ?>
        <div class="cart-layout">
          <!-- Cart Items -->
          <div class="cart-items">
            <form action="cart_functions.php?action=update" method="POST" id="cart-form">
              <?php foreach ($cart_items as $key => $item): ?>
                <?php $item_total = $item['price'] * $item['quantity']; ?>
                <article class="cart-item">
                  <div class="cart-item-image">
                    <img src="<?php echo htmlspecialchars(get_image_url($item['image'])); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>">
                  </div>
                  <div class="cart-item-details">
                    <h3><?php echo htmlspecialchars($item['name']); ?></h3>
                    <p class="cart-item-variant">
                      <?php if (isset($item['size']) && $item['size']): ?>
                        Size: <?php echo htmlspecialchars($item['size']); ?>
                      <?php endif; ?>
                      <?php if (isset($item['color']) && $item['color']): ?>
                        | Color: <?php echo htmlspecialchars($item['color']); ?>
                      <?php endif; ?>
                    </p>
                    <p class="cart-item-price"><?php echo format_price($item['price']); ?></p>
                    <div class="cart-item-actions">
                      <div class="quantity-selector">
                        <button type="button" class="quantity-btn" aria-label="Decrease quantity" onclick="decreaseQty('<?php echo $key; ?>')">-</button>
                        <input type="number" name="quantity[<?php echo $key; ?>]" class="quantity-input" id="qty-<?php echo $key; ?>" value="<?php echo $item['quantity']; ?>" min="1" max="<?php echo $item['stock_quantity'] ?? 10; ?>" aria-label="Quantity" onchange="document.getElementById('cart-form').submit()">
                        <button type="button" class="quantity-btn" aria-label="Increase quantity" onclick="increaseQty('<?php echo $key; ?>')">+</button>
                      </div>
                      <a href="cart_functions.php?action=remove&key=<?php echo $key; ?>" class="remove-btn" aria-label="Remove item">
                        <i class="fas fa-trash"></i> Remove
                      </a>
                    </div>
                  </div>
                  <div class="cart-item-total">
                    <p class="cart-item-total-price"><?php echo format_price($item_total); ?></p>
                  </div>
                </article>
              <?php endforeach; ?>
            </form>
          </div>

          <!-- Cart Summary -->
          <aside class="cart-summary">
            <h2 class="cart-summary-title">Order Summary</h2>

            <div class="summary-row">
              <span>Subtotal (<?php echo $cart_count; ?> items)</span>
              <strong><?php echo format_price($subtotal); ?></strong>
            </div>

            <div class="summary-row">
              <span>Shipping</span>
              <strong class="text-primary"><?php echo $shipping > 0 ? format_price($shipping) : 'FREE'; ?></strong>
            </div>

            <div class="summary-row">
              <span>Estimated Tax</span>
              <strong><?php echo format_price($tax); ?></strong>
            </div>

            <div class="summary-row">
              <span>Total</span>
              <strong><?php echo format_price($total); ?></strong>
            </div>

            <a href="checkout.php" class="btn btn-primary btn-lg">
              Proceed to Checkout
            </a>

            <a href="shop.php" class="btn btn-ghost cart-continue-shopping">
              <i class="fas fa-arrow-left"></i> Continue Shopping
            </a>

            <!-- Trust Badges -->
            <div class="cart-trust-badges">
              <div class="cart-trust-list">
                <div class="cart-trust-item">
                  <i class="fas fa-lock trust-icon-success"></i>
                  <span>Secure Checkout</span>
                </div>
                <div class="cart-trust-item">
                  <i class="fas fa-truck trust-icon-success"></i>
                  <span>Free Shipping Over £50</span>
                </div>
                <div class="cart-trust-item">
                  <i class="fas fa-undo trust-icon-success"></i>
                  <span>30-Day Returns</span>
                </div>
              </div>
            </div>
          </aside>
        </div>
        <?php else: ?>
          <div class="empty-cart-container">
            <i class="fas fa-shopping-cart empty-cart-icon"></i>
            <h2 class="margin-bottom-md">Your cart is empty</h2>
            <p class="empty-cart-text">Looks like you haven't added anything to your cart yet.</p>
            <a href="shop.php" class="btn btn-primary btn-lg">Start Shopping</a>
          </div>
        <?php endif; ?>
      </div>
    </section>

    <script>
    function decreaseQty(key) {
      try {
        const input = document.getElementById('qty-' + key);
        if (!input) {
          console.error('Input element not found for key:', key);
          return;
        }

        const currentValue = parseInt(input.value) || 1;
        const minValue = parseInt(input.getAttribute('min')) || 1;

        if (currentValue > minValue) {
          input.value = currentValue - 1;
          const form = document.getElementById('cart-form');
          if (form) {
            form.submit();
          } else {
            console.error('Cart form not found');
          }
        }
      } catch (error) {
        console.error('Error in decreaseQty:', error);
      }
    }

    function increaseQty(key) {
      try {
        const input = document.getElementById('qty-' + key);
        if (!input) {
          console.error('Input element not found for key:', key);
          return;
        }

        const currentValue = parseInt(input.value) || 1;
        const maxValue = parseInt(input.getAttribute('max')) || 999;

        if (currentValue < maxValue) {
          input.value = currentValue + 1;
          const form = document.getElementById('cart-form');
          if (form) {
            form.submit();
          } else {
            console.error('Cart form not found');
          }
        }
      } catch (error) {
        console.error('Error in increaseQty:', error);
      }
    }

    // Debug: Log when script loads
    console.log('Cart quantity controls loaded');
    </script>

    <!-- You May Also Like -->
    <section class="related-products">
      <div class="container">
        <h2 class="section-title">You May Also <span class="gradient-text">Like</span></h2>
        <div class="product-grid">
          <!-- Product 1 -->
          <article class="product-card card">
            <div class="product-card-image">
              <img src="<?php echo get_image_url('images/tennis-racket.webp'); ?>" alt="Babolat Pure Drive Tennis Racket" loading="lazy">
              <div class="product-card-overlay">
                <a href="product.php?id=3" class="btn btn-primary btn-icon" aria-label="Quick view">
                  <i class="fas fa-eye"></i>
                </a>
              </div>
            </div>
            <div class="product-card-content">
              <h3 class="product-card-title">Babolat Pure Drive Tennis Racket</h3>
              <div class="product-meta">
                <span class="stock-dot stock-dot-success"></span>
                <span class="badge badge-in-stock">In Stock</span>
              </div>
              <p class="product-card-price">£149.99</p>
              <div class="product-card-footer">
                <a href="product.php?id=3" class="btn btn-primary">Add to Cart</a>
              </div>
            </div>
          </article>

          <!-- Product 2 -->
          <article class="product-card card">
            <div class="product-card-image">
              <img src="<?php echo get_image_url('images/smart-watch.jpg'); ?>" alt="Garmin Forerunner 945 GPS Running Watch" loading="lazy">
              <div class="product-card-overlay">
                <a href="product.php?id=5" class="btn btn-primary btn-icon" aria-label="Quick view">
                  <i class="fas fa-eye"></i>
                </a>
              </div>
              <span class="badge badge-featured">Featured</span>
            </div>
            <div class="product-card-content">
              <h3 class="product-card-title">Garmin Forerunner 945 GPS Watch</h3>
              <div class="product-meta">
                <span class="stock-dot stock-dot-success"></span>
                <span class="badge badge-in-stock">In Stock</span>
              </div>
              <p class="product-card-price">£399.99</p>
              <div class="product-card-footer">
                <a href="product.php?id=5" class="btn btn-primary">Add to Cart</a>
              </div>
            </div>
          </article>

          <!-- Product 3 -->
          <article class="product-card card">
            <div class="product-card-image">
              <img src="<?php echo get_image_url('images/trainer-mex.jpg'); ?>" alt="TRX HOME2 Suspension Trainer System" loading="lazy">
              <div class="product-card-overlay">
                <a href="product.php?id=6" class="btn btn-primary btn-icon" aria-label="Quick view">
                  <i class="fas fa-eye"></i>
                </a>
              </div>
            </div>
            <div class="product-card-content">
              <h3 class="product-card-title">TRX HOME2 Suspension Trainer System</h3>
              <div class="product-meta">
                <span class="stock-dot stock-dot-success"></span>
                <span class="badge badge-in-stock">In Stock</span>
              </div>
              <p class="product-card-price">£179.99</p>
              <div class="product-card-footer">
                <a href="product.php?id=6" class="btn btn-primary">Add to Cart</a>
              </div>
            </div>
          </article>
        </div>
      </div>
    </section>
  </main>

  <!-- Footer -->
  <footer class="footer">
    <div class="container">
      <div class="footer-content">
        <!-- Company Info -->
        <div class="footer-column">
          <div class="logo">
            <div class="logo-icon">ES</div>
            <span>Elite Sports</span>
          </div>
          <p class="footer-description">Your trusted partner for premium sports equipment and gear. Elevate your performance with our elite selection.</p>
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
          <p>&copy; 2024 Elite Sports. All rights reserved.</p>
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
</body>
</html>

