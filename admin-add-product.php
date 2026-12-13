<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

// Check admin authentication
if (!is_admin()) {
    header('Location: login.php');
    exit();
}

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
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Add New Product - Admin Dashboard">
  <title>Add Product - Elite Sports Admin</title>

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
    <!-- Session Messages -->
    <?php if (isset($_SESSION['admin_error'])): ?>
      <script>
        document.addEventListener('DOMContentLoaded', function() {
          showError('<?php echo addslashes($_SESSION['admin_error']); ?>');
          console.error('Backend Error:', '<?php echo addslashes($_SESSION['admin_error']); ?>');
        });
      </script>
      <?php unset($_SESSION['admin_error']); ?>
    <?php endif; ?>

    <?php if (isset($_SESSION['admin_success'])): ?>
      <script>
        document.addEventListener('DOMContentLoaded', function() {
          showSuccess('<?php echo addslashes($_SESSION['admin_success']); ?>');
          console.log('Backend Success:', '<?php echo addslashes($_SESSION['admin_success']); ?>');
        });
      </script>
      <?php unset($_SESSION['admin_success']); ?>
    <?php endif; ?>

    <!-- Page Header -->
    <section class="admin-header-section">
      <div class="container">
        <div class="admin-header-left admin-mb-md">
          <a href="admin.php" class="btn btn-secondary btn-icon">
            <i class="fas fa-arrow-left"></i>
          </a>
          <div>
            <h1 class="admin-page-title">Add New Product</h1>
            <p class="admin-header-meta">Create a new product for your store</p>
          </div>
        </div>
      </div>
    </section>

    <!-- Add Product Form -->
    <section class="admin-edit-section">
      <div class="container">
        <div class="admin-container-max">
          <form action="admin/add_product_process.php" method="POST">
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
                    <input type="text" name="name" class="form-input" placeholder="e.g., Pro Basketball - Official Size" required>
                  </div>

                  <div class="form-group">
                    <label class="form-label">Product Description</label>
                    <textarea name="description" class="form-textarea" rows="6" placeholder="Describe your product in detail..."></textarea>
                  </div>

                  <div class="form-row">
                    <div class="form-group">
                      <label class="form-label form-label-required">Category</label>
                      <select name="category_id" class="form-select" required>
                        <option value="">Select Category</option>
                        <?php foreach ($categories as $category): ?>
                          <option value="<?php echo $category['category_id']; ?>"><?php echo htmlspecialchars($category['category_name']); ?></option>
                        <?php endforeach; ?>
                      </select>
                    </div>

                    <div class="form-group">
                      <label class="form-label">Brand</label>
                      <select name="brand_id" class="form-select">
                        <option value="">Select Brand</option>
                        <?php foreach ($brands as $brand): ?>
                          <option value="<?php echo $brand['brand_id']; ?>"><?php echo htmlspecialchars($brand['brand_name']); ?></option>
                        <?php endforeach; ?>
                      </select>
                    </div>
                  </div>
                </div>

                <!-- Pricing & Inventory -->
                <div class="admin-form admin-form-section">
                  <h2 class="admin-section-title">
                    <i class="fas fa-dollar-sign"></i>Pricing & Inventory
                  </h2>

                  <div class="form-row">
                    <div class="form-group">
                      <label class="form-label form-label-required">Price (£)</label>
                      <input type="number" name="price" class="form-input" placeholder="0.00" step="0.01" min="0" required>
                    </div>

                    <div class="form-group">
                      <label class="form-label">Compare at Price (£)</label>
                      <input type="number" name="original_price" class="form-input" placeholder="0.00" step="0.01" min="0">
                      <small class="admin-helper-text">
                        Original price for sale items
                      </small>
                    </div>
                  </div>

                  <div class="form-row">
                    <div class="form-group">
                      <label class="form-label form-label-required">Stock Quantity</label>
                      <input type="number" name="stock_quantity" class="form-input" placeholder="0" min="0" required>
                    </div>

                    <div class="form-group">
                      <label class="form-label">SKU (Stock Keeping Unit)</label>
                      <input type="text" name="sku" class="form-input" placeholder="e.g., BB-001-M">
                    </div>
                  </div>

                  <div class="form-group">
                    <label class="form-label">Low Stock Alert (units)</label>
                    <input type="number" name="low_stock_alert" class="form-input" placeholder="10" min="0" value="10">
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

                  <!-- Main Image -->
                  <div class="form-group">
                    <label class="form-label form-label-required">Main Image</label>

                    <!-- Image Upload Mode Toggle -->
                    <div class="image-upload-buttons">
                      <button type="button" class="btn btn-ghost btn-sm flex-1" id="main-upload-btn" onclick="switchMainImageMode('upload')">
                        <i class="fas fa-upload"></i> Upload Image
                      </button>
                      <button type="button" class="btn btn-accent btn-sm flex-1" id="main-url-btn" onclick="switchMainImageMode('url')">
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
                      <div id="main-upload-progress" class="progress-container-hidden">
                        <div class="progress-track">
                          <div id="main-progress-bar" class="progress-bar-fill"></div>
                        </div>
                      </div>
                    </div>

                    <!-- URL Mode -->
                    <div id="main-url-mode">
                      <input type="url" name="image_url" id="main-image-url" class="form-input" placeholder="https://images.unsplash.com/photo-XXXXXX?w=800&q=80">
                      <small class="admin-helper-text">
                        Find images at <a href="https://unsplash.com/s/photos/sports-equipment" target="_blank" class="link-secondary">Unsplash.com</a>
                      </small>
                    </div>
                  </div>

                  <!-- Additional Images -->
                  <div class="form-group">
                    <label class="form-label">Additional Images (Optional)</label>

                    <!-- Additional Image Slots -->
                    <div class="additional-images-grid">
                      <!-- Image 2 -->
                      <div>
                        <div class="image-upload-small" data-image-slot="2">
                          <i class="fas fa-plus image-icon-small"></i>
                          <p class="image-input-overlay image-input-overlay-text">Image 2</p>
                          <input type="file" class="additional-image-file hidden" data-slot="2" accept="image/*">
                          <input type="text" name="image_url_2" class="additional-image-url admin-input-url mt-xs" data-slot="2" placeholder="Or paste URL">
                        </div>
                      </div>

                      <!-- Image 3 -->
                      <div>
                        <div class="image-upload-small" data-image-slot="3">
                          <i class="fas fa-plus image-icon-small"></i>
                          <p class="image-input-overlay image-input-overlay-text">Image 3</p>
                          <input type="file" class="additional-image-file hidden" data-slot="3" accept="image/*">
                          <input type="text" name="image_url_3" class="additional-image-url admin-input-url mt-xs" data-slot="3" placeholder="Or paste URL">
                        </div>
                      </div>

                      <!-- Image 4 -->
                      <div>
                        <div class="image-upload-small" data-image-slot="4">
                          <i class="fas fa-plus image-icon-small"></i>
                          <p class="image-input-overlay image-input-overlay-text">Image 4</p>
                          <input type="file" class="additional-image-file hidden" data-slot="4" accept="image/*">
                          <input type="text" name="image_url_4" class="additional-image-url admin-input-url mt-xs" data-slot="4" placeholder="Or paste URL">
                        </div>
                      </div>
                    </div>
                  </div>
                </div>

                <!-- Product Variants -->
                <div class="admin-form admin-form-section">
                  <h2 class="admin-section-title">
                    <i class="fas fa-th"></i> Product Variants (Optional)
                  </h2>

                  <div class="form-group">
                    <label class="form-checkbox">
                      <input type="checkbox" id="has-sizes">
                      <span class="checkbox-custom"></span>
                      <span>This product has size variants</span>
                    </label>
                  </div>

                  <div class="form-group">
                    <label class="form-label">Available Sizes</label>
                    <div class="checkbox-group">
                      <label class="form-checkbox">
                        <input type="checkbox" name="sizes[]" value="XS">
                        <span class="checkbox-custom"></span>
                        <span>XS</span>
                      </label>
                      <label class="form-checkbox">
                        <input type="checkbox" name="sizes[]" value="S">
                        <span class="checkbox-custom"></span>
                        <span>S</span>
                      </label>
                      <label class="form-checkbox">
                        <input type="checkbox" name="sizes[]" value="M">
                        <span class="checkbox-custom"></span>
                        <span>M</span>
                      </label>
                      <label class="form-checkbox">
                        <input type="checkbox" name="sizes[]" value="L">
                        <span class="checkbox-custom"></span>
                        <span>L</span>
                      </label>
                      <label class="form-checkbox">
                        <input type="checkbox" name="sizes[]" value="XL">
                        <span class="checkbox-custom"></span>
                        <span>XL</span>
                      </label>
                      <label class="form-checkbox">
                        <input type="checkbox" name="sizes[]" value="XXL">
                        <span class="checkbox-custom"></span>
                        <span>XXL</span>
                      </label>
                    </div>
                  </div>

                  <div class="form-group">
                    <label class="form-label">Available Colors (Hex codes)</label>
                    <div class="admin-grid-3">
                      <input type="text" name="colors[]" class="form-input font-mono" placeholder="#E87722">
                      <input type="text" name="colors[]" class="form-input font-mono" placeholder="#000000">
                      <input type="text" name="colors[]" class="form-input font-mono" placeholder="#FFFFFF">
                    </div>
                  </div>
                </div>
              </div>

              <!-- Sidebar - Preview & Actions -->
              <div class="admin-sidebar-wrapper">
                <!-- Product Preview -->
                <div class="admin-form">
                  <h3 class="preview-title">
                    <i class="fas fa-eye"></i> Product Preview
                  </h3>

                  <div class="product-card card">
                    <div class="product-card-image admin-bg-card" id="preview-image-container">
                      <div id="preview-placeholder" class="admin-preview-placeholder">
                        <i class="fas fa-image font-5xl"></i>
                      </div>
                      <img id="preview-image" src="" alt="Preview" class="admin-preview-image">
                    </div>
                    <div class="product-card-content">
                      <h3 class="product-card-title" id="preview-name">Product Name</h3>
                      <div class="flex-between-center-my">
                        <span class="admin-text-secondary font-sm" id="preview-category">Category</span>
                        <span class="badge badge-in-stock" id="preview-stock">In Stock</span>
                      </div>
                      <p class="product-card-price" id="preview-price">£0.00</p>
                    </div>
                  </div>

                  <p class="preview-note-text">
                    Preview will update as you fill the form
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
                      <option value="published">Published (Visible to customers)</option>
                      <option value="draft">Draft (Hidden)</option>
                    </select>
                  </div>

                  <div class="form-group">
                    <label class="form-checkbox">
                      <input type="checkbox" name="is_featured" value="1">
                      <span class="checkbox-custom"></span>
                      <span>Featured Product</span>
                    </label>
                  </div>

                  <div class="form-group">
                    <label class="form-checkbox">
                      <input type="checkbox" name="is_new" value="1">
                      <span class="checkbox-custom"></span>
                      <span>Mark as "New"</span>
                    </label>
                  </div>

                  <div class="form-group">
                    <label class="form-checkbox">
                      <input type="checkbox" name="on_sale" value="1">
                      <span class="checkbox-custom"></span>
                      <span>On Sale</span>
                    </label>
                  </div>
                </div>

                <!-- Action Buttons -->
                <div class="admin-form admin-form-section">
                  <button type="submit" class="btn btn-accent admin-full-width admin-mb-md">
                    <i class="fas fa-plus"></i> Add Product
                  </button>
                  <a href="admin.php" class="btn btn-ghost admin-full-width">
                    <i class="fas fa-times"></i> Cancel
                  </a>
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
    // Live Preview Functionality - Simple approach like edit product page
    document.addEventListener('DOMContentLoaded', function() {
      // Form inputs
      const nameInput = document.querySelector('input[name="name"]');
      const priceInput = document.querySelector('input[name="price"]');
      const stockInput = document.querySelector('input[name="stock_quantity"]');
      const categorySelect = document.querySelector('select[name="category_id"]');
      const imageInput = document.getElementById('main-image-url');

      // Preview elements - using class selectors for reliability
      const previewTitle = document.querySelector('.product-card-title');
      const previewPrice = document.querySelector('.product-card-price');
      const previewCategory = document.getElementById('preview-category');
      const previewStock = document.getElementById('preview-stock');
      const previewImage = document.getElementById('preview-image');
      const previewPlaceholder = document.getElementById('preview-placeholder');

      // Update product name
      if (nameInput && previewTitle) {
        nameInput.addEventListener('input', function() {
          previewTitle.textContent = this.value || 'Product Name';
        });
      }

      // Update price
      if (priceInput && previewPrice) {
        priceInput.addEventListener('input', function() {
          const price = parseFloat(this.value) || 0;
          previewPrice.textContent = '£' + price.toFixed(2);
        });
      }

      // Update stock status
      if (stockInput && previewStock) {
        stockInput.addEventListener('input', function() {
          const stock = parseInt(this.value) || 0;
          previewStock.className = 'badge';
          
          if (stock <= 0) {
            previewStock.classList.add('badge-danger');
            previewStock.textContent = 'Out of Stock';
          } else if (stock < 10) {
            previewStock.classList.add('badge-low-stock');
            previewStock.textContent = 'Low Stock';
          } else {
            previewStock.classList.add('badge-in-stock');
            previewStock.textContent = 'In Stock';
          }
        });
      }

      // Update category
      if (categorySelect && previewCategory) {
        categorySelect.addEventListener('change', function() {
          const selectedOption = this.options[this.selectedIndex];
          previewCategory.textContent = selectedOption.text || 'Category';
        });
      }

      // Update image preview
      if (imageInput && previewImage && previewPlaceholder) {
        imageInput.addEventListener('input', function() {
          const imageUrl = this.value.trim();
          
          if (imageUrl) {
            const testImg = new Image();
            testImg.onload = function() {
              previewImage.src = imageUrl;
              previewImage.style.display = 'block';
              previewPlaceholder.style.display = 'none';
            };
            testImg.onerror = function() {
              previewImage.style.display = 'none';
              previewPlaceholder.style.display = 'flex';
            };
            testImg.src = imageUrl;
          } else {
            previewImage.style.display = 'none';
            previewPlaceholder.style.display = 'flex';
          }
        });
      }


      // Image Upload Functionality
      const mainDropZone = document.getElementById('main-drop-zone');
      const mainImageFile = document.getElementById('main-image-file');
      const mainImageUrl = document.getElementById('main-image-url');

      if (mainDropZone && mainImageFile) {
        mainDropZone.addEventListener('click', () => mainImageFile.click());

        mainDropZone.addEventListener('dragover', (e) => {
          e.preventDefault();
          mainDropZone.classList.add('drag-active');
        });

        mainDropZone.addEventListener('dragleave', () => {
          mainDropZone.classList.remove('drag-active');
        });

        mainDropZone.addEventListener('drop', (e) => {
          e.preventDefault();
          mainDropZone.classList.remove('drag-active');

          const file = e.dataTransfer.files[0];
          if (file) {
            uploadMainImage(file);
          }
        });

        mainImageFile.addEventListener('change', (e) => {
          const file = e.target.files[0];
          if (file) {
            uploadMainImage(file);
          }
        });
      }

      function uploadMainImage(file) {
        const formData = new FormData();
        formData.append('image', file);

        const progressBar = document.getElementById('main-progress-bar');
        const progressContainer = document.getElementById('main-upload-progress');
        progressContainer.style.display = 'block';

        fetch('admin/upload_image.php', {
          method: 'POST',
          body: formData
        })
        .then(response => response.json())
        .then(data => {
          if (data.success) {
            mainImageUrl.value = data.url;
            mainDropZone.innerHTML = `
              <i class="fas fa-check-circle upload-success-icon"></i>
              <p class="upload-success-text">Image uploaded successfully!</p>
              <p class="upload-filename">${data.filename}</p>
            `;
            `;

            // Update preview
            if (previewImage && previewPlaceholder) {
              previewImage.src = data.url;
              previewImage.style.display = 'block';
              previewPlaceholder.style.display = 'none';
            }
          } else {
            showError('Upload failed: ' + data.error);
          }
          progressContainer.style.display = 'none';
        })
        .catch(error => {
          showError('Upload failed: ' + error);
          progressContainer.style.display = 'none';
        });
      }

      // Additional images upload
      document.querySelectorAll('.image-upload-area-small').forEach(area => {
        const slot = area.dataset.imageSlot;
        const fileInput = document.querySelector(`.additional-image-file[data-slot="${slot}"]`);

        area.addEventListener('click', (e) => {
          if (!e.target.classList.contains('additional-image-url')) {
            fileInput.click();
          }
        });

        fileInput.addEventListener('change', (e) => {
          const file = e.target.files[0];
          if (file) {
            uploadAdditionalImage(file, slot);
          }
        });

        area.addEventListener('dragover', (e) => {
          e.preventDefault();
          area.classList.add('drag-active');
        });

        area.addEventListener('dragleave', () => {
          area.classList.remove('drag-active');
        });

        area.addEventListener('drop', (e) => {
          e.preventDefault();
          area.classList.remove('drag-active');

          const file = e.dataTransfer.files[0];
          if (file) {
            uploadAdditionalImage(file, slot);
          }
        });
      });

      function uploadAdditionalImage(file, slot) {
        const formData = new FormData();
        formData.append('image', file);
        const area = document.querySelector(`.image-upload-area-small[data-image-slot="${slot}"]`);

        fetch('admin/upload_image.php', {
          method: 'POST',
          body: formData
        })
        .then(response => response.json())
        .then(data => {
          if (data.success) {
            document.querySelector(`.additional-image-url[data-slot="${slot}"]`).value = data.url;
            area.innerHTML = `
              <i class="fas fa-check-circle upload-success-icon-small"></i>
              <p class="upload-success-text-small">Uploaded!</p>
              <input type="text" name="image_url_${slot}" class="additional-image-url image-upload-preview" data-slot="${slot}" value="${data.url}" placeholder="Or paste URL">
            `;
          } else {
            showError('Upload failed: ' + data.error);
          }
        })
        .catch(error => {
          showError('Upload failed: ' + error);
        });
      }
    });

    // Make switchMainImageMode global
    function switchMainImageMode(mode) {
      const uploadMode = document.getElementById('main-upload-mode');
      const urlMode = document.getElementById('main-url-mode');
      const uploadBtn = document.getElementById('main-upload-btn');
      const urlBtn = document.getElementById('main-url-btn');
      const imageUrlInput = document.getElementById('main-image-url');
      const mainImageFile = document.getElementById('main-image-file');

      if (mode === 'upload') {
        // Show upload area, hide URL input
        uploadMode.classList.remove('hidden');
        urlMode.classList.add('hidden');
        
        // Highlight upload button
        uploadBtn.classList.add('btn-accent');
        uploadBtn.classList.remove('btn-secondary');
        urlBtn.classList.remove('btn-accent');
        urlBtn.classList.add('btn-secondary');
        
        // Trigger file picker immediately
        if (mainImageFile) {
          mainImageFile.click();
        }
      } else {
        // Show URL input, hide upload area
        uploadMode.classList.add('hidden');
        urlMode.classList.remove('hidden');
        
        // Highlight URL button
        urlBtn.classList.add('btn-accent');
        urlBtn.classList.remove('btn-secondary');
        uploadBtn.classList.remove('btn-accent');
        uploadBtn.classList.add('btn-secondary');
      }
    }

    // Debug form submission
    document.querySelector('form').addEventListener('submit', function(e) {
      console.log('=== FORM SUBMIT EVENT FIRED ===');
      console.log('Form action:', this.action);
      console.log('Form method:', this.method);

      // Enable image_url field if populated
      const imageUrlField = document.querySelector('[name="image_url"]');
      if (imageUrlField && imageUrlField.value) {
        console.log('Enabling image_url field before submission');
        imageUrlField.disabled = false;
      }

      // Check all required fields
      const productName = document.querySelector('[name="name"]').value;
      const price = document.querySelector('[name="price"]').value;
      const imageUrl = imageUrlField ? imageUrlField.value : '';

      console.log('Product Name:', productName);
      console.log('Price:', price);
      console.log('Image URL:', imageUrl);
      console.log('Image URL disabled?', imageUrlField ? imageUrlField.disabled : 'N/A');

      // Check form validity
      if (!this.checkValidity()) {
        console.error('FORM VALIDATION FAILED');
        const invalidFields = this.querySelectorAll(':invalid');
        console.log('Invalid fields:', invalidFields);
        invalidFields.forEach(field => {
          console.log('Invalid field:', field.name, field.type, field.validationMessage);
        });
        return;
      }

      console.log('Form validation passed, submitting...');
      showInfo('Submitting product...');
    });
  </script>
</body>
</html>
