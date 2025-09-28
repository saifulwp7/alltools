<?php
/**
 * LibreOffice Test Script
 * This script tests if LibreOffice is properly installed and accessible
 */

echo "<html><head><title>LibreOffice Test</title>";
echo "<style>body{font-family:Arial,sans-serif;margin:40px;} .error{color:red;} .success{color:green;} .info{color:blue;} pre{background:#f5f5f5;padding:10px;border-radius:5px;}</style></head><body>";

echo "<h1>🔧 LibreOffice Installation Test</h1>";

// Test different LibreOffice paths
$libreofficePaths = [
    'libreoffice',
    'soffice',
    'C:\\Program Files\\LibreOffice\\program\\soffice.exe',
    'C:\\Program Files (x86)\\LibreOffice\\program\\soffice.exe',
    '"C:\\Program Files\\LibreOffice\\program\\soffice.exe"',
    '"C:\\Program Files (x86)\\LibreOffice\\program\\soffice.exe"'
];

echo "<h2>Testing LibreOffice Paths</h2>";

$workingPath = null;

foreach ($libreofficePaths as $path) {
    echo "<p><strong>Testing:</strong> <code>{$path}</code></p>";
    
    $output = [];
    $returnCode = 0;
    
    // Test version command
    exec("{$path} --version 2>&1", $output, $returnCode);
    
    if ($returnCode === 0 && !empty($output)) {
        echo "<p class='success'>✅ <strong>SUCCESS!</strong> LibreOffice found</p>";
        echo "<pre>" . htmlspecialchars(implode("\n", $output)) . "</pre>";
        $workingPath = $path;
        break;
    } else {
        echo "<p class='error'>❌ Not found or not working</p>";
        if (!empty($output)) {
            echo "<pre style='color:red;'>" . htmlspecialchars(implode("\n", $output)) . "</pre>";
        }
    }
    echo "<hr>";
}

if ($workingPath) {
    echo "<div style='background:#d4edda;padding:15px;border-radius:5px;margin:20px 0;'>";
    echo "<h3>🎉 LibreOffice Configuration</h3>";
    echo "<p>Use this path in your configuration:</p>";
    echo "<pre>define('LIBREOFFICE_PATH', '{$workingPath}');</pre>";
    echo "</div>";
    
    // Test headless conversion
    echo "<h2>Testing Headless Mode</h2>";
    echo "<p>Testing if LibreOffice can run in headless mode (required for web server)...</p>";
    
    $output = [];
    $returnCode = 0;
    exec("{$workingPath} --headless --help 2>&1", $output, $returnCode);
    
    if ($returnCode === 0) {
        echo "<p class='success'>✅ Headless mode supported</p>";
    } else {
        echo "<p class='error'>❌ Headless mode issue</p>";
        echo "<pre style='color:red;'>" . htmlspecialchars(implode("\n", $output)) . "</pre>";
    }
    
} else {
    echo "<div style='background:#f8d7da;padding:15px;border-radius:5px;margin:20px 0;'>";
    echo "<h3>❌ LibreOffice Not Found</h3>";
    echo "<p>LibreOffice is not installed or not accessible. Please install it:</p>";
    echo "<ul>";
    echo "<li><strong>Download:</strong> <a href='https://www.libreoffice.org/download/download/' target='_blank'>https://www.libreoffice.org/download/download/</a></li>";
    echo "<li><strong>Chocolatey:</strong> <code>choco install libreoffice</code></li>";
    echo "<li><strong>Winget:</strong> <code>winget install TheDocumentFoundation.LibreOffice</code></li>";
    echo "</ul>";
    echo "</div>";
}

// Check if LibreOffice processes are running
echo "<h2>Process Check</h2>";
$output = [];
exec('tasklist /FI "IMAGENAME eq soffice*" 2>&1', $output);

if (count($output) > 3) { // More than header lines
    echo "<p class='info'>ℹ️ LibreOffice processes are currently running:</p>";
    echo "<pre>" . htmlspecialchars(implode("\n", $output)) . "</pre>";
    echo "<p class='info'>💡 You may need to close LibreOffice completely for web conversion to work properly.</p>";
} else {
    echo "<p class='success'>✅ No LibreOffice processes running</p>";
}

// System information
echo "<h2>System Information</h2>";
echo "<pre>";
echo "Operating System: " . PHP_OS . "\n";
echo "PHP Version: " . PHP_VERSION . "\n";
echo "Current Working Directory: " . getcwd() . "\n";
echo "PATH Environment: " . (getenv('PATH') ? 'Available' : 'Not available') . "\n";
echo "</pre>";

echo "<hr>";
echo "<p><a href='fix_requirements.php'>← Back to Requirements Check</a> | <a href='install.php'>Go to Installer →</a></p>";
echo "</body></html>";
?>
