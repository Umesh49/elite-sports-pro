<?php
session_start();
session_destroy();

// Clear cookies
if (isset($_COOKIE['user_email'])) {
    setcookie('user_email', '', time() - 3600, '/');
}

header('Location: index.php');
exit();
?>
