<?php
/**
 * Simple Database Installation Script for PDF Tools
 * Handles database setup step by step
 */

// Prevent running if already installed
if (file_exists('config/db_installed.lock')) {
    die('Database is already installed. Delete config/db_installed.lock to reinstall.');
}

$errors = [];
$success = [];

// Database configuration
$host = 'localhost';
$username = 'root';
$password = '';
$database = 'alltools';

try {
    // Connect to MySQL server (without database)
    $pdo = new PDO("mysql:host={$host}", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Create database
    $pdo->exec("CREATE DATABASE IF NOT EXISTS {$database}");
    $success[] = "Database '{$database}' created successfully";
    
    // Connect to the specific database
    $pdo = new PDO("mysql:host={$host};dbname={$database}", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Create tables one by one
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
            $success[] = "Table '{$tableName}' created successfully";
        } catch (PDOException $e) {
            if (strpos($e->getMessage(), 'already exists') === false) {
                $errors[] = "Error creating table '{$tableName}': " . $e->getMessage();
            } else {
                $success[] = "Table '{$tableName}' already exists";
            }
        }
    }
    
    // Insert default system settings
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
            // Ignore duplicate key errors
        }
    }
    $success[] = "Default system settings inserted";
    
    // Create default admin user
    try {
        $stmt = $pdo->prepare("INSERT IGNORE INTO users (email, password_hash, name, role) VALUES (?, ?, ?, ?)");
        $stmt->execute(['admin@pdftools.local', password_hash('admin123', PASSWORD_DEFAULT), 'Administrator', 'admin']);
        $success[] = "Default admin user created (email: admin@pdftools.local, password: admin123)";
    } catch (PDOException $e) {
        // User might already exist
    }
    
    // Create lock file
    if (empty($errors)) {
        if (!is_dir('config')) {
            mkdir('config', 0755, true);
        }
        file_put_contents('config/db_installed.lock', date('Y-m-d H:i:s'));
        $success[] = "Installation completed successfully";
    }
    
} catch (PDOException $e) {
    $errors[] = "Database connection failed: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PDF Tools - Simple Database Installation</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="bg-gray-50 min-h-screen">
    <div class="max-w-4xl mx-auto py-12 px-4">
        <!-- Header -->
        <div class="text-center mb-12">
            <div class="w-20 h-20 bg-blue-600 rounded-2xl flex items-center justify-center mx-auto mb-6">
                <i class="fas fa-database text-3xl text-white"></i>
            </div>
            <h1 class="text-4xl font-bold text-gray-900 mb-4">Simple Database Installation</h1>
            <p class="text-xl text-gray-600">Setting up PDF Tools database (Step by Step)</p>
        </div>

        <div class="bg-white rounded-2xl shadow-lg p-8">
            <?php if (!empty($errors)): ?>
            <!-- Errors -->
            <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-6">
                <h3 class="font-semibold text-red-800 mb-2">
                    <i class="fas fa-exclamation-triangle mr-2"></i>
                    Installation Errors
                </h3>
                <ul class="list-disc list-inside text-red-700 space-y-1">
                    <?php foreach ($errors as $error): ?>
                    <li><?php echo htmlspecialchars($error); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <?php endif; ?>

            <?php if (!empty($success)): ?>
            <!-- Success -->
            <div class="bg-green-50 border border-green-200 rounded-lg p-4 mb-6">
                <h3 class="font-semibold text-green-800 mb-2">
                    <i class="fas fa-check-circle mr-2"></i>
                    Installation Progress
                </h3>
                <ul class="list-disc list-inside text-green-700 space-y-1">
                    <?php foreach ($success as $item): ?>
                    <li><?php echo htmlspecialchars($item); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <?php endif; ?>

            <?php if (empty($errors) && !empty($success)): ?>
            <!-- Success Actions -->
            <div class="text-center">
                <div class="bg-blue-50 border border-blue-200 rounded-lg p-6 mb-6">
                    <h3 class="font-semibold text-blue-800 mb-4">Installation Complete!</h3>
                    <p class="text-blue-700 mb-4">Your database has been set up successfully with all required tables.</p>
                    <div class="text-sm text-blue-600">
                        <p><strong>Admin Login:</strong> admin@pdftools.local</p>
                        <p><strong>Password:</strong> admin123 (please change this!)</p>
                    </div>
                </div>
                
                <div class="flex justify-center space-x-4">
                    <a href="index.php" class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition-colors inline-flex items-center">
                        <i class="fas fa-home mr-2"></i>
                        Go to Application
                    </a>
                    <a href="admin/dashboard.php" class="bg-gray-600 text-white px-6 py-3 rounded-lg hover:bg-gray-700 transition-colors inline-flex items-center">
                        <i class="fas fa-tachometer-alt mr-2"></i>
                        Admin Dashboard
                    </a>
                    <a href="test_database.php" class="bg-green-600 text-white px-6 py-3 rounded-lg hover:bg-green-700 transition-colors inline-flex items-center">
                        <i class="fas fa-vial mr-2"></i>
                        Test Database
                    </a>
                </div>
            </div>
            <?php else: ?>
            <!-- Retry -->
            <div class="text-center">
                <a href="?retry=1" class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition-colors inline-flex items-center">
                    <i class="fas fa-redo mr-2"></i>
                    Retry Installation
                </a>
            </div>
            <?php endif; ?>

            <!-- Database Info -->
            <div class="mt-8 pt-6 border-t border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Database Configuration</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                    <div>
                        <span class="font-medium text-gray-700">Host:</span>
                        <span class="text-gray-600"><?php echo htmlspecialchars($host); ?></span>
                    </div>
                    <div>
                        <span class="font-medium text-gray-700">Database:</span>
                        <span class="text-gray-600"><?php echo htmlspecialchars($database); ?></span>
                    </div>
                    <div>
                        <span class="font-medium text-gray-700">Username:</span>
                        <span class="text-gray-600"><?php echo htmlspecialchars($username); ?></span>
                    </div>
                    <div>
                        <span class="font-medium text-gray-700">Status:</span>
                        <span class="<?php echo empty($errors) ? 'text-green-600' : 'text-red-600'; ?>">
                            <?php echo empty($errors) ? 'Connected' : 'Error'; ?>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
