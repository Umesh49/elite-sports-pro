<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

// Require login to access site
if (!is_logged_in()) {
    $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'];
    header('Location: login.php');
    exit();
}

// Get cart count
$cart_count = get_cart_count();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Contact Elite Sports - We're here to help you with any questions.">
  <title>Contact Us - Elite Sports</title>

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
          <?php if (!is_logged_in()): ?>
          <li class="nav-item"><a href="login.php" class="nav-link">Login</a></li>
          <?php endif; ?>
          <?php if (is_admin()): ?>
          <li class="nav-item"><a href="admin.php" class="nav-link">Admin</a></li>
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
    <div class="page-header contact-hero-bg">
      <div class="container">
        <h1 class="page-title">Contact Us</h1>
        <p class="page-subtitle">We're here to help you with any questions</p>
      </div>
    </div>

    <!-- Contact Section -->
    <section class="py-3xl">
      <div class="container">
        <div class="contact-layout-grid">
          <!-- Contact Form -->
          <div class="checkout-form">
            <h2 class="mb-xl">Send Us a Message</h2>

            <?php if (isset($_SESSION['contact_success'])): ?>
              <div class="alert alert-success">
                <i class="fas fa-check-circle alert-icon"></i>
                <div>
                  <?php echo htmlspecialchars($_SESSION['contact_success']); ?>
                </div>
                <?php unset($_SESSION['contact_success']); ?>
              </div>
            <?php endif; ?>

            <?php if (isset($_SESSION['contact_error'])): ?>
              <div class="alert alert-error">
                <i class="fas fa-exclamation-circle alert-icon"></i>
                <div>
                  <?php echo htmlspecialchars($_SESSION['contact_error']); ?>
                </div>
                <?php unset($_SESSION['contact_error']); ?>
              </div>
            <?php endif; ?>

            <form action="contact_process.php" method="POST">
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
                <label class="form-label form-label-required">Email</label>
                <input type="email" name="email" class="form-input" required>
              </div>

              <div class="form-group">
                <label class="form-label">Phone Number</label>
                <input type="tel" name="phone" class="form-input">
              </div>

              <div class="form-group">
                <label class="form-label form-label-required">Subject</label>
                <select name="subject" class="form-select" required>
                  <option value="">Select a subject</option>
                  <option value="Order Inquiry">Order Inquiry</option>
                  <option value="Product Question">Product Question</option>
                  <option value="Shipping & Delivery">Shipping & Delivery</option>
                  <option value="Returns & Refunds">Returns & Refunds</option>
                  <option value="Other">Other</option>
                </select>
              </div>

              <div class="form-group">
                <label class="form-label form-label-required">Message</label>
                <textarea name="message" class="form-textarea" rows="6" required></textarea>
              </div>

              <button type="submit" class="btn btn-primary btn-lg w-100">Send Message</button>
            </form>
          </div>

          <!-- Contact Information -->
          <div>
            <h2 class="mb-xl">Get In Touch</h2>
            <h2 class="mb-xl">Get In Touch</h2>
            <div class="flex-col-xl">
              <!-- Address -->
              <div class="info-card card">
                <div class="info-card-icon">
                  <i class="fas fa-map-marker-alt"></i>
                </div>
                <h3 class="info-card-title">Our Address</h3>
                <p class="info-card-text">45 Princes Street<br>Edinburgh, EH2 2BY<br>Scotland, UK</p>
              </div>

              <!-- Phone -->
              <div class="info-card card">
                <div class="info-card-icon">
                  <i class="fas fa-phone"></i>
                </div>
                <h3 class="info-card-title">Phone</h3>
                <p class="info-card-text">
                  <strong>Customer Service:</strong><br>
                  +44 (0)131 225 7890<br><br>
                  <strong>Mon-Fri:</strong> 9:00 AM - 6:00 PM GMT<br>
                  <strong>Sat-Sun:</strong> 10:00 AM - 4:00 PM GMT
                </p>
              </div>

              <!-- Email -->
              <div class="info-card card">
                <div class="info-card-icon">
                  <i class="fas fa-envelope"></i>
                </div>
                <h3 class="info-card-title">Email</h3>
                <p class="info-card-text">
                  <strong>General Inquiries:</strong><br>
                  info@sportsgearpro.co.uk<br><br>
                  <strong>Support:</strong><br>
                  support@sportsgearpro.co.uk
                </p>
              </div>

              <!-- Social Media -->
              <div class="info-card card">
                <div class="info-card-icon">
                  <i class="fas fa-share-alt"></i>
                </div>
                <h3 class="info-card-title">Follow Us</h3>
                <div class="footer-social justify-center margin-top-md">
                  <a href="#" class="social-icon social-icon-facebook" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                  <a href="#" class="social-icon social-icon-twitter" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
                  <a href="#" class="social-icon social-icon-instagram" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                  <a href="#" class="social-icon social-icon-youtube" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Map Section -->
    <section class="pb-3xl">
      <div class="container">
        <h2 class="section-title">Find <span class="gradient-text">Us</span></h2>
        <div class="contact-map-container">
          <div class="contact-map-overlay">
            <i class="fas fa-map-marked-alt font-5xl mb-md"></i>
            <h3 class="text-white margin-bottom-sm">Visit Our Edinburgh Store</h3>
            <p>45 Princes Street, Edinburgh, EH2 2BY, Scotland</p>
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
