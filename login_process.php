<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = strtolower(clean_input($_POST['email'])); // Convert to lowercase for consistency
    $password = $_POST['password'];
    $remember = isset($_POST['remember']);

    // Validate
    if (empty($email) || empty($password)) {
        $error = 'Please fill in all fields';
    } else {
        // Check user (email already sanitized by clean_input)
        $sql = "SELECT * FROM users WHERE email = '$email'";
        $result = query($sql);

        if (mysqli_num_rows($result) > 0) {
            $user = fetch_row($result);

            // Verify password
            if (verify_password($password, $user['password'])) {
                // Set session
                $_SESSION['user_id'] = $user['user_id'];
                $_SESSION['user_email'] = $user['email'];
                $_SESSION['user_first_name'] = $user['first_name'];
                $_SESSION['user_last_name'] = $user['last_name'];
                $_SESSION['user_name'] = $user['first_name'] . ' ' . $user['last_name'];
                $_SESSION['is_admin'] = $user['is_admin'];

                // Remember me
                if ($remember) {
                    setcookie('user_email', $email, time() + (86400 * 30), '/');
                }

                // Redirect
                if ($user['is_admin'] == 1) {
                    redirect('admin.php');
                } else {
                    redirect('index.php');
                }
            } else {
                $error = 'Invalid email or password';
            }
        } else {
            $error = 'Invalid email or password';
        }
    }

    $_SESSION['login_error'] = $error;
    redirect('login.php');
}
?>
