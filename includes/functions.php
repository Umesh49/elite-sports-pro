<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/database.php';

// Check if user session exists
function is_logged_in() {
    return isset($_SESSION['user_id']);
}

// Check if logged in user has admin privileges
function is_admin() {
    return isset($_SESSION['is_admin']) && $_SESSION['is_admin'] == 1;
}

// Get User ID from session or NULL
function get_user_id() {
    return isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;
}

// Fetch complete user record
function get_user_info() {
    if (!is_logged_in()) {
        return null;
    }

    $user_id = get_user_id();
    $sql = "SELECT * FROM users WHERE user_id = '$user_id'";
    $result = query($sql);
    return fetch_row($result);
}


function redirect($url) {
    header("Location: $url");
    exit();
}


function generate_slug($string) {
    $slug = strtolower(trim($string));
    $slug = preg_replace('/[^a-z0-9-]/', '-', $slug);
    $slug = preg_replace('/-+/', '-', $slug);
    return $slug;
}


function format_price($price) {
    return '£' . number_format($price, 2);
}


function discount_percentage($original, $sale) {
    if ($original <= 0) return 0;
    return round((($original - $sale) / $original) * 100);
}


function get_stock_status($quantity) {
    if ($quantity <= 0) {
        return ['status' => 'out-of-stock', 'label' => 'Out of Stock', 'class' => 'badge-danger'];
    } elseif ($quantity < 10) {
        return ['status' => 'low-stock', 'label' => 'Low Stock', 'class' => 'badge-low-stock'];
    } else {
        return ['status' => 'in-stock', 'label' => 'In Stock', 'class' => 'badge-in-stock'];
    }
}

// Create unique order number (ORD-YYYYMMDD-XXXXXX)
function generate_order_number() {
    return 'ORD-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -6));
}

// Calculate total items in session cart
function get_cart_count() {
    if (!isset($_SESSION['cart'])) {
        return 0;
    }

    $count = 0;
    foreach ($_SESSION['cart'] as $item) {
        $count += $item['quantity'];
    }
    return $count;
}

// Calculate subtotal of all items
function get_cart_total() {
    if (!isset($_SESSION['cart'])) {
        return 0;
    }

    $total = 0;
    foreach ($_SESSION['cart'] as $item) {
        $total += $item['price'] * $item['quantity'];
    }
    return $total;
}


function calculate_shipping($subtotal) {
    if ($subtotal >= 50) {
        return 0;
    }
    return 4.99;
}


function calculate_tax($subtotal) {
    return $subtotal * 0.20;
}


function get_enum_values($table, $column) {
    global $conn;

    $table = preg_replace('/[^a-zA-Z0-9_]/', '', $table);
    $column = preg_replace('/[^a-zA-Z0-9_]/', '', $column);

    $sql = "SELECT COLUMN_TYPE FROM INFORMATION_SCHEMA.COLUMNS " .
           "WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = '" . $table . "' AND COLUMN_NAME = '" . $column . "'";

    $res = mysqli_query($conn, $sql);
    if (!$res) {
        return [];
    }
    $row = mysqli_fetch_assoc($res);
    if (!$row || !isset($row['COLUMN_TYPE'])) {
        return [];
    }

    $columnType = $row['COLUMN_TYPE'];

    if (stripos($columnType, 'enum(') !== 0) {
        return [];
    }

    $valuesStr = substr($columnType, 5, -1);
    $values = [];
    foreach (explode(',', $valuesStr) as $part) {
        $part = trim($part);
        if (strlen($part) >= 2 && $part[0] === "'" && substr($part, -1) === "'") {
            $part = substr($part, 1, -1);
        }
        $part = str_replace("''", "'", $part);
        if ($part !== '') {
            $values[] = $part;
        }
    }

    return $values;
}

// Retrieve allowed order status values
function get_order_status_options() {
    $values = get_enum_values('orders', 'status');
    return is_array($values) ? $values : [];
}


function send_email($to, $subject, $message) {
    $headers = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
    $headers .= "From: Elite Sports <noreply@sportsgear.com>" . "\r\n";

    return mail($to, $subject, $message, $headers);
}


function hash_password($password) {
    return password_hash($password, PASSWORD_DEFAULT);
}


function verify_password($password, $hash) {
    return password_verify($password, $hash);
}

// Retrieve or create guest session ID
function get_session_id() {
    if (!isset($_SESSION['session_id'])) {
        $_SESSION['session_id'] = session_id();
    }
    return $_SESSION['session_id'];
}


function get_image_url($image_path) {
    if (empty($image_path)) {
        return 'images/placeholder.jpg';
    }

    if (preg_match('/^https?:\/\//i', $image_path)) {
        return $image_path;
    }

    if (preg_match('/^[a-zA-Z]:\\\\/i', $image_path)) {
        return 'images/placeholder.jpg';
    }

    if (strpos($image_path, 'images/') === 0) {
        return $image_path;
    }

    return 'images/' . $image_path;
}
?>
