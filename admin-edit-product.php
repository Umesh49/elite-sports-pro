<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

// Check admin authentication
if (!is_admin()) {
    header('Location: login.php');
    exit();
}

// Get product ID from URL
$product_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Redirect if no product ID
if ($product_id === 0) {
    header('Location: admin.php');
    exit();
}

// Fetch product data
$product_query = "SELECT p.*, c.category_name, b.brand_name
                  FROM products p
                  LEFT JOIN categories c ON p.category_id = c.category_id
                  LEFT JOIN brands b ON p.brand_id = b.brand_id
                  WHERE p.product_id = $product_id";
$product_result = mysqli_query($conn, $product_query);

// Check if product exists
if (mysqli_num_rows($product_result) === 0) {
    header('Location: admin.php');
    exit();
}

$product = mysqli_fetch_assoc($product_result);

// Get categories from database
$categories_query = "SELECT * FROM categories ORDER BY category_name ASC";
$categories_result = mysqli_query($conn, $categories_query);
$categories = [];
while ($row = mysqli_fetch_assoc($categories_result)) {
    $categories[] = $row;
}

// Get brands from database
$brands_query = "SELECT * FROM brands ORDER BY brand_name ASC";
$brands_result = mysqli_query($conn, $brands_query);
$brands = [];
while ($row = mysqli_fetch_assoc($brands_result)) {
    $brands[] = $row;
}

// Get existing additional images
$images_query = "SELECT * FROM product_images WHERE product_id = $product_id ORDER BY image_order ASC";
$images_result = mysqli_query($conn, $images_query);
$additional_images = [];
while ($row = mysqli_fetch_assoc($images_result)) {
    $additional_images[$row['image_order']] = $row['image_url'];
}

