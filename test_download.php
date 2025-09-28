<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Download Functionality</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50 min-h-screen p-8">
    <div class="max-w-4xl mx-auto">
        <h1 class="text-3xl font-bold text-gray-900 mb-8">Download Functionality Test</h1>
        
        <!-- Download Issue Fixed -->
        <div class="bg-green-50 border border-green-200 rounded-lg p-6 mb-8">
            <h2 class="text-xl font-semibold text-green-800 mb-4">
                <i class="fas fa-check-circle mr-2"></i>
                Download Issue Fixed
            </h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <h3 class="font-medium text-green-800 mb-3">✅ Issues Identified & Fixed:</h3>
                    <ul class="space-y-2 text-sm text-green-700">
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-500 mr-2"></i>
                            <span>Files were being deleted before download</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-500 mr-2"></i>
                            <span>Inconsistent download token methods</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-500 mr-2"></i>
                            <span>Database column name mismatches</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-500 mr-2"></i>
                            <span>Missing error logging in download.php</span>
                        </li>
                    </ul>
                </div>
                
                <div>
                    <h3 class="font-medium text-green-800 mb-3">✅ Solutions Applied:</h3>
                    <ul class="space-y-2 text-sm text-green-700">
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-500 mr-2"></i>
                            <span>Keep final output files until download</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-500 mr-2"></i>
                            <span>Use Database::createDownloadToken()</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-500 mr-2"></i>
                            <span>Fixed column names in validation</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-500 mr-2"></i>
                            <span>Added comprehensive error logging</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        
        <!-- Test Download Token -->
        <div class="bg-white rounded-lg shadow p-6 mb-8">
            <h2 class="text-xl font-semibold text-gray-900 mb-4">
                <i class="fas fa-key text-blue-500 mr-2"></i>
                Test Download Token Creation
            </h2>
            
            <form id="tokenTestForm" class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Test File Path:</label>
                    <input type="text" id="testFilePath" value="output/test_file.pdf" 
                           class="block w-full px-3 py-2 border border-gray-300 rounded-md">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Original Filename:</label>
                    <input type="text" id="testFilename" value="test_split.pdf" 
                           class="block w-full px-3 py-2 border border-gray-300 rounded-md">
                </div>
                
                <button type="submit" class="bg-blue-500 text-white px-6 py-2 rounded hover:bg-blue-600">
                    <i class="fas fa-key mr-2"></i>
                    Create Test Token
                </button>
            </form>
            
            <div id="tokenResult" class="mt-4 hidden">
                <h3 class="font-medium text-gray-900 mb-2">Token Result:</h3>
                <div id="tokenContent" class="bg-gray-100 p-4 rounded text-sm"></div>
            </div>
        </div>
        
        <!-- Code Changes -->
        <div class="bg-blue-50 border border-blue-200 rounded-lg p-6 mb-8">
            <h3 class="text-lg font-semibold text-blue-800 mb-4">
                <i class="fas fa-code mr-2"></i>
                Key Code Changes
            </h3>
            
            <div class="space-y-4 text-blue-700">
                <div>
                    <h4 class="font-medium mb-2">1. Fixed File Cleanup in API:</h4>
                    <pre class="bg-blue-100 p-3 rounded text-xs overflow-x-auto"><code>// Before: Deleted all files immediately
// After: Keep final output file for download
if (count($outputFiles) > 1) {
    foreach ($outputFiles as $filePath) {
        if (file_exists($filePath) && $filePath !== $finalOutputPath) {
            unlink($filePath); // Only delete intermediate files
        }
    }
}
// Note: Don't delete $finalOutputPath here</code></pre>
                </div>
                
                <div>
                    <h4 class="font-medium mb-2">2. Fixed Download Token Creation:</h4>
                    <pre class="bg-blue-100 p-3 rounded text-xs overflow-x-auto"><code>// Before: Used FileHandler::createDownloadToken()
