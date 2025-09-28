<?php
// Simple download handler
if (!isset($_GET['file'])) {
    die('No file specified');
}

$filename = $_GET['file'];
$filepath = __DIR__ . '/output/' . $filename;

// Security check
if (strpos($filename, '..') !== false || strpos($filename, '/') !== false) {
    die('Invalid file name');
}

if (!file_exists($filepath)) {
    die('File not found');
}

// Set headers for download
header('Content-Type: application/pdf');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Content-Length: ' . filesize($filepath));

// Output file
readfile($filepath);

// Clean up file after download
unlink($filepath);
exit;
?>
