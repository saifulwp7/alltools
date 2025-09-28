<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Split PDF Upload</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50 min-h-screen p-8">
    <div class="max-w-4xl mx-auto">
        <h1 class="text-3xl font-bold text-gray-900 mb-8">Split PDF Upload Test</h1>
        
        <!-- Test Upload Form -->
        <div class="bg-white rounded-lg shadow p-6 mb-8">
            <h2 class="text-xl font-semibold text-gray-900 mb-4">
                <i class="fas fa-upload text-blue-500 mr-2"></i>
                Test File Upload
            </h2>
            
            <form id="testForm" enctype="multipart/form-data" class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Select PDF File:</label>
                    <input type="file" name="pdf_file" id="testFileInput" accept=".pdf" 
                           class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Split Mode:</label>
                    <select name="split_mode" class="block w-full px-3 py-2 border border-gray-300 rounded-md">
                        <option value="range">Range</option>
                        <option value="pages">Pages</option>
                        <option value="size">Size</option>
                    </select>
                </div>
                
                <div>
                    <button type="submit" class="bg-blue-500 text-white px-6 py-2 rounded hover:bg-blue-600">
                        <i class="fas fa-test mr-2"></i>
                        Test Upload
                    </button>
                </div>
            </form>
            
            <div id="testResult" class="mt-4 hidden">
                <h3 class="font-medium text-gray-900 mb-2">Test Result:</h3>
                <pre id="resultContent" class="bg-gray-100 p-4 rounded text-sm overflow-auto"></pre>
            </div>
        </div>
        
        <!-- Fixed Issues -->
        <div class="bg-green-50 border border-green-200 rounded-lg p-6 mb-8">
            <h2 class="text-xl font-semibold text-green-800 mb-4">
                <i class="fas fa-check-circle mr-2"></i>
                Fixed Issues
            </h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <h3 class="font-medium text-green-800 mb-3">✅ Select PDF File Button:</h3>
                    <ul class="space-y-2 text-sm text-green-700">
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-500 mr-2"></i>
                            <span>Added proper ID to button: <code>selectFileBtn</code></span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-500 mr-2"></i>
                            <span>Fixed event listener with preventDefault</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-500 mr-2"></i>
                            <span>Improved click handling with stopPropagation</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-500 mr-2"></i>
                            <span>Added console logging for debugging</span>
                        </li>
                    </ul>
                </div>
                
                <div>
                    <h3 class="font-medium text-green-800 mb-3">✅ Download Problem:</h3>
                    <ul class="space-y-2 text-sm text-green-700">
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-500 mr-2"></i>
                            <span>Enhanced API error handling</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-500 mr-2"></i>
                            <span>Better response status checking</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-500 mr-2"></i>
                            <span>Improved download URL assignment</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-500 mr-2"></i>
                            <span>Added download attribute to link</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        
        <!-- Debug Information -->
        <div class="bg-blue-50 border border-blue-200 rounded-lg p-6 mb-8">
            <h3 class="text-lg font-semibold text-blue-800 mb-4">
                <i class="fas fa-bug mr-2"></i>
                Debug Information
            </h3>
            
            <div class="space-y-4 text-blue-700">
                <div>
                    <h4 class="font-medium mb-2">JavaScript Fixes:</h4>
                    <pre class="bg-blue-100 p-3 rounded text-xs overflow-x-auto"><code>// Fixed button event listener
if (selectFileBtn) {
    selectFileBtn.addEventListener('click', (e) => {
        e.preventDefault();
        e.stopPropagation();
        console.log('Select PDF file button clicked');
        fileInput.click();
    });
}</code></pre>
                </div>
                
                <div>
                    <h4 class="font-medium mb-2">API Error Handling:</h4>
                    <pre class="bg-blue-100 p-3 rounded text-xs overflow-x-auto"><code>// Enhanced error messages
if ($_FILES['pdf_file']['error'] !== UPLOAD_ERR_OK) {
    $error_messages = [
        UPLOAD_ERR_INI_SIZE => 'File too large (exceeds php.ini limit)',
        UPLOAD_ERR_FORM_SIZE => 'File too large (exceeds form limit)',
        // ... more error messages
    ];
    throw new Exception($error_msg);
}</code></pre>
                </div>
                
                <div>
                    <h4 class="font-medium mb-2">Download Fix:</h4>
                    <pre class="bg-blue-100 p-3 rounded text-xs overflow-x-auto"><code>// Better download handling
if (downloadAllBtn && result.download_url) {
    downloadAllBtn.href = result.download_url;
    downloadAllBtn.setAttribute('download', result.filename || 'split_pdf.zip');
    console.log('Download URL set:', result.download_url);
}</code></pre>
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
        document.getElementById('testForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            
            const formData = new FormData(e.target);
            const resultDiv = document.getElementById('testResult');
            const resultContent = document.getElementById('resultContent');
            
            try {
                resultContent.textContent = 'Testing upload...';
                resultDiv.classList.remove('hidden');
                
                const response = await fetch('api/split-pdf.php', {
                    method: 'POST',
                    body: formData
                });
                
                const result = await response.text();
                resultContent.textContent = `Status: ${response.status}\n\nResponse:\n${result}`;
                
                if (response.ok) {
                    resultContent.className = 'bg-green-100 p-4 rounded text-sm overflow-auto';
                } else {
                    resultContent.className = 'bg-red-100 p-4 rounded text-sm overflow-auto';
                }
                
            } catch (error) {
                resultContent.textContent = `Error: ${error.message}`;
                resultContent.className = 'bg-red-100 p-4 rounded text-sm overflow-auto';
            }
        });
    </script>
</body>
</html>
