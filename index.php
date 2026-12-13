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

// Fetch current user information from database
$current_user = get_user_info();
if (!$current_user) {
    // If user not found, logout and redirect to login
    session_destroy();
    header('Location: login.php');
    exit();
}

// Get featured products (limit to 4 for home page)
$featured_products = get_products(['featured' => true, 'limit' => 4]);
$cart_count = get_cart_count();

// Display success message if user just registered
$success_message = '';
if (isset($_SESSION['register_success'])) {
    $success_message = $_SESSION['register_success'];
    unset($_SESSION['register_success']);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Premium sports equipment and gear for athletes. Elevate your game with our elite selection.">
  <title>Elite Sports - Premium Sports Equipment</title>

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
                <i class="fas fa-user-shield"></i> <?php echo htmlspecialchars($current_user['first_name']); ?>
              </a>
              <span>|</span>
            <?php else: ?>
              <span class="header-link cursor-default">
                <i class="fas fa-user"></i> <?php echo htmlspecialchars($current_user['first_name']); ?>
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
            <a href="index.php" class="nav-link active">Home</a>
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
          <div class="logo-icon">ES</div>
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
    <!-- Hero Section -->
    <section class="hero">
      <div class="hero-content">
        <h1 class="hero-title">Gear Up for Your Next Game!</h1>
        <p class="hero-subtitle">High-quality equipment for football, basketball, running, tennis, and gym training.</p>
        <div class="hero-actions">
          <a href="shop.php" class="btn btn-primary btn-lg btn-pulse">Shop Now</a>
        </div>
      </div>
      <div class="hero-overlay"></div>
    </section>

    <!-- Top Brands Section -->
    <section class="sport-arenas">
      <div class="container">
        <h2 class="section-title">Shop Top <span class="gradient-text">Brands</span></h2>
        <p class="section-description">Premium equipment from the world's most trusted brands</p>
        <div class="arena-grid">
          <!-- Nike -->
          <a href="shop.php?brand=nike" class="arena-card">
            <div class="arena-icon brand-icon-nike">
              <i class="fas fa-check"></i>
            </div>
            <h3 class="arena-title">Nike</h3>
            <p class="arena-description">Just Do It - Athletic Excellence</p>
            <span class="arena-arrow">→</span>
          </a>

          <!-- Adidas -->
          <a href="shop.php?brand=adidas" class="arena-card">
            <div class="arena-icon brand-icon-adidas">
              <i class="fas fa-mountain"></i>
            </div>
            <h3 class="arena-title">Adidas</h3>
            <p class="arena-description">Impossible Is Nothing</p>
            <span class="arena-arrow">→</span>
          </a>

          <!-- Wilson -->
          <a href="shop.php?brand=wilson" class="arena-card">
            <div class="arena-icon brand-icon-wilson">
              <i class="fas fa-trophy"></i>
            </div>
            <h3 class="arena-title">Wilson</h3>
            <p class="arena-description">Champion's Choice Since 1913</p>
            <span class="arena-arrow">→</span>
          </a>

          <!-- Under Armour -->
          <a href="shop.php?brand=under-armour" class="arena-card">
            <div class="arena-icon brand-icon-under-armour">
              <i class="fas fa-bolt"></i>
            </div>
            <h3 class="arena-title">Under Armour</h3>
            <p class="arena-description">Protect This House</p>
            <span class="arena-arrow">→</span>
          </a>

          <!-- Spalding -->
          <a href="shop.php?brand=spalding" class="arena-card">
            <div class="arena-icon brand-icon-spalding">
              <i class="fas fa-basketball-ball"></i>
            </div>
            <h3 class="arena-title">Spalding</h3>
            <p class="arena-description">Official NBA Basketball</p>
            <span class="arena-arrow">→</span>
          </a>

          <!-- Reebok -->
          <a href="shop.php?brand=reebok" class="arena-card">
            <div class="arena-icon brand-icon-reebok">
              <i class="fas fa-fire"></i>
            </div>
            <h3 class="arena-title">Reebok</h3>
            <p class="arena-description">Be More Human</p>
            <span class="arena-arrow">→</span>
          </a>

          <!-- Puma -->
          <a href="shop.php?brand=puma" class="arena-card">
            <div class="arena-icon brand-icon-puma">
              <i class="fas fa-cat"></i>
            </div>
            <h3 class="arena-title">Puma</h3>
            <p class="arena-description">Forever Faster</p>
            <span class="arena-arrow">→</span>
          </a>

          <!-- New Balance -->
          <a href="shop.php?brand=new-balance" class="arena-card">
            <div class="arena-icon brand-icon-new-balance">
              <i class="fas fa-balance-scale"></i>
            </div>
            <h3 class="arena-title">New Balance</h3>
            <p class="arena-description">Fearlessly Independent</p>
            <span class="arena-arrow">→</span>
          </a>
        </div>

        <div class="text-center mt-xl">
          <a href="shop.php" class="btn btn-secondary btn-lg">View All Brands</a>
        </div>
      </div>
    </section>

    <!-- Featured Products Section -->
    <section class="elite-selection">
      <div class="container">
        <h2 class="section-title">Popular <span class="gradient-text">Picks</span></h2>
        <div class="product-carousel">
          <?php foreach ($featured_products as $product):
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
        <div class="text-center mt-xl">
          <a href="shop.php" class="btn btn-secondary btn-lg">View All Products</a>
        </div>
      </div>
    </section>

    <!-- Why Choose Us Section -->
    <section class="performance-insights">
      <div class="container">
        <h2 class="section-title">Why Choose <span class="gradient-text">Us</span></h2>
        <div class="insights-grid">
          <div class="info-card card">
            <div class="info-card-icon">
              <i class="fas fa-shipping-fast"></i>
            </div>
            <h3 class="info-card-title">Free Shipping</h3>
            <p class="info-card-text">On all orders over £50 nationwide</p>
          </div>

          <div class="info-card card">
            <div class="info-card-icon">
              <i class="fas fa-shield-alt"></i>
            </div>
            <h3 class="info-card-title">Quality Guarantee</h3>
            <p class="info-card-text">100% authentic products certified</p>
          </div>

          <div class="info-card card">
            <div class="info-card-icon">
              <i class="fas fa-undo"></i>
            </div>
            <h3 class="info-card-title">Easy Returns</h3>
            <p class="info-card-text">30-day hassle-free return policy</p>
          </div>

          <div class="info-card card">
            <div class="info-card-icon">
              <i class="fas fa-headset"></i>
            </div>
            <h3 class="info-card-title">24/7 Support</h3>
            <p class="info-card-text">Expert assistance whenever you need</p>
          </div>
        </div>
      </div>
    </section>

    <!-- Testimonials Section -->
    <section class="testimonials">
      <div class="container">
        <h2 class="section-title">Customer <span class="gradient-text">Reviews</span></h2>
        <div class="testimonial-grid">
          <div class="testimonial-card card">
            <p class="testimonial-quote">"The Nike shoes I bought here helped me crush my personal record at the marathon! The GPS tracking on my Garmin watch was incredibly accurate throughout the race."</p>
            <div class="testimonial-author">
              <div class="testimonial-avatar">EJ</div>
              <div>
                <div class="testimonial-name">Elena Johnson</div>
                <div class="testimonial-role">Marathon Runner</div>
              </div>
            </div>
          </div>

          <div class="testimonial-card card">
            <p class="testimonial-quote">"As a tennis instructor, I'm very particular about equipment quality. The Babolat racket I purchased here has exceptional balance and power. My students notice the difference!"</p>
            <div class="testimonial-author">
              <div class="testimonial-avatar">MR</div>
              <div>
                <div class="testimonial-name">Marcus Rodriguez</div>
                <div class="testimonial-role">Tennis Instructor</div>
              </div>
            </div>
          </div>

          <div class="testimonial-card card">
            <p class="testimonial-quote">"My TRX suspension trainer has completely transformed my home workouts. The build quality is professional-grade and it's perfect for small spaces. Best investment I've made!"</p>
            <div class="testimonial-author">
              <div class="testimonial-avatar">ZC</div>
              <div>
                <div class="testimonial-name">Zoe Chen</div>
                <div class="testimonial-role">Personal Trainer</div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Newsletter Section -->
    <section class="newsletter-section">
      <div class="container">
        <div class="newsletter-content">
          <h2 class="newsletter-title">Join Our <span class="gradient-text">Newsletter</span></h2>
          <p class="newsletter-text">Get exclusive deals, training tips, and early access to new products</p>
          <form action="newsletter_subscribe.php" method="POST" class="newsletter-form-main">
            <input type="email" name="email" class="form-input newsletter-input-main" placeholder="Enter your email" required aria-label="Email address">
            <button type="submit" class="btn btn-accent btn-lg">Subscribe</button>
          </form>
          <?php if (isset($_SESSION['newsletter_success'])): ?>
            <p class="text-success mt-4"><?php echo $_SESSION['newsletter_success']; unset($_SESSION['newsletter_success']); ?></p>
          <?php endif; ?>
          <?php if (isset($_SESSION['newsletter_error'])): ?>
            <p class="text-error mt-4"><?php echo $_SESSION['newsletter_error']; unset($_SESSION['newsletter_error']); ?></p>
          <?php endif; ?>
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
