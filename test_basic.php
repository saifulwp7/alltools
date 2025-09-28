<?php
/**
 * Basic Test File - Check if PHP is working
 */

echo "<h1>PDF Tools - Basic Test</h1>";
echo "<p>PHP is working!</p>";
echo "<p>Current time: " . date('Y-m-d H:i:s') . "</p>";
echo "<p>PHP Version: " . PHP_VERSION . "</p>";

// Test if we can include files
echo "<h2>File Include Test</h2>";

if (file_exists('config/config.php')) {
    echo "<p>✓ config.php found</p>";
    try {
        require_once 'config/config.php';
        echo "<p>✓ config.php loaded successfully</p>";
    } catch (Exception $e) {
        echo "<p>✗ Error loading config.php: " . $e->getMessage() . "</p>";
    }
} else {
    echo "<p>✗ config.php not found</p>";
}

phpinfo();
?>
