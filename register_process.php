<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $first_name = clean_input($_POST['first_name']);
    $last_name = clean_input($_POST['last_name']);
    $email = strtolower(clean_input($_POST['email'])); // Convert to lowercase for consistency
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $terms = isset($_POST['terms']);
    $newsletter = isset($_POST['newsletter']) ? 1 : 0;

    // Validate
    if (empty($first_name) || empty($last_name) || empty($email) || empty($password)) {
        $error = 'Please fill in all required fields';
    } elseif ($password !== $confirm_password) {
        $error = 'Passwords do not match';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Invalid email address';
    } elseif (!$terms) {
        $error = 'You must accept the terms and conditions';
    } else {
        // Check if email already exists
        $sql = "SELECT * FROM users WHERE email = '$email'";
        $result = query($sql);

        if (mysqli_num_rows($result) > 0) {
            $error = 'Email already registered';
        } else {
            // Hash password
            $hashed_password = hash_password($password);

            // Insert user
            $sql = "INSERT INTO users (first_name, last_name, email, password, is_admin)
                    VALUES ('$first_name', '$last_name', '$email', '$hashed_password', 0)";

            if (query($sql)) {
                $user_id = last_id();

                // Subscribe to newsletter
                if ($newsletter) {
                    // Check if email already exists in newsletter subscribers
                    $check_newsletter = "SELECT * FROM newsletter_subscribers WHERE email = '$email'";
                    $newsletter_result = query($check_newsletter);

                    if (mysqli_num_rows($newsletter_result) == 0) {
                        // Only insert if not already subscribed
                        $sql = "INSERT INTO newsletter_subscribers (email, subscribed_at) VALUES ('$email', NOW())";
                        query($sql);
                    }
                }

                // Auto login
                $_SESSION['user_id'] = $user_id;
                $_SESSION['user_email'] = $email;
                $_SESSION['user_first_name'] = $first_name;
                $_SESSION['user_last_name'] = $last_name;
                $_SESSION['user_name'] = $first_name . ' ' . $last_name;
                $_SESSION['is_admin'] = 0;

                $_SESSION['register_success'] = 'Registration successful! Welcome to Elite Sports.';
                redirect('index.php');
            } else {
                global $conn;
                $db_error = mysqli_error($conn);
                error_log("User registration failed: " . $db_error);
                $error = 'Registration failed. Please try again.';
            }
        }
    }

    $_SESSION['register_error'] = $error;
    redirect('register.php');
}
?>
