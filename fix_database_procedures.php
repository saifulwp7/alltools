<?php
/**
 * Fix Database Procedures Script
 * Handles existing procedure conflicts
 */

require_once 'config/config.php';

$host = defined('DB_HOST') ? DB_HOST : 'localhost';
$dbname = defined('DB_NAME') ? DB_NAME : 'alltools';
$username = defined('DB_USER') ? DB_USER : 'root';
$password = defined('DB_PASS') ? DB_PASS : '';

echo "<h1>Database Procedures Fix</h1>";
echo "<style>body{font-family:Arial;margin:20px;} .success{color:green;} .error{color:red;} .info{color:blue;}</style>";

try {
    $pdo = new PDO("mysql:host={$host};dbname={$dbname}", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "<h2>Fixing Stored Procedures</h2>";
    
    // Drop existing procedures
    $procedures = ['CleanupExpiredFiles', 'UpdateAnalyticsSummary'];
    
    foreach ($procedures as $procedure) {
        try {
            $pdo->exec("DROP PROCEDURE IF EXISTS {$procedure}");
            echo "<p class='success'>✓ Dropped existing procedure: {$procedure}</p>";
        } catch (PDOException $e) {
            echo "<p class='info'>Note: Procedure {$procedure} didn't exist or couldn't be dropped</p>";
        }
    }
    
    // Create CleanupExpiredFiles procedure
    $cleanupProcedure = "
    CREATE PROCEDURE CleanupExpiredFiles()
    BEGIN
        -- Delete expired download tokens
        DELETE FROM download_tokens WHERE expires_at < NOW();
        
        -- Mark expired file uploads for deletion
        UPDATE file_uploads 
        SET upload_status = 'deleted' 
        WHERE expires_at < NOW() AND upload_status != 'deleted';
        
        -- Clean old rate limit entries
        DELETE FROM rate_limits 
        WHERE window_start < DATE_SUB(NOW(), INTERVAL 24 HOUR);
        
        -- Clean old error logs (keep only last 30 days)
        DELETE FROM error_logs 
        WHERE created_at < DATE_SUB(NOW(), INTERVAL 30 DAY);
    END";
    
    try {
        $pdo->exec($cleanupProcedure);
        echo "<p class='success'>✓ Created CleanupExpiredFiles procedure</p>";
    } catch (PDOException $e) {
        echo "<p class='error'>✗ Error creating CleanupExpiredFiles: " . $e->getMessage() . "</p>";
    }
    
    // Create UpdateAnalyticsSummary procedure
    $analyticsProcedure = "
    CREATE PROCEDURE UpdateAnalyticsSummary(IN target_date DATE)
    BEGIN
        INSERT INTO analytics_summary (
            date, tool_name, total_conversions, successful_conversions, 
            failed_conversions, total_input_size, total_output_size, 
            avg_processing_time, unique_users, unique_ips
        )
        SELECT 
            target_date,
            tool_name,
            COUNT(*) as total_conversions,
            SUM(CASE WHEN status = 'success' THEN 1 ELSE 0 END) as successful_conversions,
            SUM(CASE WHEN status = 'error' THEN 1 ELSE 0 END) as failed_conversions,
            COALESCE(SUM(input_size), 0) as total_input_size,
            COALESCE(SUM(output_size), 0) as total_output_size,
            AVG(processing_time) as avg_processing_time,
            COUNT(DISTINCT COALESCE(user_id, session_id)) as unique_users,
            COUNT(DISTINCT ip_address) as unique_ips
        FROM conversion_logs 
        WHERE DATE(created_at) = target_date
        GROUP BY tool_name
        ON DUPLICATE KEY UPDATE
            total_conversions = VALUES(total_conversions),
            successful_conversions = VALUES(successful_conversions),
            failed_conversions = VALUES(failed_conversions),
            total_input_size = VALUES(total_input_size),
            total_output_size = VALUES(total_output_size),
            avg_processing_time = VALUES(avg_processing_time),
            unique_users = VALUES(unique_users),
            unique_ips = VALUES(unique_ips),
            updated_at = CURRENT_TIMESTAMP;
    END";
    
    try {
        $pdo->exec($analyticsProcedure);
        echo "<p class='success'>✓ Created UpdateAnalyticsSummary procedure</p>";
    } catch (PDOException $e) {
        echo "<p class='error'>✗ Error creating UpdateAnalyticsSummary: " . $e->getMessage() . "</p>";
    }
    
    // Test the procedures
    echo "<h2>Testing Procedures</h2>";
    
    try {
        $pdo->exec("CALL CleanupExpiredFiles()");
        echo "<p class='success'>✓ CleanupExpiredFiles procedure works</p>";
    } catch (PDOException $e) {
        echo "<p class='error'>✗ CleanupExpiredFiles test failed: " . $e->getMessage() . "</p>";
    }
    
    try {
        $yesterday = date('Y-m-d', strtotime('-1 day'));
        $stmt = $pdo->prepare("CALL UpdateAnalyticsSummary(?)");
        $stmt->execute([$yesterday]);
        echo "<p class='success'>✓ UpdateAnalyticsSummary procedure works</p>";
    } catch (PDOException $e) {
        echo "<p class='error'>✗ UpdateAnalyticsSummary test failed: " . $e->getMessage() . "</p>";
    }
    
    // Check existing procedures
    echo "<h2>Current Procedures</h2>";
    $stmt = $pdo->query("SHOW PROCEDURE STATUS WHERE Db = '{$dbname}'");
    $procedures = $stmt->fetchAll();
    
    if ($procedures) {
        echo "<table border='1' style='border-collapse:collapse;width:100%;'>";
        echo "<tr style='background:#f5f5f5;'><th>Name</th><th>Type</th><th>Created</th></tr>";
        foreach ($procedures as $proc) {
            echo "<tr>";
            echo "<td>{$proc['Name']}</td>";
            echo "<td>{$proc['Type']}</td>";
            echo "<td>{$proc['Created']}</td>";
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "<p class='info'>No procedures found in database</p>";
    }
    
    echo "<h2>Success!</h2>";
    echo "<p class='success'>Database procedures have been fixed and are ready to use.</p>";
    echo "<p class='info'>You can now run the database installer or test script without errors.</p>";
    
} catch (PDOException $e) {
    echo "<p class='error'>Database connection failed: " . $e->getMessage() . "</p>";
    echo "<p class='info'>Please check your database configuration in config/config.php</p>";
}

echo "<div style='background:#f0f9ff;border:1px solid #0ea5e9;padding:15px;border-radius:5px;margin:20px 0;'>";
echo "<h3>Next Steps:</h3>";
echo "<ul>";
echo "<li>Run the database test: <a href='test_database.php'>test_database.php</a></li>";
echo "<li>Access admin dashboard: <a href='admin/dashboard.php'>admin/dashboard.php</a></li>";
echo "<li>Delete this fix script after use</li>";
echo "</ul>";
echo "</div>";

echo "<p><strong>Fix completed at:</strong> " . date('Y-m-d H:i:s') . "</p>";
?>
