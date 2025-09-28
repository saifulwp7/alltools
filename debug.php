<?php
// Simple debug script
echo "<h1>PHP Debug Information</h1>";

echo "<h2>PHP Version</h2>";
echo "PHP Version: " . phpversion() . "<br>";

echo "<h2>Error Reporting</h2>";
error_reporting(E_ALL);
ini_set('display_errors', 1);
echo "Error reporting enabled<br>";

echo "<h2>File Paths</h2>";
echo "Current directory: " . __DIR__ . "<br>";
echo "Document root: " . $_SERVER['DOCUMENT_ROOT'] . "<br>";

echo "<h2>File Existence Check</h2>";
$files = [
    'config/config.php',
    'includes/functions.php', 
    'includes/security.php'
];

foreach ($files as $file) {
    $path = __DIR__ . '/' . $file;
    echo $file . ": " . (file_exists($path) ? "EXISTS" : "NOT FOUND") . "<br>";
}

echo "<h2>Directory Permissions</h2>";
$dirs = ['uploads', 'temp', 'output', 'logs'];
foreach ($dirs as $dir) {
    $path = __DIR__ . '/' . $dir;
    if (!is_dir($path)) {
        mkdir($path, 0755, true);
        echo $dir . ": CREATED<br>";
    } else {
        echo $dir . ": EXISTS<br>";
    }
}

echo "<h2>Session Test</h2>";
if (session_status() === PHP_SESSION_NONE) {
    session_start();
    echo "Session started successfully<br>";
} else {
    echo "Session already active<br>";
}

echo "<h2>Success!</h2>";
echo "If you see this message, PHP is working correctly.";
?>
