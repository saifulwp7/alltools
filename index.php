<?php
session_start();

// Check if user is logged in
$isLoggedIn = isset($_SESSION['user_id']);
$user = null;

if ($isLoggedIn) {
    // Try to get user info if database is available
    try {
        require_once 'config/config.php';
        require_once 'includes/Database.php';
        
        $db = new Database();
        $stmt = $db->getConnection()->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute([$_SESSION['user_id']]);
        $user = $stmt->fetch();
    } catch (Exception $e) {
        // Database not available, continue without user data
        error_log("Database error in index.php: " . $e->getMessage());
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PDF Tools - Every tool you need to work with PDFs in one place</title>
    <meta name="description" content="Professional PDF tools for merge, split, compress, convert and edit PDFs online. Free and secure PDF processing tools.">
    <meta property="og:title" content="PDF Tools - Complete PDF Solution">
    <meta property="og:description" content="Every tool you need to work with PDFs in one place">
    <meta property="og:type" content="website">
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        body { font-family: 'Inter', sans-serif; }
        .tool-card:hover { transform: translateY(-2px); }
        .category-tab.active { border-bottom: 2px solid #3b82f6; color: #3b82f6; }
        .search-focus:focus { box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1); }
    </style>
</head>
<body class="bg-gray-50 min-h-screen">
    <!-- Navigation -->
    <nav class="bg-white shadow-sm border-b">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center space-x-8">
                    <div class="flex-shrink-0">
                        <h1 class="text-xl font-bold text-gray-900">
                            <i class="fas fa-file-pdf text-red-500 mr-2"></i>
                            iLovePDF
                        </h1>
                    </div>
                    
                    <!-- Navigation Links -->
                    <div class="hidden md:flex space-x-6">
                        <a href="tools/merge-pdf.php" class="text-red-500 font-medium hover:text-red-600">MERGE PDF</a>
                        <a href="tools/split-pdf.php" class="text-gray-700 hover:text-red-500">SPLIT PDF</a>
                        <a href="tools/compress-pdf.php" class="text-gray-700 hover:text-red-500">COMPRESS PDF</a>
                        <a href="tools/convert-pdf.php" class="text-gray-700 hover:text-red-500">CONVERT PDF</a>
                        <button id="megaMenuBtn" class="flex items-center text-gray-700 hover:text-red-500">
                            <span class="mr-1">ALL PDF TOOLS</span>
                            <i class="fas fa-chevron-down text-xs"></i>
                        </button>
                    </div>
                </div>
                
                <!-- Right side buttons -->
                <div class="flex items-center space-x-4">
                    <?php if ($isLoggedIn): ?>
                        <div class="flex items-center space-x-3">
                            <span class="text-sm text-gray-700">Hello, <?php echo htmlspecialchars($user['name'] ?? 'User'); ?></span>
                            <a href="auth/logout.php" class="text-gray-700 hover:text-red-500 text-sm">Logout</a>
                        </div>
                    <?php else: ?>
                        <a href="auth/login.php" class="text-gray-700 hover:text-red-500 text-sm">Log in</a>
                        <a href="auth/register.php" class="bg-red-500 text-white px-4 py-2 rounded text-sm hover:bg-red-600">Sign up</a>
                    <?php endif; ?>
                </div>
                
                <!-- Mobile menu button -->
                <div class="md:hidden">
                    <button id="mobileMenuBtn" class="text-gray-700 hover:text-red-500">
                        <i class="fas fa-bars text-xl"></i>
                    </button>
                </div>
            </div>
        </div>
        
        <!-- Mega Menu -->
        <div id="megaMenu" class="hidden absolute top-16 left-0 w-full bg-white shadow-lg border-t z-50">
            <div class="max-w-7xl mx-auto px-4 py-8">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
                    <!-- Organize PDF -->
                    <div>
                        <h3 class="font-semibold text-gray-900 mb-4 flex items-center">
                            <i class="fas fa-layer-group text-blue-500 mr-2"></i>
                            Organize PDF
                        </h3>
                        <ul class="space-y-2">
                            <li><a href="tools/merge-pdf.php" class="text-gray-600 hover:text-blue-600 flex items-center"><i class="fas fa-object-group mr-2 w-4"></i>Merge PDF</a></li>
                            <li><a href="tools/split-pdf.php" class="text-gray-600 hover:text-blue-600 flex items-center"><i class="fas fa-cut mr-2 w-4"></i>Split PDF</a></li>
                            <li><a href="tools/rotate-pdf.php" class="text-gray-600 hover:text-blue-600 flex items-center"><i class="fas fa-redo mr-2 w-4"></i>Rotate PDF</a></li>
                            <li><a href="tools/organize-pdf.php" class="text-gray-600 hover:text-blue-600 flex items-center"><i class="fas fa-sort mr-2 w-4"></i>Organize PDF</a></li>
                            <li><a href="tools/page-numbers.php" class="text-gray-600 hover:text-blue-600 flex items-center"><i class="fas fa-hashtag mr-2 w-4"></i>Page Numbers</a></li>
                            <li><a href="tools/compare-pdf.php" class="text-gray-600 hover:text-blue-600 flex items-center"><i class="fas fa-balance-scale mr-2 w-4"></i>Compare PDF</a></li>
                        </ul>
                    </div>
                    
                    <!-- Optimize PDF -->
                    <div>
                        <h3 class="font-semibold text-gray-900 mb-4 flex items-center">
                            <i class="fas fa-compress-alt text-green-500 mr-2"></i>
                            Optimize PDF
                        </h3>
                        <ul class="space-y-2">
                            <li><a href="tools/compress-pdf.php" class="text-gray-600 hover:text-blue-600 flex items-center"><i class="fas fa-compress mr-2 w-4"></i>Compress PDF</a></li>
                            <li><a href="tools/summarize-pdf.php" class="text-gray-600 hover:text-blue-600 flex items-center"><i class="fas fa-file-alt mr-2 w-4"></i>Summarize PDF</a></li>
                            <li><a href="tools/repair-pdf.php" class="text-gray-600 hover:text-blue-600 flex items-center"><i class="fas fa-wrench mr-2 w-4"></i>Repair PDF</a></li>
                            <li><a href="tools/ocr-pdf.php" class="text-gray-600 hover:text-blue-600 flex items-center"><i class="fas fa-eye mr-2 w-4"></i>OCR PDF</a></li>
                        </ul>
                    </div>
                    
                    <!-- Convert From PDF -->
                    <div>
                        <h3 class="font-semibold text-gray-900 mb-4 flex items-center">
                            <i class="fas fa-exchange-alt text-purple-500 mr-2"></i>
                            Convert From PDF
                        </h3>
                        <ul class="space-y-2">
                            <li><a href="#" class="text-gray-600 hover:text-blue-600 flex items-center"><i class="fas fa-file-word mr-2 w-4"></i>PDF to Word</a></li>
                            <li><a href="#" class="text-gray-600 hover:text-blue-600 flex items-center"><i class="fas fa-file-powerpoint mr-2 w-4"></i>PDF to PowerPoint</a></li>
                            <li><a href="#" class="text-gray-600 hover:text-blue-600 flex items-center"><i class="fas fa-file-excel mr-2 w-4"></i>PDF to Excel</a></li>
                            <li><a href="#" class="text-gray-600 hover:text-blue-600 flex items-center"><i class="fas fa-image mr-2 w-4"></i>PDF to JPG</a></li>
                            <li><a href="#" class="text-gray-600 hover:text-blue-600 flex items-center"><i class="fas fa-file-archive mr-2 w-4"></i>PDF to PDF/A</a></li>
                        </ul>
                    </div>
                    
                    <!-- Convert To PDF -->
                    <div>
                        <h3 class="font-semibold text-gray-900 mb-4 flex items-center">
                            <i class="fas fa-arrow-right text-orange-500 mr-2"></i>
                            Convert To PDF
                        </h3>
                        <ul class="space-y-2">
                            <li><a href="#" class="text-gray-600 hover:text-blue-600 flex items-center"><i class="fas fa-file-word mr-2 w-4"></i>Word to PDF</a></li>
                            <li><a href="#" class="text-gray-600 hover:text-blue-600 flex items-center"><i class="fas fa-file-powerpoint mr-2 w-4"></i>PowerPoint to PDF</a></li>
                            <li><a href="#" class="text-gray-600 hover:text-blue-600 flex items-center"><i class="fas fa-file-excel mr-2 w-4"></i>Excel to PDF</a></li>
                            <li><a href="#" class="text-gray-600 hover:text-blue-600 flex items-center"><i class="fas fa-image mr-2 w-4"></i>JPG to PDF</a></li>
                            <li><a href="#" class="text-gray-600 hover:text-blue-600 flex items-center"><i class="fas fa-code mr-2 w-4"></i>HTML to PDF</a></li>
                            <li><a href="#" class="text-gray-600 hover:text-blue-600 flex items-center"><i class="fas fa-scanner mr-2 w-4"></i>Scan to PDF</a></li>
                        </ul>
                    </div>
                    
                    <!-- Edit PDF -->
                    <div>
                        <h3 class="font-semibold text-gray-900 mb-4 flex items-center">
                            <i class="fas fa-edit text-indigo-500 mr-2"></i>
                            Edit PDF
                        </h3>
                        <ul class="space-y-2">
                            <li><a href="#" class="text-gray-600 hover:text-blue-600 flex items-center"><i class="fas fa-pen mr-2 w-4"></i>Edit PDF</a></li>
                            <li><a href="#" class="text-gray-600 hover:text-blue-600 flex items-center"><i class="fas fa-crop mr-2 w-4"></i>Crop PDF</a></li>
                        </ul>
                    </div>
                    
                    <!-- Security -->
                    <div>
                        <h3 class="font-semibold text-gray-900 mb-4 flex items-center">
                            <i class="fas fa-shield-alt text-red-500 mr-2"></i>
                            Security
                        </h3>
                        <ul class="space-y-2">
                            <li><a href="#" class="text-gray-600 hover:text-blue-600 flex items-center"><i class="fas fa-signature mr-2 w-4"></i>Sign PDF</a></li>
                            <li><a href="#" class="text-gray-600 hover:text-blue-600 flex items-center"><i class="fas fa-tint mr-2 w-4"></i>Watermark</a></li>
                            <li><a href="#" class="text-gray-600 hover:text-blue-600 flex items-center"><i class="fas fa-unlock mr-2 w-4"></i>Unlock PDF</a></li>
                            <li><a href="#" class="text-gray-600 hover:text-blue-600 flex items-center"><i class="fas fa-lock mr-2 w-4"></i>Protect PDF</a></li>
                            <li><a href="#" class="text-gray-600 hover:text-blue-600 flex items-center"><i class="fas fa-eraser mr-2 w-4"></i>Redact PDF</a></li>
                        </ul>
                    </div>
                    
                    <!-- Image Tools -->
                    <div>
                        <h3 class="font-semibold text-gray-900 mb-4 flex items-center">
                            <i class="fas fa-images text-pink-500 mr-2"></i>
                            Image Tools
                        </h3>
                        <ul class="space-y-2">
                            <li><a href="#" class="text-gray-600 hover:text-blue-600 flex items-center"><i class="fas fa-compress mr-2 w-4"></i>Compress Image</a></li>
                            <li><a href="#" class="text-gray-600 hover:text-blue-600 flex items-center"><i class="fas fa-exchange-alt mr-2 w-4"></i>Convert Image</a></li>
                            <li><a href="#" class="text-gray-600 hover:text-blue-600 flex items-center"><i class="fas fa-magic mr-2 w-4"></i>Remove Background</a></li>
                            <li><a href="#" class="text-gray-600 hover:text-blue-600 flex items-center"><i class="fas fa-cut mr-2 w-4"></i>Split Image</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="bg-white py-16">
        <div class="max-w-6xl mx-auto text-center px-4">
            <h1 class="text-4xl md:text-5xl font-bold text-gray-900 mb-4">
                Every tool you need to work with PDFs in one place
            </h1>
            <p class="text-lg text-gray-600 mb-2">
                Every tool you need to use PDFs, at your fingertips. All are 100% FREE and easy to use!
            </p>
            <p class="text-lg text-gray-600 mb-8">
                Merge, split, compress, convert, rotate, unlock and watermark PDFs with just a few clicks.
            </p>
            
            <!-- Search Bar -->
            <div class="max-w-lg mx-auto relative mb-8">
                <div class="relative">
                    <input 
                        type="text" 
                        id="searchInput"
                        placeholder="Search for a tool (e.g. merge, compress, word...)"
                        class="w-full px-4 py-3 text-base border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 pl-10"
                    >
                    <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                </div>
                <div id="searchResults" class="absolute top-full left-0 right-0 bg-white rounded-lg shadow-lg mt-1 hidden z-10"></div>
            </div>
        </div>
    </section>

    <!-- Category Tabs -->
    <section class="bg-gray-100 border-b">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex space-x-1 overflow-x-auto py-2">
                <button class="category-tab active whitespace-nowrap px-4 py-2 text-sm font-medium bg-gray-800 text-white rounded-full" data-category="all">
                    All
                </button>
                <button class="category-tab whitespace-nowrap px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-200 rounded-full transition-colors" data-category="organize">
                    Organize PDF
                </button>
                <button class="category-tab whitespace-nowrap px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-200 rounded-full transition-colors" data-category="optimize">
                    Optimize PDF
                </button>
                <button class="category-tab whitespace-nowrap px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-200 rounded-full transition-colors" data-category="image">
                    Image Tools
                </button>
                <button class="category-tab whitespace-nowrap px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-200 rounded-full transition-colors" data-category="convert">
                    Convert PDF
                </button>
                <button class="category-tab whitespace-nowrap px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-200 rounded-full transition-colors" data-category="edit">
                    Edit
                </button>
                <button class="category-tab whitespace-nowrap px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-200 rounded-full transition-colors" data-category="security">
                    Security
                </button>
            </div>
        </div>
    </section>

    <!-- Tools Grid -->
    <section class="py-8">
        <div class="max-w-7xl mx-auto px-4">
            <div id="toolsGrid" class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 xl:grid-cols-6 gap-4">
                <!-- Tools will be populated by JavaScript -->
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white py-12">
        <div class="max-w-7xl mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div>
                    <h3 class="text-xl font-bold mb-4">
                        <i class="fas fa-file-pdf text-red-500 mr-2"></i>
                        PDF Tools
                    </h3>
                    <p class="text-gray-400">
                        Professional PDF processing tools for all your document needs.
                    </p>
                </div>
                <div>
                    <h4 class="font-semibold mb-4">Popular Tools</h4>
                    <ul class="space-y-2 text-gray-400">
                        <li><a href="#" class="hover:text-white">Merge PDF</a></li>
                        <li><a href="#" class="hover:text-white">Split PDF</a></li>
                        <li><a href="#" class="hover:text-white">Compress PDF</a></li>
                        <li><a href="#" class="hover:text-white">PDF to Word</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-semibold mb-4">Convert</h4>
                    <ul class="space-y-2 text-gray-400">
                        <li><a href="#" class="hover:text-white">Word to PDF</a></li>
                        <li><a href="#" class="hover:text-white">Excel to PDF</a></li>
                        <li><a href="#" class="hover:text-white">PowerPoint to PDF</a></li>
                        <li><a href="#" class="hover:text-white">JPG to PDF</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-semibold mb-4">Support</h4>
                    <ul class="space-y-2 text-gray-400">
                        <li><a href="#" class="hover:text-white">Help Center</a></li>
                        <li><a href="#" class="hover:text-white">Privacy Policy</a></li>
                        <li><a href="#" class="hover:text-white">Terms of Service</a></li>
                        <li><a href="#" class="hover:text-white">Contact Us</a></li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-gray-800 mt-8 pt-8 text-center text-gray-400">
                <p>&copy; 2024 PDF Tools. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script src="assets/js/main.js"></script>
</body>
</html>
