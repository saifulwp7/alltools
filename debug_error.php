<?php
/**
 * Debug Script for PDF Tools - 500 Error Troubleshooting
 */

// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('log_errors', 1);

echo "<h1>PDF Tools - Debug Information</h1>";
echo "<style>body{font-family:Arial;margin:20px;} .error{color:red;} .success{color:green;} .warning{color:orange;} pre{background:#f5f5f5;padding:10px;border:1px solid #ddd;}</style>";

// 1. Check PHP Version
echo "<h2>1. PHP Information</h2>";
echo "<p><strong>PHP Version:</strong> " . PHP_VERSION . "</p>";
echo "<p><strong>Server Software:</strong> " . $_SERVER['SERVER_SOFTWARE'] . "</p>";
echo "<p><strong>Document Root:</strong> " . $_SERVER['DOCUMENT_ROOT'] . "</p>";

// 2. Check file permissions
echo "<h2>2. File Permissions Check</h2>";
$directories = [
    'config' => __DIR__ . '/config',
    'includes' => __DIR__ . '/includes', 
    'uploads' => __DIR__ . '/uploads',
    'temp' => __DIR__ . '/temp',
    'output' => __DIR__ . '/output',
    'logs' => __DIR__ . '/logs'
];

foreach ($directories as $name => $path) {
    if (is_dir($path)) {
        $perms = substr(sprintf('%o', fileperms($path)), -4);
        $writable = is_writable($path) ? '<span class="success">✓ Writable</span>' : '<span class="error">✗ Not Writable</span>';
        echo "<p><strong>{$name}:</strong> {$perms} - {$writable}</p>";
    } else {
        echo "<p><strong>{$name}:</strong> <span class="error">Directory not found</span></p>";
    }
}

// 3. Check required files
echo "<h2>3. Required Files Check</h2>";
$requiredFiles = [
    'config/config.php',
    'includes/FileHandler.php',
    'includes/PDFProcessor.php',
    'index.php'
];

foreach ($requiredFiles as $file) {
    $fullPath = __DIR__ . '/' . $file;
    if (file_exists($fullPath)) {
        echo "<p><strong>{$file}:</strong> <span class='success'>✓ Found</span></p>";
    } else {
        echo "<p><strong>{$file}:</strong> <span class='error'>✗ Missing</span></p>";
    }
}

// 4. Test config file
echo "<h2>4. Configuration Test</h2>";
try {
    if (file_exists(__DIR__ . '/config/config.php')) {
        require_once __DIR__ . '/config/config.php';
        echo "<p><span class='success'>✓ Config file loaded successfully</span></p>";
        
        // Test constants
        $constants = ['DB_HOST', 'DB_NAME', 'UPLOAD_DIR', 'TEMP_DIR', 'OUTPUT_DIR'];
        foreach ($constants as $const) {
            if (defined($const)) {
                echo "<p><strong>{$const}:</strong> " . constant($const) . "</p>";
            } else {
                echo "<p><strong>{$const}:</strong> <span class='error'>Not defined</span></p>";
            }
        }
    } else {
        echo "<p><span class='error'>✗ Config file not found</span></p>";
    }
} catch (Exception $e) {
    echo "<p><span class='error'>✗ Config error: " . $e->getMessage() . "</span></p>";
}

// 5. Test includes
echo "<h2>5. Include Files Test</h2>";
try {
    if (file_exists(__DIR__ . '/includes/FileHandler.php')) {
        require_once __DIR__ . '/includes/FileHandler.php';
        echo "<p><span class='success'>✓ FileHandler.php loaded</span></p>";
        
        // Test class instantiation
        $fileHandler = new FileHandler();
        echo "<p><span class='success'>✓ FileHandler class instantiated</span></p>";
    } else {
        echo "<p><span class='error'>✗ FileHandler.php not found</span></p>";
    }
} catch (Exception $e) {
    echo "<p><span class='error'>✗ FileHandler error: " . $e->getMessage() . "</span></p>";
}

