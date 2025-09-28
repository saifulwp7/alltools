<?php
/**
 * Fix phpMyAdmin Import Issues
 * Creates database step by step to avoid import problems
 */

$host = 'localhost';
$username = 'root';
$password = '';
$database = 'alltools';

echo "<h1>Fix phpMyAdmin Import Issues</h1>";
echo "<style>body{font-family:Arial;margin:20px;} .success{color:green;} .error{color:red;} .info{color:blue;}</style>";

try {
    // Connect to MySQL
    $pdo = new PDO("mysql:host={$host}", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "<p class='success'>✓ Connected to MySQL</p>";
    
    // Drop and recreate database to start fresh
    echo "<h2>Recreating Database</h2>";
    $pdo->exec("DROP DATABASE IF EXISTS {$database}");
    echo "<p class='info'>Dropped existing database (if any)</p>";
    
    $pdo->exec("CREATE DATABASE {$database}");
    echo "<p class='success'>✓ Created database '{$database}'</p>";
    
    $pdo->exec("USE {$database}");
    echo "<p class='success'>✓ Selected database '{$database}'</p>";
    
    // Create tables one by one
    echo "<h2>Creating Tables</h2>";
    
    // Users table
    $pdo->exec("
        CREATE TABLE users (
            id INT PRIMARY KEY AUTO_INCREMENT,
            email VARCHAR(255) UNIQUE,
            password_hash VARCHAR(255),
            name VARCHAR(100),
            role ENUM('user', 'admin') DEFAULT 'user',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            last_login TIMESTAMP NULL,
            is_active BOOLEAN DEFAULT TRUE
        )
    ");
    echo "<p class='success'>✓ Created users table</p>";
    
    // Conversion logs table
    $pdo->exec("
        CREATE TABLE conversion_logs (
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
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )
    ");
    echo "<p class='success'>✓ Created conversion_logs table</p>";
    
    // File uploads table
    $pdo->exec("
        CREATE TABLE file_uploads (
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
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )
    ");
    echo "<p class='success'>✓ Created file_uploads table</p>";
    
    // Download tokens table
    $pdo->exec("
        CREATE TABLE download_tokens (
            id INT PRIMARY KEY AUTO_INCREMENT,
            token VARCHAR(64) UNIQUE NOT NULL,
            user_id INT NULL,
            session_id VARCHAR(128),
            file_path VARCHAR(500) NOT NULL,
            original_filename VARCHAR(255) NOT NULL,
            download_count INT DEFAULT 0,
            max_downloads INT DEFAULT 5,
            expires_at TIMESTAMP NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )
    ");
    echo "<p class='success'>✓ Created download_tokens table</p>";
    
    // Rate limits table
    $pdo->exec("
        CREATE TABLE rate_limits (
            id INT PRIMARY KEY AUTO_INCREMENT,
            ip_address VARCHAR(45) NOT NULL,
            endpoint VARCHAR(100),
            request_count INT DEFAULT 1,
            window_start TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            last_request TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            is_blocked BOOLEAN DEFAULT FALSE,
            block_expires_at TIMESTAMP NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        )
    ");
    echo "<p class='success'>✓ Created rate_limits table</p>";
    
    // System settings table
    $pdo->exec("
        CREATE TABLE system_settings (
            id INT PRIMARY KEY AUTO_INCREMENT,
            setting_key VARCHAR(100) UNIQUE NOT NULL,
            setting_value TEXT,
            setting_type ENUM('string', 'integer', 'boolean', 'json') DEFAULT 'string',
            description TEXT,
            is_public BOOLEAN DEFAULT FALSE,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        )
    ");
    echo "<p class='success'>✓ Created system_settings table</p>";
    
    // Analytics summary table
    $pdo->exec("
        CREATE TABLE analytics_summary (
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
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        )
    ");
    echo "<p class='success'>✓ Created analytics_summary table</p>";
    
    // Error logs table
    $pdo->exec("
        CREATE TABLE error_logs (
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
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )
    ");
    echo "<p class='success'>✓ Created error_logs table</p>";
    
    // Add indexes
    echo "<h2>Adding Indexes</h2>";
    $indexes = [
        "CREATE INDEX idx_tool_name ON conversion_logs(tool_name)",
        "CREATE INDEX idx_created_at ON conversion_logs(created_at)",
        "CREATE INDEX idx_status ON conversion_logs(status)",
        "CREATE INDEX idx_ip_address ON conversion_logs(ip_address)",
        "CREATE INDEX idx_session_id ON file_uploads(session_id)",
        "CREATE INDEX idx_expires_at ON file_uploads(expires_at)",
        "CREATE INDEX idx_upload_status ON file_uploads(upload_status)",
        "CREATE INDEX idx_token ON download_tokens(token)",
        "CREATE INDEX idx_ip_address_limits ON rate_limits(ip_address)",
        "CREATE INDEX idx_date ON analytics_summary(date)",
        "CREATE INDEX idx_error_type ON error_logs(error_type)"
    ];
    
    foreach ($indexes as $index) {
        try {
            $pdo->exec($index);
        } catch (PDOException $e) {
            // Ignore duplicate index errors
        }
    }
    echo "<p class='success'>✓ Added database indexes</p>";
    
    // Insert default data
    echo "<h2>Inserting Default Data</h2>";
    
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
    
    $stmt = $pdo->prepare("INSERT INTO system_settings (setting_key, setting_value, setting_type, description, is_public) VALUES (?, ?, ?, ?, ?)");
    foreach ($settings as $setting) {
        $stmt->execute($setting);
    }
    echo "<p class='success'>✓ Inserted system settings</p>";
    
    // Default admin user
    $stmt = $pdo->prepare("INSERT INTO users (email, password_hash, name, role) VALUES (?, ?, ?, ?)");
    $stmt->execute([
        'admin@pdftools.local', 
        password_hash('admin123', PASSWORD_DEFAULT), 
        'Administrator', 
        'admin'
    ]);
    echo "<p class='success'>✓ Created admin user (admin@pdftools.local / admin123)</p>";
    
    // Create lock file
    if (!is_dir('config')) {
        mkdir('config', 0755, true);
    }
    file_put_contents('config/db_installed.lock', date('Y-m-d H:i:s'));
    
    echo "<h2>Success!</h2>";
    echo "<p class='success'>✓ Database setup completed successfully!</p>";
    echo "<p class='info'>The database is now ready for use without any foreign key constraint issues.</p>";
    
    echo "<div style='background:#f0f9ff;border:1px solid #0ea5e9;padding:15px;border-radius:5px;margin:20px 0;'>";
    echo "<h3>Next Steps:</h3>";
    echo "<ul>";
    echo "<li><a href='index.php'>Go to PDF Tools Application</a></li>";
    echo "<li><a href='admin/dashboard.php'>Access Admin Dashboard</a></li>";
    echo "<li><a href='test_database.php'>Test Database Functions</a></li>";
    echo "</ul>";
    echo "</div>";
    
    echo "<div style='background:#fef3c7;border:1px solid #f59e0b;padding:15px;border-radius:5px;margin:20px 0;'>";
    echo "<h4>Database Information:</h4>";
    echo "<p><strong>Database:</strong> {$database}</p>";
    echo "<p><strong>Tables Created:</strong> 8 tables with all indexes</p>";
    echo "<p><strong>Admin Login:</strong> admin@pdftools.local</p>";
    echo "<p><strong>Admin Password:</strong> admin123 (change this!)</p>";
    echo "</div>";
    
} catch (PDOException $e) {
    echo "<p class='error'>✗ Database error: " . $e->getMessage() . "</p>";
    echo "<p class='info'>Please check your XAMPP MySQL service is running.</p>";
}

echo "<p><strong>Setup completed at:</strong> " . date('Y-m-d H:i:s') . "</p>";
?>
