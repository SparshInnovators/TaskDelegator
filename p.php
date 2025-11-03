<?php
// upload.php - simple resume upload handler
// Security note: in production add authentication, CSRF, and stronger checks.

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo 'Method not allowed';
    exit;
}

if (!isset($_FILES['resume'])) {
    http_response_code(400);
    echo 'No file uploaded';
    exit;
}

$file = $_FILES['resume'];

if ($file['error'] !== UPLOAD_ERR_OK) {
    http_response_code(400);
    echo 'Upload error: ' . $file['error'];
    exit;
}

$allowed = [
    'application/pdf',
    'application/msword',
    'application/vnd.openxmlformats-officedocument.wordprocessingml.document'
];

// Use finfo to detect mime type
$finfo = finfo_open(FILEINFO_MIME_TYPE);
$mime = finfo_file($finfo, $file['tmp_name']);
finfo_close($finfo);

if (!in_array($mime, $allowed)) {
    http_response_code(400);
    echo 'Invalid file type: ' . $mime;
    exit;
}

$maxSize = 3 * 1024 * 1024; // 3 MB
if ($file['size'] > $maxSize) {
    http_response_code(400);
    echo 'File too large';
    exit;
}

// Ensure uploads directory exists
$uploadDir = __DIR__ . '/uploads';
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}

// sanitize filename
$ext = pathinfo($file['name'], PATHINFO_EXTENSION);
$base = pathinfo($file['name'], PATHINFO_FILENAME);
$safeBase = preg_replace('/[^A-Za-z0-9_\-]/', '_', $base);
$target = $uploadDir . '/' . $safeBase . '_' . time() . '.' . $ext;

if (move_uploaded_file($file['tmp_name'], $target)) {
    http_response_code(200);
    echo 'OK';
} else {
    http_response_code(500);
    echo 'Failed to save file';
}
