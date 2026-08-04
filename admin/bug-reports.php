<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Security Check: Restrict to Admins only
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/csrf.php';

try {
    // 1. Gather Metrics
    $totalBugs = (int)$pdo->query("SELECT COUNT(*) FROM bug_reports")->fetchColumn();
    $openBugs = (int)$pdo->query("SELECT COUNT(*) FROM bug_reports WHERE status = 'Open'")->fetchColumn();
    $inProgressBugs = (int)$pdo->query("SELECT COUNT(*) FROM bug_reports WHERE status = 'In Progress'")->fetchColumn();
    $resolvedBugs = (int)$pdo->query("SELECT COUNT(*) FROM bug_reports WHERE status = 'Resolved'")->fetchColumn();
    $closedBugs = (int)$pdo->query("SELECT COUNT(*) FROM bug_reports WHERE status = 'Closed'")->fetchColumn();
    $criticalBugs = (int)$pdo->query("SELECT COUNT(*) FROM bug_reports WHERE severity = 'Critical'")->fetchColumn();

    // 2. Handle Search & Filter Parameters
    $search = trim($_GET['search'] ?? '');
    $moduleFilter = trim($_GET['module'] ?? '');
    $severityFilter = trim($_GET['severity'] ?? '');
    $statusFilter = trim($_GET['status'] ?? '');
    $page = max(1, (int)($_GET['page'] ?? 1));
    $limit = 10;

    $whereClauses = [];
    $params = [];

    if (!empty($search)) {
        $whereClauses[] = "(ticket_id LIKE ? OR subject LIKE ? OR user_name LIKE ? OR user_email LIKE ?)";
        $searchParam = "%$search%";
        $params[] = $searchParam;
        $params[] = $searchParam;
        $params[] = $searchParam;
        $params[] = $searchParam;
    }

    if (!empty($moduleFilter)) {
        $whereClauses[] = "module = ?";
        $params[] = $moduleFilter;
    }

    if (!empty($severityFilter)) {
        $whereClauses[] = "severity = ?";
        $params[] = $severityFilter;
    }

    if (!empty($statusFilter)) {
        $whereClauses[] = "status = ?";
        $params[] = $statusFilter;
    }

    $whereSql = !empty($whereClauses) ? "WHERE " . implode(" AND ", $whereClauses) : "";

    // Count matching records for pagination
    $countStmt = $pdo->prepare("SELECT COUNT(*) FROM bug_reports $whereSql");
    $countStmt->execute($params);
    $totalRecords = (int)$countStmt->fetchColumn();

    $totalPages = max(1, (int)ceil($totalRecords / $limit));
    if ($page > $totalPages) $page = $totalPages;
    $offset = ($page - 1) * $limit;

    // Fetch paginated bug reports
    $query = "SELECT * FROM bug_reports $whereSql ORDER BY id DESC LIMIT $limit OFFSET $offset";
    $stmt = $pdo->prepare($query);
    $stmt->execute($params);
    $bugs = $stmt->fetchAll();

    function getBugPageUrl($paramName, $pageValue) {
        $queryParams = $_GET;
        $queryParams[$paramName] = $pageValue;
        return '?' . http_build_query($queryParams);
    }

} catch (PDOException $e) {
    die("Database error: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ANVNA Care Admin - Bug Reports & Support</title>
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
                <a href="index.php" class="d-flex align-items-center gap-2 mb-4 text-white text-decoration-none px-2" id="adminBrandLogo" data-testid="admin-brand-logo">
                    <img src="../assets/images/logo.svg" alt="ANVNA Care" height="36">
                    <span class="fw-bold fs-5 text-success">Admin Center</span>
                </a>
                <hr class="border-secondary mb-4">
                <nav class="nav flex-column">
                    <a href="index.php" class="nav-link fw-medium" id="adminNavDashboard" data-testid="admin-nav-dashboard">
                        <i class="bi bi-speedometer2 me-2"></i> Dashboard Overview
                    </a>
                    <a href="bug-reports.php" class="nav-link active fw-medium" id="adminNavBugReports" data-testid="admin-nav-bug-reports">
                        <i class="bi bi-bug-fill me-2"></i> Bug Reports & Support
                    </a>
                    <a href="../index.php" class="nav-link fw-medium" id="adminNavMainSite" data-testid="admin-nav-mainsite" target="_blank">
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
                <a href="../logout.php" class="btn btn-sm btn-outline-danger w-100" id="adminLogoutBtn" data-testid="admin-logout-btn">
                    <i class="bi bi-box-arrow-right me-1"></i> Logout
                </a>
            </div>
        </div>

        <!-- Main Content Area -->
        <div class="col-md-9 col-lg-10 p-4">
            <!-- Top Bar -->
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 pb-3 mb-4 border-bottom">
                <div>
                    <h3 class="fw-bold text-dark mb-1"><i class="bi bi-bug-fill me-2 text-success"></i> Bug Reports & Technical Support</h3>
                    <p class="text-muted small mb-0">Manage user-reported issues, track statuses, inspect browser telemetry, and add internal notes.</p>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <a href="index.php" class="btn btn-outline-secondary btn-sm" id="backToAdminBtn" data-testid="back-to-admin-btn">
                        <i class="bi bi-arrow-left me-1"></i> Back to Main Admin
                    </a>
                </div>
            </div>

            <!-- Statistics Metric Cards -->
            <div class="row g-3 mb-4" id="adminBugStatCards" data-testid="admin-bug-stat-cards">
                <div class="col-sm-6 col-xl-2">
                    <div class="card border-0 shadow-sm rounded-3 p-3">
                        <span class="text-muted small text-uppercase fw-bold">Total Reports</span>
                        <h3 class="fw-bold text-dark mb-0 mt-1" data-testid="stat-total-bugs"><?= number_format($totalBugs) ?></h3>
                    </div>
                </div>
                <div class="col-sm-6 col-xl-2">
                    <div class="card border-0 shadow-sm rounded-3 p-3 border-start border-warning border-4">
                        <span class="text-warning small text-uppercase fw-bold">Open Tickets</span>
                        <h3 class="fw-bold text-warning mb-0 mt-1" data-testid="stat-open-bugs"><?= number_format($openBugs) ?></h3>
                    </div>
                </div>
                <div class="col-sm-6 col-xl-2">
                    <div class="card border-0 shadow-sm rounded-3 p-3 border-start border-primary border-4">
                        <span class="text-primary small text-uppercase fw-bold">In Progress</span>
                        <h3 class="fw-bold text-primary mb-0 mt-1" data-testid="stat-in-progress-bugs"><?= number_format($inProgressBugs) ?></h3>
                    </div>
                </div>
                <div class="col-sm-6 col-xl-2">
                    <div class="card border-0 shadow-sm rounded-3 p-3 border-start border-success border-4">
                        <span class="text-success small text-uppercase fw-bold">Resolved</span>
                        <h3 class="fw-bold text-success mb-0 mt-1" data-testid="stat-resolved-bugs"><?= number_format($resolvedBugs) ?></h3>
                    </div>
                </div>
                <div class="col-sm-6 col-xl-2">
                    <div class="card border-0 shadow-sm rounded-3 p-3 border-start border-dark border-4">
                        <span class="text-dark small text-uppercase fw-bold">Closed</span>
                        <h3 class="fw-bold text-dark mb-0 mt-1" data-testid="stat-closed-bugs"><?= number_format($closedBugs) ?></h3>
                    </div>
                </div>
                <div class="col-sm-6 col-xl-2">
                    <div class="card border-0 shadow-sm rounded-3 p-3 border-start border-danger border-4">
                        <span class="text-danger small text-uppercase fw-bold">Critical Bugs</span>
                        <h3 class="fw-bold text-danger mb-0 mt-1" data-testid="stat-critical-bugs"><?= number_format($criticalBugs) ?></h3>
                    </div>
                </div>
            </div>

            <!-- Filter & Search Toolbar -->
            <div class="card border-0 shadow-sm rounded-3 p-3 mb-4">
                <form method="GET" action="bug-reports.php" class="row g-2 align-items-center" id="adminBugFilterForm" data-testid="admin-bug-filter-form">
                    <div class="col-md-4">
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0"><i class="bi bi-search text-muted"></i></span>
                            <input type="text" class="form-control border-start-0" name="search" value="<?= htmlspecialchars($search) ?>" placeholder="Search ticket ID, subject, user..." data-testid="admin-search-input">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <select class="form-select" name="module" data-testid="admin-filter-module">
                            <option value="">All Modules</option>
                            <?php 
                            $modules = ['Pharmacy', 'Doctor Consultation', 'Lab Tests', 'Health Store', 'Appointments', 'Cart', 'Wishlist', 'Payments', 'Dashboard', 'Login', 'Registration', 'Other'];
                            foreach ($modules as $m): ?>
                                <option value="<?= $m ?>" <?= $moduleFilter === $m ? 'selected' : '' ?>><?= $m ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select class="form-select" name="severity" data-testid="admin-filter-severity">
                            <option value="">All Severities</option>
                            <option value="Critical" <?= $severityFilter === 'Critical' ? 'selected' : '' ?>>Critical</option>
                            <option value="High" <?= $severityFilter === 'High' ? 'selected' : '' ?>>High</option>
                            <option value="Medium" <?= $severityFilter === 'Medium' ? 'selected' : '' ?>>Medium</option>
                            <option value="Low" <?= $severityFilter === 'Low' ? 'selected' : '' ?>>Low</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select class="form-select" name="status" data-testid="admin-filter-status">
                            <option value="">All Statuses</option>
                            <option value="Open" <?= $statusFilter === 'Open' ? 'selected' : '' ?>>Open</option>
                            <option value="In Progress" <?= $statusFilter === 'In Progress' ? 'selected' : '' ?>>In Progress</option>
                            <option value="Resolved" <?= $statusFilter === 'Resolved' ? 'selected' : '' ?>>Resolved</option>
                            <option value="Closed" <?= $statusFilter === 'Closed' ? 'selected' : '' ?>>Closed</option>
                            <option value="Archived" <?= $statusFilter === 'Archived' ? 'selected' : '' ?>>Archived</option>
                        </select>
                    </div>
                    <div class="col-md-2 d-flex gap-2">
                        <button type="submit" class="btn btn-success w-100 fw-medium" id="applyFilterBtn" data-testid="apply-filter-btn">
                            Filter
                        </button>
                        <a href="bug-reports.php" class="btn btn-outline-secondary" id="resetFilterBtn" data-testid="reset-filter-btn" title="Reset Filters">
                            <i class="bi bi-arrow-counterclockwise"></i>
                        </a>
                    </div>
                </form>
            </div>

            <!-- Bug Reports Table -->
            <div class="card border-0 shadow-sm rounded-3 overflow-hidden mb-4" id="adminBugTableCard" data-testid="admin-bug-table-card">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" id="adminBugTable" data-testid="admin-bug-table">
                        <thead class="table-light">
                            <tr>
                                <th>Ticket ID</th>
                                <th>Subject</th>
                                <th>Module</th>
                                <th>Reported By</th>
                                <th>Severity</th>
                                <th>Status</th>
                                <th>Created Date</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($bugs)): ?>
                                <tr>
                                    <td colspan="8" class="text-center py-4 text-muted">
                                        <i class="bi bi-info-circle me-1"></i> No bug reports found matching the selected filters.
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($bugs as $b): ?>
                                    <tr data-testid="admin-bug-row-<?= $b['id'] ?>">
                                        <td>
                                            <a href="bug-details.php?id=<?= $b['id'] ?>" class="font-monospace fw-bold text-success text-decoration-none" data-testid="admin-ticket-id-<?= $b['id'] ?>">
                                                <?= htmlspecialchars($b['ticket_id']) ?>
                                            </a>
                                        </td>
                                        <td>
                                            <div class="fw-medium text-dark max-w-sm text-truncate" title="<?= htmlspecialchars($b['subject']) ?>">
                                                <?= htmlspecialchars($b['subject']) ?>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge bg-light text-dark border"><?= htmlspecialchars($b['module']) ?></span>
                                        </td>
                                        <td>
                                            <div>
                                                <strong class="d-block text-dark small"><?= htmlspecialchars($b['user_name']) ?></strong>
                                                <small class="text-muted" style="font-size: 0.75rem;"><?= htmlspecialchars($b['user_email']) ?></small>
                                            </div>
                                        </td>
                                        <td>
                                            <?php
                                            $sevBadge = 'bg-secondary';
                                            if ($b['severity'] === 'Critical') $sevBadge = 'bg-danger';
                                            elseif ($b['severity'] === 'High') $sevBadge = 'bg-warning text-dark';
                                            elseif ($b['severity'] === 'Medium') $sevBadge = 'bg-info text-dark';
                                            elseif ($b['severity'] === 'Low') $sevBadge = 'bg-light text-dark border';
                                            ?>
                                            <span class="badge <?= $sevBadge ?>"><?= htmlspecialchars($b['severity']) ?></span>
                                        </td>
                                        <td>
                                            <?php
                                            $stBadge = 'bg-secondary';
                                            if ($b['status'] === 'Open') $stBadge = 'bg-warning text-dark';
                                            elseif ($b['status'] === 'In Progress') $stBadge = 'bg-primary';
                                            elseif ($b['status'] === 'Resolved') $stBadge = 'bg-success';
                                            elseif ($b['status'] === 'Closed') $stBadge = 'bg-dark';
                                            elseif ($b['status'] === 'Archived') $stBadge = 'bg-secondary';
                                            ?>
                                            <span class="badge <?= $stBadge ?>"><?= htmlspecialchars($b['status']) ?></span>
                                        </td>
                                        <td class="text-muted small">
                                            <?= date('M d, Y H:i', strtotime($b['created_at'])) ?>
                                        </td>
                                        <td class="text-end">
                                            <div class="btn-group">
                                                <a href="bug-details.php?id=<?= $b['id'] ?>" class="btn btn-sm btn-outline-success" data-testid="admin-view-bug-<?= $b['id'] ?>">
                                                    <i class="bi bi-eye-fill"></i> View Details
                                                </a>
                                                <?php if ($b['status'] !== 'Archived'): ?>
                                                    <button type="button" class="btn btn-sm btn-outline-secondary" onclick="archiveBug(<?= $b['id'] ?>)" data-testid="admin-archive-bug-<?= $b['id'] ?>" title="Archive Ticket">
                                                        <i class="bi bi-archive-fill"></i>
                                                    </button>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Pagination Controls -->
            <?php if ($totalPages > 1): ?>
                <nav aria-label="Bug reports pagination" data-testid="admin-bug-pagination">
                    <ul class="pagination justify-content-center">
                        <li class="page-item <?= ($page <= 1) ? 'disabled' : '' ?>">
                            <a class="page-link" href="<?= getBugPageUrl('page', $page - 1) ?>">Previous</a>
                        </li>
                        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                            <li class="page-item <?= ($page === $i) ? 'active' : '' ?>">
                                <a class="page-link" href="<?= getBugPageUrl('page', $i) ?>"><?= $i ?></a>
                            </li>
                        <?php endfor; ?>
                        <li class="page-item <?= ($page >= $totalPages) ? 'disabled' : '' ?>">
                            <a class="page-link" href="<?= getBugPageUrl('page', $page + 1) ?>">Next</a>
                        </li>
                    </ul>
                </nav>
            <?php endif; ?>
        </div>
    </div>
</div>

<div id="customToastContainer" data-testid="toast-container"></div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="../assets/js/main.js"></script>
<script>
function archiveBug(bugId) {
    if (!confirm('Are you sure you want to archive this bug report ticket?')) return;
    
    showLoader();
    const formData = new FormData();
    formData.append('action', 'archive');
    formData.append('bug_id', bugId);
    formData.append('csrf_token', document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '');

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
        showToast('Failed to archive ticket.', 'danger');
    });
}
</script>
</body>
</html>
