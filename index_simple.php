<?php
// Simple working index file for PDF Tools
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PDF Tools - Working Version</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .tool-card:hover { transform: translateY(-2px); }
    </style>
</head>
<body class="bg-gray-50 min-h-screen">
    <!-- Navigation -->
    <nav class="bg-white shadow-sm border-b">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center">
                    <h1 class="text-2xl font-bold text-gray-900">
                        <i class="fas fa-file-pdf text-red-500 mr-2"></i>
                        PDF Tools
                    </h1>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="bg-gradient-to-br from-blue-50 to-indigo-100 py-20">
        <div class="max-w-4xl mx-auto text-center px-4">
            <h1 class="text-4xl md:text-6xl font-bold text-gray-900 mb-6">
                Every tool you need to work with PDFs
            </h1>
            <p class="text-xl text-gray-600 mb-8 max-w-2xl mx-auto">
                Merge, Split, Compress, Convert and Edit your PDFs with our professional tools.
            </p>
        </div>
    </section>

    <!-- Tools Grid -->
    <section class="py-12">
        <div class="max-w-7xl mx-auto px-4">
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-6">
                
                <!-- Merge PDF -->
                <div class="tool-card bg-white rounded-2xl p-6 shadow-sm hover:shadow-md transition-all duration-200 cursor-pointer border border-gray-100" onclick="window.location.href='merge_simple.php'">
                    <div class="flex flex-col items-center text-center">
                        <div class="w-16 h-16 bg-gradient-to-br from-blue-50 to-indigo-100 rounded-2xl flex items-center justify-center mb-4">
                            <i class="fas fa-object-group text-2xl text-blue-600"></i>
                        </div>
                        <h3 class="font-semibold text-gray-900 mb-2 text-lg">Merge PDF</h3>
                        <p class="text-gray-600 text-sm mb-4 leading-relaxed">Combine multiple PDFs into one</p>
                    </div>
                </div>

                <!-- Split PDF -->
                <div class="tool-card bg-white rounded-2xl p-6 shadow-sm hover:shadow-md transition-all duration-200 cursor-pointer border border-gray-100" onclick="window.location.href='split.html'">
                    <div class="flex flex-col items-center text-center">
                        <div class="w-16 h-16 bg-gradient-to-br from-green-50 to-emerald-100 rounded-2xl flex items-center justify-center mb-4">
                            <i class="fas fa-cut text-2xl text-green-600"></i>
                        </div>
                        <h3 class="font-semibold text-gray-900 mb-2 text-lg">Split PDF</h3>
                        <p class="text-gray-600 text-sm mb-4 leading-relaxed">Extract pages from your PDF</p>
                    </div>
                </div>

                <!-- Compress PDF -->
                <div class="tool-card bg-white rounded-2xl p-6 shadow-sm hover:shadow-md transition-all duration-200 cursor-pointer border border-gray-100" onclick="window.location.href='compress.html'">
                    <div class="flex flex-col items-center text-center">
                        <div class="w-16 h-16 bg-gradient-to-br from-purple-50 to-violet-100 rounded-2xl flex items-center justify-center mb-4">
                            <i class="fas fa-compress text-2xl text-purple-600"></i>
                        </div>
                        <h3 class="font-semibold text-gray-900 mb-2 text-lg">Compress PDF</h3>
                        <p class="text-gray-600 text-sm mb-4 leading-relaxed">Reduce PDF file size</p>
                    </div>
                </div>

                <!-- PDF to Word -->
                <div class="tool-card bg-white rounded-2xl p-6 shadow-sm hover:shadow-md transition-all duration-200 cursor-pointer border border-gray-100" onclick="window.location.href='pdf-to-word.html'">
                    <div class="flex flex-col items-center text-center">
                        <div class="w-16 h-16 bg-gradient-to-br from-orange-50 to-amber-100 rounded-2xl flex items-center justify-center mb-4">
                            <i class="fas fa-file-word text-2xl text-orange-600"></i>
                        </div>
                        <h3 class="font-semibold text-gray-900 mb-2 text-lg">PDF to Word</h3>
                        <p class="text-gray-600 text-sm mb-4 leading-relaxed">Convert PDF to Word document</p>
                    </div>
                </div>

                <!-- PDF to PowerPoint -->
                <div class="tool-card bg-white rounded-2xl p-6 shadow-sm hover:shadow-md transition-all duration-200 cursor-pointer border border-gray-100" onclick="window.location.href='pdf-to-powerpoint.html'">
                    <div class="flex flex-col items-center text-center">
                        <div class="w-16 h-16 bg-gradient-to-br from-red-50 to-rose-100 rounded-2xl flex items-center justify-center mb-4">
                            <i class="fas fa-file-powerpoint text-2xl text-red-600"></i>
                        </div>
                        <h3 class="font-semibold text-gray-900 mb-2 text-lg">PDF to PowerPoint</h3>
                        <p class="text-gray-600 text-sm mb-4 leading-relaxed">Convert PDF to PowerPoint</p>
                    </div>
                </div>

                <!-- More tools coming soon -->
                <div class="tool-card bg-white rounded-2xl p-6 shadow-sm border border-gray-100 opacity-50">
                    <div class="flex flex-col items-center text-center">
                        <div class="w-16 h-16 bg-gradient-to-br from-gray-50 to-slate-100 rounded-2xl flex items-center justify-center mb-4">
                            <i class="fas fa-plus text-2xl text-gray-400"></i>
                        </div>
                        <h3 class="font-semibold text-gray-900 mb-2 text-lg">More Tools</h3>
                        <p class="text-gray-600 text-sm mb-4 leading-relaxed">Coming soon...</p>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- Status Section -->
    <section class="py-8 bg-white">
        <div class="max-w-4xl mx-auto px-4 text-center">
            <h2 class="text-2xl font-bold text-gray-900 mb-4">System Status</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="bg-green-50 p-4 rounded-lg">
                    <i class="fas fa-check-circle text-green-500 text-2xl mb-2"></i>
                    <h3 class="font-semibold text-green-800">PHP Working</h3>
                    <p class="text-green-600 text-sm">Version: <?php echo PHP_VERSION; ?></p>
                </div>
                <div class="bg-blue-50 p-4 rounded-lg">
                    <i class="fas fa-server text-blue-500 text-2xl mb-2"></i>
                    <h3 class="font-semibold text-blue-800">Server Running</h3>
                    <p class="text-blue-600 text-sm">Apache/XAMPP</p>
                </div>
                <div class="bg-yellow-50 p-4 rounded-lg">
                    <i class="fas fa-clock text-yellow-500 text-2xl mb-2"></i>
                    <h3 class="font-semibold text-yellow-800">Last Updated</h3>
                    <p class="text-yellow-600 text-sm"><?php echo date('Y-m-d H:i:s'); ?></p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white py-8">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <h3 class="text-xl font-bold mb-4">
                <i class="fas fa-file-pdf text-red-500 mr-2"></i>
                PDF Tools
            </h3>
            <p class="text-gray-400 mb-4">Professional PDF processing tools for all your document needs.</p>
            <p class="text-gray-500">&copy; 2024 PDF Tools. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>
