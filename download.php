<?php
/**
 * Download Handler for PDF Tools
 * Handles secure file downloads
 */
session_start();
require_once 'config/config.php';
require_once 'includes/Database.php';
require_once 'includes/Analytics.php';

$db = new Database();
$analytics = new Analytics();

try {
    // Check if token is provided
    if (!isset($_GET['token'])) {
        throw new Exception('Download token required');
    }
    
    $token = $_GET['token'];
    
    // Validate download token
    $tokenData = $db->validateDownloadToken($token);
    
    if (!$tokenData) {
        error_log("Invalid download token: " . $token);
        throw new Exception('Invalid or expired download token');
    }
    
    $filePath = $tokenData['file_path'];
    $originalFilename = $tokenData['original_filename'];
    
    error_log("Download requested for file: " . $filePath);
    
    // Check if file exists
    if (!file_exists($filePath)) {
        error_log("File not found: " . $filePath);
        throw new Exception('File not found: ' . basename($filePath));
    }
    
    // Get file info
    $fileSize = filesize($filePath);
    $mimeType = 'application/pdf';
    
    // Track download
    $analytics->trackToolUsage('download', 'success', [
        'filename' => $originalFilename,
        'file_size' => $fileSize,
        'user_id' => $_SESSION['user_id'] ?? null
    ]);
    
    // Set headers for secure download
    header('Content-Type: ' . $mimeType);
    header('Content-Disposition: attachment; filename="' . basename($originalFilename) . '"');
    header('Content-Length: ' . $fileSize);
    header('Cache-Control: no-cache, must-revalidate');
    header('Expires: 0');
    header('Pragma: no-cache');
    
    // Prevent execution of downloaded files
    header('X-Content-Type-Options: nosniff');
    
    // Output file in chunks to handle large files
    $handle = fopen($filePath, 'rb');
    if ($handle === false) {
        throw new Exception('Cannot open file for reading');
    }
    
    while (!feof($handle)) {
        $chunk = fread($handle, 8192); // 8KB chunks
        echo $chunk;
        flush();
    }
    
    fclose($handle);
    
    // Clean up file after download (optional - you might want to keep files for a while)
    // unlink($filePath);
    
    exit;
    
} catch (Exception $e) {
    // Log error
    $analytics->trackToolUsage('download', 'error', [
        'error_message' => $e->getMessage(),
        'token' => $_GET['token'] ?? 'none'
    ]);
    
    // Return error page
    http_response_code(404);
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Download Error - PDF Tools</title>
        <script src="https://cdn.tailwindcss.com"></script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    </head>
    <body class="bg-gray-50 min-h-screen flex items-center justify-center">
        <div class="max-w-md w-full bg-white rounded-lg shadow-md p-8 text-center">
            <div class="mb-6">
                <i class="fas fa-exclamation-triangle text-red-500 text-4xl mb-4"></i>
                <h1 class="text-xl font-semibold text-gray-900 mb-2">Download Error</h1>
                <p class="text-gray-600"><?php echo htmlspecialchars($e->getMessage()); ?></p>
            </div>
            
            <div class="space-y-3">
                <a href="index.php" class="block w-full bg-red-500 text-white py-2 px-4 rounded hover:bg-red-600 transition-colors">
                    <i class="fas fa-home mr-2"></i>
                    Go to Home
                </a>
                <a href="tools/merge-pdf.php" class="block w-full bg-gray-100 text-gray-700 py-2 px-4 rounded hover:bg-gray-200 transition-colors">
                    <i class="fas fa-object-group mr-2"></i>
                    Try Merge PDF Again
                </a>
            </div>
        </div>
    </body>
    </html>
    <?php
    exit;
}
?>
