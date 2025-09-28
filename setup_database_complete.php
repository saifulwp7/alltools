<?php
/**
 * Complete Database Setup Script for PDF Tools
 * Handles all database setup issues including event scheduler
 */

$errors = [];
$success = [];
$warnings = [];

// Database configuration
$host = 'localhost';
$username = 'root';
$password = '';
$database = 'alltools';

echo "<h1>Complete Database Setup for PDF Tools</h1>";
echo "<style>body{font-family:Arial;margin:20px;} .success{color:green;} .error{color:red;} .warning{color:orange;} .info{color:blue;}</style>";

try {
    // Step 1: Connect to MySQL server (without database)
    echo "<h2>Step 1: Connecting to MySQL Server</h2>";
    $pdo = new PDO("mysql:host={$host}", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "<p class='success'>✓ Connected to MySQL server</p>";
    
    // Step 2: Create database
    echo "<h2>Step 2: Creating Database</h2>";
    $pdo->exec("CREATE DATABASE IF NOT EXISTS {$database}");
    echo "<p class='success'>✓ Database '{$database}' created/verified</p>";
    
    // Step 3: Select database
    echo "<h2>Step 3: Selecting Database</h2>";
    $pdo->exec("USE {$database}");
    $result = $pdo->query("SELECT DATABASE() as current_db")->fetch();
    if ($result['current_db'] === $database) {
        echo "<p class='success'>✓ Database '{$database}' selected successfully</p>";
    } else {
        echo "<p class='error'>✗ Failed to select database</p>";
        $errors[] = "Database selection failed";
    }
    
    // Step 4: Check event scheduler status
    echo "<h2>Step 4: Checking Event Scheduler</h2>";
    try {
        $result = $pdo->query("SHOW VARIABLES LIKE 'event_scheduler'")->fetch();
        if ($result && $result['Value'] === 'ON') {
            echo "<p class='success'>✓ Event scheduler is enabled</p>";
            $eventSchedulerEnabled = true;
        } else {
            echo "<p class='warning'>⚠ Event scheduler is disabled</p>";
            echo "<p class='info'>Attempting to enable event scheduler...</p>";
            
            try {
                $pdo->exec("SET GLOBAL event_scheduler = ON");
                echo "<p class='success'>✓ Event scheduler enabled successfully</p>";
                $eventSchedulerEnabled = true;
            } catch (PDOException $e) {
                echo "<p class='warning'>⚠ Could not enable event scheduler: " . $e->getMessage() . "</p>";
                echo "<p class='info'>This is not critical - automated cleanup will be disabled</p>";
                $warnings[] = "Event scheduler could not be enabled - automated cleanup disabled";
                $eventSchedulerEnabled = false;
            }
        }
    } catch (PDOException $e) {
        echo "<p class='warning'>⚠ Could not check event scheduler status</p>";
        $eventSchedulerEnabled = false;
    }
    
    // Step 5: Create tables
    echo "<h2>Step 5: Creating Tables</h2>";
    $tables = [
        'users' => "CREATE TABLE IF NOT EXISTS users (
            id INT PRIMARY KEY AUTO_INCREMENT,
            email VARCHAR(255) UNIQUE,
            password_hash VARCHAR(255),
            name VARCHAR(100),
            role ENUM('user', 'admin') DEFAULT 'user',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            last_login TIMESTAMP NULL,
            is_active BOOLEAN DEFAULT TRUE
        )",
        
        'conversion_logs' => "CREATE TABLE IF NOT EXISTS conversion_logs (
            id INT PRIMARY KEY AUTO_INCREMENT,
            user_id INT NULL,
            session_id VARCHAR(128),
            ip_address VARCHAR(45),
            user_agent TEXT,
            tool_name VARCHAR(50) NOT NULL,
            action VARCHAR(50) NOT NULL,
            input_filename VARCHAR(255),
            output_filename VARCHAR(255),
            input_size BIGINT,
            output_size BIGINT,
            processing_time DECIMAL(10,3),
            status ENUM('success', 'error', 'processing') DEFAULT 'processing',
            error_message TEXT NULL,
            metadata JSON,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            INDEX idx_tool_name (tool_name),
            INDEX idx_created_at (created_at),
            INDEX idx_status (status),
            INDEX idx_ip_address (ip_address)
        )",
        
        'file_uploads' => "CREATE TABLE IF NOT EXISTS file_uploads (
            id INT PRIMARY KEY AUTO_INCREMENT,
            user_id INT NULL,
            session_id VARCHAR(128),
            original_filename VARCHAR(255) NOT NULL,
            stored_filename VARCHAR(255) NOT NULL,
            file_path VARCHAR(500) NOT NULL,
            file_size BIGINT NOT NULL,
            mime_type VARCHAR(100),
            file_hash VARCHAR(64),
            upload_status ENUM('uploaded', 'processing', 'processed', 'error', 'deleted') DEFAULT 'uploaded',
            expires_at TIMESTAMP,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            INDEX idx_session_id (session_id),
            INDEX idx_expires_at (expires_at),
            INDEX idx_upload_status (upload_status)
        )",
        
        'download_tokens' => "CREATE TABLE IF NOT EXISTS download_tokens (
            id INT PRIMARY KEY AUTO_INCREMENT,
            token VARCHAR(64) UNIQUE NOT NULL,
            user_id INT NULL,
            session_id VARCHAR(128),
            file_path VARCHAR(500) NOT NULL,
            original_filename VARCHAR(255) NOT NULL,
            download_count INT DEFAULT 0,
            max_downloads INT DEFAULT 5,
            expires_at TIMESTAMP NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            INDEX idx_token (token),
            INDEX idx_expires_at (expires_at),
            INDEX idx_session_id (session_id)
        )",
        
        'rate_limits' => "CREATE TABLE IF NOT EXISTS rate_limits (
            id INT PRIMARY KEY AUTO_INCREMENT,
            ip_address VARCHAR(45) NOT NULL,
            endpoint VARCHAR(100),
            request_count INT DEFAULT 1,
            window_start TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            last_request TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            is_blocked BOOLEAN DEFAULT FALSE,
            block_expires_at TIMESTAMP NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            UNIQUE KEY unique_ip_endpoint (ip_address, endpoint),
            INDEX idx_ip_address (ip_address),
            INDEX idx_window_start (window_start),
            INDEX idx_is_blocked (is_blocked)
        )",
        
        'system_settings' => "CREATE TABLE IF NOT EXISTS system_settings (
            id INT PRIMARY KEY AUTO_INCREMENT,
            setting_key VARCHAR(100) UNIQUE NOT NULL,
            setting_value TEXT,
            setting_type ENUM('string', 'integer', 'boolean', 'json') DEFAULT 'string',
            description TEXT,
            is_public BOOLEAN DEFAULT FALSE,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        )",
        
        'analytics_summary' => "CREATE TABLE IF NOT EXISTS analytics_summary (
            id INT PRIMARY KEY AUTO_INCREMENT,
            date DATE NOT NULL,
            tool_name VARCHAR(50),
            total_conversions INT DEFAULT 0,
            successful_conversions INT DEFAULT 0,
            failed_conversions INT DEFAULT 0,
            total_input_size BIGINT DEFAULT 0,
            total_output_size BIGINT DEFAULT 0,
            avg_processing_time DECIMAL(10,3),
            unique_users INT DEFAULT 0,
            unique_ips INT DEFAULT 0,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            UNIQUE KEY unique_date_tool (date, tool_name),
            INDEX idx_date (date),
            INDEX idx_tool_name (tool_name)
        )",
        
        'error_logs' => "CREATE TABLE IF NOT EXISTS error_logs (
            id INT PRIMARY KEY AUTO_INCREMENT,
            user_id INT NULL,
            session_id VARCHAR(128),
            ip_address VARCHAR(45),
            error_type VARCHAR(50),
            error_message TEXT,
            error_code VARCHAR(20),
            file_path VARCHAR(500),
            line_number INT,
            stack_trace TEXT,
            request_data JSON,
            user_agent TEXT,
            referer VARCHAR(500),
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            INDEX idx_error_type (error_type),
            INDEX idx_created_at (created_at),
            INDEX idx_ip_address (ip_address)
        )"
    ];
    
    foreach ($tables as $tableName => $sql) {
        try {
            $pdo->exec($sql);
            echo "<p class='success'>✓ Table '{$tableName}' created successfully</p>";
        } catch (PDOException $e) {
            echo "<p class='error'>✗ Error creating table '{$tableName}': " . $e->getMessage() . "</p>";
            $errors[] = "Table creation failed: {$tableName}";
        }
    }
    
    // Step 6: Create stored procedures
    echo "<h2>Step 6: Creating Stored Procedures</h2>";
    
    // Drop existing procedures first
    try {
        $pdo->exec("DROP PROCEDURE IF EXISTS CleanupExpiredFiles");
        $pdo->exec("DROP PROCEDURE IF EXISTS UpdateAnalyticsSummary");
        echo "<p class='info'>Existing procedures dropped</p>";
    } catch (PDOException $e) {
        // Ignore errors
    }
    
    // Create CleanupExpiredFiles procedure
    $cleanupProcedure = "
    CREATE PROCEDURE CleanupExpiredFiles()
    BEGIN
        DELETE FROM download_tokens WHERE expires_at < NOW();
        UPDATE file_uploads SET upload_status = 'deleted' WHERE expires_at < NOW() AND upload_status != 'deleted';
        DELETE FROM rate_limits WHERE window_start < DATE_SUB(NOW(), INTERVAL 24 HOUR);
        DELETE FROM error_logs WHERE created_at < DATE_SUB(NOW(), INTERVAL 30 DAY);
    END";
    
    try {
        $pdo->exec($cleanupProcedure);
        echo "<p class='success'>✓ CleanupExpiredFiles procedure created</p>";
    } catch (PDOException $e) {
        echo "<p class='error'>✗ Error creating CleanupExpiredFiles: " . $e->getMessage() . "</p>";
        $errors[] = "Procedure creation failed: CleanupExpiredFiles";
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
            target_date, tool_name, COUNT(*) as total_conversions,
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
        echo "<p class='success'>✓ UpdateAnalyticsSummary procedure created</p>";
    } catch (PDOException $e) {
        echo "<p class='error'>✗ Error creating UpdateAnalyticsSummary: " . $e->getMessage() . "</p>";
        $errors[] = "Procedure creation failed: UpdateAnalyticsSummary";
    }
    
    // Step 7: Create events (if scheduler is enabled)
    echo "<h2>Step 7: Creating Scheduled Events</h2>";
    if ($eventSchedulerEnabled) {
        try {
            // Drop existing events
            $pdo->exec("DROP EVENT IF EXISTS cleanup_expired_files");
            $pdo->exec("DROP EVENT IF EXISTS daily_analytics_update");
            
            // Create cleanup event
            $pdo->exec("CREATE EVENT cleanup_expired_files ON SCHEDULE EVERY 1 HOUR DO CALL CleanupExpiredFiles()");
            echo "<p class='success'>✓ Cleanup event created (runs every hour)</p>";
            
            // Create analytics event
            $pdo->exec("CREATE EVENT daily_analytics_update ON SCHEDULE EVERY 1 DAY STARTS '2024-01-01 01:00:00' DO CALL UpdateAnalyticsSummary(DATE_SUB(CURDATE(), INTERVAL 1 DAY))");
            echo "<p class='success'>✓ Analytics update event created (runs daily)</p>";
            
        } catch (PDOException $e) {
            echo "<p class='warning'>⚠ Could not create events: " . $e->getMessage() . "</p>";
            $warnings[] = "Event creation failed - manual cleanup required";
        }
    } else {
        echo "<p class='warning'>⚠ Event scheduler disabled - automated cleanup not available</p>";
        echo "<p class='info'>You can manually run cleanup with: CALL CleanupExpiredFiles();</p>";
    }
    
    // Step 8: Insert default data
    echo "<h2>Step 8: Inserting Default Data</h2>";
    
    // System settings
    $settings = [
        ['app_name', 'PDF Tools', 'string', 'Application name', 1],
        ['app_version', '1.0.0', 'string', 'Application version', 1],
        ['max_file_size', '52428800', 'integer', 'Maximum file size in bytes (50MB)', 0],
        ['rate_limit_per_hour', '100', 'integer', 'API requests per hour per IP', 0],
        ['file_retention_hours', '1', 'integer', 'Hours to keep uploaded files', 0],
        ['maintenance_mode', 'false', 'boolean', 'Enable maintenance mode', 1],
        ['default_language', 'en', 'string', 'Default language', 1],
        ['analytics_enabled', 'true', 'boolean', 'Enable analytics tracking', 0]
    ];
    
    foreach ($settings as $setting) {
        try {
            $stmt = $pdo->prepare("INSERT IGNORE INTO system_settings (setting_key, setting_value, setting_type, description, is_public) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute($setting);
        } catch (PDOException $e) {
            // Ignore duplicate errors
        }
    }
    echo "<p class='success'>✓ Default system settings inserted</p>";
    
    // Default admin user
    try {
        $stmt = $pdo->prepare("INSERT IGNORE INTO users (email, password_hash, name, role) VALUES (?, ?, ?, ?)");
        $stmt->execute(['admin@pdftools.local', password_hash('admin123', PASSWORD_DEFAULT), 'Administrator', 'admin']);
        echo "<p class='success'>✓ Default admin user created</p>";
        echo "<p class='info'>Login: admin@pdftools.local / admin123</p>";
    } catch (PDOException $e) {
        echo "<p class='warning'>⚠ Could not create admin user: " . $e->getMessage() . "</p>";
    }
    
    // Step 9: Test the setup
    echo "<h2>Step 9: Testing Setup</h2>";
    
    // Test procedures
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
    
    echo "<h2>Setup Complete!</h2>";
    if (empty($errors)) {
        echo "<p class='success'>✓ Database setup completed successfully!</p>";
        
        // Create lock file
        if (!is_dir('config')) {
            mkdir('config', 0755, true);
        }
        file_put_contents('config/db_installed.lock', date('Y-m-d H:i:s'));
        
        echo "<div style='background:#f0f9ff;border:1px solid #0ea5e9;padding:15px;border-radius:5px;margin:20px 0;'>";
        echo "<h3>Next Steps:</h3>";
        echo "<ul>";
        echo "<li><a href='index.php'>Go to Application</a></li>";
        echo "<li><a href='admin/dashboard.php'>Access Admin Dashboard</a></li>";
        echo "<li><a href='test_database.php'>Test Database Functions</a></li>";
        echo "</ul>";
        echo "</div>";
    } else {
        echo "<p class='error'>Some errors occurred during setup. Please check the details above.</p>";
    }
    
    if (!empty($warnings)) {
        echo "<h3>Warnings:</h3>";
        foreach ($warnings as $warning) {
            echo "<p class='warning'>⚠ {$warning}</p>";
        }
    }
    
} catch (PDOException $e) {
    echo "<p class='error'>✗ Database connection failed: " . $e->getMessage() . "</p>";
    echo "<p class='info'>Please check your XAMPP MySQL service and database credentials.</p>";
}

echo "<p><strong>Setup completed at:</strong> " . date('Y-m-d H:i:s') . "</p>";
?>
