<?php
session_start();
require_once '../config/database.php';
require_once '../includes/functions.php';
require_once '../includes/product_functions.php';

// Check if admin
if (!is_admin()) {
    redirect('../login.php');
}

if (isset($_GET['id'])) {
    $product_id = (int)$_GET['id'];

    if (delete_product($product_id)) {
        $_SESSION['admin_success'] = 'Product deleted successfully!';
    } else {
        $_SESSION['admin_error'] = 'Failed to delete product';
    }

    redirect('../admin.php');
} else {
    redirect('../admin.php');
}
?>
