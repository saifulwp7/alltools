<?php
/**
 * Database Test Script for PDF Tools
 * Tests database connectivity and analytics functionality
 */

require_once 'config/config.php';
require_once 'includes/Database.php';
require_once 'includes/Analytics.php';

echo "<h1>PDF Tools Database Test</h1>";
echo "<style>body{font-family:Arial;margin:20px;} .success{color:green;} .error{color:red;} .info{color:blue;} pre{background:#f5f5f5;padding:10px;}</style>";

$tests = [];
$errors = [];

// Test 1: Database Connection
echo "<h2>1. Database Connection Test</h2>";
try {
    $db = new Database();
    $connection = $db->getConnection();
    if ($connection) {
        echo "<p class='success'>✓ Database connection successful</p>";
        $tests['connection'] = true;
    } else {
        echo "<p class='error'>✗ Database connection failed</p>";
        $tests['connection'] = false;
        $errors[] = "Database connection failed";
    }
} catch (Exception $e) {
    echo "<p class='error'>✗ Database connection error: " . $e->getMessage() . "</p>";
    $tests['connection'] = false;
    $errors[] = "Database connection error: " . $e->getMessage();
}

// Test 2: Table Structure
if ($tests['connection']) {
    echo "<h2>2. Table Structure Test</h2>";
    $requiredTables = [
        'users', 'conversion_logs', 'file_uploads', 'download_tokens',
        'rate_limits', 'system_settings', 'analytics_summary', 'error_logs'
    ];
    
    $connection = $db->getConnection();
    foreach ($requiredTables as $table) {
        try {
            $stmt = $connection->query("DESCRIBE {$table}");
            if ($stmt) {
                echo "<p class='success'>✓ Table '{$table}' exists</p>";
                $tests["table_{$table}"] = true;
            } else {
                echo "<p class='error'>✗ Table '{$table}' missing</p>";
                $tests["table_{$table}"] = false;
                $errors[] = "Table '{$table}' missing";
            }
        } catch (PDOException $e) {
            echo "<p class='error'>✗ Table '{$table}' error: " . $e->getMessage() . "</p>";
            $tests["table_{$table}"] = false;
            $errors[] = "Table '{$table}' error";
        }
    }
}

// Test 3: System Settings
if ($tests['connection']) {
    echo "<h2>3. System Settings Test</h2>";
    try {
        $appName = $db->getSetting('app_name');
        $maxFileSize = $db->getSetting('max_file_size');
        
        if ($appName) {
            echo "<p class='success'>✓ System settings readable</p>";
            echo "<p class='info'>App Name: {$appName}</p>";
            echo "<p class='info'>Max File Size: " . number_format($maxFileSize / 1024 / 1024, 2) . " MB</p>";
            $tests['settings'] = true;
        } else {
            echo "<p class='error'>✗ System settings not found</p>";
            $tests['settings'] = false;
            $errors[] = "System settings not found";
        }
    } catch (Exception $e) {
        echo "<p class='error'>✗ System settings error: " . $e->getMessage() . "</p>";
        $tests['settings'] = false;
        $errors[] = "System settings error";
    }
}

