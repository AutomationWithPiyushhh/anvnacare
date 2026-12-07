<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Security Check: Restrict to Admins only
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: ../login");
    exit;
}

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/csrf.php';

$bugId = (int)($_GET['id'] ?? 0);
if ($bugId <= 0) {
    header("Location: bug-reports");
    exit;
}

// Fetch single bug report record
$stmt = $pdo->prepare("SELECT * FROM bug_reports WHERE id = ?");
$stmt->execute([$bugId]);
$bug = $stmt->fetch();

if (!$bug) {
    die("Bug report not found.");
}

// Fetch latest resolution mail log if any
$lastMailLog = null;
try {
    $mailStmt = $pdo->prepare("SELECT recipient_email, sent_via, sent_at FROM bug_mail_logs WHERE bug_id = ? ORDER BY id DESC LIMIT 1");
    $mailStmt->execute([$bugId]);
    $lastMailLog = $mailStmt->fetch() ?: null;
} catch (PDOException $e) {
    // Table created on first mail send
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ANVNA Care Admin - Bug Ticket <?= htmlspecialchars($bug['ticket_id']) ?></title>
    <link rel="icon" type="image/svg+xml" href="../assets/images/logo.svg">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    <meta name="csrf-token" content="<?= htmlspecialchars(csrf_token()) ?>">
    <style>
        body { background-color: #f8fafc; padding-top: 0; }
        .admin-sidebar { min-height: 100vh; background: #0f172a; color: white; }
        .admin-sidebar .nav-link { color: #94a3b8; border-radius: 8px; padding: 10px 16px; margin-bottom: 4px; }
        .admin-sidebar .nav-link:hover, .admin-sidebar .nav-link.active { color: white; background: #0a6c42; }
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="row">
        <!-- Sidebar Navigation -->
        <div class="col-md-3 col-lg-2 admin-sidebar p-3 d-flex flex-column justify-content-between">
            <div>
                <a href="index" class="d-flex align-items-center gap-2 mb-4 text-white text-decoration-none px-2" id="adminBrandLogo" data-testid="admin-brand-logo">
                    <img src="../assets/images/logo.svg" alt="ANVNA Care" height="36">
                    <span class="fw-bold fs-5 text-success">Admin Center</span>
                </a>
                <hr class="border-secondary mb-4">
                <nav class="nav flex-column">
                    <a href="index" class="nav-link fw-medium" id="adminNavDashboard" data-testid="admin-nav-dashboard">
                        <i class="bi bi-speedometer2 me-2"></i> Dashboard Overview
                    </a>
                    <a href="bug-reports" class="nav-link active fw-medium" id="adminNavBugReports" data-testid="admin-nav-bug-reports">
                        <i class="bi bi-bug-fill me-2"></i> Bug Reports & Support
                    </a>
                    <a href="../index" class="nav-link fw-medium" id="adminNavMainSite" data-testid="admin-nav-mainsite" target="_blank">
                        <i class="bi bi-box-arrow-up-right me-2"></i> View Main Site
                    </a>
                </nav>
            </div>
            <div class="pt-3 border-top border-secondary">
                <div class="d-flex align-items-center gap-2 px-2 text-white-50 small mb-2">
                    <i class="bi bi-person-circle fs-5 text-success"></i>
                    <div>
                        <strong class="d-block text-white"><?= htmlspecialchars($_SESSION['user_name'] ?? 'Admin') ?></strong>
                        <small>Administrator</small>
                    </div>
                </div>
                <a href="../logout" class="btn btn-sm btn-outline-danger w-100" id="adminLogoutBtn" data-testid="admin-logout-btn">
                    <i class="bi bi-box-arrow-right me-1"></i> Logout
                </a>
            </div>
        </div>

        <!-- Main Content Area -->
        <div class="col-md-9 col-lg-10 p-4">
            <!-- Top Header Bar -->
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 pb-3 mb-4 border-bottom">
                <div>
                    <div class="d-flex align-items-center gap-2 mb-1">
                        <a href="bug-reports" class="btn btn-sm btn-outline-secondary py-0 px-2" id="backToReportsBtn" data-testid="back-to-reports-btn">
                            <i class="bi bi-arrow-left me-1"></i> Back to Reports
                        </a>
                        <span class="badge bg-light text-dark font-monospace border fs-6" data-testid="detail-ticket-id">
                            <?= htmlspecialchars($bug['ticket_id']) ?>
                        </span>
                    </div>
                    <h3 class="fw-bold text-dark mb-0"><?= htmlspecialchars($bug['subject']) ?></h3>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <?php
                    $sevClass = 'bg-secondary';
                    if ($bug['severity'] === 'Critical') $sevClass = 'bg-danger';
                    elseif ($bug['severity'] === 'High') $sevClass = 'bg-warning text-dark';
                    elseif ($bug['severity'] === 'Medium') $sevClass = 'bg-info text-dark';
                    elseif ($bug['severity'] === 'Low') $sevClass = 'bg-light text-dark border';

                    $stClass = 'bg-secondary';
                    if ($bug['status'] === 'Open') $stClass = 'bg-warning text-dark';
                    elseif ($bug['status'] === 'In Progress') $stClass = 'bg-primary';
                    elseif ($bug['status'] === 'Resolved') $stClass = 'bg-success';
                    elseif ($bug['status'] === 'Closed') $stClass = 'bg-dark';
                    elseif ($bug['status'] === 'Archived') $stClass = 'bg-secondary';
                    ?>
                    <span class="badge <?= $sevClass ?> fs-6" data-testid="detail-severity-badge">Severity: <?= htmlspecialchars($bug['severity']) ?></span>
                    <span class="badge <?= $stClass ?> fs-6" data-testid="detail-status-badge">Status: <?= htmlspecialchars($bug['status']) ?></span>
                </div>
            </div>

            <div class="row g-4">
                <!-- Left Column: Bug Information & Details -->
                <div class="col-lg-8">
                    <!-- General Details Card -->
                    <div class="card border-0 shadow-sm rounded-3 p-4 mb-4" id="bugDetailInfoCard" data-testid="bug-detail-info-card">
                        <h5 class="fw-bold text-success border-bottom pb-2 mb-3"><i class="bi bi-card-text me-2"></i> Report Overview</h5>
                        
                        <div class="row g-3 mb-3">
                            <div class="col-sm-6">
                                <strong class="d-block text-muted small text-uppercase">Module Name</strong>
                                <span class="badge bg-light text-dark border fs-6"><?= htmlspecialchars($bug['module']) ?></span>
                            </div>
                            <div class="col-sm-6">
                                <strong class="d-block text-muted small text-uppercase">Submission Date</strong>
                                <span class="text-dark fw-medium"><?= date('F d, Y \a\t h:i A', strtotime($bug['created_at'])) ?></span>
                            </div>
                        </div>

                        <div class="mb-4">
                            <strong class="d-block text-muted small text-uppercase mb-1">Issue Description</strong>
                            <div class="p-3 bg-light rounded-3 border text-dark" style="white-space: pre-line;" data-testid="detail-description">
                                <?= htmlspecialchars($bug['description']) ?>
                            </div>
                        </div>

                        <?php if (!empty($bug['steps_to_reproduce'])): ?>
                            <div class="mb-4">
                                <strong class="d-block text-muted small text-uppercase mb-1">Steps to Reproduce</strong>
                                <div class="p-3 bg-light rounded-3 border text-dark font-monospace small" style="white-space: pre-line;" data-testid="detail-steps">
                                    <?= htmlspecialchars($bug['steps_to_reproduce']) ?>
                                </div>
                            </div>
                        <?php endif; ?>

                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <strong class="d-block text-muted small text-uppercase mb-1">Expected Result</strong>
                                <div class="p-3 bg-light rounded-3 border text-dark small" data-testid="detail-expected">
                                    <?= htmlspecialchars($bug['expected_result'] ?: 'N/A') ?>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <strong class="d-block text-muted small text-uppercase mb-1">Actual Result</strong>
                                <div class="p-3 bg-light rounded-3 border text-dark small" data-testid="detail-actual">
                                    <?= htmlspecialchars($bug['actual_result'] ?: 'N/A') ?>
                                </div>
                            </div>
                        </div>

                        <?php if (!empty($bug['additional_notes'])): ?>
                            <div class="mb-4">
                                <strong class="d-block text-muted small text-uppercase mb-1">Additional User Notes</strong>
                                <div class="p-3 bg-light rounded-3 border text-dark small" data-testid="detail-notes">
                                    <?= htmlspecialchars($bug['additional_notes']) ?>
                                </div>
                            </div>
                        <?php endif; ?>

                        <?php if (!empty($bug['screenshot_path'])): ?>
                            <div class="mb-2">
                                <strong class="d-block text-muted small text-uppercase mb-2">Uploaded Screenshot Attachment</strong>
                                <div class="p-2 border rounded-3 d-inline-block bg-white shadow-sm">
                                    <a href="../<?= htmlspecialchars($bug['screenshot_path']) ?>" target="_blank" data-testid="detail-screenshot-link">
                                        <img src="../<?= htmlspecialchars($bug['screenshot_path']) ?>" alt="Screenshot" class="img-fluid rounded" style="max-height: 300px; object-fit: contain;">
                                    </a>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Right Column: Admin Actions & Client Telemetry -->
                <div class="col-lg-4">
                    <!-- Admin Status & Notes Update Card -->
                    <div class="card border-0 shadow-sm rounded-3 p-4 mb-4 border-top border-success border-4" id="adminActionCard" data-testid="admin-action-card">
                        <h5 class="fw-bold text-dark border-bottom pb-2 mb-3"><i class="bi bi-sliders me-2 text-success"></i> Ticket Controls</h5>
                        
                        <form id="adminBugUpdateForm" data-testid="admin-bug-update-form">
                            <?= csrf_field() ?>
                            <input type="hidden" name="action" value="update_status">
                            <input type="hidden" name="bug_id" value="<?= $bug['id'] ?>">

                            <div class="mb-3">
                                <label for="updateStatus" class="form-label fw-bold text-dark small text-uppercase">Update Ticket Status</label>
                                <select class="form-select fw-bold" id="updateStatus" name="status" data-testid="update-status-select">
                                    <option value="Open" <?= $bug['status'] === 'Open' ? 'selected' : '' ?>>Open (New Ticket)</option>
                                    <option value="In Progress" <?= $bug['status'] === 'In Progress' ? 'selected' : '' ?>>In Progress (Under Review)</option>
                                    <option value="Resolved" <?= $bug['status'] === 'Resolved' ? 'selected' : '' ?>>Resolved (Fix Applied)</option>
                                    <option value="Closed" <?= $bug['status'] === 'Closed' ? 'selected' : '' ?>>Closed (Completed)</option>
                                    <option value="Archived" <?= $bug['status'] === 'Archived' ? 'selected' : '' ?>>Archived</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="adminNotes" class="form-label fw-bold text-dark small text-uppercase">Internal Admin / Resolution Notes</label>
                                <textarea class="form-control" id="adminNotes" name="admin_notes" rows="4" placeholder="Write internal resolution details or response to user..." data-testid="admin-notes-textarea"><?= htmlspecialchars($bug['admin_notes'] ?? '') ?></textarea>
                            </div>

                            <button type="submit" class="btn btn-success w-100 fw-bold py-2 d-flex align-items-center justify-content-center gap-2" id="saveBugUpdateBtn" data-testid="save-bug-update-btn">
                                <i class="bi bi-check-circle-fill"></i> Save Status & Notes
                            </button>
                        </form>

                        <button type="button" class="btn btn-outline-primary w-100 fw-bold py-2 mt-2 d-flex align-items-center justify-content-center gap-2" id="sendResolutionMailBtn" data-testid="send-resolution-mail-btn">
                            <i class="bi bi-envelope-check-fill"></i> Send Resolution Mail
                        </button>

                        <div id="mailSentStatusBox" class="mt-2 <?= $lastMailLog ? '' : 'd-none' ?>" data-testid="mail-sent-status-box">
                            <div class="alert alert-success py-2 px-3 small mb-0 d-flex align-items-center gap-2">
                                <i class="bi bi-check2-all fs-5"></i>
                                <span id="mailSentStatusText">
                                    <?php if ($lastMailLog): ?>
                                        Mail sent to <strong><?= htmlspecialchars($lastMailLog['recipient_email']) ?></strong> on <?= date('d M Y, h:i A', strtotime($lastMailLog['sent_at'])) ?>
                                    <?php endif; ?>
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Client Telemetry Card -->
                    <div class="card border-0 shadow-sm rounded-3 p-4 mb-4" id="clientTelemetryCard" data-testid="client-telemetry-card">
                        <h5 class="fw-bold text-dark border-bottom pb-2 mb-3"><i class="bi bi-display me-2 text-primary"></i> Client Telemetry</h5>
                        
                        <div class="mb-2 pb-2 border-bottom">
                            <span class="text-muted small d-block">Reported By User</span>
                            <span class="fw-bold text-dark"><?= htmlspecialchars($bug['user_name']) ?></span>
                            <small class="text-muted d-block"><?= htmlspecialchars($bug['user_email']) ?></small>
                        </div>

                        <div class="mb-2 pb-2 border-bottom">
                            <span class="text-muted small d-block">Browser & Version</span>
                            <span class="fw-medium text-dark"><i class="bi bi-globe me-1 text-primary"></i> <?= htmlspecialchars($bug['browser'] ?: 'Unknown') ?> (<?= htmlspecialchars($bug['browser_version'] ?: 'N/A') ?>)</span>
                        </div>

                        <div class="mb-2 pb-2 border-bottom">
                            <span class="text-muted small d-block">Operating System & Device</span>
                            <span class="fw-medium text-dark"><i class="bi bi-laptop me-1 text-primary"></i> <?= htmlspecialchars($bug['os'] ?: 'Unknown OS') ?> — <?= htmlspecialchars($bug['device'] ?: 'Desktop') ?></span>
                        </div>

                        <div class="mb-2 pb-2 border-bottom">
                            <span class="text-muted small d-block">Screen Resolution</span>
                            <span class="fw-medium text-dark"><i class="bi bi-aspect-ratio me-1 text-primary"></i> <?= htmlspecialchars($bug['screen_resolution'] ?: 'N/A') ?></span>
                        </div>

                        <div class="mb-2 pb-2 border-bottom">
                            <span class="text-muted small d-block">Client IP Address</span>
                            <span class="font-monospace text-dark"><i class="bi bi-hdd-network me-1 text-primary"></i> <?= htmlspecialchars($bug['ip_address'] ?: '127.0.0.1') ?></span>
                        </div>

                        <div class="mb-0">
                            <span class="text-muted small d-block">Reported URL</span>
                            <a href="<?= htmlspecialchars($bug['current_url']) ?>" target="_blank" class="small text-decoration-none text-truncate d-block" style="max-width: 100%;">
                                <?= htmlspecialchars($bug['current_url'] ?: 'N/A') ?>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div id="customToastContainer" data-testid="toast-container"></div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="../assets/js/main.js"></script>
<script>
document.getElementById('adminBugUpdateForm').addEventListener('submit', function (e) {
    e.preventDefault();
    showLoader();

    const formData = new FormData(this);

    fetch('../api/admin-bugs.php', {
        method: 'POST',
        body: formData
    })
    .then(r => r.json())
    .then(data => {
        hideLoader();
        if (data.success) {
            showToast(data.message, 'success');
            setTimeout(() => location.reload(), 800);
        } else {
            showToast(data.message, 'danger');
        }
    })
    .catch(err => {
        hideLoader();
        console.error(err);
        showToast('Failed to update ticket status.', 'danger');
    });
});

document.getElementById('sendResolutionMailBtn').addEventListener('click', function () {
    const btn = this;
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const formData = new FormData();
    formData.append('action', 'send_resolution_mail');
    formData.append('bug_id', '<?= (int)$bug['id'] ?>');
    formData.append('csrf_token', csrfToken);

    btn.disabled = true;
    showLoader();

    fetch('../api/admin-bugs.php', {
        method: 'POST',
        body: formData
    })
    .then(r => r.json())
    .then(data => {
        hideLoader();
        btn.disabled = false;
        if (!data.success) {
            showToast(data.message || 'Unable to send resolution mail.', 'danger');
            return;
        }
        showToast(data.message, data.sent ? 'success' : 'info');
        if (data.sent) {
            const box = document.getElementById('mailSentStatusBox');
            const textEl = document.getElementById('mailSentStatusText');
            if (box && textEl) {
                textEl.textContent = data.message;
                box.classList.remove('d-none');
            }
        } else if (data.mailto_url) {
            window.location.href = data.mailto_url;
        }
    })
    .catch(err => {
        hideLoader();
        btn.disabled = false;
        console.error(err);
        showToast('Failed to send resolution mail.', 'danger');
    });
});
</script>
</body>
</html>
