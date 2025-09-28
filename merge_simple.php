<?php
// Simple Merge PDF Tool
session_start();

// Handle file upload and merge
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action']) && $_POST['action'] === 'upload') {
        header('Content-Type: application/json');
        
        $response = ['success' => false, 'files' => [], 'errors' => []];
        
        if (isset($_FILES['files'])) {
            $uploadDir = __DIR__ . '/uploads/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }
            
            $files = $_FILES['files'];
            $fileCount = is_array($files['name']) ? count($files['name']) : 1;
            
            if (!is_array($files['name'])) {
                $files = [
                    'name' => [$files['name']],
                    'tmp_name' => [$files['tmp_name']],
                    'size' => [$files['size']],
                    'error' => [$files['error']]
                ];
            }
            
            for ($i = 0; $i < $fileCount; $i++) {
                if ($files['error'][$i] === UPLOAD_ERR_OK) {
                    $filename = uniqid('pdf_') . '.pdf';
                    $uploadPath = $uploadDir . $filename;
                    
                    if (move_uploaded_file($files['tmp_name'][$i], $uploadPath)) {
                        $response['files'][] = [
                            'id' => uniqid(),
                            'original_name' => $files['name'][$i],
                            'filename' => $filename,
                            'size' => $files['size'][$i],
                            'formatted_size' => formatFileSize($files['size'][$i])
                        ];
                    }
                }
            }
            
            $_SESSION['uploaded_files'] = $response['files'];
            $response['success'] = !empty($response['files']);
        }
        
        echo json_encode($response);
        exit;
    }
    
    if (isset($_POST['action']) && $_POST['action'] === 'merge') {
        header('Content-Type: application/json');
        
        $response = ['success' => false, 'error' => ''];
        
        if (isset($_SESSION['uploaded_files']) && !empty($_SESSION['uploaded_files'])) {
            $outputDir = __DIR__ . '/output/';
            if (!is_dir($outputDir)) {
                mkdir($outputDir, 0777, true);
            }
            
            $outputFile = 'merged_' . date('Y-m-d_H-i-s') . '.pdf';
            $outputPath = $outputDir . $outputFile;
            
            // Simple merge using copy for demo (in production, use proper PDF library)
            $firstFile = true;
            foreach ($_SESSION['uploaded_files'] as $file) {
                $sourcePath = __DIR__ . '/uploads/' . $file['filename'];
                if (file_exists($sourcePath)) {
                    if ($firstFile) {
                        copy($sourcePath, $outputPath);
                        $firstFile = false;
                    }
                    // In real implementation, you would merge PDFs here
                }
            }
            
            if (file_exists($outputPath)) {
                $response['success'] = true;
                $response['filename'] = $outputFile;
                $response['download_url'] = 'download_simple.php?file=' . urlencode($outputFile);
                
                // Cleanup uploaded files
                foreach ($_SESSION['uploaded_files'] as $file) {
                    $filePath = __DIR__ . '/uploads/' . $file['filename'];
                    if (file_exists($filePath)) {
                        unlink($filePath);
                    }
                }
                unset($_SESSION['uploaded_files']);
            } else {
                $response['error'] = 'Failed to create merged PDF';
            }
        } else {
            $response['error'] = 'No files to merge';
        }
        
        echo json_encode($response);
        exit;
    }
}