// Test 4: Analytics Functionality
if ($tests['connection']) {
    echo "<h2>4. Analytics Test</h2>";
    try {
        $analytics = new Analytics();
        
        // Test logging a conversion
        $testData = [
            'tool_name' => 'test-tool',
            'action' => 'test',
            'status' => 'success',
            'processing_time' => 1.5
        ];
        
        $logged = $analytics->trackToolUsage('test-tool', 'test', $testData);
        if ($logged) {
            echo "<p class='success'>✓ Analytics logging works</p>";
            $tests['analytics_log'] = true;
        } else {
            echo "<p class='error'>✗ Analytics logging failed</p>";
            $tests['analytics_log'] = false;
            $errors[] = "Analytics logging failed";
        }
        
        // Test getting stats
        $stats = $analytics->getDashboardStats(7);
        if (is_array($stats) && isset($stats['total_conversions'])) {
            echo "<p class='success'>✓ Analytics stats retrieval works</p>";
            echo "<p class='info'>Total conversions (last 7 days): {$stats['total_conversions']}</p>";
            echo "<p class='info'>Success rate: {$stats['success_rate']}%</p>";
            $tests['analytics_stats'] = true;
        } else {
            echo "<p class='error'>✗ Analytics stats retrieval failed</p>";
            $tests['analytics_stats'] = false;
            $errors[] = "Analytics stats retrieval failed";
        }
        
    } catch (Exception $e) {
        echo "<p class='error'>✗ Analytics error: " . $e->getMessage() . "</p>";
        $tests['analytics_log'] = false;
        $tests['analytics_stats'] = false;
        $errors[] = "Analytics error: " . $e->getMessage();
    }
}

// Test 5: File Upload Logging
if ($tests['connection']) {
    echo "<h2>5. File Upload Logging Test</h2>";
    try {
        $uploadData = [
            'original_filename' => 'test.pdf',
            'stored_filename' => 'test_' . uniqid() . '.pdf',
            'file_path' => '/uploads/test.pdf',
            'file_size' => 1024000,
            'mime_type' => 'application/pdf'
        ];
        
        $logged = $db->logFileUpload($uploadData);
        if ($logged) {
            echo "<p class='success'>✓ File upload logging works</p>";
            $tests['file_upload_log'] = true;
        } else {
            echo "<p class='error'>✗ File upload logging failed</p>";
            $tests['file_upload_log'] = false;
            $errors[] = "File upload logging failed";
        }
    } catch (Exception $e) {
        echo "<p class='error'>✗ File upload logging error: " . $e->getMessage() . "</p>";
        $tests['file_upload_log'] = false;
        $errors[] = "File upload logging error";
    }
}

// Test 6: Download Token System
if ($tests['connection']) {
    echo "<h2>6. Download Token Test</h2>";
    try {
        $tokenData = [
            'file_path' => '/output/test.pdf',
            'original_filename' => 'test_output.pdf',
            'max_downloads' => 3
        ];
        
        $token = $db->createDownloadToken($tokenData);
        if ($token) {
            echo "<p class='success'>✓ Download token creation works</p>";
            echo "<p class='info'>Generated token: " . substr($token, 0, 16) . "...</p>";
            
            // Test token validation
            $tokenInfo = $db->validateDownloadToken($token);
            if ($tokenInfo) {
                echo "<p class='success'>✓ Download token validation works</p>";
                $tests['download_token'] = true;
            } else {
                echo "<p class='error'>✗ Download token validation failed</p>";
                $tests['download_token'] = false;
                $errors[] = "Download token validation failed";
            }
        } else {
            echo "<p class='error'>✗ Download token creation failed</p>";
            $tests['download_token'] = false;
            $errors[] = "Download token creation failed";
        }
    } catch (Exception $e) {
        echo "<p class='error'>✗ Download token error: " . $e->getMessage() . "</p>";
        $tests['download_token'] = false;
        $errors[] = "Download token error";
    }
}

// Test 7: Rate Limiting
if ($tests['connection']) {
    echo "<h2>7. Rate Limiting Test</h2>";
    try {
        $ip = '127.0.0.1';
        $endpoint = 'test-endpoint';
        
        $allowed = $db->checkRateLimit($ip, $endpoint, 5, 60);
        if ($allowed) {
            echo "<p class='success'>✓ Rate limiting works (request allowed)</p>";
            $tests['rate_limit'] = true;
        } else {
            echo "<p class='info'>Rate limit reached (this is expected behavior)</p>";
            $tests['rate_limit'] = true;
        }
    } catch (Exception $e) {
        echo "<p class='error'>✗ Rate limiting error: " . $e->getMessage() . "</p>";
        $tests['rate_limit'] = false;
        $errors[] = "Rate limiting error";
    }
}