// After: Use Database::createDownloadToken()
$downloadToken = $db->createDownloadToken([
    'user_id' => $_SESSION['user_id'] ?? null,
    'session_id' => session_id(),
    'file_path' => $finalOutputPath,
    'original_filename' => $finalOutputName,
    'max_downloads' => 5,
    'expires_at' => date('Y-m-d H:i:s', time() + 3600)
]);</code></pre>
                </div>
                
                <div>
                    <h4 class="font-medium mb-2">3. Fixed Token Validation:</h4>
                    <pre class="bg-blue-100 p-3 rounded text-xs overflow-x-auto"><code>// Fixed column name and added better error handling
$sql = "SELECT * FROM download_tokens 
        WHERE token = :token 
        AND expires_at > NOW() 
        AND (downloads_count IS NULL OR downloads_count < max_downloads)";

// Added error logging in download.php
error_log("Download requested for file: " . $filePath);
if (!file_exists($filePath)) {
    error_log("File not found: " . $filePath);
    throw new Exception('File not found: ' . basename($filePath));
}</code></pre>
                </div>
            </div>
        </div>
        
        <!-- Testing Instructions -->
        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-6 mb-8">
            <h3 class="text-lg font-semibold text-yellow-800 mb-4">
                <i class="fas fa-play-circle mr-2"></i>
                How to Test Download Fix
            </h3>
            
            <div class="space-y-4 text-yellow-700">
                <div>
                    <h4 class="font-medium mb-2">1. Test Split & Download:</h4>
                    <p class="text-sm">Go to Split PDF tool → Upload file → Split → Wait for completion → Click download button</p>
                </div>
                
                <div>
                    <h4 class="font-medium mb-2">2. Check Error Logs:</h4>
                    <p class="text-sm">Check PHP error logs for any download-related errors</p>
                </div>
                
                <div>
                    <h4 class="font-medium mb-2">3. Verify File Exists:</h4>
                    <p class="text-sm">Check that output files exist in the output directory before download</p>
                </div>
                
                <div>
                    <h4 class="font-medium mb-2">4. Test Token Creation:</h4>
                    <p class="text-sm">Use the form above to test download token creation manually</p>
                </div>
            </div>
        </div>
        
        <!-- Quick Links -->
        <div class="text-center">
            <div class="space-x-4">
                <a href="tools/split-pdf.php" class="bg-red-500 text-white px-6 py-3 rounded-lg hover:bg-red-600">
                    <i class="fas fa-cut mr-2"></i>
                    Test Split PDF Tool
                </a>
                <a href="index.php" class="bg-blue-500 text-white px-6 py-3 rounded-lg hover:bg-blue-600">
                    <i class="fas fa-home mr-2"></i>
                    Back to Home
                </a>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('tokenTestForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            
            const filePath = document.getElementById('testFilePath').value;
            const filename = document.getElementById('testFilename').value;
            const resultDiv = document.getElementById('tokenResult');
            const resultContent = document.getElementById('tokenContent');
            
            const formData = new FormData();
            formData.append('test_token', '1');
            formData.append('file_path', filePath);
            formData.append('filename', filename);
            
            try {
                resultContent.textContent = 'Creating test token...';
                resultDiv.classList.remove('hidden');
                
                const response = await fetch('api/test-token.php', {
                    method: 'POST',
                    body: formData
                });
                
                const result = await response.text();
                resultContent.innerHTML = `<strong>Status:</strong> ${response.status}<br><br><strong>Response:</strong><br>${result}`;
                
                if (response.ok) {
                    resultContent.className = 'bg-green-100 p-4 rounded text-sm';
                } else {
                    resultContent.className = 'bg-red-100 p-4 rounded text-sm';
                }
                
            } catch (error) {
                resultContent.innerHTML = `<strong>Error:</strong> ${error.message}`;
                resultContent.className = 'bg-red-100 p-4 rounded text-sm';
            }
        });
    </script>
</body>
</html>
