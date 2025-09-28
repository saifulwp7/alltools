<?php
/**
 * Quick Fix Script for PDF Tools Requirements
 * This script helps diagnose and fix common setup issues
 */

echo "<html><head><title>PDF Tools - Requirements Fix</title>";
echo "<style>body{font-family:Arial,sans-serif;margin:40px;} .error{color:red;} .warning{color:orange;} .success{color:green;} .info{color:blue;} pre{background:#f5f5f5;padding:10px;border-radius:5px;}</style></head><body>";

echo "<h1>🔧 PDF Tools - System Requirements Fix</h1>";

// Check PHP version
echo "<h2>PHP Information</h2>";
echo "<p><strong>PHP Version:</strong> " . PHP_VERSION . "</p>";
echo "<p><strong>PHP INI File:</strong> " . php_ini_loaded_file() . "</p>";

// Check extensions
echo "<h2>PHP Extensions Status</h2>";
$extensions = [
    'zip' => 'CRITICAL - Required for file operations',
    'gd' => 'Recommended - For image processing',
    'imagick' => 'Optional - Better image processing',
    'fileinfo' => 'Required - File type detection',
    'openssl' => 'Required - Security functions',
    'json' => 'Required - Data handling',
    'mbstring' => 'Required - String handling'
];

foreach ($extensions as $ext => $description) {
    $loaded = extension_loaded($ext);
    $class = $loaded ? 'success' : ($ext === 'zip' || $ext === 'fileinfo' || $ext === 'openssl' || $ext === 'json' || $ext === 'mbstring' ? 'error' : 'warning');
    echo "<p class='{$class}'>📦 <strong>{$ext}:</strong> " . ($loaded ? '✅ Loaded' : '❌ Not loaded') . " - {$description}</p>";
}

// Check external tools
echo "<h2>External Tools Check</h2>";
$tools = [
    'gs' => 'Ghostscript - PDF operations',
    'gswin64c' => 'Ghostscript (Windows 64-bit)',
    'gswin32c' => 'Ghostscript (Windows 32-bit)', 
    'convert' => 'ImageMagick - Image processing',
    'libreoffice' => 'LibreOffice - Document conversion',
    'soffice' => 'LibreOffice (alternative command)'
];

foreach ($tools as $command => $description) {
    $output = [];
    $returnCode = 0;
    
    // Try to execute the command
    exec("{$command} --version 2>&1", $output, $returnCode);
    
    $found = $returnCode === 0 && !empty($output);
    $class = $found ? 'success' : 'warning';
    
    echo "<p class='{$class}'>🔧 <strong>{$command}:</strong> " . ($found ? '✅ Available' : '❌ Not found') . " - {$description}</p>";
    
    if ($found && !empty($output[0])) {
        echo "<pre style='margin-left:20px; font-size:12px;'>" . htmlspecialchars($output[0]) . "</pre>";
    }
}

// Directory permissions check
echo "<h2>Directory Permissions</h2>";
$directories = ['uploads', 'temp', 'output', 'logs', 'config'];

foreach ($directories as $dir) {
    if (!is_dir($dir)) {
        $created = mkdir($dir, 0755, true);
        echo "<p class='" . ($created ? 'success' : 'error') . "'>📁 <strong>{$dir}:</strong> " . ($created ? '✅ Created' : '❌ Failed to create') . "</p>";
    } else {
        $writable = is_writable($dir);
        echo "<p class='" . ($writable ? 'success' : 'error') . "'>📁 <strong>{$dir}:</strong> " . ($writable ? '✅ Writable' : '❌ Not writable') . "</p>";
    }
}

// Quick fixes section
echo "<h2>🚀 Quick Fixes</h2>";

// PHP.ini location and ZIP extension fix
echo "<h3>1. Enable ZIP Extension</h3>";
$phpIni = php_ini_loaded_file();
if ($phpIni && file_exists($phpIni)) {
    echo "<p class='info'>📝 Your php.ini file is located at: <code>{$phpIni}</code></p>";
    
    if (!extension_loaded('zip')) {
        echo "<div style='background:#fff3cd;padding:15px;border-radius:5px;margin:10px 0;'>";
        echo "<h4>To enable ZIP extension:</h4>";
        echo "<ol>";
        echo "<li>Open <code>{$phpIni}</code> in a text editor</li>";
        echo "<li>Find the line <code>;extension=zip</code></li>";
        echo "<li>Remove the semicolon to make it: <code>extension=zip</code></li>";
        echo "<li>Save the file</li>";
        echo "<li>Restart Apache in XAMPP Control Panel</li>";
        echo "</ol>";
        echo "</div>";
    }
} else {
    echo "<p class='error'>❌ Could not locate php.ini file</p>";
}

// External tools installation
echo "<h3>2. Install External Tools</h3>";
echo "<div style='background:#e7f3ff;padding:15px;border-radius:5px;margin:10px 0;'>";
echo "<h4>For Windows (using Chocolatey - recommended):</h4>";
echo "<pre>choco install ghostscript libreoffice imagemagick</pre>";

echo "<h4>Manual Downloads:</h4>";
echo "<ul>";
echo "<li><strong>Ghostscript:</strong> <a href='https://www.ghostscript.com/download/gsdnld.html' target='_blank'>Download here</a></li>";
echo "<li><strong>LibreOffice:</strong> <a href='https://www.libreoffice.org/download/download/' target='_blank'>Download here</a></li>";
echo "<li><strong>ImageMagick:</strong> <a href='https://imagemagick.org/script/download.php#windows' target='_blank'>Download here</a></li>";
echo "</ul>";
echo "</div>";

// Configuration with full paths
echo "<h3>3. Alternative Configuration</h3>";
echo "<p>If you can't add tools to PATH, you can use full paths in configuration:</p>";
echo "<pre>";
echo "// In config/config.php:\n";
echo "define('GHOSTSCRIPT_PATH', 'C:\\\\Program Files\\\\gs\\\\gs9.56.1\\\\bin\\\\gswin64c.exe');\n";
echo "define('LIBREOFFICE_PATH', 'C:\\\\Program Files\\\\LibreOffice\\\\program\\\\soffice.exe');\n";
echo "define('IMAGEMAGICK_PATH', 'C:\\\\Program Files\\\\ImageMagick-7.1.0-Q16\\\\convert.exe');";
echo "</pre>";

// Test configuration
echo "<h2>🧪 Test Your Configuration</h2>";
echo "<p>After making changes:</p>";
echo "<ol>";
echo "<li>Restart Apache in XAMPP Control Panel</li>";
echo "<li><a href='install.php'>Re-run the installer</a></li>";
echo "<li><a href='index.php'>Test the main application</a></li>";
echo "</ol>";

// System info
echo "<h2>📊 System Information</h2>";
echo "<pre>";
echo "Operating System: " . PHP_OS . "\n";
echo "Server Software: " . $_SERVER['SERVER_SOFTWARE'] . "\n";
echo "Document Root: " . $_SERVER['DOCUMENT_ROOT'] . "\n";
echo "PHP Memory Limit: " . ini_get('memory_limit') . "\n";
echo "Upload Max Size: " . ini_get('upload_max_filesize') . "\n";
echo "Post Max Size: " . ini_get('post_max_size') . "\n";
echo "Max Execution Time: " . ini_get('max_execution_time') . " seconds\n";
echo "</pre>";

echo "<hr>";
echo "<p><a href='install.php'>← Back to Installer</a> | <a href='index.php'>Go to Application →</a></p>";
echo "</body></html>";
?>
