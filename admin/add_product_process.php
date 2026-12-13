<?php
session_start();
require_once '../config/database.php';
require_once '../includes/functions.php';
require_once '../includes/product_functions.php';

// Enable error logging
error_log("=== ADD PRODUCT PROCESS START ===");
error_log("Request Method: " . $_SERVER['REQUEST_METHOD']);

// Check if admin
if (!is_admin()) {
    error_log("ERROR: User is not admin, redirecting to login");
    redirect('../login.php');
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    error_log("POST Data received: " . print_r($_POST, true));

    $data = [
        'product_name' => clean_input($_POST['name']),
        'description' => isset($_POST['description']) ? clean_input($_POST['description']) : '',
        'full_description' => isset($_POST['full_description']) ? clean_input($_POST['full_description']) : '',
        'category_id' => (int)$_POST['category_id'],
        'brand_id' => isset($_POST['brand_id']) ? (int)$_POST['brand_id'] : null,
        'price' => (float)$_POST['price'],
        'compare_price' => isset($_POST['original_price']) ? (float)$_POST['original_price'] : null,
        'sku' => isset($_POST['sku']) ? clean_input($_POST['sku']) : 'SKU-' . time(),
        'stock_quantity' => (int)$_POST['stock_quantity'],
        'low_stock_alert' => isset($_POST['low_stock_alert']) ? (int)$_POST['low_stock_alert'] : 10,
        'main_image' => clean_input($_POST['image_url']),
        'is_featured' => isset($_POST['is_featured']),
        'is_new' => isset($_POST['is_new']),
        'is_on_sale' => isset($_POST['on_sale']),
        'status' => isset($_POST['status']) ? clean_input($_POST['status']) : 'published'
    ];

    error_log("Prepared data array: " . print_r($data, true));

    // Validate
    error_log("Validating - product_name: " . ($data['product_name'] ?? 'EMPTY'));
    error_log("Validating - price: " . ($data['price'] ?? 'EMPTY'));
    error_log("Validating - main_image: " . ($data['main_image'] ?? 'EMPTY'));

    if (empty($data['product_name']) || empty($data['price']) || empty($data['main_image'])) {
        error_log("ERROR: Validation failed - missing required fields");
        $_SESSION['admin_error'] = 'Please fill in all required fields (name, price, image)';
        redirect('../admin-add-product.php');
    }

    error_log("Validation passed, calling add_product()");

    // Add product
    $product_id = add_product($data);

    error_log("add_product() returned: " . ($product_id ? $product_id : 'FALSE'));

    if ($product_id) {
        error_log("SUCCESS: Product added with ID: $product_id");

        // Add additional images
        if (!empty($_POST['image_url_2'])) {
            $img = clean_input($_POST['image_url_2']);
            error_log("Adding additional image 2: $img");
            query("INSERT INTO product_images (product_id, image_url, image_order) VALUES ($product_id, '$img', 2)");
        }
        if (!empty($_POST['image_url_3'])) {
            $img = clean_input($_POST['image_url_3']);
            error_log("Adding additional image 3: $img");
            query("INSERT INTO product_images (product_id, image_url, image_order) VALUES ($product_id, '$img', 3)");
        }
        if (!empty($_POST['image_url_4'])) {
            $img = clean_input($_POST['image_url_4']);
            error_log("Adding additional image 4: $img");
            query("INSERT INTO product_images (product_id, image_url, image_order) VALUES ($product_id, '$img', 4)");
        }

        // Add size variants
        if (isset($_POST['sizes']) && is_array($_POST['sizes'])) {
            error_log("Adding size variants: " . print_r($_POST['sizes'], true));
            foreach ($_POST['sizes'] as $size) {
                $size = clean_input($size);
                query("INSERT INTO product_variants (product_id, variant_type, variant_name, variant_value)
                       VALUES ($product_id, 'size', '$size', '$size')");
            }
        }

        // Add color variants
        if (isset($_POST['colors']) && is_array($_POST['colors'])) {
            error_log("Adding color variants: " . print_r($_POST['colors'], true));
            $color_index = 1;
            foreach ($_POST['colors'] as $color) {
                $color = clean_input($color);
                if (!empty($color)) {
                    query("INSERT INTO product_variants (product_id, variant_type, variant_name, variant_value)
                           VALUES ($product_id, 'color', 'Color $color_index', '$color')");
                    $color_index++;
                }
            }
        }

        error_log("Redirecting to admin.php with success message");
        $_SESSION['admin_success'] = 'Product added successfully!';
        redirect('../admin.php');
    } else {
        error_log("ERROR: add_product() returned FALSE");
        $_SESSION['admin_error'] = 'Failed to add product';
        redirect('../admin-add-product.php');
    }
} else {
    error_log("ERROR: Not a POST request, redirecting");
    redirect('../admin-add-product.php');
}
?>
