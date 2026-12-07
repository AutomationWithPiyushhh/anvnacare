<?php
/**
 * ANVNA Care — Admin Bug Management REST API Endpoint
 * Handles status updates, internal notes, and archiving of bug reports.
 * Restrict access strictly to users with role = 'admin'.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

header('Content-Type: application/json');

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/csrf.php';

// Security Check: Restrict to Admins only
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Unauthorized access.']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method Not Allowed']);
    exit;
}

// Verify CSRF Token
csrf_protect($_POST);

$action = trim($_POST['action'] ?? '');
$bugId = (int)($_POST['bug_id'] ?? 0);

if ($bugId <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid Bug Ticket ID.']);
    exit;
}

try {
    if ($action === 'update_status') {
        $status = trim($_POST['status'] ?? 'Open');
        $adminNotes = trim($_POST['admin_notes'] ?? '');

        $allowedStatuses = ['Open', 'In Progress', 'Resolved', 'Closed', 'Archived'];
        if (!in_array($status, $allowedStatuses)) {
            echo json_encode(['success' => false, 'message' => 'Invalid status value selected.']);
            exit;
        }

        $stmt = $pdo->prepare("UPDATE bug_reports SET status = ?, admin_notes = ? WHERE id = ?");
        $stmt->execute([$status, $adminNotes, $bugId]);

        echo json_encode([
            'success' => true,
            'message' => 'Bug report status updated successfully!'
        ]);
        exit;
    } elseif ($action === 'archive') {
        $stmt = $pdo->prepare("UPDATE bug_reports SET status = 'Archived' WHERE id = ?");
        $stmt->execute([$bugId]);

        echo json_encode([
            'success' => true,
            'message' => 'Bug report archived successfully.'
        ]);
        exit;
    } elseif ($action === 'send_resolution_mail') {
        $stmt = $pdo->prepare("SELECT ticket_id, user_name, user_email, subject, admin_notes, status FROM bug_reports WHERE id = ?");
        $stmt->execute([$bugId]);
        $bug = $stmt->fetch();

        if (!$bug) {
            http_response_code(404);
            echo json_encode(['success' => false, 'message' => 'Bug report not found.']);
            exit;
        }

        $to = trim($bug['user_email'] ?? '');
        if (!filter_var($to, FILTER_VALIDATE_EMAIL)) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Reporter does not have a valid email address.']);
            exit;
        }

        $ticketId = $bug['ticket_id'];
        $userName = $bug['user_name'] ?: 'User';
        $subject = "[ANVNA Care] Bug Report {$ticketId} Resolved - Please Check";
        $notesLine = !empty($bug['admin_notes']) ? "\nResolution Notes:\n{$bug['admin_notes']}\n" : '';
        $body = "Hi {$userName},\n\n"
            . "Good news! Your bug report ({$ticketId}: \"{$bug['subject']}\") has been resolved.\n"
            . $notesLine
            . "\nPlease check and verify it on ANVNA Care: https://anvnacare.alwaysdata.net/my-bug-reports\n\n"
            . "Thanks,\nANVNA Care Team";

        $headers = "From: ANVNA Care <no-reply@anvnacare.alwaysdata.net>\r\n"
            . "Reply-To: automation.with.piyush@gmail.com\r\n"
            . "Content-Type: text/plain; charset=UTF-8\r\n";

        $sent = @mail($to, $subject, $body, $headers);
        $mailtoUrl = 'mailto:' . rawurlencode($to)
            . '?subject=' . rawurlencode($subject)
            . '&body=' . rawurlencode($body);

        echo json_encode([
            'success' => true,
            'sent' => $sent,
            'mailto_url' => $mailtoUrl,
            'message' => $sent
                ? "Resolution email sent to {$to}!"
                : "Server mail relay is unavailable; opening your email client for {$to}."
        ]);
        exit;
    } else {
        echo json_encode(['success' => false, 'message' => 'Invalid action parameter.']);
        exit;
    }
} catch (PDOException $e) {
    error_log('Admin bugs API error: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'A database error occurred. Please try again later.']);
}
