<?php
// API - Acknowledge One-Time Notice
header('Content-Type: application/json');
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/../includes/restock_notice.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method Not Allowed']);
    exit;
}

$data = [];
$rawInput = file_get_contents('php://input');
if (!empty($rawInput)) {
    $decoded = json_decode($rawInput, true);
    if (is_array($decoded)) {
        $data = $decoded;
    }
}
$data = array_merge($_POST, $data);

csrf_protect($data);

$noticeKey = trim($data['notice_key'] ?? '');
if ($noticeKey !== RESTOCK_NOTICE_KEY) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Invalid notice key.']);
    exit;
}

$userId = isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : 0;
if ($userId > 0) {
    try {
        ensure_restock_tables($pdo);
        $stmt = $pdo->prepare("INSERT IGNORE INTO user_notices (user_id, notice_key) VALUES (?, ?)");
        $stmt->execute([$userId, $noticeKey]);
    } catch (PDOException $e) {
        error_log('Ack notice error: ' . $e->getMessage());
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Failed to save acknowledgment.']);
        exit;
    }
}

echo json_encode(['success' => true]);
