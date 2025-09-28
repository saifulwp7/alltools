<?php
/**
 * Ghostscript Test Script
 * This script tests if Ghostscript is properly installed and accessible
 */

echo "<html><head><title>Ghostscript Test</title>";
echo "<style>body{font-family:Arial,sans-serif;margin:40px;} .error{color:red;} .success{color:green;} .info{color:blue;} .warning{color:orange;} pre{background:#f5f5f5;padding:10px;border-radius:5px;}</style></head><body>";

echo "<h1>👻 Ghostscript Installation Test</h1>";

// Test different Ghostscript paths
$ghostscriptPaths = [
    'gs',
    'gswin64c',
    'gswin32c',
    'C:\\Program Files\\gs\\gs10.02.1\\bin\\gswin64c.exe',
    'C:\\Program Files\\gs\\gs10.01.2\\bin\\gswin64c.exe',
    'C:\\Program Files\\gs\\gs10.00.0\\bin\\gswin64c.exe',
    'C:\\Program Files\\gs\\gs9.56.1\\bin\\gswin64c.exe',
    'C:\\Program Files (x86)\\gs\\gs9.56.1\\bin\\gswin32c.exe',
    '"C:\\Program Files\\gs\\gs10.02.1\\bin\\gswin64c.exe"',
    '"C:\\Program Files\\gs\\gs9.56.1\\bin\\gswin64c.exe"'
];

echo "<h2>Testing Ghostscript Paths</h2>";

$workingPath = null;
$gsVersion = null;

foreach ($ghostscriptPaths as $path) {
    echo "<p><strong>Testing:</strong> <code>{$path}</code></p>";
    
    $output = [];
    $returnCode = 0;
    
    // Test version command
    exec("{$path} --version 2>&1", $output, $returnCode);
    
    if ($returnCode === 0 && !empty($output)) {
        echo "<p class='success'>✅ <strong>SUCCESS!</strong> Ghostscript found</p>";
        echo "<pre>" . htmlspecialchars(implode("\n", $output)) . "</pre>";
        $workingPath = $path;
        $gsVersion = trim($output[0]);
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
    echo "<h3>🎉 Ghostscript Configuration</h3>";
    echo "<p><strong>Version:</strong> {$gsVersion}</p>";
    echo "<p>Use this path in your configuration:</p>";
    echo "<pre>define('GHOSTSCRIPT_PATH', '{$workingPath}');</pre>";
    echo "</div>";
    
    // Test PDF operations
    echo "<h2>Testing PDF Operations</h2>";
    
    // Test help command
    echo "<h3>Available Devices Test</h3>";
    $output = [];
    exec("{$workingPath} -h 2>&1", $output, $returnCode);
    
    if ($returnCode === 0) {
        echo "<p class='success'>✅ Help command works</p>";
        
        // Look for PDF devices
        $pdfDevices = [];
        foreach ($output as $line) {
            if (strpos($line, 'pdfwrite') !== false || strpos($line, 'pdf') !== false) {
                $pdfDevices[] = $line;
            }
        }
        
        if (!empty($pdfDevices)) {
            echo "<p class='success'>✅ PDF devices available:</p>";
            echo "<pre>" . htmlspecialchars(implode("\n", $pdfDevices)) . "</pre>";
        }
    } else {
        echo "<p class='warning'>⚠️ Help command issue</p>";
    }
    
    // Test basic PDF creation
    echo "<h3>PDF Creation Test</h3>";
    $testCommand = "{$workingPath} -dNOPAUSE -dBATCH -dSAFER -sDEVICE=pdfwrite -sOutputFile=test_output.pdf -c \"72 720 moveto (Hello Ghostscript!) show showpage\"";
    
    $output = [];
    exec($testCommand . " 2>&1", $output, $returnCode);
    
    if ($returnCode === 0) {
        echo "<p class='success'>✅ PDF creation test passed</p>";
        if (file_exists('test_output.pdf')) {
            echo "<p class='info'>📄 Test PDF created successfully</p>";
            unlink('test_output.pdf'); // Clean up
        }
    } else {
        echo "<p class='error'>❌ PDF creation test failed</p>";
        echo "<pre style='color:red;'>" . htmlspecialchars(implode("\n", $output)) . "</pre>";
    }
    
} else {
    echo "<div style='background:#f8d7da;padding:15px;border-radius:5px;margin:20px 0;'>";
    echo "<h3>❌ Ghostscript Not Found</h3>";
    echo "<p>Ghostscript is not installed or not accessible. Please install it:</p>";
    echo "<ul>";
    echo "<li><strong>Download:</strong> <a href='https://www.ghostscript.com/download/gsdnld.html' target='_blank'>https://www.ghostscript.com/download/gsdnld.html</a></li>";
    echo "<li><strong>Chocolatey:</strong> <code>choco install ghostscript</code></li>";
    echo "<li><strong>Winget:</strong> <code>winget install ArtifexSoftware.GhostScript</code></li>";
    echo "</ul>";
    echo "</div>";
}

// Check system PATH
echo "<h2>System PATH Check</h2>";
$pathEnv = getenv('PATH');
if ($pathEnv) {
    $paths = explode(';', $pathEnv);
    $gsPaths = array_filter($paths, function($path) {
        return stripos($path, 'gs') !== false || stripos($path, 'ghostscript') !== false;
    });
    
    if (!empty($gsPaths)) {
        echo "<p class='success'>✅ Ghostscript paths found in system PATH:</p>";
        echo "<pre>" . htmlspecialchars(implode("\n", $gsPaths)) . "</pre>";
    } else {
        echo "<p class='warning'>⚠️ No Ghostscript paths found in system PATH</p>";
        echo "<p class='info'>💡 You may need to add Ghostscript to your PATH or use full path in configuration</p>";
    }
} else {
    echo "<p class='error'>❌ Could not read system PATH</p>";
}

// Installation instructions
echo "<h2>📋 Installation Instructions</h2>";
echo "<div style='background:#e7f3ff;padding:15px;border-radius:5px;'>";
echo "<h3>If Ghostscript is not installed:</h3>";
echo "<ol>";
echo "<li><strong>Download:</strong> Go to <a href='https://www.ghostscript.com/download/gsdnld.html' target='_blank'>Ghostscript Downloads</a></li>";
echo "<li><strong>Choose:</strong> GPL Ghostscript (latest version)</li>";
echo "<li><strong>Select:</strong> Windows 64-bit or 32-bit based on your system</li>";
echo "<li><strong>Install:</strong> Run the installer with default settings</li>";
echo "<li><strong>Test:</strong> Refresh this page to test the installation</li>";
echo "</ol>";
echo "</div>";

echo "<hr>";
echo "<p><a href='fix_requirements.php'>← Back to Requirements Check</a> | <a href='test_libreoffice.php'>Test LibreOffice →</a></p>";
echo "</body></html>";
?>
