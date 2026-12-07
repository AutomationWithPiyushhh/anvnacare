<?php
// API - Login Endpoint
header('Content-Type: application/json');
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/../includes/remember.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Support both JSON input and standard Form URL-encoded post
$data = [];
$raw_input = file_get_contents('php://input');
if (!empty($raw_input)) {
    $decoded = json_decode($raw_input, true);
    if (is_array($decoded)) {
        $data = $decoded;
    }
}
$data = array_merge($_POST, $data);

csrf_protect($data);

$email = trim($data['email'] ?? '');
$password = trim($data['password'] ?? '');
$remember = isset($data['remember']);

// --- Rate Limiting (DB-backed): max 5 failed attempts per 10 minutes per IP+email ---
$rateKey = hash('sha256', ($_SERVER['REMOTE_ADDR'] ?? 'unknown') . '|' . strtolower($email));
$attempts = 0;
$lastAttempt = 0;

try {
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS login_attempts (
            rate_key VARCHAR(64) PRIMARY KEY,
            attempts INT NOT NULL DEFAULT 0,
            last_attempt INT NOT NULL DEFAULT 0
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");
    $rateStmt = $pdo->prepare("SELECT attempts, last_attempt FROM login_attempts WHERE rate_key = ?");
    $rateStmt->execute([$rateKey]);
    if ($row = $rateStmt->fetch()) {
        $attempts = (int)$row['attempts'];
        $lastAttempt = (int)$row['last_attempt'];
    }
} catch (PDOException $e) {
    error_log('Rate limit lookup error: ' . $e->getMessage());
}

// Reset counter if 10 minutes have passed since last failed attempt
if ($lastAttempt > 0 && (time() - $lastAttempt) > 600) {
    $attempts = 0;
    try {
        $pdo->prepare("DELETE FROM login_attempts WHERE rate_key = ?")->execute([$rateKey]);
    } catch (PDOException $e) {
        error_log('Rate limit cleanup error: ' . $e->getMessage());
    }
}

if ($attempts >= 5) {
    $retryAfter = 600 - (time() - $lastAttempt);
    http_response_code(429);
    echo json_encode([
        'success' => false,
        'message' => 'Too many failed login attempts. Please wait ' . ceil($retryAfter / 60) . ' minute(s) and try again.'
    ]);
    exit;
}
// --- End Rate Limiting ---

if (empty($email) || empty($password)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Email and Password are required.']);
    exit;
}

try {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        // Login success — clear any rate limit counter and regenerate session ID
        $pdo->prepare("DELETE FROM login_attempts WHERE rate_key = ?")->execute([$rateKey]);
        session_regenerate_id(true);

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_role'] = $user['role'];

        // Merge guest cart into DB cart on login
        if (!empty($_SESSION['guest_cart'])) {
            foreach ($_SESSION['guest_cart'] as $key => $qty) {
                [$itemType, $itemId] = explode('_', $key, 2);
                $itemId = (int)$itemId;
                $qty = (int)$qty;
                if ($qty > 0 && $itemId > 0) {
                    $existStmt = $pdo->prepare("SELECT id, quantity FROM cart WHERE user_id = ? AND item_type = ? AND item_id = ?");
                    $existStmt->execute([$user['id'], $itemType, $itemId]);
                    $existing = $existStmt->fetch();
                    if ($existing) {
                        $updStmt = $pdo->prepare("UPDATE cart SET quantity = quantity + ? WHERE id = ?");
                        $updStmt->execute([$qty, $existing['id']]);
                    } else {
                        $insStmt = $pdo->prepare("INSERT INTO cart (user_id, item_type, item_id, quantity) VALUES (?, ?, ?, ?)");
                        $insStmt->execute([$user['id'], $itemType, $itemId, $qty]);
                    }
                }
            }
            unset($_SESSION['guest_cart']);
        }

        // Handle "Remember Me" Cookie (30 days, HMAC-signed + HttpOnly)
        if ($remember) {
            set_remember_cookie($user);
        } else {
            clear_remember_cookie();
        }

        echo json_encode([
            'success' => true,
            'message' => 'Login successful.',
            'user' => [
                'id' => $user['id'],
                'name' => $user['name'],
                'email' => $user['email'],
                'role' => $user['role']
            ]
        ]);
    } else {
        // Increment failed attempt counter in DB
        $newAttempts = $attempts + 1;
        $now = time();
        $pdo->prepare("
            INSERT INTO login_attempts (rate_key, attempts, last_attempt)
            VALUES (?, ?, ?)
            ON DUPLICATE KEY UPDATE attempts = VALUES(attempts), last_attempt = VALUES(last_attempt)
        ")->execute([$rateKey, $newAttempts, $now]);

        http_response_code(401);
        $remaining = 5 - $newAttempts;
        $msg = 'Invalid email or password.';
        if ($remaining > 0) {
            $msg .= ' ' . $remaining . ' attempt(s) remaining before lockout.';
        }
        echo json_encode(['success' => false, 'message' => $msg]);
    }
} catch (PDOException $e) {
    error_log('Login API error: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Login failed due to a server error. Please try again later.']);
}
