<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

// Require login to access checkout
if (!is_logged_in()) {
    $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'];
    header('Location: login.php');
    exit();
}

// Check if cart is empty
$cart_items = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
if (empty($cart_items)) {
    header('Location: cart.php');
    exit();
}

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
  <meta name="description" content="Secure checkout - Complete your purchase at Elite Sports">
  <title>Checkout - Elite Sports</title>

  <!-- CSS Files -->
  <link rel="stylesheet" href="css/reset.css">
  <link rel="stylesheet" href="css/variables.css">
  <link rel="stylesheet" href="css/global.css">
  <link rel="stylesheet" href="css/components.css">
  <link rel="stylesheet" href="css/layout.css">
  <link rel="stylesheet" href="css/pages.css">
  <link rel="stylesheet" href="css/responsive.css">

  <!-- Font Awesome for Icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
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
              <svg class="search-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M21 21L16.514 16.506L21 21ZM19 10.5C19 15.194 15.194 19 10.5 19C5.806 19 2 15.194 2 10.5C2 5.806 5.806 2 10.5 2C15.194 2 19 5.806 19 10.5Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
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
            <a href="shop.php" class="nav-link">Products</a>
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

  <!-- Main Content -->
  <main id="main-content">
    <!-- Page Header -->
    <div class="page-header">
      <div class="container">
        <h1 class="page-title">Secure Checkout</h1>
        <p class="page-subtitle">Complete your order safely and securely</p>
      </div>
    </div>

    <!-- Checkout Progress -->
    <section class="container checkout-container-margin">
      <div class="checkout-progress">
        <div class="progress-step completed">
          <div class="step-icon">
            <i class="fas fa-shopping-cart"></i>
          </div>
          <div class="step-label">Cart</div>
        </div>
        <div class="progress-line completed"></div>
        <div class="progress-step active">
          <div class="step-icon">
            <i class="fas fa-credit-card"></i>
          </div>
          <div class="step-label">Payment</div>
        </div>
        <div class="progress-line"></div>
        <div class="progress-step">
          <div class="step-icon">
            <i class="fas fa-check-circle"></i>
          </div>
          <div class="step-label">Confirmation</div>
        </div>
      </div>
    </section>

    <!-- Checkout Section -->
    <section class="checkout-section">
      <div class="container">
        <div class="checkout-layout">
          <!-- Main Checkout Form -->
          <div class="checkout-main">
            <form action="checkout_process.php" method="POST" class="checkout-form">
              <!-- Contact Information -->
              <div class="form-section">
                <h2 class="form-section-title">
                  <i class="fas fa-user"></i> Contact Information
                </h2>
                <div class="form-group">
                  <label class="form-label form-label-required">Email Address</label>
                  <input type="email" name="email" class="form-input" placeholder="your.email@example.com" required>
                </div>
              </div>

              <!-- Shipping Address -->
              <div class="form-section">
                <h2 class="form-section-title">
                  <i class="fas fa-shipping-fast"></i> Shipping Address
                </h2>
                <div class="form-row">
                  <div class="form-group">
                    <label class="form-label form-label-required">First Name</label>
                    <input type="text" name="first_name" class="form-input" required>
                  </div>
                  <div class="form-group">
                    <label class="form-label form-label-required">Last Name</label>
                    <input type="text" name="last_name" class="form-input" required>
                  </div>
                </div>

                <div class="form-group">
                  <label class="form-label form-label-required">Street Address</label>
                  <input type="text" name="address" class="form-input" placeholder="123 Main Street" required>
                </div>

                <div class="form-group">
                  <label class="form-label">Apartment, suite, etc. (optional)</label>
                  <input type="text" name="apartment" class="form-input" placeholder="Apt 4B">
                </div>

                <div class="form-row">
                  <div class="form-group">
                    <label class="form-label form-label-required">City</label>
                    <input type="text" name="city" class="form-input" required>
                  </div>
                  <div class="form-group">
                    <label class="form-label form-label-required">State/County</label>
                    <input type="text" name="state" class="form-input" required>
                  </div>
                </div>

                <div class="form-row">
                  <div class="form-group">
                    <label class="form-label form-label-required">Postal Code</label>
                    <input type="text" name="zip" class="form-input" required>
                  </div>
                  <div class="form-group">
                    <label class="form-label">Phone Number</label>
                    <input type="tel" name="phone" class="form-input" placeholder="(555) 123-4567">
                  </div>
                </div>
              </div>

              <!-- Shipping Method -->
              <div class="form-section">
                <h2 class="form-section-title">
                  <i class="fas fa-truck"></i> Shipping Method
                </h2>
                <div class="shipping-options">
                  <div class="shipping-option">
                    <input type="radio" name="shipping_method" id="standard" value="Standard" checked>
                    <label for="standard" class="shipping-label">
                      <div class="shipping-info">
                        <div class="shipping-name">Standard Shipping</div>
                        <div class="shipping-time">3-5 business days</div>
                      </div>
                      <div class="shipping-price">FREE</div>
                    </label>
                  </div>

                  <div class="shipping-option">
                    <input type="radio" name="shipping_method" id="express" value="Express">
                    <label for="express" class="shipping-label">
                      <div class="shipping-info">
                        <div class="shipping-name">Express Shipping</div>
                        <div class="shipping-time">1-2 business days</div>
                      </div>
                      <div class="shipping-price">£9.99</div>
                    </label>
                  </div>

                  <div class="shipping-option">
                    <input type="radio" name="shipping_method" id="overnight" value="Overnight">
                    <label for="overnight" class="shipping-label">
                      <div class="shipping-info">
                        <div class="shipping-name">Overnight Shipping</div>
                        <div class="shipping-time">Next business day</div>
                      </div>
                      <div class="shipping-price">£19.99</div>
                    </label>
                  </div>
                </div>
              </div>

              <!-- Payment Information -->
              <div class="form-section">
                <h2 class="form-section-title">
                  <i class="fas fa-credit-card"></i> Payment Information
                </h2>

                <div class="payment-methods">
                  <div class="payment-method active">
                    <input type="radio" name="payment_method" id="card" value="Credit Card" checked>
                    <label for="card">
                      <i class="fas fa-credit-card"></i>
                      <span>Credit/Debit Card</span>
                    </label>
                  </div>
                  <div class="payment-method">
                    <input type="radio" name="payment_method" id="paypal" value="PayPal">
                    <label for="paypal">
                      <i class="fab fa-paypal"></i>
                      <span>PayPal</span>
                    </label>
                  </div>
                  <div class="payment-method">
                    <input type="radio" name="payment_method" id="apple-pay" value="Apple Pay">
                    <label for="apple-pay">
                      <i class="fab fa-apple-pay"></i>
                      <span>Apple Pay</span>
                    </label>
                  </div>
                </div>
              </div>

              <!-- Billing Address -->
              <div class="form-section">
                <h2 class="form-section-title">
                  <i class="fas fa-file-invoice"></i> Billing Address
                </h2>
                <div class="form-checkbox">
                  <input type="checkbox" name="same_as_shipping" id="same-address" checked>
                  <span class="checkbox-custom"></span>
                  <label for="same-address">Same as shipping address</label>
                </div>
              </div>

              <!-- Order Actions -->
              <div class="checkout-actions">
                <a href="cart.php" class="btn btn-ghost btn-lg">
                  <i class="fas fa-arrow-left"></i> Back to Cart
                </a>
                <button type="submit" class="btn btn-primary btn-lg">
                  Complete Order <i class="fas fa-lock"></i>
                </button>
              </div>
            </form>
          </div>

          <!-- Order Summary Sidebar -->
          <div class="order-summary">
            <div class="summary-card">
              <h3 class="summary-title">Order Summary</h3>
              
              <!-- Order Items -->
              <div class="order-items">
                <div class="order-item">
                  <div class="item-image">
                    <img src="<?php echo get_image_url('images/wilson-basketball.png'); ?>" alt="Wilson Evolution Game Basketball">
                  </div>
                  <div class="item-details">
                    <h4>Wilson Evolution Game Basketball</h4>
                    <p>Color: Orange | Size: Official</p>
                    <span class="item-quantity">Qty: 1</span>
                  </div>
                  <div class="item-price">£49.99</div>
                </div>

                <div class="order-item">
                  <div class="item-image">
                    <img src="<?php echo get_image_url('images/nike-shoes.jpg'); ?>" alt="Nike Air Zoom Pegasus Trail 4">
                  </div>
                  <div class="item-details">
                    <h4>Nike Air Zoom Pegasus Trail 4</h4>
                    <p>Color: Black/Red | Size: 10.5</p>
                    <span class="item-quantity">Qty: 1</span>
                  </div>
                  <div class="item-price">£129.99</div>
                </div>

                <div class="order-item">
                  <div class="item-image">
                    <img src="<?php echo get_image_url('images/yoga-mat.jpg'); ?>" alt="Manduka PRO Eco Yoga Mat">
                  </div>
                  <div class="item-details">
                    <h4>Manduka PRO Eco Yoga Mat</h4>
                    <p>Color: Purple | Thickness: 6mm</p>
                    <span class="item-quantity">Qty: 2</span>
                  </div>
                  <div class="item-price">£79.98</div>
                </div>
              </div>

              <!-- Summary Calculations -->
              <div class="summary-calculations">
                <div class="summary-row">
                  <span>Subtotal (4 items)</span>
                  <strong>£259.96</strong>
                </div>

                <div class="summary-row">
                  <span>Shipping</span>
                  <strong class="text-success">FREE</strong>
                </div>

                <div class="summary-row">
                  <span>Estimated Tax</span>
                  <strong>£20.80</strong>
                </div>

                <div class="summary-row total">
                  <span>Total</span>
                  <strong>£280.76</strong>
                </div>
              </div>

              <!-- Security Badges -->
              <div class="security-badges">
                <div class="security-item">
                  <i class="fas fa-lock"></i>
                  <span>256-bit SSL Encryption</span>
                </div>
                <div class="security-item">
                  <i class="fas fa-shield-alt"></i>
                  <span>Secure Payment Processing</span>
                </div>
                <div class="security-item">
                  <i class="fas fa-undo"></i>
                  <span>30-Day Money Back Guarantee</span>
                </div>
              </div>
            </div>
          </div>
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
</body>
</html>