<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';
require_once 'includes/product_functions.php';

// Initialize cart if not exists
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Handle cart actions
if (isset($_GET['action'])) {
    $action = $_GET['action'];

    switch ($action) {
        case 'add':
            add_to_cart();
            break;
        case 'update':
            update_cart();
            break;
        case 'remove':
            remove_from_cart();
            break;
        case 'clear':
            clear_cart();
            break;
    }
}

// Add to cart function
function add_to_cart() {
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $product_id = (int)$_POST['product_id'];
        $quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;
        $size = isset($_POST['size']) ? clean_input($_POST['size']) : '';
        $color = isset($_POST['color']) ? clean_input($_POST['color']) : '';

        // Get product details
        $product = get_product($product_id);

        if ($product) {
            // Create cart item key
            $cart_key = $product_id . '_' . $size . '_' . $color;

            // Check if item already in cart
            if (isset($_SESSION['cart'][$cart_key])) {
                $_SESSION['cart'][$cart_key]['quantity'] += $quantity;
            } else {
                $_SESSION['cart'][$cart_key] = [
                    'product_id' => $product_id,
                    'name' => $product['product_name'],
                    'price' => $product['price'],
                    'quantity' => $quantity,
                    'size' => $size,
                    'color' => $color,
                    'image' => $product['main_image'],
                    'stock_quantity' => $product['stock_quantity']
                ];
            }

            $_SESSION['cart_message'] = 'Product added to cart successfully!';
            redirect('cart.php');
        } else {
            $_SESSION['cart_error'] = 'Product not found';
            redirect('shop.php');
        }
    }
}

// Update cart function
function update_cart() {
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        foreach ($_POST['quantity'] as $cart_key => $quantity) {
            $quantity = (int)$quantity;

            if ($quantity > 0) {
                $_SESSION['cart'][$cart_key]['quantity'] = $quantity;
            } else {
                unset($_SESSION['cart'][$cart_key]);
            }
        }

        $_SESSION['cart_message'] = 'Cart updated successfully!';
        redirect('cart.php');
    }
}

// Remove from cart function
function remove_from_cart() {
    if (isset($_GET['key'])) {
        $cart_key = $_GET['key'];

        if (isset($_SESSION['cart'][$cart_key])) {
            unset($_SESSION['cart'][$cart_key]);
            $_SESSION['cart_message'] = 'Item removed from cart';
        }

        redirect('cart.php');
    }
}

// Clear cart function
function clear_cart() {
    $_SESSION['cart'] = [];
    $_SESSION['cart_message'] = 'Cart cleared';
    redirect('cart.php');
}

// Get cart items
function get_cart_items() {
    return isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
}
?>
