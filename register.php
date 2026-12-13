<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

// Get cart count
$cart_count = get_cart_count();

// Check if already logged in
if (is_logged_in()) {
    header('Location: index.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Create your Elite Sports account">
  <title>Create Account - Elite Sports</title>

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
          <span>Free Shipping on Orders Over £50</span>
        </div>
        <div class="header-links">
          <a href="login.php" class="header-link">Sign In</a>
          <span>|</span>
          <a href="register.php" class="header-link">Register</a>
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

          <div class="header-search">
            <form action="search.php" method="GET" class="search-bar">
              <svg class="search-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M21 21L16.514 16.506L21 21ZM19 10.5C19 15.194 15.194 19 10.5 19C5.806 19 2 15.194 2 10.5C2 5.806 5.806 2 10.5 2C15.194 2 19 5.806 19 10.5Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
              </svg>
              <input type="search" name="q" class="search-input" placeholder="Search products..." aria-label="Search products" required>
            </form>
          </div>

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

    <nav class="nav" aria-label="Main navigation">
      <div class="container">
        <ul class="nav-list">
          <li class="nav-item"><a href="index.php" class="nav-link">Home</a></li>
          <li class="nav-item"><a href="shop.php" class="nav-link">Products</a></li>
          <li class="nav-item"><a href="cart.php" class="nav-link">Cart</a></li>
          <li class="nav-item"><a href="login.php" class="nav-link">Login</a></li>
        </ul>
      </div>
    </nav>

    <div class="mobile-overlay"></div>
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
        <li class="mobile-nav-item"><a href="cart.php" class="mobile-nav-link">Cart</a></li>
      </ul>
    </div>
  </header>

  <main id="main-content">
    <section class="auth-section auth-hero-bg">
      <div class="auth-card">
        <div class="auth-header">
          <h1 class="auth-title">Create Account</h1>
          <p class="auth-subtitle">Join Elite Sports today</p>
        </div>

        <?php if (isset($_SESSION['register_error'])): ?>
          <div class="alert alert-error">
            <i class="fas fa-exclamation-circle alert-icon"></i>
            <div>
              <?php echo htmlspecialchars($_SESSION['register_error']); ?>
            </div>
            <?php unset($_SESSION['register_error']); ?>
          </div>
        <?php endif; ?>

        <form action="register_process.php" method="POST">
          <div class="form-row">
            <div class="form-group">
              <label class="form-label form-label-required">First Name</label>
              <input type="text" name="first_name" class="form-input" placeholder="First name" required autofocus>
            </div>
            <div class="form-group">
              <label class="form-label form-label-required">Last Name</label>
              <input type="text" name="last_name" class="form-input" placeholder="Last name" required>
            </div>
          </div>

          <div class="form-group">
            <label class="form-label form-label-required">Email</label>
            <input type="email" name="email" class="form-input" placeholder="Enter your email" required>
          </div>

          <div class="form-group">
            <label class="form-label form-label-required">Password</label>
            <input type="password" name="password" class="form-input" placeholder="Create a password" minlength="6" required>
          </div>

          <div class="form-group">
            <label class="form-label form-label-required">Confirm Password</label>
            <input type="password" name="confirm_password" class="form-input" placeholder="Confirm password" minlength="6" required>
          </div>

          <div class="form-group">
            <label class="form-checkbox">
              <input type="checkbox" name="terms" required>
              <span class="checkbox-custom"></span>
              <span>I agree to the <a href="#" class="text-primary">Terms & Conditions</a></span>
            </label>
          </div>

          <div class="form-group">
            <label class="form-checkbox">
              <input type="checkbox" name="newsletter">
              <span class="checkbox-custom"></span>
              <span>Subscribe to newsletter for exclusive deals</span>
            </label>
          </div>

          <button type="submit" class="btn btn-primary w-100">Create Account</button>
        </form>

        <!-- <div class="auth-divider">or sign up with</div>

        <div class="social-login-buttons">
          <button class="btn btn-secondary btn-social">
            <i class="fab fa-google"></i> Continue with Google
          </button>
          <button class="btn btn-secondary btn-social">
            <i class="fab fa-facebook-f"></i> Continue with Facebook
          </button>
        </div> -->

        <div class="auth-footer">
          <p>Already have an account? <a href="login.php" class="text-primary font-semibold">Sign In</a></p>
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
          <p class="footer-description">Your trusted partner for premium sports equipment and gear.</p>
          <div class="footer-social">
            <a href="#" class="social-icon" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
            <a href="#" class="social-icon" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
            <a href="#" class="social-icon" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
            <a href="#" class="social-icon" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
          </div>
        </div>
        <div class="footer-column">
          <h4>Quick Links</h4>
          <ul class="footer-list">
            <li><a href="shop.php" class="footer-link">Shop</a></li>
            <li><a href="shop.php?featured=true" class="footer-link">Featured Products</a></li>
            <li><a href="shop.php?sale=true" class="footer-link">Sale</a></li>
            <li><a href="contact.php" class="footer-link">Contact Us</a></li>
          </ul>
        </div>
        <div class="footer-column">
          <h4>Customer Service</h4>
          <ul class="footer-list">
            <li><a href="contact.php" class="footer-link">Contact Us</a></li>
            <li><a href="#" class="footer-link">Shipping Info</a></li>
            <li><a href="#" class="footer-link">Returns</a></li>
            <li><a href="#" class="footer-link">FAQ</a></li>
          </ul>
        </div>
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