// Get existing variants
$variants_query = "SELECT * FROM product_variants WHERE product_id = $product_id";
$variants_result = mysqli_query($conn, $variants_query);
$sizes = [];
$colors = [];
while ($row = mysqli_fetch_assoc($variants_result)) {
    if ($row['variant_type'] === 'size') {
        $sizes[] = $row['variant_value'];
    } elseif ($row['variant_type'] === 'color') {
        $colors[] = $row['variant_value'];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Edit Product - Admin Dashboard">
  <title>Edit Product - Elite Sports Admin</title>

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
            <div class="search-bar">
              <svg class="search-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M21 21L16.514 16.506L21 21ZM19 10.5C19 15.194 15.194 19 10.5 19C5.806 19 2 15.194 2 10.5C2 5.806 5.806 2 10.5 2C15.194 2 19 5.806 19 10.5Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
              </svg>
              <input type="search" class="search-input" placeholder="Search products..." aria-label="Search products">
            </div>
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
            <a href="#orders" class="nav-link">Orders</a>
          </li>
          <li class="nav-item">
            <a href="#customers" class="nav-link">Customers</a>
          </li>
          <li class="nav-item">
            <a href="#analytics" class="nav-link">Analytics</a>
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
        <li class="mobile-nav-item"><a href="#orders" class="mobile-nav-link">Orders</a></li>
        <li class="mobile-nav-item"><a href="#customers" class="mobile-nav-link">Customers</a></li>
        <li class="mobile-nav-item"><a href="#analytics" class="mobile-nav-link">Analytics</a></li>
        <li class="mobile-nav-item"><a href="index.php" class="mobile-nav-link">View Site</a></li>
        <li class="mobile-nav-item"><a href="logout.php" class="mobile-nav-link">Logout</a></li>
      </ul>
    </div>
  </header>

  <main id="main-content">
    <!-- Page Header -->
    <section class="admin-header-section">
      <div class="container">
        <div class="admin-header-flex">
          <div class="admin-header-left">
            <a href="admin.php" class="btn btn-secondary btn-icon">
              <i class="fas fa-arrow-left"></i>
            </a>
            <div>
              <h1 class="admin-page-title">Edit Product</h1>
              <p class="admin-header-meta">Product ID: #<?php echo str_pad($product['product_id'], 3, '0', STR_PAD_LEFT); ?> | Last updated: <?php echo date('M d, Y', strtotime($product['updated_at'] ?? $product['created_at'])); ?></p>
            </div>
          </div>
          <div class="admin-header-actions">
            <a href="product.php?id=<?php echo $product['product_id']; ?>" class="btn btn-secondary" target="_blank">
              <i class="fas fa-external-link-alt"></i> View on Store
            </a>
            <a href="admin/delete_product.php?id=<?php echo $product['product_id']; ?>"
               class="btn btn-accent delete-product-btn"
               data-product-name="<?php echo htmlspecialchars($product['product_name']); ?>">
              <i class="fas fa-trash"></i> Delete Product
            </a>
          </div>
        </div>
      </div>
    </section>

    <!-- Edit Product Form -->
    <section class="admin-edit-section">
      <div class="container">
        <div class="admin-container-max">
          <form action="admin/edit_product_process.php" method="POST">
            <input type="hidden" name="product_id" value="<?php echo $product['product_id']; ?>">
            <div class="admin-layout-grid">
              <!-- Main Form Fields -->
              <div>
                <!-- Basic Information -->
                <div class="admin-form">
                  <h2 class="admin-section-title">
                    <i class="fas fa-info-circle"></i> Basic Information
                  </h2>

                  <div class="form-group">
                    <label class="form-label form-label-required">Product Name</label>
                    <input type="text" name="name" class="form-input" value="<?php echo htmlspecialchars($product['product_name']); ?>" required>
                  </div>

                  <div class="form-group">
                    <label class="form-label">Product Description</label>
                    <textarea name="description" class="form-textarea" rows="6"><?php echo htmlspecialchars($product['description']); ?></textarea>
                  </div>

                  <div class="form-row">
                    <div class="form-group">
                      <label class="form-label form-label-required">Category</label>
                      <select name="category_id" class="form-select" required>
                        <option value="">Select Category</option>
                        <?php foreach ($categories as $category): ?>
                          <option value="<?php echo $category['category_id']; ?>" <?php echo ($product['category_id'] == $category['category_id']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($category['category_name']); ?>
                          </option>
                        <?php endforeach; ?>
                      </select>
                    </div>

                    <div class="form-group">
                      <label class="form-label">Brand</label>
                      <select name="brand_id" class="form-select">
                        <option value="">Select Brand</option>
                        <?php foreach ($brands as $brand): ?>
                          <option value="<?php echo $brand['brand_id']; ?>" <?php echo ($product['brand_id'] == $brand['brand_id']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($brand['brand_name']); ?>
                          </option>
                        <?php endforeach; ?>
                      </select>
                    </div>
                  </div>
                </div>

                <!-- Pricing & Inventory -->
                <div class="admin-form admin-form-section">
                  <h2 class="admin-section-title">
                    <i class="fas fa-dollar-sign"></i> Pricing & Inventory
                  </h2>

                  <div class="form-row">
                    <div class="form-group">
                      <label class="form-label form-label-required">Price (£)</label>
                      <input type="number" name="price" class="form-input" value="<?php echo $product['price']; ?>" step="0.01" min="0" required>
                    </div>

                    <div class="form-group">
                      <label class="form-label">Compare at Price (£)</label>
                      <input type="number" name="original_price" class="form-input" value="<?php echo $product['compare_price'] ?? ''; ?>" placeholder="0.00" step="0.01" min="0">
                      <small class="admin-helper-text">
                        Original price for sale items
                      </small>
                    </div>
                  </div>

                  <div class="form-row">
                    <div class="form-group">
                      <label class="form-label form-label-required">Stock Quantity</label>
                      <input type="number" name="stock_quantity" class="form-input" value="<?php echo $product['stock_quantity']; ?>" min="0" required>
                      <?php
                      $stock_status = '';
                      $stock_class = '';
                      if ($product['stock_quantity'] > 50) {
                          $stock_status = 'Stock level is healthy';
                          $stock_class = 'stock-healthy';
                      } elseif ($product['stock_quantity'] > 10) {
                          $stock_status = 'Stock level is moderate';
                          $stock_class = 'stock-moderate';
                      } else {
                          $stock_status = 'Stock level is low';
                          $stock_class = 'stock-low';
                      }
                      ?>
                      <div class="stock-status-container <?php echo $stock_class; ?>">
                        <i class="fas fa-info-circle"></i> <?php echo $stock_status; ?>
                      </div>
                    </div>

                    <div class="form-group">
                      <label class="form-label">SKU (Stock Keeping Unit)</label>
                      <input type="text" name="sku" class="form-input" value="<?php echo htmlspecialchars($product['sku'] ?? ''); ?>">
                    </div>
                  </div>

                  <div class="form-group">
                    <label class="form-label">Low Stock Alert (units)</label>
                    <input type="number" name="low_stock_alert" class="form-input" value="<?php echo $product['low_stock_alert'] ?? 10; ?>" min="0">
                    <small class="admin-helper-text">
                      Get notified when stock falls below this number
                    </small>
                  </div>
                </div>

                <!-- Product Images -->
                <div class="admin-form admin-form-section">
                  <h2 class="admin-section-title">
                    <i class="fas fa-images"></i> Product Images
                  </h2>

                  <div class="form-group">
                    <label class="form-label form-label-required">Main Product Image</label>

                    <div class="image-upload-buttons">
                      <button type="button" id="main-upload-btn" onclick="switchMainImageMode('upload')" class="btn btn-ghost flex-1">
                        <i class="fas fa-upload"></i> Upload Image
                      </button>
                      <button type="button" id="main-url-btn" onclick="switchMainImageMode('url')" class="btn btn-accent flex-1">
                        <i class="fas fa-link"></i> Use URL
                      </button>
                    </div>

                    <!-- Upload Mode -->
                    <div id="main-upload-mode" class="hidden">
                      <div class="image-drop-zone" id="main-drop-zone">
                        <i class="fas fa-cloud-upload-alt image-icon-large"></i>
                        <p class="image-upload-title">Drag & drop image here or click to browse</p>
                        <p class="image-upload-subtitle">Supports: JPG, PNG, GIF, WEBP (Max 5MB)</p>
                        <input type="file" id="main-image-file" accept="image/*" class="hidden">
                      </div>
                      <div id="main-upload-status" class="image-upload-wrapper hidden">
                        <div class="image-spinner">
                          <i class="fas fa-spinner fa-spin"></i>
                          <span>Uploading image...</span>
                        </div>
                      </div>
                      <div id="main-upload-success" class="image-upload-success-wrapper hidden">
                        <div class="image-upload-success">
                          <i class="fas fa-check-circle"></i>
                          <span>Image uploaded successfully!</span>
                        </div>
                      </div>
                    </div>

                    <!-- URL Mode -->
                    <div id="main-url-mode">
                      <input type="text" name="image_url" id="main-image-url" class="form-input" value="<?php echo htmlspecialchars($product['main_image']); ?>" placeholder="Enter image URL or path (e.g., images/product.jpg)" required>
                      <p class="admin-helper-text">
                        Use local images from the images folder (e.g., images/product-name.jpg) or external URLs
                      </p>
                    </div>
                  </div>

                  <div class="form-group">
                    <label class="form-label">Additional Images (Optional)</label>
                    <p class="additional-images-text">
                      Click to upload or enter image URLs
                    </p>

                    <div class="additional-images-grid">
                      <!-- Additional Image 2 -->
                      <div>
                        <div class="image-upload-small" data-image-slot="2">
                          <?php if (isset($additional_images[2])): ?>
                            <img src="<?php echo htmlspecialchars(get_image_url($additional_images[2])); ?>" class="image-preview-full">
                          <?php else: ?>
                            <i class="fas fa-plus image-icon-small"></i>
                            <p class="image-input-overlay image-input-overlay-text">Image 2</p>
                          <?php endif; ?>
                          <input type="file" class="additional-image-file hidden" data-slot="2" accept="image/*">
                        </div>
                        <input type="text" name="image_url_2" class="additional-image-url form-input mt-xs font-sm" data-slot="2" value="<?php echo isset($additional_images[2]) ? htmlspecialchars($additional_images[2]) : ''; ?>" placeholder="Or enter URL">
                      </div>

                      <!-- Additional Image 3 -->
                      <div>
                        <div class="image-upload-small" data-image-slot="3">
                          <?php if (isset($additional_images[3])): ?>
                            <img src="<?php echo htmlspecialchars(get_image_url($additional_images[3])); ?>" class="image-preview-full">
                          <?php else: ?>
                            <i class="fas fa-plus image-icon-small"></i>
                            <p class="image-input-overlay image-input-overlay-text">Image 3</p>
                          <?php endif; ?>
                          <input type="file" class="additional-image-file hidden" data-slot="3" accept="image/*">
                        </div>
                        <input type="text" name="image_url_3" class="additional-image-url form-input mt-xs font-sm" data-slot="3" value="<?php echo isset($additional_images[3]) ? htmlspecialchars($additional_images[3]) : ''; ?>" placeholder="Or enter URL">
                      </div>

                      <!-- Additional Image 4 -->
                      <div>
                        <div class="image-upload-small" data-image-slot="4">
                          <?php if (isset($additional_images[4])): ?>
                            <img src="<?php echo htmlspecialchars(get_image_url($additional_images[4])); ?>" class="image-preview-full">
                          <?php else: ?>
                            <i class="fas fa-plus image-icon-small"></i>
                            <p class="image-input-overlay image-input-overlay-text">Image 4</p>
                          <?php endif; ?>
                          <input type="file" class="additional-image-file hidden" data-slot="4" accept="image/*">
                        </div>
                        <input type="text" name="image_url_4" class="additional-image-url form-input mt-xs font-sm" data-slot="4" value="<?php echo isset($additional_images[4]) ? htmlspecialchars($additional_images[4]) : ''; ?>" placeholder="Or enter URL">
                      </div>
                    </div>
                  </div>
                </div>

                <!-- Product Variants -->
                <div class="admin-form admin-form-section">
                  <h2 class="admin-section-title">
                    <i class="fas fa-th"></i> Product Variants
                  </h2>

                  <div class="form-group">
                    <label class="form-label">Available Sizes</label>
                    <div class="admin-grid-3">
                      <input type="text" name="sizes[]" class="form-input" value="<?php echo isset($sizes[0]) ? htmlspecialchars($sizes[0]) : ''; ?>" placeholder="Size 1 (e.g., Small, 27.5&quot;)">
                      <input type="text" name="sizes[]" class="form-input" value="<?php echo isset($sizes[1]) ? htmlspecialchars($sizes[1]) : ''; ?>" placeholder="Size 2">
                      <input type="text" name="sizes[]" class="form-input" value="<?php echo isset($sizes[2]) ? htmlspecialchars($sizes[2]) : ''; ?>" placeholder="Size 3">
                    </div>
                    <small class="admin-helper-text">
                      Enter size options for this product (leave blank if not applicable)
                    </small>
                  </div>

                  <div class="form-group">
                    <label class="form-label">Available Colors</label>
                    <div class="admin-grid-3">
                      <input type="text" name="colors[]" class="form-input font-mono" value="<?php echo isset($colors[0]) ? htmlspecialchars($colors[0]) : ''; ?>" placeholder="Color 1 (e.g., #E87722)">
                      <input type="text" name="colors[]" class="form-input font-mono" value="<?php echo isset($colors[1]) ? htmlspecialchars($colors[1]) : ''; ?>" placeholder="Color 2">
                      <input type="text" name="colors[]" class="form-input font-mono" value="<?php echo isset($colors[2]) ? htmlspecialchars($colors[2]) : ''; ?>" placeholder="Color 3">
                    </div>
                  </div>
                </div>

                <!-- Sales Data (Read-only) -->
                <div class="admin-form admin-form-section">
                  <h2 class="admin-section-title">
                    <i class="fas fa-chart-line"></i> Sales Performance
                  </h2>

                  <div class="insights-grid admin-stats-grid">
                    <div class="info-card card admin-stat-card">
                      <div class="admin-stat-number">127</div>
                      <p class="admin-stat-label">Total Sales</p>
                    </div>
                    <div class="info-card card admin-stat-card">
                      <div class="admin-stat-number">£6,349</div>
                      <p class="admin-stat-label">Revenue</p>
                    </div>
                    <div class="info-card card admin-stat-card">
                      <div class="admin-stat-number">4.5 ⭐</div>
                      <p class="admin-stat-label">Rating</p>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Sidebar - Preview & Actions -->
              <div class="admin-sidebar-wrapper">
                <!-- Product Preview -->
                <div class="admin-form">
                  <h3 class="preview-title">
                    <i class="fas fa-eye"></i> Live Preview
                  </h3>

                  <div class="product-card card">
                    <div class="product-card-image">
                      <img src="<?php echo htmlspecialchars(get_image_url($product['main_image'])); ?>" alt="<?php echo htmlspecialchars($product['product_name']); ?>">
                      <?php if ($product['is_new']): ?>
                        <span class="badge badge-new">New</span>
                      <?php endif; ?>
                      <?php if ($product['is_on_sale']): ?>
                        <span class="badge badge-sale">Sale</span>
                      <?php endif; ?>
                    </div>
                    <div class="product-card-content">
                      <h3 class="product-card-title"><?php echo htmlspecialchars($product['product_name']); ?></h3>
                      <h3 class="product-card-title"><?php echo htmlspecialchars($product['product_name']); ?></h3>
                      <div class="flex-between-center my-sm">
                        <span class="admin-text-secondary font-sm"><?php echo htmlspecialchars($product['category_name']); ?></span>
                        <?php if ($product['stock_quantity'] > 0): ?>
                          <span class="badge badge-in-stock">In Stock</span>
                        <?php else: ?>
                          <span class="badge badge-out-of-stock">Out of Stock</span>
                        <?php endif; ?>
                      </div>
                      <p class="product-card-price">£<?php echo number_format($product['price'], 2); ?></p>
                    </div>
                  </div>

                  <p class="preview-note">
                    This is how the product appears to customers
                  </p>
                </div>

                <!-- Product Status -->
                <div class="admin-form admin-form-section">
                  <h3 class="preview-title">
                    <i class="fas fa-toggle-on"></i> Product Status
                  </h3>

                  <div class="form-group">
                    <label class="form-label">Visibility</label>
                    <select name="status" class="form-select">
                      <option value="published" <?php echo ($product['status'] == 'published' || $product['status'] == 'active') ? 'selected' : ''; ?>>Published (Visible to customers)</option>
                      <option value="draft" <?php echo ($product['status'] == 'draft') ? 'selected' : ''; ?>>Draft (Hidden)</option>
                    </select>
                  </div>

                  <div class="form-group">
                    <label class="form-checkbox">
                      <input type="checkbox" name="is_featured" value="1" <?php echo ($product['is_featured']) ? 'checked' : ''; ?>>
                      <span class="checkbox-custom"></span>
                      <span>Featured Product</span>
                    </label>
                  </div>

                  <div class="form-group">
                    <label class="form-checkbox">
                      <input type="checkbox" name="is_new" value="1" <?php echo ($product['is_new']) ? 'checked' : ''; ?>>
                      <span class="checkbox-custom"></span>
                      <span>Mark as "New"</span>
                    </label>
                  </div>

                  <div class="form-group">
                    <label class="form-checkbox">
                      <input type="checkbox" name="on_sale" value="1" <?php echo ($product['is_on_sale']) ? 'checked' : ''; ?>>
                      <span class="checkbox-custom"></span>
                      <span>On Sale</span>
                    </label>
                  </div>
                </div>

                <!-- Action Buttons -->
                <div class="admin-form admin-form-section">
                  <button type="submit" class="btn btn-accent admin-full-width admin-mb-md">
                    <i class="fas fa-save"></i> Update Product
                  </button>
                  <a href="admin.php" class="btn btn-ghost admin-full-width">
                    <i class="fas fa-times"></i> Cancel Changes
                  </a>
                </div>

                <!-- Quick Stats -->
                <div class="admin-form admin-form-section">
                  <h3 class="admin-section-title mb-md font-lg border-none">
                    <i class="fas fa-info-circle"></i> Quick Info
                  </h3>
                  <div class="admin-helper-text-block">
                    <div><strong class="admin-text-light">Created:</strong> <?php echo date('M d, Y', strtotime($product['created_at'])); ?></div>
                    <div><strong class="admin-text-light">Last Modified:</strong> <?php echo date('M d, Y', strtotime($product['updated_at'] ?? $product['created_at'])); ?></div>
                    <div><strong class="admin-text-light">Product ID:</strong> #<?php echo $product['product_id']; ?></div>
                    <div><strong class="admin-text-light">SKU:</strong> <?php echo htmlspecialchars($product['sku'] ?? 'N/A'); ?></div>
                  </div>
                </div>
              </div>
            </div>
          </form>
        </div>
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
            <a href="admin.php" class="admin-footer-link admin-mr-md">Back to Products</a>
            <a href="index.php" class="admin-footer-link">View Store</a>
          </div>
        </div>
      </div>
    </div>
  </footer>

  <script>
    // Image Upload Functionality
    const mainDropZone = document.getElementById('main-drop-zone');
    const mainImageFile = document.getElementById('main-image-file');
    const mainImageUrl = document.getElementById('main-image-url');
    const mainUploadStatus = document.getElementById('main-upload-status');
    const mainUploadSuccess = document.getElementById('main-upload-success');
    const mainUploadBtn = document.getElementById('main-upload-btn');
    const mainUrlBtn = document.getElementById('main-url-btn');
    const mainUploadMode = document.getElementById('main-upload-mode');
    const mainUrlMode = document.getElementById('main-url-mode');

    // Switch between upload and URL mode
    function switchMainImageMode(mode) {
      if (mode === 'upload') {
        // Show upload area, hide URL input
        mainUploadMode.classList.remove('hidden');
        mainUrlMode.classList.add('hidden');
        
        // Highlight upload button
        mainUploadBtn.classList.add('btn-accent');
        mainUploadBtn.classList.remove('btn-ghost', 'btn-secondary');
        mainUrlBtn.classList.remove('btn-accent');
        mainUrlBtn.classList.add('btn-ghost');
        
        // Trigger file picker immediately
        if (mainImageFile) {
          mainImageFile.click();
        }
      } else {
        // Show URL input, hide upload area
        mainUploadMode.classList.add('hidden');
        mainUrlMode.classList.remove('hidden');
        
        // Highlight URL button
        mainUrlBtn.classList.add('btn-accent');
        mainUrlBtn.classList.remove('btn-ghost', 'btn-secondary');
        mainUploadBtn.classList.remove('btn-accent');
        mainUploadBtn.classList.add('btn-ghost');
      }
    }

    // Drag and drop events for main image
    mainDropZone.addEventListener('dragover', (e) => {
      e.preventDefault();
      mainDropZone.style.borderColor = '#E87722';
      mainDropZone.style.backgroundColor = 'rgba(232, 119, 34, 0.1)';
    });

    mainDropZone.addEventListener('dragleave', (e) => {
      e.preventDefault();
      mainDropZone.style.borderColor = '#3d3d3d';
      mainDropZone.style.backgroundColor = 'rgba(255, 255, 255, 0.02)';
    });

    mainDropZone.addEventListener('drop', (e) => {
      e.preventDefault();
      mainDropZone.style.borderColor = '#3d3d3d';
      mainDropZone.style.backgroundColor = 'rgba(255, 255, 255, 0.02)';

      const file = e.dataTransfer.files[0];
      if (file && file.type.startsWith('image/')) {
        uploadMainImage(file);
      }
    });

    // Click to browse for main image
    mainDropZone.addEventListener('click', () => {
      mainImageFile.click();
    });

    mainImageFile.addEventListener('change', (e) => {
      const file = e.target.files[0];
      if (file) {
        uploadMainImage(file);
      }
    });

    // Upload main image function
    function uploadMainImage(file) {
      const formData = new FormData();
      formData.append('image', file);

      // Show upload status
      mainUploadStatus.style.display = 'block';
      mainUploadSuccess.style.display = 'none';

      fetch('admin/upload_image.php', {
        method: 'POST',
        body: formData
      })
      .then(response => response.json())
      .then(data => {
        mainUploadStatus.style.display = 'none';

        if (data.success) {
          // Set the image URL in the hidden input
          mainImageUrl.value = data.url;

          // Show success message
          mainUploadSuccess.style.display = 'block';

          // Update preview if it exists
          const previewImg = document.querySelector('.product-card-image img');
          if (previewImg) {
            previewImg.src = data.url;
          }

          // Hide success message after 3 seconds
          setTimeout(() => {
            mainUploadSuccess.style.display = 'none';
          }, 3000);
        } else {
          showError('Upload failed: ' + data.error);
        }
      })
      .catch(error => {
        mainUploadStatus.style.display = 'none';
        showError('Upload error: ' + error);
      });
    }

    // Additional images upload
    document.querySelectorAll('.image-upload-area-small').forEach(area => {
      const slot = area.dataset.imageSlot;
      const fileInput = area.querySelector('.additional-image-file');
      const urlInput = document.querySelector(`.additional-image-url[data-slot="${slot}"]`);

      // Drag and drop for additional images
      area.addEventListener('dragover', (e) => {
        e.preventDefault();
        area.style.borderColor = '#E87722';
        area.style.backgroundColor = 'rgba(232, 119, 34, 0.1)';
      });

      area.addEventListener('dragleave', (e) => {
        e.preventDefault();
        area.style.borderColor = '#3d3d3d';
        area.style.backgroundColor = 'rgba(255, 255, 255, 0.02)';
      });

      area.addEventListener('drop', (e) => {
        e.preventDefault();
        area.style.borderColor = '#3d3d3d';
        area.style.backgroundColor = 'rgba(255, 255, 255, 0.02)';

        const file = e.dataTransfer.files[0];
        if (file && file.type.startsWith('image/')) {
          uploadAdditionalImage(file, slot, area, urlInput);
        }
      });

      // Click to browse
      area.addEventListener('click', () => {
        fileInput.click();
      });

      fileInput.addEventListener('change', (e) => {
        const file = e.target.files[0];
        if (file) {
          uploadAdditionalImage(file, slot, area, urlInput);
        }
      });
    });

    // Upload additional image function
    function uploadAdditionalImage(file, slot, area, urlInput) {
      const formData = new FormData();
      formData.append('image', file);

      // Show loading state
      area.innerHTML = '<i class="fas fa-spinner fa-spin spinner-lg"></i>';

      fetch('admin/upload_image.php', {
        method: 'POST',
        body: formData
      })
      .then(response => response.json())
      .then(data => {
        if (data.success) {
          // Set the URL in the input
          urlInput.value = data.url;

          // Show preview
          area.innerHTML = `
            <img src="${data.url}" class="image-preview-full">
            <div class="preview-overlay-success">
              <i class="fas fa-check"></i>
            </div>
          `;
          area.style.position = 'relative';
        } else {
          showError('Upload failed: ' + data.error);
          // Restore original content
          area.innerHTML = `
            <i class="fas fa-plus image-icon-small"></i>
            <p class="image-input-overlay">Image ${slot}</p>
          `;
        }
      })
      .catch(error => {
        showError('Upload error: ' + error);
        // Restore original content
        area.innerHTML = `
          <i class="fas fa-plus image-icon-small"></i>
          <p class="image-input-overlay">Image ${slot}</p>
        `;
      });
    }

    // Handle delete product button with custom confirm dialog
    const deleteButton = document.querySelector('.delete-product-btn');
    if (deleteButton) {
      deleteButton.addEventListener('click', async function(e) {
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
    }

    // Live preview updates
    const nameInput = document.querySelector('input[name="name"]');
    const priceInput = document.querySelector('input[name="price"]');
    const previewTitle = document.querySelector('.product-card-title');
    const previewPrice = document.querySelector('.product-card-price');

    if (nameInput && previewTitle) {
      nameInput.addEventListener('input', (e) => {
        previewTitle.textContent = e.target.value || 'Product Name';
      });
    }

    if (priceInput && previewPrice) {
      priceInput.addEventListener('input', (e) => {
        const price = parseFloat(e.target.value) || 0;
        previewPrice.textContent = '£' + price.toFixed(2);
      });
    }
  </script>
</body>
</html>