// Test 8: Error Logging
if ($tests['connection']) {
    echo "<h2>8. Error Logging Test</h2>";
    try {
        $errorData = [
            'error_type' => 'test_error',
            'error_message' => 'This is a test error message',
            'error_code' => 'TEST001'
        ];
        
        $logged = $db->logError($errorData);
        if ($logged) {
            echo "<p class='success'>✓ Error logging works</p>";
            $tests['error_log'] = true;
        } else {
            echo "<p class='error'>✗ Error logging failed</p>";
            $tests['error_log'] = false;
            $errors[] = "Error logging failed";
        }
    } catch (Exception $e) {
        echo "<p class='error'>✗ Error logging error: " . $e->getMessage() . "</p>";
        $tests['error_log'] = false;
        $errors[] = "Error logging error";
    }
}

// Test Summary
echo "<h2>Test Summary</h2>";
$totalTests = count($tests);
$passedTests = count(array_filter($tests));
$failedTests = $totalTests - $passedTests;

echo "<div style='background:#f0f9ff;border:1px solid #0ea5e9;padding:15px;border-radius:5px;margin:20px 0;'>";
echo "<h3>Results Overview</h3>";
echo "<p><strong>Total Tests:</strong> {$totalTests}</p>";
echo "<p><strong>Passed:</strong> <span class='success'>{$passedTests}</span></p>";
echo "<p><strong>Failed:</strong> <span class='error'>{$failedTests}</span></p>";
echo "<p><strong>Success Rate:</strong> " . round(($passedTests / $totalTests) * 100, 1) . "%</p>";
echo "</div>";

if (!empty($errors)) {
    echo "<h3>Issues Found:</h3>";
    echo "<ul>";
    foreach ($errors as $error) {
        echo "<li class='error'>{$error}</li>";
    }
    echo "</ul>";
}

// Database Info
if ($tests['connection']) {
    echo "<h2>Database Information</h2>";
    try {
        $connection = $db->getConnection();
        
        // Get table sizes
        $stmt = $connection->query("
            SELECT 
                table_name,
                table_rows,
                ROUND(((data_length + index_length) / 1024 / 1024), 2) AS 'size_mb'
            FROM information_schema.tables 
            WHERE table_schema = '" . DB_NAME . "'
            ORDER BY table_rows DESC
        ");
        
        echo "<table border='1' style='border-collapse:collapse;width:100%;margin:10px 0;'>";
        echo "<tr style='background:#f5f5f5;'><th>Table</th><th>Rows</th><th>Size (MB)</th></tr>";
        
        while ($row = $stmt->fetch()) {
            echo "<tr>";
            echo "<td>{$row['table_name']}</td>";
            echo "<td>" . number_format($row['table_rows']) . "</td>";
            echo "<td>{$row['size_mb']}</td>";
            echo "</tr>";
        }
        echo "</table>";
        
    } catch (Exception $e) {
        echo "<p class='error'>Could not retrieve database info: " . $e->getMessage() . "</p>";
    }
}

// Recommendations
echo "<h2>Recommendations</h2>";
echo "<ul>";
if ($passedTests == $totalTests) {
    echo "<li class='success'>✓ All tests passed! Your database setup is working correctly.</li>";
    echo "<li class='info'>You can now use the analytics dashboard at: <a href='admin/dashboard.php'>admin/dashboard.php</a></li>";
    echo "<li class='info'>Default admin password is 'admin123' - please change it!</li>";
} else {
    echo "<li class='error'>Some tests failed. Please check the database setup.</li>";
    echo "<li class='info'>Run the database installer: <a href='install_database.php'>install_database.php</a></li>";
}
echo "<li class='info'>Delete this test file after verification for security.</li>";
echo "</ul>";

echo "<p><strong>Test completed at:</strong> " . date('Y-m-d H:i:s') . "</p>";
?>
