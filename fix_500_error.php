<?php
/**
 * Quick Fix Script for 500 Internal Server Error
 */

echo "<h1>PDF Tools - 500 Error Fix Script</h1>";
echo "<style>body{font-family:Arial;margin:20px;} .error{color:red;} .success{color:green;} .warning{color:orange;}</style>";
$fixes = [];
$errors = [];

// 1. Create missing directories
echo "<h2>1. Creating Missing Directories</h2>";
$directories = ['config', 'includes', 'uploads', 'temp', 'output', 'logs', 'assets', 'assets/js', 'tools'];
$database = 'alltools';

foreach ($directories as $dir) {
    $path = __DIR__ . '/' . $dir;
    if (!is_dir($path)) {
        if (mkdir($path, 0755, true)) {
{{ ... }}
            $fixes[] = "Created directory: {$dir}";
        } else {
            echo "<p class='error'>✗ Failed to create directory: {$dir}</p>";
            $errors[] = "Failed to create directory: {$dir}";
        }
    } else {
        echo "<p>Directory already exists: {$dir}</p>";
    }
}

// 2. Set proper permissions
echo "<h2>2. Setting Directory Permissions</h2>";
$writableDirectories = ['uploads', 'temp', 'output', 'logs'];

foreach ($writableDirectories as $dir) {
    $path = __DIR__ . '/' . $dir;
    if (is_dir($path)) {
        if (chmod($path, 0777)) {
            echo "<p class='success'>✓ Set permissions for: {$dir}</p>";
            $fixes[] = "Set permissions for: {$dir}";
        } else {
            echo "<p class='warning'>⚠ Could not set permissions for: {$dir}</p>";
        }
    }
}

// 3. Create basic config if missing
echo "<h2>3. Checking Configuration File</h2>";
$configPath = __DIR__ . '/config/config.php';
if (!file_exists($configPath)) {
    $configContent = '<?php
// Basic Configuration for PDF Tools
define("DB_HOST", "localhost");
define("DB_NAME", "pdf_tools");
define("DB_USER", "root");
define("DB_PASS", "");

define("APP_NAME", "PDF Tools");
define("APP_VERSION", "1.0.0");
define("APP_URL", "http://localhost/converttools");

define("MAX_FILE_SIZE", 50 * 1024 * 1024);
define("UPLOAD_DIR", __DIR__ . "/../uploads/");
define("TEMP_DIR", __DIR__ . "/../temp/");
define("OUTPUT_DIR", __DIR__ . "/../output/");

define("ALLOWED_PDF_TYPES", ["application/pdf"]);
define("ALLOWED_IMAGE_TYPES", ["image/jpeg", "image/jpg", "image/png", "image/gif"]);
define("ALLOWED_DOC_TYPES", [
    "application/msword",
    "application/vnd.openxmlformats-officedocument.wordprocessingml.document"
]);

define("GHOSTSCRIPT_PATH", "gswin64c");
define("LIBREOFFICE_PATH", "C:\\\\Program Files\\\\LibreOffice\\\\program\\\\soffice.exe");
define("IMAGEMAGICK_PATH", "convert");

error_reporting(E_ALL);
ini_set("display_errors", 1);
date_default_timezone_set("Asia/Dhaka");
?>';
    
    if (file_put_contents($configPath, $configContent)) {
        echo "<p class='success'>✓ Created basic config.php</p>";
        $fixes[] = "Created basic config.php";
    } else {
        echo "<p class='error'>✗ Failed to create config.php</p>";
        $errors[] = "Failed to create config.php";
    }
} else {
    echo "<p>Config file already exists</p>";
}

// 4. Create simple .htaccess
echo "<h2>4. Creating Simple .htaccess</h2>";
$htaccessPath = __DIR__ . '/.htaccess';
$simpleHtaccess = 'RewriteEngine On
php_flag display_errors On
php_value upload_max_filesize 100M
php_value post_max_size 100M
php_value memory_limit 512M
';

if (file_put_contents($htaccessPath, $simpleHtaccess)) {
    echo "<p class='success'>✓ Created simple .htaccess</p>";
    $fixes[] = "Created simple .htaccess";
} else {
    echo "<p class='error'>✗ Failed to create .htaccess</p>";
    $errors[] = "Failed to create .htaccess";
}

// 5. Create basic index.php if missing
echo "<h2>5. Checking Index File</h2>";
$indexPath = __DIR__ . '/index.php';
if (!file_exists($indexPath)) {
    $basicIndex = '<?php
echo "<h1>PDF Tools</h1>";
echo "<p>Welcome to PDF Tools!</p>";
echo "<p>PHP Version: " . PHP_VERSION . "</p>";
echo "<p>Current Time: " . date("Y-m-d H:i:s") . "</p>";

if (file_exists("config/config.php")) {
    require_once "config/config.php";
    echo "<p>✓ Configuration loaded</p>";
} else {
    echo "<p>✗ Configuration not found</p>";
}
?>';
    
    if (file_put_contents($indexPath, $basicIndex)) {
        echo "<p class='success'>✓ Created basic index.php</p>";
        $fixes[] = "Created basic index.php";
    } else {
        echo "<p class='error'>✗ Failed to create index.php</p>";
        $errors[] = "Failed to create index.php";
    }
} else {
    echo "<p>Index file already exists</p>";
}

// 6. Test PHP syntax
echo "<h2>6. Testing PHP Syntax</h2>";
$phpFiles = ['index.php', 'config/config.php'];
foreach ($phpFiles as $file) {
    $fullPath = __DIR__ . '/' . $file;
    if (file_exists($fullPath)) {
        $output = [];
        $returnCode = 0;
        exec("php -l " . escapeshellarg($fullPath) . " 2>&1", $output, $returnCode);
        
        if ($returnCode === 0) {
            echo "<p class='success'>✓ {$file} syntax OK</p>";
        } else {
            echo "<p class='error'>✗ {$file} syntax error:</p>";
            echo "<pre>" . implode("\n", $output) . "</pre>";
            $errors[] = "Syntax error in {$file}";
        }
    }
}

// Summary
echo "<h2>Summary</h2>";
if (!empty($fixes)) {
    echo "<h3 class='success'>Fixes Applied:</h3>";
    echo "<ul>";
    foreach ($fixes as $fix) {
        echo "<li>{$fix}</li>";
    }
    echo "</ul>";
}

if (!empty($errors)) {
    echo "<h3 class='error'>Remaining Issues:</h3>";
    echo "<ul>";
    foreach ($errors as $error) {
        echo "<li>{$error}</li>";
    }
    echo "</ul>";
}

echo "<h2>Next Steps:</h2>";
echo "<ol>";
echo "<li>Try accessing your main site: <a href='index.php'>index.php</a></li>";
echo "<li>Run debug script: <a href='debug_error.php'>debug_error.php</a></li>";
echo "<li>Test basic functionality: <a href='test_basic.php'>test_basic.php</a></li>";
echo "<li>Check Apache error logs if issues persist</li>";
echo "</ol>";

echo "<p><strong>Fix completed at:</strong> " . date('Y-m-d H:i:s') . "</p>";
?>
