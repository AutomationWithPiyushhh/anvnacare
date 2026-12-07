<?php
/**
 * ANVNA Care — Bug Reporting Backend API Endpoint
 * Handles bug report submission, input validation, CSRF verification, 
 * secure file upload, ticket number generation, and database persistence.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

header('Content-Type: application/json');

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/csrf.php';

// Only allow POST method
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method Not Allowed']);
    exit;
}

// 1. Verify CSRF Token
csrf_protect($_POST);

try {
    // 2. Extract & Sanitize Form Inputs
    $userName = trim($_POST['user_name'] ?? '');
    $userEmail = trim($_POST['user_email'] ?? '');
    $userPhone = trim($_POST['user_phone'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $module = trim($_POST['module'] ?? 'Other');
    $severity = trim($_POST['severity'] ?? 'Medium');
    $description = trim($_POST['description'] ?? '');
    $stepsToReproduce = trim($_POST['steps_to_reproduce'] ?? '');
    $expectedResult = trim($_POST['expected_result'] ?? '');
    $actualResult = trim($_POST['actual_result'] ?? '');
    $additionalNotes = trim($_POST['additional_notes'] ?? '');

    // Telemetry fields
    $browser = trim($_POST['browser'] ?? 'Other');
    $browserVersion = trim($_POST['browser_version'] ?? '');
    $os = trim($_POST['os'] ?? 'Unknown');
    $device = trim($_POST['device'] ?? 'Desktop');
    $screenRes = trim($_POST['screen_resolution'] ?? '');
    $userAgent = trim($_POST['user_agent'] ?? $_SERVER['HTTP_USER_AGENT'] ?? '');
    $currentUrl = trim($_POST['current_url'] ?? $_SERVER['HTTP_REFERER'] ?? '');
    $ipAddress = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';

    $userId = $_SESSION['user_id'] ?? null;

    // 3. Validation
    if (empty($userName) || empty($userEmail) || empty($subject) || empty($module) || empty($severity) || empty($description)) {
        echo json_encode(['success' => false, 'message' => 'Please fill in all mandatory form fields.']);
        exit;
    }

    if (!filter_var($userEmail, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['success' => false, 'message' => 'Please provide a valid email address.']);
        exit;
    }

    // 4. File Upload Handling
    $screenshotPath = null;
    if (isset($_FILES['screenshot']) && $_FILES['screenshot']['error'] === UPLOAD_ERR_OK) {
        $file = $_FILES['screenshot'];
        $maxSize = 5 * 1024 * 1024; // 5MB limit
        $allowedMimes = ['image/png', 'image/jpeg', 'image/jpg', 'image/webp'];
        $allowedExtensions = ['png', 'jpg', 'jpeg', 'webp'];

        if ($file['size'] > $maxSize) {
            echo json_encode(['success' => false, 'message' => 'Screenshot file size exceeds 5MB limit.']);
            exit;
        }

        // Verify MIME type
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);

        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

        if (!in_array($mime, $allowedMimes) || !in_array($ext, $allowedExtensions)) {
            echo json_encode(['success' => false, 'message' => 'Invalid file format. Only PNG, JPG, and WEBP images are allowed.']);
            exit;
        }

        // Ensure target directory exists
        $uploadDir = __DIR__ . '/../uploads/bugs/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        // Generate unique filename
        $fileName = 'bug_' . date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
        $targetFile = $uploadDir . $fileName;

        if (move_uploaded_file($file['tmp_name'], $targetFile)) {
            $screenshotPath = 'uploads/bugs/' . $fileName;
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to save screenshot image. Please try again.']);
            exit;
        }
    }

    // 5. Generate Unique Ticket ID (e.g. BUG-20260803-8412)
    $ticketId = 'BUG-' . date('Ymd') . '-' . str_pad(mt_rand(1000, 9999), 4, '0', STR_PAD_LEFT);

    // 6. Insert Record into Database
    $stmt = $pdo->prepare("
        INSERT INTO bug_reports (
            ticket_id, user_id, user_name, user_email, subject, module, severity, 
            description, steps_to_reproduce, expected_result, actual_result, additional_notes, 
            screenshot_path, browser, browser_version, os, device, screen_resolution, 
            user_agent, current_url, ip_address, status, created_at
        ) VALUES (
            ?, ?, ?, ?, ?, ?, ?, 
            ?, ?, ?, ?, ?, 
            ?, ?, ?, ?, ?, ?, 
            ?, ?, ?, 'Open', NOW()
        )
    ");

    $stmt->execute([
        $ticketId, $userId, $userName, $userEmail, $subject, $module, $severity,
        $description, $stepsToReproduce, $expectedResult, $actualResult, $additionalNotes,
        $screenshotPath, $browser, $browserVersion, $os, $device, $screenRes,
        $userAgent, $currentUrl, $ipAddress
    ]);

    // 7. Emit Success JSON Response
    echo json_encode([
        'success' => true,
        'message' => 'Thank you! Your bug report has been submitted successfully.',
        'ticket_id' => $ticketId
    ]);

} catch (PDOException $e) {
    error_log('Bug report API error: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'A database error occurred. Please try again later.'
    ]);
}
