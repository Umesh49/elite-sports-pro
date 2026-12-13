<?php
session_start();
require_once '../config/database.php';
require_once '../includes/functions.php';

// Check if admin
if (!is_admin()) {
    die('Access denied');
}

// Get PHP error log location
$error_log = ini_get('error_log');

// Try common locations for XAMPP
$possible_logs = [
    'C:/xampp/apache/logs/error.log',
    'C:/xampp/php/logs/php_error_log',
    'C:\\xampp\\apache\\logs\\error.log',
    'C:\\xampp\\php\\logs\\php_error_log',
    dirname(__FILE__) . '/../../logs/error.log',
    dirname(__FILE__) . '/../../error.log',
    $_SERVER['DOCUMENT_ROOT'] . '/logs/error.log',
    'C:/Windows/Temp/php_errors.log'
];

// Check which logs exist
$found_logs = [];
foreach ($possible_logs as $log) {
    if (file_exists($log)) {
        $found_logs[] = $log;
    }
}

// Use the first found log, or the ini setting
if (!empty($found_logs)) {
    $error_log = $found_logs[0];
} elseif (empty($error_log)) {
    $error_log = 'C:/xampp/apache/logs/error.log'; // Default fallback
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Debug Log Viewer</title>
    <link rel="stylesheet" href="../css/variables.css">
    <link rel="stylesheet" href="../css/global.css">
    <link rel="stylesheet" href="../css/admin.css"> <!-- Included for debug styles -->
</head>
<body class="debug-body">
    <h1 class="debug-title">Debug Log Viewer</h1>
    <p>Primary log location: <strong><?php echo htmlspecialchars($error_log); ?></strong></p>

    <?php if (!empty($found_logs)): ?>
    <details class="debug-details">
        <summary class="debug-summary">Available Log Files (<?php echo count($found_logs); ?>)</summary>
        <ul class="debug-list">
            <?php foreach ($found_logs as $log): ?>
                <li class="debug-list-item"><?php echo htmlspecialchars($log); ?></li>
            <?php endforeach; ?>
        </ul>
    </details>
    <?php endif; ?>

    <button class="debug-refresh-btn" onclick="location.reload()">Refresh Log</button>
    <a href="../admin.php" class="debug-back-link">Back to Admin</a>

    <div class="debug-log-container">
        <?php
        if ($error_log && file_exists($error_log)) {
            $lines = file($error_log);
            // Get last 200 lines
            $lines = array_slice($lines, -200);

            foreach (array_reverse($lines) as $line) {
                $class = '';
                if (stripos($line, 'error') !== false || stripos($line, 'failed') !== false) {
                    $class = 'debug-log-error';
                } elseif (stripos($line, 'success') !== false) {
                    $class = 'debug-log-success';
                } elseif (stripos($line, 'ADD PRODUCT') !== false || stripos($line, '===') !== false) {
                    $class = 'debug-log-info';
                }
                echo '<div class="debug-log-line ' . $class . '">' . htmlspecialchars($line) . '</div>';
            }
        } else {
            echo '<p class="debug-error-msg">Error log file not found at: ' . htmlspecialchars($error_log) . '</p>';
            echo '<p>Try checking your XAMPP error log location.</p>';
            echo '<p>Current working directory: ' . htmlspecialchars(getcwd()) . '</p>';
        }
        ?>
    </div>

    <script>
        // Auto-refresh every 5 seconds
        setTimeout(function() {
            location.reload();
        }, 5000);
    </script>
</body>
</html>

