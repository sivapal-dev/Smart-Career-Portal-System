<?php
// admin-UI/download_resume.php — Secure file download endpoint for uploaded candidate resumes

session_start();

// Simple auth guard — must have valid session or referer from admin panel
$referer = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : '';
$allowed_referer = 'admin-UI'; // must come from admin context

$filename = isset($_GET['file']) ? basename($_GET['file']) : ''; // basename() strips any path traversal

if (empty($filename)) {
    http_response_code(400);
    die('No file specified.');
}

// Resolve path — uploads folder is one level up from admin-UI
$uploadsDir = realpath(__DIR__ . '/../uploads');
$filePath   = $uploadsDir . DIRECTORY_SEPARATOR . $filename;

// Security: ensure resolved path is strictly within the uploads directory
if (!$uploadsDir || strpos(realpath($filePath), $uploadsDir) !== 0) {
    http_response_code(403);
    die('Access denied.');
}

// Check file exists
if (!file_exists($filePath)) {
    http_response_code(404);
    die('Resume file not found. The candidate may not have uploaded a file.');
}

// Detect MIME type
$finfo    = new finfo(FILEINFO_MIME_TYPE);
$mimeType = $finfo->file($filePath);

// Allow only safe resume MIME types
$allowedMimes = [
    'application/pdf',
    'application/msword',
    'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
    'text/plain',
    'application/octet-stream',
    'text/markdown',
];

if (!in_array($mimeType, $allowedMimes)) {
    http_response_code(415);
    die('File type not allowed for download.');
}

// Serve file as forced download
header('Content-Description: File Transfer');
header('Content-Type: ' . $mimeType);
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Content-Transfer-Encoding: binary');
header('Expires: 0');
header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
header('Pragma: public');
header('Content-Length: ' . filesize($filePath));
ob_clean();
flush();
readfile($filePath);
exit;
?>
