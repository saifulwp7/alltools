<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Merge PDF - PDF Tools</title>
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        body { font-family: 'Inter', sans-serif; }
        .drag-area { transition: all 0.3s ease; }
        .drag-area.dragover { 
            border-color: #ef4444; 
            background-color: #fef2f2; 
            transform: scale(1.02);
        }
        .file-item { animation: slideIn 0.3s ease-out; }
        @keyframes slideIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .progress-bar { transition: width 0.3s ease; }
    </style>
</head>
<body class="bg-gray-50 min-h-screen">
    <!-- Navigation -->
    <nav class="bg-white shadow-sm border-b">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center">
                    <a href="index.php" class="flex-shrink-0">
                        <h1 class="text-2xl font-bold text-gray-900">
                            <i class="fas fa-file-pdf text-red-500 mr-2"></i>
                            PDF Tools
                        </h1>
                    </a>
                    <div class="ml-6">
                        <span class="text-gray-500">/</span>
                        <span class="ml-2 text-gray-700 font-medium">Merge PDF</span>
                    </div>
                </div>
                <a href="index.php" class="text-gray-600 hover:text-blue-600 transition-colors">
                    <i class="fas fa-arrow-left mr-2"></i>
                    Back to Tools
                </a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="max-w-6xl mx-auto py-8 px-4">
        <!-- Header -->
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-2">Merge PDF</h1>
            <p class="text-gray-600">
                Combine PDFs in the <span class="text-blue-600 font-medium">order you want</span> with the easiest PDF merger available.
            </p>
        </div>

        <!-- Upload Area -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-8 mb-8">
            <div id="uploadArea" class="drag-area border-2 border-dashed border-gray-300 rounded-xl p-16 text-center cursor-pointer hover:border-red-400 transition-colors">
                <div id="uploadContent">
                    <h3 class="text-xl font-semibold text-gray-700 mb-4">Select Merge files</h3>
                    <p class="text-gray-500 mb-6">or drop files here</p>
                    <button type="button" class="bg-red-500 text-white px-8 py-3 rounded-lg hover:bg-red-600 transition-colors font-medium">
                        Select Merge files
                    </button>
                </div>
                <input type="file" id="fileInput" multiple accept=".pdf" class="hidden">
            </div>
            
            <!-- Cloud Storage Options -->
            <div class="mt-6">
                <p class="text-center text-gray-500 text-sm mb-4">or add from</p>
                <div class="flex justify-center space-x-4">
                    <button class="flex items-center px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors">
                        <i class="fab fa-google-drive text-blue-500 mr-2"></i>
                        <span class="text-sm text-gray-700">Google Drive</span>
                    </button>
                    <button class="flex items-center px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors">
                        <i class="fab fa-dropbox text-blue-600 mr-2"></i>
                        <span class="text-sm text-gray-700">Dropbox</span>
                    </button>
                </div>
            </div>
            
            <!-- File List -->
            <div id="fileList" class="mt-8 hidden">
                <div class="flex items-center justify-between mb-6">
                    <h4 class="text-lg font-semibold text-gray-900">Selected Files</h4>
                    <div class="flex items-center space-x-4">
                        <button id="addMoreBtn" class="bg-gray-700 text-white px-4 py-2 rounded-lg hover:bg-gray-800 transition-colors text-sm">
                            <i class="fas fa-plus mr-2"></i>
                            Add more files
                        </button>
                        <div class="flex items-center text-sm text-gray-600">
                            <i class="fas fa-arrows-alt-v mr-2"></i>
                            To change the order of your PDFs, drag and drop the files as you want.
                        </div>
                    </div>
                </div>
                <div id="fileItems" class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-4 mb-8"></div>
                
                <!-- Merge Button -->
                <div class="text-right">
                    <button id="mergeBtn" class="bg-red-500 text-white px-8 py-3 rounded-lg hover:bg-red-600 transition-colors disabled:opacity-50 disabled:cursor-not-allowed font-medium">
                        <i class="fas fa-object-group mr-2"></i>
                        Merge PDF
                    </button>
                </div>
            </div>
        </div>

        <!-- Progress -->
        <div id="progressArea" class="bg-white rounded-2xl shadow-lg p-8 hidden">
            <div class="text-center mb-6">
                <i class="fas fa-cog fa-spin text-4xl text-red-600 mb-4"></i>
                <h3 class="text-xl font-semibold text-gray-900">Merging your PDFs...</h3>
                <p class="text-gray-600">Please wait while we combine your documents</p>
            </div>
            
            <div class="w-full bg-gray-200 rounded-full h-3">
                <div id="progressBar" class="progress-bar bg-red-600 h-3 rounded-full" style="width: 0%"></div>
            </div>
            <div id="progressText" class="text-center mt-2 text-sm text-gray-600">0%</div>
        </div>

        <!-- Result -->
        <div id="resultArea" class="bg-white rounded-xl shadow-sm border border-gray-200 p-8 hidden">
            <div class="text-center">
                <h3 class="text-2xl font-bold text-gray-900 mb-4">PDFs have been merged!</h3>
                
                <div class="flex justify-center mb-6">
                    <button onclick="pdfMerger.reset()" class="bg-gray-100 hover:bg-gray-200 p-2 rounded-lg mr-2">
                        <i class="fas fa-arrow-left text-gray-600"></i>
                    </button>
                    <a id="downloadBtn" href="#" class="bg-red-500 text-white px-8 py-3 rounded-lg hover:bg-red-600 transition-colors font-medium">
                        <i class="fas fa-download mr-2"></i>
                        Download merged PDF
                    </a>
                    <div class="flex ml-2 space-x-1">
                        <button class="bg-red-100 hover:bg-red-200 p-2 rounded-lg">
                            <i class="fas fa-times text-red-600"></i>
                        </button>
                        <button class="bg-red-100 hover:bg-red-200 p-2 rounded-lg">
                            <i class="fas fa-share text-red-600"></i>
                        </button>
                        <button class="bg-red-100 hover:bg-red-200 p-2 rounded-lg">
                            <i class="fas fa-info text-red-600"></i>
                        </button>
                    </div>
                </div>
                
                <div id="downloadInfo" class="bg-gray-50 rounded-lg p-4 mb-8">
                    <!-- Download info will be populated by JavaScript -->
                </div>
                
                <!-- Continue to section -->
                <div class="border-t pt-8">
                    <h4 class="text-lg font-semibold text-gray-900 mb-6">Continue to...</h4>
                    <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                        <a href="#" class="flex items-center p-3 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors">
                            <div class="w-8 h-8 bg-green-100 rounded flex items-center justify-center mr-3">
                                <i class="fas fa-compress text-green-600 text-sm"></i>
                            </div>
                            <span class="text-sm font-medium text-gray-700">Compress PDF</span>
                        </a>
                        <a href="#" class="flex items-center p-3 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors">
                            <div class="w-8 h-8 bg-orange-100 rounded flex items-center justify-center mr-3">
                                <i class="fas fa-cut text-orange-600 text-sm"></i>
                            </div>
                            <span class="text-sm font-medium text-gray-700">Split PDF</span>
                        </a>
                        <a href="#" class="flex items-center p-3 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors">
                            <div class="w-8 h-8 bg-blue-100 rounded flex items-center justify-center mr-3">
                                <i class="fas fa-file-word text-blue-600 text-sm"></i>
                            </div>
                            <span class="text-sm font-medium text-gray-700">Add page numbers</span>
                        </a>
                        <a href="#" class="flex items-center p-3 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors">
                            <div class="w-8 h-8 bg-purple-100 rounded flex items-center justify-center mr-3">
                                <i class="fas fa-tint text-purple-600 text-sm"></i>
                            </div>
                            <span class="text-sm font-medium text-gray-700">Add watermark</span>
                        </a>
                        <a href="#" class="flex items-center p-3 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors">
                            <div class="w-8 h-8 bg-yellow-100 rounded flex items-center justify-center mr-3">
                                <i class="fas fa-redo text-yellow-600 text-sm"></i>
                            </div>
                            <span class="text-sm font-medium text-gray-700">Rotate PDF</span>
                        </a>
                        <a href="#" class="flex items-center p-3 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors">
                            <div class="w-8 h-8 bg-blue-100 rounded flex items-center justify-center mr-3">
                                <i class="fas fa-shield-alt text-blue-600 text-sm"></i>
                            </div>
                            <span class="text-sm font-medium text-gray-700">Protect PDF</span>
                        </a>
                    </div>
                    <div class="mt-4 text-center">
                        <a href="index.php" class="text-red-500 hover:text-red-600 text-sm font-medium">See more</a>
                    </div>
                </div>
                
                <div class="mt-8">
                    <button id="newMergeBtn" class="bg-gray-100 text-gray-700 px-6 py-2 rounded-lg hover:bg-gray-200 transition-colors">
                        <i class="fas fa-plus mr-2"></i>
                        Merge More Files
                    </button>
                </div>
            </div>
        </div>

        <!-- Features -->
        <div class="mt-16">
            <h2 class="text-2xl font-bold text-gray-900 text-center mb-8">Why Choose Our PDF Merger?</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="text-center">
                    <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-shield-alt text-blue-600"></i>
                    </div>
                    <h3 class="font-semibold text-gray-900 mb-2">Secure & Private</h3>
                    <p class="text-gray-600">Your files are processed securely and deleted after 1 hour</p>
                </div>
                <div class="text-center">
                    <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-bolt text-green-600"></i>
                    </div>
                    <h3 class="font-semibold text-gray-900 mb-2">Lightning Fast</h3>
                    <p class="text-gray-600">Merge multiple PDFs in seconds with our optimized engine</p>
                </div>
                <div class="text-center">
                    <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-mobile-alt text-purple-600"></i>
                    </div>
                    <h3 class="font-semibold text-gray-900 mb-2">Works Everywhere</h3>
                    <p class="text-gray-600">Compatible with all devices and browsers</p>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Merge PDF Tool JavaScript
        class PDFMerger {
            constructor() {
                this.files = [];
                this.init();
            }
            
            init() {
                this.setupEventListeners();
            }
            
            setupEventListeners() {
                const uploadArea = document.getElementById('uploadArea');
                const fileInput = document.getElementById('fileInput');
                const mergeBtn = document.getElementById('mergeBtn');
                const newMergeBtn = document.getElementById('newMergeBtn');
                const addMoreBtn = document.getElementById('addMoreBtn');
                
                // Upload area click
                uploadArea.addEventListener('click', () => fileInput.click());
                
                // File input change
                fileInput.addEventListener('change', (e) => this.handleFiles(e.target.files));
                
                // Add more files button
                if (addMoreBtn) {
                    addMoreBtn.addEventListener('click', () => fileInput.click());
                }
                
                // Drag and drop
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
                    this.handleFiles(e.dataTransfer.files);
                });
                
                // Merge button
                mergeBtn.addEventListener('click', () => this.mergeFiles());
                
                // New merge button
                if (newMergeBtn) {
                    newMergeBtn.addEventListener('click', () => this.reset());
                }
            }
            
            handleFiles(fileList) {
                const validFiles = Array.from(fileList).filter(file => {
                    if (file.type !== 'application/pdf') {
                        this.showError('Please select only PDF files');
                        return false;
                    }
                    if (file.size > 50 * 1024 * 1024) { // 50MB limit
                        this.showError('File size must be less than 50MB');
                        return false;
                    }
                    return true;
                });
                
                if (validFiles.length === 0) return;
                
                this.files = [...this.files, ...validFiles];
                this.updateFileList();
                this.showFileList();
            }
            
            updateFileList() {
                const fileItems = document.getElementById('fileItems');
                fileItems.innerHTML = '';
                
                this.files.forEach((file, index) => {
                    const fileItem = document.createElement('div');
                    fileItem.className = 'file-item bg-white border border-gray-200 rounded-lg p-4 hover:shadow-md transition-shadow cursor-move';
                    fileItem.draggable = true;
                    fileItem.dataset.index = index;
                    
                    // Create PDF thumbnail placeholder
                    const fileName = file.name.length > 20 ? file.name.substring(0, 17) + '...' : file.name;
                    
                    fileItem.innerHTML = `
                        <div class="text-center">
                            <div class="w-full h-24 bg-gray-100 rounded-lg mb-3 flex items-center justify-center border-2 border-dashed border-gray-300">
                                <i class="fas fa-file-pdf text-red-500 text-2xl"></i>
                            </div>
                            <div class="text-xs font-medium text-gray-900 mb-1">${fileName}</div>
                            <div class="text-xs text-gray-500">${this.formatFileSize(file.size)}</div>
                            <button onclick="pdfMerger.removeFile(${index})" class="mt-2 text-red-500 hover:text-red-700 text-xs">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    `;
                    
                    fileItems.appendChild(fileItem);
                });
            }
            
            removeFile(index) {
                this.files.splice(index, 1);
                this.updateFileList();
                
                if (this.files.length === 0) {
                    this.hideFileList();
                }
            }
            
            showFileList() {
                document.getElementById('fileList').classList.remove('hidden');
            }
            
            hideFileList() {
                document.getElementById('fileList').classList.add('hidden');
            }
            
            async mergeFiles() {
                if (this.files.length < 2) {
                    this.showError('Please select at least 2 PDF files to merge');
                    return;
                }
                
                this.showProgress();
                
                // Simulate merge process for demo
                setTimeout(() => {
                    this.showResult({
                        success: true,
                        filename: 'merged_document.pdf',
                        file_size: '2.5 MB',
                        download_url: '#'
                    });
                }, 3000);
            }
            
            showProgress() {
                document.getElementById('progressArea').classList.remove('hidden');
                
                // Simulate progress
                let progress = 0;
                const interval = setInterval(() => {
                    progress += Math.random() * 30;
                    if (progress > 90) progress = 90;
                    
                    document.getElementById('progressBar').style.width = progress + '%';
                    document.getElementById('progressText').textContent = Math.round(progress) + '%';
                }, 500);
                
                // Store interval for cleanup
                this.progressInterval = interval;
            }
            
            hideProgress() {
                document.getElementById('progressArea').classList.add('hidden');
                if (this.progressInterval) {
                    clearInterval(this.progressInterval);
                }
            }
            
            showResult(result) {
                this.hideProgress();
                
                // Complete progress bar
                document.getElementById('progressBar').style.width = '100%';
                document.getElementById('progressText').textContent = '100%';
                
                // Show result
                const downloadInfo = document.getElementById('downloadInfo');
                downloadInfo.innerHTML = `
                    <div class="flex items-center justify-between">
                        <div>
                            <div class="font-medium text-gray-900">${result.filename}</div>
                            <div class="text-sm text-gray-500">File size: ${result.file_size}</div>
                        </div>
                        <i class="fas fa-file-pdf text-red-500 text-2xl"></i>
                    </div>
                `;
                
                document.getElementById('downloadBtn').href = result.download_url;
                document.getElementById('resultArea').classList.remove('hidden');
            }
            
            showError(message) {
                alert('Error: ' + message);
            }
            
            formatFileSize(bytes) {
                const units = ['B', 'KB', 'MB', 'GB'];
                let size = bytes;
                let unitIndex = 0;
                
                while (size >= 1024 && unitIndex < units.length - 1) {
                    size /= 1024;
                    unitIndex++;
                }
                
                return Math.round(size * 100) / 100 + ' ' + units[unitIndex];
            }
            
            reset() {
                this.files = [];
                this.hideFileList();
                document.getElementById('resultArea').classList.add('hidden');
                document.getElementById('progressArea').classList.add('hidden');
                document.getElementById('fileInput').value = '';
            }
        }
        
        // Initialize the PDF merger
        const pdfMerger = new PDFMerger();
    </script>
</body>
</html>
