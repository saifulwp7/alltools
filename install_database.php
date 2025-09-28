<?php
/**
 * Database Installation Script for PDF Tools
 * Run this once to set up the database schema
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
    
    // Verify database selection
    $result = $pdo->query("SELECT DATABASE() as current_db")->fetch();
    if ($result['current_db'] === $database) {
        $success[] = "Database '{$database}' selected successfully";
    } else {
        $errors[] = "Failed to select database '{$database}'";
    }
    
    // Read and execute schema file
    $schemaFile = __DIR__ . '/database/schema.sql';
    if (file_exists($schemaFile)) {
        $schema = file_get_contents($schemaFile);
        
        // Simple approach: split by semicolon and clean up
        $rawStatements = explode(';', $schema);
        $statements = [];
        
        foreach ($rawStatements as $stmt) {
            $stmt = trim($stmt);
            // Skip empty statements and comments
            if (empty($stmt) || strpos($stmt, '--') === 0 || strpos($stmt, '/*') === 0) {
                continue;
            }
            // Skip delimiter statements
            if (strpos($stmt, 'DELIMITER') === 0) {
                continue;
            }
            $statements[] = $stmt;
        }
        
        foreach ($statements as $statement) {
            if (empty($statement)) {
                continue;
            }
            
            try {
                $pdo->exec($statement);
            } catch (PDOException $e) {
                // Skip if table already exists or other non-critical errors
                if (strpos($e->getMessage(), 'already exists') === false && 
                    strpos($e->getMessage(), 'Duplicate') === false) {
                    $errors[] = "Error executing statement: " . $e->getMessage();
                }
            }
        }
        
        $success[] = "Database schema installed successfully";
    } else {
        $errors[] = "Schema file not found: {$schemaFile}";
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
    <title>PDF Tools - Database Installation</title>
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
            <h1 class="text-4xl font-bold text-gray-900 mb-4">Database Installation</h1>
            <p class="text-xl text-gray-600">Setting up PDF Tools database schema</p>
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
                    Installation Results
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
                    <h3 class="font-semibold text-blue-800 mb-4">Database Schema Overview</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm text-blue-700">
                        <div>
                            <h4 class="font-medium mb-2">Core Tables:</h4>
                            <ul class="space-y-1">
                                <li>• users - User management</li>
                                <li>• conversion_logs - Activity tracking</li>
                                <li>• file_uploads - File management</li>
                                <li>• download_tokens - Secure downloads</li>
                            </ul>
                        </div>
                        <div>
                            <h4 class="font-medium mb-2">Analytics & System:</h4>
                            <ul class="space-y-1">
                                <li>• analytics_summary - Dashboard data</li>
                                <li>• rate_limits - API protection</li>
                                <li>• system_settings - Configuration</li>
                                <li>• error_logs - Error tracking</li>
                            </ul>
                        </div>
                    </div>
                </div>
                
                <div class="flex justify-center space-x-4">
                    <a href="index.php" class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition-colors inline-flex items-center">
                        <i class="fas fa-home mr-2"></i>
                        Go to Application
                    </a>
                    <a href="admin/" class="bg-gray-600 text-white px-6 py-3 rounded-lg hover:bg-gray-700 transition-colors inline-flex items-center">
                        <i class="fas fa-tachometer-alt mr-2"></i>
                        Admin Dashboard
                    </a>
                </div>
            </div>
            <?php else: ?>
            <!-- Retry or Manual Setup -->
            <div class="text-center">
                <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 mb-6">
                    <h3 class="font-semibold text-yellow-800 mb-2">Manual Setup Required</h3>
                    <p class="text-yellow-700 text-sm">
                        If automatic installation failed, you can manually import the database schema:
                    </p>
                    <ol class="text-yellow-700 text-sm mt-2 space-y-1">
                        <li>1. Open phpMyAdmin or MySQL command line</li>
                        <li>2. Create database: <code>CREATE DATABASE alltools;</code></li>
                        <li>3. Import file: <code>database/schema.sql</code></li>
                    </ol>
                </div>
                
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

            <!-- Security Notice -->
            <div class="mt-6 bg-orange-50 border border-orange-200 rounded-lg p-4">
                <h4 class="font-semibold text-orange-800 mb-2">
                    <i class="fas fa-shield-alt mr-2"></i>
                    Security Notice
                </h4>
                <ul class="text-orange-700 text-sm space-y-1">
                    <li>• Delete this installation file after setup</li>
                    <li>• Change default admin password (admin123)</li>
                    <li>• Configure proper database credentials</li>
                    <li>• Enable SSL in production</li>
                </ul>
            </div>
        </div>
    </div>
</body>
</html>
