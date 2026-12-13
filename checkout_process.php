<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get form data
    $first_name = clean_input($_POST['first_name']);
    $last_name = clean_input($_POST['last_name']);
    $email = clean_input($_POST['email']);
    $phone = clean_input($_POST['phone']);
    $address = clean_input($_POST['address']);
    $city = clean_input($_POST['city']);
    $state = clean_input($_POST['state']);
    $zip = clean_input($_POST['zip']);
    $shipping_method = clean_input($_POST['shipping_method']);
    $payment_method = clean_input($_POST['payment_method']);

    // Validate
    if (empty($first_name) || empty($last_name) || empty($email) || empty($address)) {
        $_SESSION['checkout_error'] = 'Please fill in all required fields';
        redirect('checkout.php');
    }

    // Calculate totals
    $subtotal = get_cart_total();
    $shipping_cost = calculate_shipping($subtotal);
    $tax = calculate_tax($subtotal);
    $total = $subtotal + $shipping_cost + $tax;

    // Generate order number
    $order_number = generate_order_number();

    // Get user ID if logged in
    $user_id = get_user_id();
    $user_id_sql = $user_id ? $user_id : 'NULL';

    // Insert order
    $sql = "INSERT INTO orders (user_id, order_number, first_name, last_name, email, phone,
            shipping_address, shipping_city, shipping_state, shipping_zip, shipping_method,
            payment_method, subtotal, shipping_cost, tax, total, status)
            VALUES ($user_id_sql, '$order_number', '$first_name', '$last_name', '$email', '$phone',
            '$address', '$city', '$state', '$zip', '$shipping_method', '$payment_method',
            $subtotal, $shipping_cost, $tax, $total, 'pending')";

    if (query($sql)) {
        $order_id = last_id();

        // Insert order items
        foreach ($_SESSION['cart'] as $item) {
            $product_id = (int)$item['product_id'];
            $product_name = escape($item['name']);
            $quantity = (int)$item['quantity'];
            $price = (float)$item['price'];
            $size = escape($item['size']);
            $color = escape($item['color']);
            $item_total = $price * $quantity;

            $sql = "INSERT INTO order_items (order_id, product_id, product_name, quantity,
                    selected_size, selected_color, price, total)
                    VALUES ($order_id, $product_id, '$product_name', $quantity,
                    '$size', '$color', $price, $item_total)";
            query($sql);

            // Update stock
            $sql = "UPDATE products SET stock_quantity = stock_quantity - $quantity
                    WHERE product_id = $product_id";
            query($sql);
        }

        // Clear cart
        $_SESSION['cart'] = [];

        // Send confirmation email
        $email_subject = "Order Confirmation - $order_number";
        $email_message = "
            <h2>Thank you for your order!</h2>
            <p>Order Number: <strong>$order_number</strong></p>
            <p>Total: <strong>" . format_price($total) . "</strong></p>
            <p>We will send you a shipping confirmation when your order ships.</p>
        ";
        send_email($email, $email_subject, $email_message);

        // Store order details in session for modal display
        $_SESSION['order_success'] = [
            'order_number' => $order_number,
            'total' => $total,
            'email' => $email,
            'shipping_address' => $address . ', ' . $city . ', ' . $state . ' ' . $zip,
            'order_id' => $order_id
        ];

        // Redirect back to shop with success parameter
        redirect('shop.php?order_success=1');
    } else {
        $_SESSION['checkout_error'] = 'Failed to process order. Please try again.';
        redirect('checkout.php');
    }
} else {
    redirect('checkout.php');
}
?>
