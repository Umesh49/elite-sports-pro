<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = clean_input($_POST['email']);

    // Validate
    if (empty($email)) {
        $_SESSION['newsletter_error'] = 'Please enter your email address';
        redirect($_SERVER['HTTP_REFERER']);
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['newsletter_error'] = 'Invalid email address';
        redirect($_SERVER['HTTP_REFERER']);
    }

    // Check if already subscribed
    $sql = "SELECT * FROM newsletter_subscribers WHERE email = '$email'";
    $result = query($sql);

    if (mysqli_num_rows($result) > 0) {
        $_SESSION['newsletter_error'] = 'This email is already subscribed';
        redirect($_SERVER['HTTP_REFERER']);
    }

    // Insert subscription
    $sql = "INSERT INTO newsletter_subscribers (email) VALUES ('$email')";

    if (query($sql)) {
        // Send welcome email
        $subject = "Welcome to Elite Sports Newsletter!";
        $message = "
            <h2>Thank you for subscribing!</h2>
            <p>You'll now receive exclusive deals, training tips, and early access to new products.</p>
            <p>Stay tuned for amazing offers!</p>
            <br>
            <p>Best regards,<br>Elite Sports Team</p>
        ";
        send_email($email, $subject, $message);

        $_SESSION['newsletter_success'] = 'Successfully subscribed to our newsletter!';
    } else {
        $_SESSION['newsletter_error'] = 'Failed to subscribe. Please try again.';
    }

    redirect($_SERVER['HTTP_REFERER']);
} else {
    redirect('index.php');
}
?>
