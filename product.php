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

// Get product ID from URL
$product_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$product = get_product($product_id);

// Redirect if product not found
if (!$product) {
    header('Location: shop.php');
    exit();
}

// Get additional product data
$product_images = get_product_images($product_id);
$product_variants_size = get_product_variants($product_id, 'size');
$product_variants_color = get_product_variants($product_id, 'color');
$product_specs = get_product_specs($product_id);
$product_reviews = get_product_reviews($product_id, 2);
$related_products = get_related_products($product_id, $product['category_id'], 3);
$cart_count = get_cart_count();
$stock_status = get_stock_status($product['stock_quantity']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="<?php echo htmlspecialchars($product['description']); ?>">
  <title><?php echo htmlspecialchars($product['product_name']); ?> - Elite Sports</title>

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
              <span class="header-link cursor-default">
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

  <main id="main-content">

    <!-- Product Detail Section -->
    <section class="product-detail-section">
      <div class="container">
        <div class="product-detail-layout">
          <!-- Image Gallery -->
          <div class="product-gallery">
            <div class="gallery-main">
              <img id="img1" src="<?php echo htmlspecialchars(get_image_url($product['main_image'])); ?>" alt="<?php echo htmlspecialchars($product['product_name']); ?> - Main View">
              <?php if (!empty($product_images)): ?>
                <?php foreach (array_slice($product_images, 0, 3) as $index => $image): ?>
                  <img id="img<?php echo $index + 2; ?>" src="<?php echo htmlspecialchars(get_image_url($image['image_url'])); ?>" alt="<?php echo htmlspecialchars($product['product_name']); ?> - View <?php echo $index + 2; ?>">
                <?php endforeach; ?>
              <?php endif; ?>
            </div>
            <div class="gallery-thumbnails">
              <a href="#img1" class="gallery-thumb">
                <img src="<?php echo htmlspecialchars(get_image_url($product['main_image'])); ?>" alt="Thumbnail 1">
              </a>
              <?php if (!empty($product_images)): ?>
                <?php foreach (array_slice($product_images, 0, 3) as $index => $image): ?>
                  <a href="#img<?php echo $index + 2; ?>" class="gallery-thumb">
                    <img src="<?php echo htmlspecialchars(get_image_url($image['image_url'])); ?>" alt="Thumbnail <?php echo $index + 2; ?>">
                  </a>
                <?php endforeach; ?>
              <?php endif; ?>
            </div>
          </div>

          <!-- Product Info -->
          <div class="product-info">
            <h1 class="product-detail-title"><?php echo htmlspecialchars($product['product_name']); ?></h1>

            <!-- Rating -->
            <div class="product-rating">
              <div class="rating-stars">
                <?php
                $rating = $product['rating'];
                $full_stars = floor($rating);
                $half_star = ($rating - $full_stars) >= 0.5 ? 1 : 0;
                $empty_stars = 5 - $full_stars - $half_star;

                for ($i = 0; $i < $full_stars; $i++) echo '<i class="fas fa-star"></i>';
                if ($half_star) echo '<i class="fas fa-star-half-alt"></i>';
                for ($i = 0; $i < $empty_stars; $i++) echo '<i class="far fa-star"></i>';
                ?>
              </div>
              <span class="rating-count">(<?php echo $product['review_count']; ?> reviews)</span>
            </div>

            <!-- Price -->
            <div class="product-price-section">
              <p class="product-detail-price">
                <?php echo format_price($product['price']); ?>
                <?php if ($product['compare_price']): ?>
                  <span class="price-old price-old-styled"><?php echo format_price($product['compare_price']); ?></span>
                <?php endif; ?>
              </p>
              <div class="product-meta">
                <span class="stock-dot stock-dot-<?php echo $stock_status['status'] == 'in-stock' ? 'success' : ($stock_status['status'] == 'low-stock' ? 'warning' : 'danger'); ?>"></span>
                <span class="badge <?php echo $stock_status['class']; ?>"><?php echo $stock_status['label']; ?></span>
              </div>
            </div>

            <!-- Description -->
            <p class="product-description">
              <?php echo nl2br(htmlspecialchars($product['description'])); ?>
            </p>

            <!-- Add to Cart Form -->
            <form action="cart_functions.php?action=add" method="POST">
              <input type="hidden" name="product_id" value="<?php echo $product['product_id']; ?>">

              <!-- Size Variant -->
              <?php if (!empty($product_variants_size)): ?>
              <div class="variant-group">
                <label class="variant-label">Size</label>
                <div class="variant-options">
                  <?php foreach ($product_variants_size as $index => $variant): ?>
                  <div class="variant-option">
                    <input type="radio" name="size" id="size-<?php echo $index; ?>" value="<?php echo htmlspecialchars($variant['variant_value']); ?>" <?php echo $index == 0 ? 'checked' : ''; ?>>
                    <label for="size-<?php echo $index; ?>"><?php echo htmlspecialchars($variant['variant_name']); ?></label>
                  </div>
                  <?php endforeach; ?>
                </div>
              </div>
              <?php endif; ?>

              <!-- Color Variant -->
              <?php if (!empty($product_variants_color)): ?>
              <div class="variant-group">
                <label class="variant-label">Color</label>
                <div class="variant-options">
                  <?php foreach ($product_variants_color as $index => $variant): 
                    $swatch_id = 'swatch-' . $index;
                  ?>
                  <!-- Internal Style Block for Swatch -->
                  <style>
                    .<?php echo $swatch_id; ?> { background-color: <?php echo htmlspecialchars($variant['variant_value']); ?> !important; }
                  </style>

                  <div class="variant-option">
                    <input type="radio" name="color" id="color-<?php echo $index; ?>" value="<?php echo htmlspecialchars($variant['variant_value']); ?>" <?php echo $index == 0 ? 'checked' : ''; ?>>
                    <span class="color-swatch <?php echo $swatch_id; ?>"></span>
                  </div>
                  <?php endforeach; ?>
                </div>
              </div>
              <?php endif; ?>

              <!-- Quantity -->
              <div class="quantity-group">
                <label class="variant-label">Quantity</label>
              <div class="quantity-selector">
                <button type="button" class="quantity-btn" aria-label="Decrease quantity">-</button>
                <input type="number" name="quantity" class="quantity-input" value="1" min="1" max="<?php echo $product['stock_quantity']; ?>" aria-label="Quantity">
                <button type="button" class="quantity-btn" aria-label="Increase quantity">+</button>
              </div>
            </div>

            <!-- Actions -->
            <div class="product-actions">
              <?php if ($product['stock_quantity'] > 0): ?>
                <button type="submit" class="btn btn-primary btn-lg">Add to Cart</button>
              <?php else: ?>
                <button type="button" class="btn btn-secondary btn-lg" disabled>Out of Stock</button>
              <?php endif; ?>
            </div>
            </form>

            <!-- Additional Info -->
            <div class="product-features product-features-box">
              <ul class="product-features-list">
                <li class="product-feature-item">
                  <i class="fas fa-truck product-feature-icon"></i>
                  <span>Free shipping on orders over £50</span>
                </li>
                <li class="product-feature-item">
                  <i class="fas fa-undo product-feature-icon"></i>
                  <span>30-day return policy</span>
                </li>
                <li class="product-feature-item">
                  <i class="fas fa-shield-alt product-feature-icon"></i>
                  <span>1-year warranty included</span>
                </li>
              </ul>
            </div>
          </div>
        </div>

        <!-- Product Tabs -->
        <div class="product-tabs">
          <nav class="tab-nav">
            <a href="#tab-description" class="tab-link active">Description</a>
            <a href="#tab-specifications" class="tab-link">Specifications</a>
            <a href="#tab-reviews" class="tab-link">Reviews (127)</a>
            <a href="#tab-shipping" class="tab-link">Shipping & Returns</a>
          </nav>

          <!-- Tab Content -->
          <div id="tab-description" class="tab-content active">
            <h3>Product Description</h3>
            <?php if ($product['full_description']): ?>
              <?php echo nl2br(htmlspecialchars($product['full_description'])); ?>
            <?php else: ?>
              <?php echo nl2br(htmlspecialchars($product['description'])); ?>
            <?php endif; ?>
          </div>

          <div id="tab-specifications" class="tab-content">
            <h3>Technical Specifications</h3>
            <?php if (!empty($product_specs)): ?>
              <table class="spec-table">
                <?php foreach ($product_specs as $spec): ?>
                  <tr>
                    <td><?php echo htmlspecialchars($spec['spec_name']); ?></td>
                    <td><?php echo htmlspecialchars($spec['spec_value']); ?></td>
                  </tr>
                <?php endforeach; ?>
              </table>
            <?php else: ?>
              <p>No specifications available for this product.</p>
            <?php endif; ?>
          </div>

          <div id="tab-reviews" class="tab-content">
            <h3>Customer Reviews</h3>
            <?php if (!empty($product_reviews)): ?>
              <div class="testimonial-grid margin-top-xl">
                <?php foreach ($product_reviews as $review): ?>
                  <div class="testimonial-card card">
                    <div class="rating-stars list-margin-bottom-sm">
                      <?php
                      $review_rating = $review['rating'];
                      $full_stars = floor($review_rating);
                      $half_star = ($review_rating - $full_stars) >= 0.5 ? 1 : 0;
                      $empty_stars = 5 - $full_stars - $half_star;

                      for ($i = 0; $i < $full_stars; $i++) echo '<i class="fas fa-star"></i>';
                      if ($half_star) echo '<i class="fas fa-star-half-alt"></i>';
                      for ($i = 0; $i < $empty_stars; $i++) echo '<i class="far fa-star"></i>';
                      ?>
                    </div>
                    <p class="testimonial-quote">"<?php echo htmlspecialchars($review['review_text']); ?>"</p>
                    <div class="testimonial-author">
                      <div class="testimonial-avatar">
                        <?php
                        $name_parts = explode(' ', $review['customer_name']);
                        echo strtoupper(substr($name_parts[0], 0, 1));
                        if (isset($name_parts[1])) echo strtoupper(substr($name_parts[1], 0, 1));
                        ?>
                      </div>
                      <div>
                        <div class="testimonial-name"><?php echo htmlspecialchars($review['customer_name']); ?></div>
                        <div class="testimonial-role">Verified Purchase • <?php echo date('M j, Y', strtotime($review['review_date'])); ?></div>
                      </div>
                    </div>
                  </div>
                <?php endforeach; ?>
              </div>
            <?php else: ?>
              <p>No reviews yet. Be the first to review this product!</p>
            <?php endif; ?>
          </div>

          <div id="tab-shipping" class="tab-content">
            <h3>Shipping & Returns</h3>
            <h4>Shipping Information</h4>
            <p>We offer free standard shipping on all orders over £50. Orders are typically processed within 1-2 business
            days and delivered within 3-7 business days depending on your location.</p>

            <h4 class="margin-top-lg">Return Policy</h4>
            <p>We want you to be completely satisfied with your purchase. If you're not happy with your product, you can
            return it within 30 days of delivery for a full refund or exchange. Items must be unused and in original
            packaging.</p>

            <h4 class="margin-top-lg">Warranty</h4>
            <p>All our products come with a 1-year manufacturer warranty covering defects in materials and workmanship.</p>
          </div>
        </div>
      </div>
    </section>

    <!-- Related Products -->
    <?php if (!empty($related_products)): ?>
    <section class="related-products">
      <div class="container">
        <h2 class="section-title">You Might Also <span class="gradient-text">Need</span></h2>
        <div class="product-grid">
          <?php foreach ($related_products as $related): ?>
            <?php $related_stock_status = get_stock_status($related['stock_quantity']); ?>
            <article class="product-card card">
              <div class="product-card-image">
                <img src="<?php echo htmlspecialchars(get_image_url($related['main_image'])); ?>" alt="<?php echo htmlspecialchars($related['product_name']); ?>" loading="lazy">
                <div class="product-card-overlay">
                  <a href="product.php?id=<?php echo $related['product_id']; ?>" class="btn btn-primary btn-icon" aria-label="Quick view">
                    <i class="fas fa-eye"></i>
                  </a>
                </div>
                <?php if ($related['is_on_sale']): ?>
                  <?php
                  $discount = round((($related['compare_price'] - $related['price']) / $related['compare_price']) * 100);
                  ?>
                  <span class="badge badge-sale">-<?php echo $discount; ?>%</span>
                <?php elseif ($related['is_new']): ?>
                  <span class="badge badge-new">New</span>
                <?php elseif ($related['is_featured']): ?>
                  <span class="badge badge-featured">Featured</span>
                <?php endif; ?>
              </div>
              <div class="product-card-content">
                <h3 class="product-card-title"><?php echo htmlspecialchars($related['product_name']); ?></h3>
                <div class="product-meta">
                  <span class="stock-dot stock-dot-<?php echo $related_stock_status['status'] == 'in-stock' ? 'success' : ($related_stock_status['status'] == 'low-stock' ? 'warning' : 'danger'); ?>"></span>
                  <span class="badge <?php echo $related_stock_status['class']; ?>"><?php echo $related_stock_status['label']; ?></span>
                </div>
                <p class="product-card-price">
                  <?php echo format_price($related['price']); ?>
                  <?php if ($related['compare_price']): ?>
                    <span class="price-old"><?php echo format_price($related['compare_price']); ?></span>
                  <?php endif; ?>
                </p>
                <div class="product-card-footer">
                  <a href="product.php?id=<?php echo $related['product_id']; ?>" class="btn btn-primary">View Details</a>
                </div>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      </div>
    </section>
    <?php endif; ?>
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

  <script>
    // Quantity selector functionality
    document.addEventListener('DOMContentLoaded', function() {
      const quantityBtns = document.querySelectorAll('.quantity-btn');
      const quantityInput = document.querySelector('.quantity-input');

      if (quantityBtns.length === 2 && quantityInput) {
        const decreaseBtn = quantityBtns[0];
        const increaseBtn = quantityBtns[1];
        const maxQty = parseInt(quantityInput.getAttribute('max'));
        const minQty = parseInt(quantityInput.getAttribute('min'));

        // Decrease quantity
        decreaseBtn.addEventListener('click', function() {
          let currentValue = parseInt(quantityInput.value);
          if (currentValue > minQty) {
            quantityInput.value = currentValue - 1;
          }
        });

        // Increase quantity
        increaseBtn.addEventListener('click', function() {
          let currentValue = parseInt(quantityInput.value);
          if (currentValue < maxQty) {
            quantityInput.value = currentValue + 1;
          }
        });

        // Validate input on change
        quantityInput.addEventListener('change', function() {
          let value = parseInt(this.value);
          if (isNaN(value) || value < minQty) {
            this.value = minQty;
          } else if (value > maxQty) {
            this.value = maxQty;
          }
        });
      }
    });

    // Tab functionality
    document.addEventListener('DOMContentLoaded', function() {
      const tabButtons = document.querySelectorAll('.tab-button');
      const tabContents = document.querySelectorAll('.tab-content');

      tabButtons.forEach(button => {
        button.addEventListener('click', function() {
          const targetTab = this.getAttribute('data-tab');

          // Remove active class from all buttons and contents
          tabButtons.forEach(btn => btn.classList.remove('active'));
          tabContents.forEach(content => content.classList.remove('active'));

          // Add active class to clicked button and corresponding content
          this.classList.add('active');
          document.getElementById(targetTab).classList.add('active');
        });
      });
    });
  </script>
</body>
</html>

