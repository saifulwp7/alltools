<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create AllTools Database</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50 min-h-screen p-8">
    <div class="max-w-4xl mx-auto">
        <h1 class="text-3xl font-bold text-gray-900 mb-8">Create AllTools Database</h1>
        
        <?php
        if (isset($_POST['create_db'])) {
            $host = 'localhost';
            $username = 'root';
            $password = '';
            $database = 'alltools';
            
            try {
                // Connect to MySQL server (without database)
                $pdo = new PDO("mysql:host={$host}", $username, $password);
                $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                
                // Drop existing database if it exists
                $pdo->exec("DROP DATABASE IF EXISTS {$database}");
                echo "<div class='bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded mb-4'>";
                echo "<i class='fas fa-info-circle mr-2'></i>";
                echo "Dropped existing database '{$database}' (if it existed)";
                echo "</div>";
                
                // Create new database
                $pdo->exec("CREATE DATABASE {$database}");
                echo "<div class='bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4'>";
                echo "<i class='fas fa-check-circle mr-2'></i>";
                echo "Database '{$database}' created successfully";
                echo "</div>";
                
                // Connect to the new database
                $pdo->exec("USE {$database}");
                
                // Read and execute schema file
                $schemaFile = __DIR__ . '/database/schema.sql';
                if (file_exists($schemaFile)) {
                    $schema = file_get_contents($schemaFile);
                    
                    // Remove comments and split by semicolon
                    $statements = array_filter(
                        array_map('trim', explode(';', $schema)),
                        function($stmt) {
                            return !empty($stmt) && 
                                   !str_starts_with($stmt, '--') && 
                                   !str_starts_with($stmt, '/*') &&
                                   !str_starts_with($stmt, 'CREATE DATABASE') &&
                                   !str_starts_with($stmt, 'USE ') &&
                                   !str_starts_with($stmt, 'SELECT DATABASE');
                        }
                    );
                    
                    $successCount = 0;
                    $errorCount = 0;
                    
                    foreach ($statements as $statement) {
                        if (empty(trim($statement))) continue;
                        
                        try {
                            $pdo->exec($statement);
                            $successCount++;
                        } catch (PDOException $e) {
                            $errorCount++;
                            echo "<div class='bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-2 text-sm'>";
                            echo "<i class='fas fa-exclamation-triangle mr-2'></i>";
                            echo "Error executing statement: " . htmlspecialchars($e->getMessage());
                            echo "</div>";
                        }
                    }
                    
                    echo "<div class='bg-blue-100 border border-blue-400 text-blue-700 px-4 py-3 rounded mb-4'>";
                    echo "<i class='fas fa-database mr-2'></i>";
                    echo "Schema imported: {$successCount} statements executed successfully";
                    if ($errorCount > 0) {
                        echo ", {$errorCount} errors";
                    }
                    echo "</div>";
                    
                    // Create config lock file
                    $lockFile = __DIR__ . '/config/db_installed.lock';
                    if (!is_dir(__DIR__ . '/config')) {
                        mkdir(__DIR__ . '/config', 0755, true);
                    }
                    file_put_contents($lockFile, date('Y-m-d H:i:s') . " - AllTools database created\n");
                    
                    echo "<div class='bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4'>";
                    echo "<i class='fas fa-lock mr-2'></i>";
                    echo "Installation lock file created";
                    echo "</div>";
                    
                } else {
                    echo "<div class='bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4'>";
                    echo "<i class='fas fa-exclamation-triangle mr-2'></i>";
                    echo "Schema file not found: {$schemaFile}";
                    echo "</div>";
                }
                
            } catch (PDOException $e) {
                echo "<div class='bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4'>";
                echo "<i class='fas fa-times-circle mr-2'></i>";
                echo "Database error: " . htmlspecialchars($e->getMessage());
                echo "</div>";
            }
        }
        ?>
        
        <!-- Database Status -->
        <div class="bg-white rounded-lg shadow p-6 mb-8">
            <h2 class="text-xl font-semibold text-gray-900 mb-4">
                <i class="fas fa-info-circle text-blue-500 mr-2"></i>
                Database Name Change Summary
            </h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Old vs New -->
                <div>
                    <h3 class="font-medium text-gray-900 mb-3">Database Name Change:</h3>
                    <div class="space-y-2 text-sm">
                        <div class="flex items-center">
                            <span class="text-red-600 line-through mr-2">pdf_tools</span>
                            <i class="fas fa-arrow-right text-gray-400 mx-2"></i>
                            <span class="text-green-600 font-medium">alltools</span>
                        </div>
                    </div>
                </div>
                
                <!-- Files Updated -->
                <div>
                    <h3 class="font-medium text-gray-900 mb-3">Files Updated:</h3>
                    <ul class="space-y-1 text-sm">
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-500 mr-2"></i>
                            <span>config/config.php</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-500 mr-2"></i>
                            <span>database/schema.sql</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-500 mr-2"></i>
                            <span>database/schema_clean.sql</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-500 mr-2"></i>
                            <span>includes/Database.php</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-500 mr-2"></i>
                            <span>All installation scripts</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        
        <!-- Create Database Form -->
        <div class="bg-white rounded-lg shadow p-6 mb-8">
            <h2 class="text-xl font-semibold text-gray-900 mb-4">
                <i class="fas fa-database text-green-500 mr-2"></i>
                Create AllTools Database
            </h2>
            
            <div class="mb-4">
                <p class="text-gray-600 mb-4">
                    Click the button below to create the new "alltools" database and import the schema.
                </p>
                
                <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 mb-4">
                    <div class="flex items-start">
                        <i class="fas fa-exclamation-triangle text-yellow-600 mr-2 mt-1"></i>
                        <div>
                            <h4 class="font-medium text-yellow-800">Warning:</h4>
                            <p class="text-yellow-700 text-sm">
                                This will drop the existing "alltools" database if it exists and create a new one.
                                Make sure to backup any important data first.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            
            <form method="POST" class="space-y-4">
                <button type="submit" name="create_db" class="bg-green-500 text-white px-6 py-3 rounded-lg hover:bg-green-600 transition-colors">
                    <i class="fas fa-plus-circle mr-2"></i>
                    Create AllTools Database
                </button>
            </form>
        </div>
        
        <!-- Manual Instructions -->
        <div class="bg-blue-50 border border-blue-200 rounded-lg p-6">
            <h3 class="text-lg font-semibold text-blue-800 mb-4">
                <i class="fas fa-terminal mr-2"></i>
                Manual Database Creation (Alternative)
            </h3>
            
            <div class="space-y-4 text-blue-700">
                <div>
                    <h4 class="font-medium mb-2">Using phpMyAdmin:</h4>
                    <ol class="list-decimal list-inside space-y-1 text-sm">
                        <li>Open phpMyAdmin in your browser</li>
                        <li>Click "New" to create a new database</li>
                        <li>Enter database name: <code class="bg-blue-100 px-1 rounded">alltools</code></li>
                        <li>Click "Create"</li>
                        <li>Go to "Import" tab</li>
                        <li>Choose file: <code class="bg-blue-100 px-1 rounded">database/schema.sql</code></li>
                        <li>Click "Go" to import</li>
                    </ol>
                </div>
                
                <div>
                    <h4 class="font-medium mb-2">Using MySQL Command Line:</h4>
                    <pre class="bg-blue-100 p-3 rounded text-xs overflow-x-auto"><code>mysql -u root -p
CREATE DATABASE alltools;
USE alltools;
SOURCE /path/to/converttools/database/schema.sql;</code></pre>
                </div>
            </div>
        </div>
        
        <!-- Quick Links -->
        <div class="mt-8 text-center">
            <div class="space-x-4">
                <a href="index.php" class="bg-red-500 text-white px-6 py-3 rounded-lg hover:bg-red-600">
                    <i class="fas fa-home mr-2"></i>
                    Go to Home
                </a>
                <a href="tools/merge-pdf.php" class="bg-blue-500 text-white px-6 py-3 rounded-lg hover:bg-blue-600">
                    <i class="fas fa-object-group mr-2"></i>
                    Test Merge Tool
                </a>
                <a href="install_database.php" class="bg-green-500 text-white px-6 py-3 rounded-lg hover:bg-green-600">
                    <i class="fas fa-database mr-2"></i>
                    Database Installer
                </a>
            </div>
        </div>
    </div>
</body>
</html>
