<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/config/database.php';

// Access Control: Require logged-in user
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php?redirect=" . urlencode('my-bug-reports.php'));
    exit;
}

$userId = $_SESSION['user_id'];
$userEmail = $_SESSION['user_email'];

// Fetch bug reports submitted by this user
$stmt = $pdo->prepare("SELECT * FROM bug_reports WHERE user_id = ? OR user_email = ? ORDER BY id DESC");
$stmt->execute([$userId, $userEmail]);
$bugReports = $stmt->fetchAll();

require_once __DIR__ . '/includes/header.php';
?>

<div class="container py-4" id="myBugReportsContainer" data-testid="my-bug-reports-container">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.php" class="text-success text-decoration-none"><i class="bi bi-house-door me-1"></i> Home</a></li>
            <li class="breadcrumb-item"><a href="dashboard.php" class="text-success text-decoration-none">Dashboard</a></li>
            <li class="breadcrumb-item active" aria-current="page">My Bug Reports</li>
        </ol>
    </nav>

    <!-- Header Title Section -->
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-4">
        <div>
            <h2 class="fw-bold text-success mb-1"><i class="bi bi-journal-text me-2"></i> My Bug Reports & Support Tickets</h2>
            <p class="text-muted mb-0">Track the resolution status of support tickets and technical bugs reported by you.</p>
        </div>
        <a href="bug-report.php" class="btn btn-primary-custom d-flex align-items-center gap-2" id="newReportBtn" data-testid="new-report-btn">
            <i class="bi bi-plus-lg"></i> Submit New Bug Report
        </a>
    </div>

    <?php if (empty($bugReports)): ?>
        <div class="glass-card p-5 text-center my-5" id="noBugReportsBox" data-testid="no-bug-reports-box">
            <i class="bi bi-shield-check display-1 text-success opacity-50 mb-3 d-block"></i>
            <h4 class="fw-bold text-dark">No Bug Reports Found</h4>
            <p class="text-muted max-w-md mx-auto mb-4">You have not submitted any technical bug reports yet. If you ever encounter an issue while using ANVNA Care, let us know!</p>
            <a href="bug-report.php" class="btn btn-outline-primary-custom px-4" id="emptyReportBtn" data-testid="empty-report-btn">
                <i class="bi bi-bug me-1"></i> Report an Issue
            </a>
        </div>
    <?php else: ?>
        <div class="glass-card p-4 mb-5" id="myBugReportsTableCard" data-testid="my-bug-reports-table-card">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" id="myBugReportsTable" data-testid="my-bug-reports-table">
                    <thead class="table-light">
                        <tr>
                            <th scope="col">Ticket ID</th>
                            <th scope="col">Subject</th>
                            <th scope="col">Module</th>
                            <th scope="col">Severity</th>
                            <th scope="col">Status</th>
                            <th scope="col">Date Submitted</th>
                            <th scope="col" class="text-end">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($bugReports as $bug): ?>
                            <tr data-testid="bug-row-<?= $bug['id'] ?>">
                                <td>
                                    <span class="font-monospace fw-bold text-dark" data-testid="ticket-id-<?= $bug['id'] ?>">
                                        <?= htmlspecialchars($bug['ticket_id']) ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="fw-medium text-dark" data-testid="subject-<?= $bug['id'] ?>">
                                        <?= htmlspecialchars($bug['subject']) ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border" data-testid="module-<?= $bug['id'] ?>">
                                        <?= htmlspecialchars($bug['module']) ?>
                                    </span>
                                </td>
                                <td>
                                    <?php
                                    $sevClass = 'bg-secondary';
                                    if ($bug['severity'] === 'Critical') $sevClass = 'bg-danger';
                                    elseif ($bug['severity'] === 'High') $sevClass = 'bg-warning text-dark';
                                    elseif ($bug['severity'] === 'Medium') $sevClass = 'bg-info text-dark';
                                    elseif ($bug['severity'] === 'Low') $sevClass = 'bg-light text-dark border';
                                    ?>
                                    <span class="badge <?= $sevClass ?>" data-testid="severity-<?= $bug['id'] ?>">
                                        <?= htmlspecialchars($bug['severity']) ?>
                                    </span>
                                </td>
                                <td>
                                    <?php
                                    $statusClass = 'bg-secondary';
                                    if ($bug['status'] === 'Open') $statusClass = 'bg-warning text-dark';
                                    elseif ($bug['status'] === 'In Progress') $statusClass = 'bg-primary';
                                    elseif ($bug['status'] === 'Resolved') $statusClass = 'bg-success';
                                    elseif ($bug['status'] === 'Closed') $statusClass = 'bg-dark';
                                    elseif ($bug['status'] === 'Archived') $statusClass = 'bg-secondary';
                                    ?>
                                    <span class="badge <?= $statusClass ?>" data-testid="status-<?= $bug['id'] ?>">
                                        <?= htmlspecialchars($bug['status']) ?>
                                    </span>
                                </td>
                                <td class="text-muted small" data-testid="date-<?= $bug['id'] ?>">
                                    <?= date('M d, Y', strtotime($bug['created_at'])) ?>
                                </td>
                                <td class="text-end">
                                    <button type="button" class="btn btn-sm btn-outline-success d-inline-flex align-items-center gap-1" data-bs-toggle="modal" data-bs-target="#bugModal<?= $bug['id'] ?>" data-testid="view-bug-btn-<?= $bug['id'] ?>">
                                        <i class="bi bi-eye"></i> Details
                                    </button>

                                    <!-- Bug Details Modal -->
                                    <div class="modal fade text-start" id="bugModal<?= $bug['id'] ?>" tabindex="-1" aria-labelledby="bugModalLabel<?= $bug['id'] ?>" aria-hidden="true" data-testid="bug-modal-<?= $bug['id'] ?>">
                                        <div class="modal-dialog modal-lg modal-dialog-centered">
                                            <div class="modal-content glass-card border-0 shadow">
                                                <div class="modal-header border-bottom">
                                                    <h5 class="modal-title fw-bold text-success d-flex align-items-center gap-2" id="bugModalLabel<?= $bug['id'] ?>">
                                                        <i class="bi bi-ticket-perforated"></i> Ticket <?= htmlspecialchars($bug['ticket_id']) ?>
                                                    </h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="row g-3 mb-3">
                                                        <div class="col-md-6">
                                                            <strong class="d-block text-muted small text-uppercase">Subject</strong>
                                                            <span class="fs-6 text-dark fw-bold"><?= htmlspecialchars($bug['subject']) ?></span>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <strong class="d-block text-muted small text-uppercase">Module</strong>
                                                            <span class="badge bg-light text-dark border"><?= htmlspecialchars($bug['module']) ?></span>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <strong class="d-block text-muted small text-uppercase">Status</strong>
                                                            <span class="badge <?= $statusClass ?>"><?= htmlspecialchars($bug['status']) ?></span>
                                                        </div>
                                                    </div>

                                                    <div class="mb-3 p-3 bg-light rounded-3 border">
                                                        <strong class="d-block text-dark small text-uppercase mb-1">Issue Description</strong>
                                                        <p class="mb-0 text-secondary" style="white-space: pre-line;"><?= htmlspecialchars($bug['description']) ?></p>
                                                    </div>

                                                    <?php if (!empty($bug['steps_to_reproduce'])): ?>
                                                        <div class="mb-3">
                                                            <strong class="d-block text-dark small text-uppercase mb-1">Steps to Reproduce</strong>
                                                            <p class="mb-0 text-secondary small" style="white-space: pre-line;"><?= htmlspecialchars($bug['steps_to_reproduce']) ?></p>
                                                        </div>
                                                    <?php endif; ?>

                                                    <?php if (!empty($bug['admin_notes'])): ?>
                                                        <div class="mb-3 p-3 bg-warning-subtle border border-warning rounded-3">
                                                            <strong class="d-block text-dark small text-uppercase mb-1"><i class="bi bi-chat-left-text-fill text-warning me-1"></i> Technical Support Notes</strong>
                                                            <p class="mb-0 text-dark small" style="white-space: pre-line;"><?= htmlspecialchars($bug['admin_notes']) ?></p>
                                                        </div>
                                                    <?php endif; ?>

                                                    <?php if (!empty($bug['screenshot_path'])): ?>
                                                        <div class="mb-3">
                                                            <strong class="d-block text-dark small text-uppercase mb-2">Attached Screenshot</strong>
                                                            <a href="<?= htmlspecialchars($bug['screenshot_path']) ?>" target="_blank">
                                                                <img src="<?= htmlspecialchars($bug['screenshot_path']) ?>" alt="Screenshot" class="img-fluid rounded border shadow-sm" style="max-height: 250px;">
                                                            </a>
                                                        </div>
                                                    <?php endif; ?>
                                                </div>
                                                <div class="modal-footer border-top">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