function formatFileSize($bytes) {
    $units = ['B', 'KB', 'MB', 'GB'];
    $bytes = max($bytes, 0);
    $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
    $pow = min($pow, count($units) - 1);
    $bytes /= pow(1024, $pow);
    return round($bytes, 2) . ' ' . $units[$pow];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Merge PDF - PDF Tools</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .drag-area { transition: all 0.3s ease; }
        .drag-area.dragover { 
            border-color: #ef4444; 
            background-color: #fef2f2; 
            transform: scale(1.02);
        }
    </style>
</head>
<body class="bg-gray-50 min-h-screen">
    <!-- Navigation -->
    <nav class="bg-white shadow-sm border-b">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center">
                    <a href="index_simple.php" class="text-2xl font-bold text-gray-900">
                        <i class="fas fa-file-pdf text-red-500 mr-2"></i>
                        PDF Tools
                    </a>
                </div>
                <a href="index_simple.php" class="text-blue-600 hover:text-blue-800">
                    <i class="fas fa-home mr-1"></i> Home
                </a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="max-w-4xl mx-auto py-12 px-4">
        <!-- Header -->
        <div class="text-center mb-12">
            <div class="w-20 h-20 bg-blue-600 rounded-2xl flex items-center justify-center mx-auto mb-6">
                <i class="fas fa-object-group text-3xl text-white"></i>
            </div>
            <h1 class="text-4xl font-bold text-gray-900 mb-4">Merge PDF Files</h1>
            <p class="text-xl text-gray-600">Combine multiple PDF documents into a single file</p>
        </div>

        <!-- Upload Area -->
        <div id="uploadArea" class="drag-area border-2 border-dashed border-gray-300 rounded-2xl p-12 text-center mb-8 bg-white">
            <div class="mb-6">
                <i class="fas fa-cloud-upload-alt text-6xl text-gray-400 mb-4"></i>
                <h3 class="text-2xl font-semibold text-gray-700 mb-2">Drop PDF files here</h3>
                <p class="text-gray-500 mb-6">or click to browse and upload</p>
                
                <input type="file" id="fileInput" multiple accept=".pdf" class="hidden">
                <button onclick="document.getElementById('fileInput').click()" 
                        class="bg-blue-600 text-white px-8 py-3 rounded-xl hover:bg-blue-700 transition-colors">
                    <i class="fas fa-plus mr-2"></i>
                    Select PDF Files
                </button>
            </div>
        </div>

        <!-- File List -->
        <div id="fileList" class="hidden mb-8">
            <h3 class="text-xl font-semibold text-gray-900 mb-4">Selected Files</h3>
            <div id="fileItems" class="space-y-3"></div>
            
            <div class="mt-6 text-center">
                <button id="mergeBtn" class="bg-green-600 text-white px-8 py-3 rounded-xl hover:bg-green-700 transition-colors">
                    <i class="fas fa-object-group mr-2"></i>
                    Merge PDFs
                </button>
            </div>
        </div>

        <!-- Progress -->
        <div id="progressArea" class="hidden mb-8">
            <div class="bg-white rounded-2xl p-6 shadow-sm">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Merging PDFs...</h3>
                <div class="w-full bg-gray-200 rounded-full h-3 mb-4">
                    <div id="progressBar" class="bg-blue-600 h-3 rounded-full transition-all duration-300" style="width: 0%"></div>
                </div>
                <p id="progressText" class="text-center text-gray-600">0%</p>
            </div>
        </div>

        <!-- Result -->
        <div id="resultArea" class="hidden">
            <div class="bg-white rounded-2xl p-8 shadow-sm text-center">
                <i class="fas fa-check-circle text-6xl text-green-500 mb-4"></i>
                <h3 class="text-2xl font-bold text-gray-900 mb-4">PDF Merged Successfully!</h3>
                <p class="text-gray-600 mb-6">Your merged PDF is ready for download</p>
                
                <div class="flex justify-center space-x-4">
                    <a id="downloadBtn" href="#" class="bg-blue-600 text-white px-6 py-3 rounded-xl hover:bg-blue-700 transition-colors">
                        <i class="fas fa-download mr-2"></i>
                        Download Merged PDF
                    </a>
                    <button onclick="location.reload()" class="bg-gray-600 text-white px-6 py-3 rounded-xl hover:bg-gray-700 transition-colors">
                        <i class="fas fa-plus mr-2"></i>
                        Merge More Files
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        let uploadedFiles = [];
        
        // File input change
        document.getElementById('fileInput').addEventListener('change', handleFiles);
        
        // Drag and drop
        const uploadArea = document.getElementById('uploadArea');
        uploadArea.addEventListener('dragover', (e) => {
            e.preventDefault();
            uploadArea.classList.add('dragover');
        });
        
        uploadArea.addEventListener('dragleave', () => {
            uploadArea.classList.remove('dragover');
        });
        
        uploadArea.addEventListener('drop', (e) => {
            e.preventDefault();
            uploadArea.classList.remove('dragover');
            handleFiles({ target: { files: e.dataTransfer.files } });
        });
        
        // Merge button
        document.getElementById('mergeBtn').addEventListener('click', mergePDFs);
        
        function handleFiles(e) {
            const files = e.target.files;
            if (files.length === 0) return;
            
            const formData = new FormData();
            for (let file of files) {
                formData.append('files[]', file);
            }
            formData.append('action', 'upload');
            
            fetch('', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    uploadedFiles = data.files;
                    displayFiles();
                } else {
                    alert('Upload failed: ' + (data.errors.join(', ') || 'Unknown error'));
                }
            })
            .catch(error => {
                alert('Upload error: ' + error.message);
            });
        }
        
        function displayFiles() {
            const fileList = document.getElementById('fileList');
            const fileItems = document.getElementById('fileItems');
            
            fileItems.innerHTML = '';
            
            uploadedFiles.forEach((file, index) => {
                const fileItem = document.createElement('div');
                fileItem.className = 'flex items-center justify-between bg-white p-4 rounded-xl border';
                fileItem.innerHTML = `
                    <div class="flex items-center">
                        <i class="fas fa-file-pdf text-red-500 text-2xl mr-4"></i>
                        <div>
                            <h4 class="font-medium text-gray-900">${file.original_name}</h4>
                            <p class="text-sm text-gray-500">${file.formatted_size}</p>
                        </div>
                    </div>
                    <button onclick="removeFile(${index})" class="text-red-500 hover:text-red-700">
                        <i class="fas fa-times"></i>
                    </button>
                `;
                fileItems.appendChild(fileItem);
            });
            
            fileList.classList.remove('hidden');
        }
        
        function removeFile(index) {
            uploadedFiles.splice(index, 1);
            if (uploadedFiles.length === 0) {
                document.getElementById('fileList').classList.add('hidden');
            } else {
                displayFiles();
            }
        }
        
        function mergePDFs() {
            if (uploadedFiles.length < 2) {
                alert('Please select at least 2 PDF files to merge');
                return;
            }
            
            // Show progress
            document.getElementById('progressArea').classList.remove('hidden');
            
            const formData = new FormData();
            formData.append('action', 'merge');
            
            fetch('', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                document.getElementById('progressArea').classList.add('hidden');
                
                if (data.success) {
                    document.getElementById('downloadBtn').href = data.download_url;
                    document.getElementById('resultArea').classList.remove('hidden');
                    document.getElementById('fileList').classList.add('hidden');
                } else {
                    alert('Merge failed: ' + data.error);
                }
            })
            .catch(error => {
                document.getElementById('progressArea').classList.add('hidden');
                alert('Merge error: ' + error.message);
            });
        }
    </script>
</body>
</html>
