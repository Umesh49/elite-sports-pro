<?php
session_start();
require_once '../config/database.php';
require_once '../includes/functions.php';
require_once '../includes/product_functions.php';

// Check if admin
if (!is_admin()) {
    redirect('../login.php');
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $product_id = (int)$_POST['product_id'];

    // Prepare data matching form field names
    $data = [
        'product_name' => clean_input($_POST['name']),
        'description' => isset($_POST['description']) ? clean_input($_POST['description']) : '',
        'full_description' => isset($_POST['full_description']) ? clean_input($_POST['full_description']) : '',
        'category_id' => (int)$_POST['category_id'],
        'brand_id' => isset($_POST['brand_id']) ? (int)$_POST['brand_id'] : 0,
        'price' => (float)$_POST['price'],
        'compare_price' => isset($_POST['original_price']) ? (float)$_POST['original_price'] : null,
        'sku' => isset($_POST['sku']) ? clean_input($_POST['sku']) : 'SKU-' . time(),
        'stock_quantity' => (int)$_POST['stock_quantity'],
        'low_stock_alert' => isset($_POST['low_stock_alert']) ? (int)$_POST['low_stock_alert'] : 10,
        'main_image' => clean_input($_POST['image_url']),
        'is_featured' => isset($_POST['is_featured']),
        'is_new' => isset($_POST['is_new']),
        'is_on_sale' => isset($_POST['on_sale']),
        'status' => clean_input($_POST['status'])
    ];

    // Update product
    if (update_product($product_id, $data)) {
        // Delete existing additional images and variants, then re-add them
        query("DELETE FROM product_images WHERE product_id = $product_id");
        query("DELETE FROM product_variants WHERE product_id = $product_id");

        // Handle additional images
        if (!empty($_POST['image_url_2'])) {
            $img = clean_input($_POST['image_url_2']);
            query("INSERT INTO product_images (product_id, image_url, image_order) VALUES ($product_id, '$img', 2)");
        }

        if (!empty($_POST['image_url_3'])) {
            $img = clean_input($_POST['image_url_3']);
            query("INSERT INTO product_images (product_id, image_url, image_order) VALUES ($product_id, '$img', 3)");
        }

        if (!empty($_POST['image_url_4'])) {
            $img = clean_input($_POST['image_url_4']);
            query("INSERT INTO product_images (product_id, image_url, image_order) VALUES ($product_id, '$img', 4)");
        }

        // Handle size variants (array)
        if (isset($_POST['sizes']) && is_array($_POST['sizes'])) {
            $size_index = 1;
            foreach ($_POST['sizes'] as $size) {
                $size = clean_input($size);
                if (!empty($size)) {
                    query("INSERT INTO product_variants (product_id, variant_type, variant_name, variant_value)
                           VALUES ($product_id, 'size', 'Size $size_index', '$size')");
                    $size_index++;
                }
            }
        }

        // Handle color variants (array)
        if (isset($_POST['colors']) && is_array($_POST['colors'])) {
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

        $_SESSION['admin_success'] = 'Product updated successfully!';
        redirect('../admin.php');
    } else {
        $_SESSION['admin_error'] = 'Failed to update product';
        redirect('../admin-edit-product.php?id=' . $product_id);
    }
} else {
    redirect('../admin.php');
}
?>
