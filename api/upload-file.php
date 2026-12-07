<?php
// API - Real File Uploader (Prescriptions & Profile Avatars)
header('Content-Type: application/json');
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/csrf.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method Not Allowed']);
    exit;
}

csrf_protect($_POST);

$type = trim($_POST['type'] ?? $_GET['type'] ?? 'prescription');
if (!in_array($type, ['prescription', 'avatar'], true)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Invalid upload type.']);
    exit;
}

if ($type === 'avatar' && !isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Please login to update your profile photo.']);
    exit;
}

if (!isset($_FILES['file']) || $_FILES['file']['error'] !== UPLOAD_ERR_OK) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Please select a valid file to upload.']);
    exit;
}

$file = $_FILES['file'];
$maxSize = ($type === 'avatar') ? (3 * 1024 * 1024) : (5 * 1024 * 1024);
if ($file['size'] > $maxSize) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'File size exceeds the allowed limit.']);
    exit;
}

$allowedMimes = ($type === 'avatar')
    ? ['image/png', 'image/jpeg', 'image/webp']
    : ['image/png', 'image/jpeg', 'image/webp', 'application/pdf'];
$allowedExts = ($type === 'avatar')
    ? ['png', 'jpg', 'jpeg', 'webp']
    : ['png', 'jpg', 'jpeg', 'webp', 'pdf'];

$finfo = finfo_open(FILEINFO_MIME_TYPE);
$mime = finfo_file($finfo, $file['tmp_name']);
finfo_close($finfo);
$ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

if (!in_array($mime, $allowedMimes, true) || !in_array($ext, $allowedExts, true)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Unsupported file format.']);
    exit;
}

$subDir = ($type === 'avatar') ? 'avatars' : 'prescriptions';
$uploadDir = __DIR__ . '/../uploads/' . $subDir . '/';
if (!is_dir($uploadDir) && !mkdir($uploadDir, 0755, true)) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Failed to prepare upload directory.']);
    exit;
}

$fileName = $type . '_' . date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
$targetPath = $uploadDir . $fileName;

if (!move_uploaded_file($file['tmp_name'], $targetPath)) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Failed to save uploaded file.']);
    exit;
}

$relativePath = 'uploads/' . $subDir . '/' . $fileName;

if ($type === 'prescription') {
    $_SESSION['uploaded_prescription'] = $relativePath;
} else {
    $_SESSION['user_avatar'] = $relativePath;
    try {
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS user_avatars (
                user_id INT PRIMARY KEY,
                avatar_path VARCHAR(255) NOT NULL,
                updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
        ");
        $stmt = $pdo->prepare("
            INSERT INTO user_avatars (user_id, avatar_path)
            VALUES (?, ?)
            ON DUPLICATE KEY UPDATE avatar_path = VALUES(avatar_path)
        ");
        $stmt->execute([(int)$_SESSION['user_id'], $relativePath]);
    } catch (PDOException $e) {
        error_log('Avatar DB save error: ' . $e->getMessage());
    }
}

echo json_encode([
    'success' => true,
    'message' => ucfirst($type) . ' uploaded successfully.',
    'path' => $relativePath,
]);
