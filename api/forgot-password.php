<?php
// API - Password Reset Flow (DB-backed OTP + Password Update)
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

$action = trim($data['action'] ?? '');
$email = trim($data['email'] ?? '');

try {
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS password_resets (
            email VARCHAR(190) PRIMARY KEY,
            otp_hash VARCHAR(255) NOT NULL,
            expires_at INT NOT NULL,
            verified TINYINT(1) NOT NULL DEFAULT 0
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");

    if ($action === 'send_otp') {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Please enter a valid email address.']);
            exit;
        }

        $userStmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $userStmt->execute([$email]);
        if (!$userStmt->fetchColumn()) {
            http_response_code(404);
            echo json_encode(['success' => false, 'message' => 'No account found with that email address.']);
            exit;
        }

        $otp = str_pad((string)random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $otpHash = password_hash($otp, PASSWORD_DEFAULT);
        $expiresAt = time() + 900; // 15 minutes

        $stmt = $pdo->prepare("
            INSERT INTO password_resets (email, otp_hash, expires_at, verified)
            VALUES (?, ?, ?, 0)
            ON DUPLICATE KEY UPDATE otp_hash = VALUES(otp_hash), expires_at = VALUES(expires_at), verified = 0
        ");
        $stmt->execute([$email, $otpHash, $expiresAt]);

        echo json_encode([
            'success' => true,
            'message' => 'OTP generated and ready for verification.',
            'demo_otp' => $otp,
        ]);
        exit;
    }

    if ($action === 'verify_otp') {
        $otp = trim($data['otp'] ?? '');
        if (!preg_match('/^\d{6}$/', $otp)) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Please enter a valid 6-digit OTP.']);
            exit;
        }

        $stmt = $pdo->prepare("SELECT otp_hash, expires_at FROM password_resets WHERE email = ?");
        $stmt->execute([$email]);
        $row = $stmt->fetch();

        if (!$row || (int)$row['expires_at'] < time() || !password_verify($otp, $row['otp_hash'])) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Invalid or expired OTP code.']);
            exit;
        }

        $pdo->prepare("UPDATE password_resets SET verified = 1 WHERE email = ?")->execute([$email]);
        echo json_encode(['success' => true, 'message' => 'OTP verified. Create your new password.']);
        exit;
    }

    if ($action === 'reset_password') {
        $newPassword = $data['password'] ?? '';
        if (strlen($newPassword) < 6) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Password must be at least 6 characters.']);
            exit;
        }

        $stmt = $pdo->prepare("SELECT verified, expires_at FROM password_resets WHERE email = ?");
        $stmt->execute([$email]);
        $row = $stmt->fetch();

        if (!$row || (int)$row['verified'] !== 1 || (int)$row['expires_at'] < time()) {
            http_response_code(403);
            echo json_encode(['success' => false, 'message' => 'OTP verification required before resetting password.']);
            exit;
        }

        $hashed = password_hash($newPassword, PASSWORD_DEFAULT);
        $pdo->prepare("UPDATE users SET password = ? WHERE email = ?")->execute([$hashed, $email]);
        $pdo->prepare("DELETE FROM password_resets WHERE email = ?")->execute([$email]);

        echo json_encode(['success' => true, 'message' => 'Password updated successfully. Please login with your new credentials.']);
        exit;
    }

    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Invalid action.']);
} catch (PDOException $e) {
    error_log('Forgot password API error: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'A server error occurred. Please try again later.']);
}