try {
    if (file_exists(__DIR__ . '/includes/PDFProcessor.php')) {
        require_once __DIR__ . '/includes/PDFProcessor.php';
        echo "<p><span class='success'>✓ PDFProcessor.php loaded</span></p>";
        
        // Test class instantiation
        $processor = new PDFProcessor();
        echo "<p><span class='success'>✓ PDFProcessor class instantiated</span></p>";
    } else {
        echo "<p><span class='error'>✗ PDFProcessor.php not found</span></p>";
    }
} catch (Exception $e) {
    echo "<p><span class='error'>✗ PDFProcessor error: " . $e->getMessage() . "</span></p>";
}

// 6. Check PHP extensions
echo "<h2>6. PHP Extensions Check</h2>";
$requiredExtensions = ['fileinfo', 'openssl', 'zip', 'json', 'mbstring', 'curl'];
foreach ($requiredExtensions as $ext) {
    if (extension_loaded($ext)) {
        echo "<p><strong>{$ext}:</strong> <span class='success'>✓ Loaded</span></p>";
    } else {
        echo "<p><strong>{$ext}:</strong> <span class='error'>✗ Not loaded</span></p>";
    }
}

// 7. Check external tools
echo "<h2>7. External Tools Check</h2>";
$tools = [
    'Ghostscript' => 'gswin64c --version',
    'LibreOffice' => '"C:\\Program Files\\LibreOffice\\program\\soffice.exe" --version',
    'ImageMagick' => 'convert --version'
];

foreach ($tools as $name => $command) {
    $output = [];
    $returnCode = 0;
    exec($command . ' 2>&1', $output, $returnCode);
    
    if ($returnCode === 0) {
        echo "<p><strong>{$name}:</strong> <span class='success'>✓ Available</span></p>";
        echo "<pre>" . implode("\n", array_slice($output, 0, 2)) . "</pre>";
    } else {
        echo "<p><strong>{$name}:</strong> <span class='warning'>⚠ Not found or not working</span></p>";
    }
}

// 8. Check error logs
echo "<h2>8. Recent Error Logs</h2>";
$errorLogPaths = [
    'PHP Error Log' => ini_get('error_log'),
    'Apache Error Log' => 'C:\\xampp\\apache\\logs\\error.log',
    'Application Log' => __DIR__ . '/logs/error.log'
];

foreach ($errorLogPaths as $name => $logPath) {
    if ($logPath && file_exists($logPath)) {
        echo "<h3>{$name}</h3>";
        $lines = file($logPath);
        $recentLines = array_slice($lines, -10); // Last 10 lines
        echo "<pre>" . htmlspecialchars(implode('', $recentLines)) . "</pre>";
    } else {
        echo "<h3>{$name}</h3>";
        echo "<p><span class='warning'>Log file not found: {$logPath}</span></p>";
    }
}

// 9. Test simple operations
echo "<h2>9. Basic Operations Test</h2>";

// Test directory creation
$testDir = __DIR__ . '/test_temp';
if (!is_dir($testDir)) {
    if (mkdir($testDir, 0755)) {
        echo "<p><span class='success'>✓ Directory creation works</span></p>";
        rmdir($testDir);
    } else {
        echo "<p><span class='error'>✗ Cannot create directories</span></p>";
    }
} else {
    echo "<p><span class='success'>✓ Test directory already exists</span></p>";
}

// Test file writing
$testFile = __DIR__ . '/test_write.txt';
if (file_put_contents($testFile, 'test')) {
    echo "<p><span class='success'>✓ File writing works</span></p>";
    unlink($testFile);
} else {
    echo "<p><span class='error'>✗ Cannot write files</span></p>";
}

echo "<h2>10. Recommendations</h2>";
echo "<ul>";
echo "<li>Check the Apache error log for specific error messages</li>";
echo "<li>Ensure all required directories exist and are writable</li>";
echo "<li>Verify PHP extensions are loaded</li>";
echo "<li>Check file paths in config.php</li>";
echo "<li>Test external tools installation</li>";
echo "</ul>";

echo "<p><strong>Debug completed at:</strong> " . date('Y-m-d H:i:s') . "</p>";
?>
