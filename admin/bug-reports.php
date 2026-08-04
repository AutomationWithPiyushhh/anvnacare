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
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    <meta name="csrf-token" content="<?= htmlspecialchars(csrf_token()) ?>">
    <style>
        :root {
            --font-main: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
            --font-mono: 'JetBrains Mono', monospace;
            --bg-body: #f8fafc;
            --sidebar-bg: #0f172a;
            --sidebar-active: #1e293b;
            --primary: #0a6c42;
            --primary-light: #e6f4ed;
            --primary-hover: #085634;
            --border-color: #e2e8f0;
            --card-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.05), 0 1px 2px -1px rgba(0, 0, 0, 0.05);
            --card-shadow-hover: 0 10px 15px -3px rgba(0, 0, 0, 0.05), 0 4px 6px -4px rgba(0, 0, 0, 0.02);
            --radius-lg: 16px;
            --radius-md: 12px;
            --radius-sm: 8px;
            --transition-fast: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
        }

        body {
            font-family: var(--font-main);
            background-color: var(--bg-body);
            color: #1e293b;
            padding-top: 0;
            letter-spacing: -0.01em;
            -webkit-font-smoothing: antialiased;
        }

        /* Sidebar Styling */
        .admin-sidebar {
            min-height: 100vh;
            background: var(--sidebar-bg);
            color: white;
            border-right: 1px solid rgba(255, 255, 255, 0.05);
        }
        .admin-sidebar .brand-wrapper {
            padding: 1.25rem 1rem;
            background: rgba(255, 255, 255, 0.02);
            border-radius: var(--radius-md);
            margin-bottom: 1.5rem;
            border: 1px solid rgba(255, 255, 255, 0.05);
        }
        .admin-sidebar .nav-link {
            color: #94a3b8;
            border-radius: var(--radius-sm);
            padding: 12px 16px;
            margin-bottom: 6px;
            font-weight: 600;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 12px;
            transition: var(--transition-fast);
        }
        .admin-sidebar .nav-link:hover {
            color: white;
            background: rgba(255, 255, 255, 0.06);
            transform: translateX(2px);
        }
        .admin-sidebar .nav-link.active {
            color: white;
            background: var(--primary);
            box-shadow: 0 4px 12px rgba(10, 108, 66, 0.35);
        }
        .admin-user-profile {
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid rgba(255, 255, 255, 0.06);
            border-radius: var(--radius-md);
            padding: 1rem;
        }

        /* Top Header */
        .page-header {
            background: white;
            border-radius: var(--radius-lg);
            padding: 1.5rem;
            border: 1px solid var(--border-color);
            box-shadow: var(--card-shadow);
        }

        /* Metric Cards */
        .metric-card {
            background: white;
            border-radius: var(--radius-md);
            padding: 1.25rem 1.5rem;
            border: 1px solid var(--border-color);
            box-shadow: var(--card-shadow);
            transition: var(--transition-fast);
            position: relative;
            overflow: hidden;
            height: 100%;
        }
        .metric-card:hover {
            transform: translateY(-2px);
            box-shadow: var(--card-shadow-hover);
        }
        .metric-card .stat-icon {
            width: 42px;
            height: 42px;
            border-radius: var(--radius-sm);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
        }
        .metric-card .stat-label {
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #64748b;
        }
        .metric-card .stat-value {
            font-size: 1.85rem;
            font-weight: 800;
            line-height: 1.2;
            margin-top: 0.4rem;
        }

        /* Accent Lines for Stat Cards */
        .metric-card.accent-total { border-top: 4px solid #64748b; }
        .metric-card.accent-open { border-top: 4px solid #f59e0b; }
        .metric-card.accent-in-progress { border-top: 4px solid #3b82f6; }
        .metric-card.accent-resolved { border-top: 4px solid #10b981; }
        .metric-card.accent-closed { border-top: 4px solid #475569; }
        .metric-card.accent-critical { border-top: 4px solid #ef4444; }

        /* Filter Toolbar */
        .filter-card {
            background: white;
            border-radius: var(--radius-md);
            padding: 1.25rem;
            border: 1px solid var(--border-color);
            box-shadow: var(--card-shadow);
        }
        .filter-card .form-control, .filter-card .form-select {
            height: 44px;
            border-radius: var(--radius-sm);
            border: 1px solid #cbd5e1;
            font-size: 0.88rem;
            font-weight: 500;
            transition: var(--transition-fast);
        }
        .filter-card .form-control:focus, .filter-card .form-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(10, 108, 66, 0.12);
        }
        .filter-card .input-group-text {
            height: 44px;
            border-radius: var(--radius-sm) 0 0 var(--radius-sm);
            border-color: #cbd5e1;
        }
        .filter-card .btn-filter {
            height: 44px;
            border-radius: var(--radius-sm);
            font-weight: 600;
            padding-left: 1.25rem;
            padding-right: 1.25rem;
            background: var(--primary);
            border: none;
            transition: var(--transition-fast);
        }
        .filter-card .btn-filter:hover {
            background: var(--primary-hover);
            box-shadow: 0 4px 10px rgba(10, 108, 66, 0.25);
        }
        .filter-card .btn-reset {
            height: 44px;
            width: 44px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: var(--radius-sm);
        }

        /* Modern Enterprise Table */
        .table-card {
            background: white;
            border-radius: var(--radius-lg);
            border: 1px solid var(--border-color);
            box-shadow: var(--card-shadow);
            overflow: hidden;
        }
        .saas-table {
            margin-bottom: 0;
        }
        .saas-table thead th {
            background: #f8fafc;
            color: #475569;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            padding: 1rem 1.25rem;
            border-bottom: 1px solid var(--border-color);
        }
        .saas-table tbody td {
            padding: 1.1rem 1.25rem;
            vertical-align: middle;
            border-bottom: 1px solid #f1f5f9;
            font-size: 0.9rem;
            transition: var(--transition-fast);
        }
        .saas-table tbody tr:hover td {
            background: #f8fafc;
        }
        .saas-table tbody tr:last-child td {
            border-bottom: none;
        }

        /* Elements & Badges */
        .ticket-code {
            font-family: var(--font-mono);
            font-weight: 600;
            color: var(--primary);
            background: #e6f4ed;
            padding: 4px 10px;
            border-radius: 6px;
            font-size: 0.82rem;
            letter-spacing: -0.02em;
            display: inline-block;
            transition: var(--transition-fast);
        }
        .ticket-code:hover {
            background: #d0ebd9;
            color: var(--primary-hover);
            transform: scale(1.02);
        }

        .badge-module {
            background: #f1f5f9;
            color: #334155;
            font-weight: 600;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.78rem;
            border: 1px solid #e2e8f0;
        }

        .badge-pill-custom {
            font-weight: 700;
            font-size: 0.75rem;
            padding: 5px 12px;
            border-radius: 20px;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            letter-spacing: 0.01em;
        }
        .badge-pill-custom::before {
            content: '';
            width: 6px;
            height: 6px;
            border-radius: 50%;
            display: inline-block;
        }

        /* Status Pills */
        .st-open { background: #fef3c7; color: #92400e; }
        .st-open::before { background: #d97706; }
        
        .st-progress { background: #dbeafe; color: #1e40af; }
        .st-progress::before { background: #2563eb; }

        .st-resolved { background: #d1fae5; color: #065f46; }
        .st-resolved::before { background: #10b981; }

        .st-closed { background: #f1f5f9; color: #334155; }
        .st-closed::before { background: #64748b; }

        .st-archived { background: #e2e8f0; color: #475569; }
        .st-archived::before { background: #94a3b8; }

        /* Severity Pills */
        .sev-critical { background: #fee2e2; color: #991b1b; border: 1px solid #fca5a5; }
        .sev-high { background: #ffedd5; color: #9a3412; border: 1px solid #fdba74; }
        .sev-medium { background: #e0f2fe; color: #075985; border: 1px solid #7dd3fc; }
        .sev-low { background: #f1f5f9; color: #475569; border: 1px solid #cbd5e1; }

        /* User Avatar Block */
        .user-block-name {
            font-weight: 700;
            color: #0f172a;
            font-size: 0.9rem;
        }
        .user-block-email {
            color: #64748b;
            font-size: 0.78rem;
        }

        /* Action Buttons */
        .btn-action-view {
            background: #f8fafc;
            border: 1px solid var(--border-color);
            color: #334155;
            font-weight: 600;
            font-size: 0.82rem;
            padding: 6px 14px;
            border-radius: var(--radius-sm);
            transition: var(--transition-fast);
        }
        .btn-action-view:hover {
            background: var(--primary);
            border-color: var(--primary);
            color: white;
        }
        .btn-action-archive {
            background: #f8fafc;
            border: 1px solid var(--border-color);
            color: #64748b;
            padding: 6px 10px;
            border-radius: var(--radius-sm);
            transition: var(--transition-fast);
        }
        .btn-action-archive:hover {
            background: #fee2e2;
            border-color: #fca5a5;
            color: #dc2626;
        }

        /* Pagination */
        .saas-pagination .page-link {
            border-radius: 8px;
            margin: 0 3px;
            border: 1px solid var(--border-color);
            color: #475569;
            font-weight: 600;
            font-size: 0.88rem;
            padding: 8px 16px;
        }
        .saas-pagination .page-item.active .page-link {
            background: var(--primary);
            border-color: var(--primary);
            color: white;
            box-shadow: 0 2px 8px rgba(10, 108, 66, 0.3);
        }
    </style>
</head>
<body>

<div class="container-fluid p-0">
    <div class="row g-0">
        <!-- Sidebar Navigation -->
        <div class="col-md-3 col-lg-2 admin-sidebar p-3 d-flex flex-column justify-content-between">
            <div>
                <div class="brand-wrapper d-flex align-items-center gap-3">
                    <img src="../assets/images/logo.svg" alt="ANVNA Care" height="34">
                    <div>
                        <span class="fw-bold fs-6 text-white d-block leading-none">ANVNA Care</span>
                        <small class="text-success fw-semibold" style="font-size: 0.75rem;">Admin Portal</small>
                    </div>
                </div>

                <nav class="nav flex-column mt-3">
                    <a href="index.php" class="nav-link" id="adminNavDashboard" data-testid="admin-nav-dashboard">
                        <i class="bi bi-grid-1x2-fill"></i> Dashboard
                    </a>
                    <a href="bug-reports.php" class="nav-link active" id="adminNavBugReports" data-testid="admin-nav-bug-reports">
                        <i class="bi bi-bug-fill"></i> Bug Reports
                    </a>
                    <a href="../index.php" class="nav-link" id="adminNavMainSite" data-testid="admin-nav-mainsite" target="_blank">
                        <i class="bi bi-box-arrow-up-right"></i> View Main Site
                    </a>
                </nav>
            </div>

            <div class="admin-user-profile">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <div class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center fw-bold" style="width: 38px; height: 38px; font-size: 0.9rem;">
                        <?= strtoupper(substr($_SESSION['user_name'] ?? 'A', 0, 1)) ?>
                    </div>
                    <div class="overflow-hidden">
                        <strong class="d-block text-white text-truncate" style="font-size: 0.88rem;"><?= htmlspecialchars($_SESSION['user_name'] ?? 'Admin') ?></strong>
                        <small class="text-secondary" style="font-size: 0.75rem;">Administrator</small>
                    </div>
                </div>
                <a href="../logout.php" class="btn btn-sm btn-outline-danger w-100 fw-semibold" id="adminLogoutBtn" data-testid="admin-logout-btn" style="border-radius: 8px;">
                    <i class="bi bi-box-arrow-right me-1"></i> Logout
                </a>
            </div>
        </div>

        <!-- Main Content Area -->
        <div class="col-md-9 col-lg-10 p-4 p-lg-5">
            
            <!-- Page Header -->
            <div class="page-header mb-4 d-flex align-items-center justify-content-between flex-wrap gap-3">
                <div>
                    <h2 class="fw-bold text-slate-900 mb-1" style="font-size: 1.5rem; color: #0f172a;"><i class="bi bi-bug-fill me-2 text-success"></i> Bug Reports & Technical Support</h2>
                    <p class="text-muted small mb-0">Manage user-reported issues, track resolution statuses, inspect telemetry, and organize tickets.</p>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <a href="index.php" class="btn btn-outline-secondary btn-sm fw-semibold px-3 py-2" id="backToAdminBtn" data-testid="back-to-admin-btn" style="border-radius: 8px;">
                        <i class="bi bi-arrow-left me-1"></i> Back to Main Admin
                    </a>
                </div>
            </div>

            <!-- Statistics Metric Cards -->
            <div class="row g-3 mb-4" id="adminBugStatCards" data-testid="admin-bug-stat-cards">
                <div class="col-sm-6 col-xl-2">
                    <div class="metric-card accent-total">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <span class="stat-label">Total Reports</span>
                            <div class="stat-icon bg-light text-secondary"><i class="bi bi-layers-fill"></i></div>
                        </div>
                        <div class="stat-value text-dark" data-testid="stat-total-bugs"><?= number_format($totalBugs) ?></div>
                    </div>
                </div>
                <div class="col-sm-6 col-xl-2">
                    <div class="metric-card accent-open">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <span class="stat-label text-warning">Open Tickets</span>
                            <div class="stat-icon bg-warning-subtle text-warning"><i class="bi bi-exclamation-circle-fill"></i></div>
                        </div>
                        <div class="stat-value text-warning" data-testid="stat-open-bugs"><?= number_format($openBugs) ?></div>
                    </div>
                </div>
                <div class="col-sm-6 col-xl-2">
                    <div class="metric-card accent-in-progress">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <span class="stat-label text-primary">In Progress</span>
                            <div class="stat-icon bg-primary-subtle text-primary"><i class="bi bi-arrow-repeat"></i></div>
                        </div>
                        <div class="stat-value text-primary" data-testid="stat-in-progress-bugs"><?= number_format($inProgressBugs) ?></div>
                    </div>
                </div>
                <div class="col-sm-6 col-xl-2">
                    <div class="metric-card accent-resolved">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <span class="stat-label text-success">Resolved</span>
                            <div class="stat-icon bg-success-subtle text-success"><i class="bi bi-check-circle-fill"></i></div>
                        </div>
                        <div class="stat-value text-success" data-testid="stat-resolved-bugs"><?= number_format($resolvedBugs) ?></div>
                    </div>
                </div>
                <div class="col-sm-6 col-xl-2">
                    <div class="metric-card accent-closed">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <span class="stat-label text-dark">Closed</span>
                            <div class="stat-icon bg-secondary-subtle text-dark"><i class="bi bi-slash-circle-fill"></i></div>
                        </div>
                        <div class="stat-value text-dark" data-testid="stat-closed-bugs"><?= number_format($closedBugs) ?></div>
                    </div>
                </div>
                <div class="col-sm-6 col-xl-2">
                    <div class="metric-card accent-critical">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <span class="stat-label text-danger">Critical Bugs</span>
                            <div class="stat-icon bg-danger-subtle text-danger"><i class="bi bi-shield-fill-x"></i></div>
                        </div>
                        <div class="stat-value text-danger" data-testid="stat-critical-bugs"><?= number_format($criticalBugs) ?></div>
                    </div>
                </div>
            </div>

            <!-- Filter & Search Toolbar -->
            <div class="filter-card mb-4">
                <form method="GET" action="bug-reports.php" class="row g-3 align-items-center" id="adminBugFilterForm" data-testid="admin-bug-filter-form">
                    <div class="col-md-4">
                        <div class="input-group">
                            <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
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
                        <button type="submit" class="btn btn-success btn-filter w-100" id="applyFilterBtn" data-testid="apply-filter-btn">
                            Filter
                        </button>
                        <a href="bug-reports.php" class="btn btn-outline-secondary btn-reset" id="resetFilterBtn" data-testid="reset-filter-btn" title="Reset Filters">
                            <i class="bi bi-arrow-counterclockwise"></i>
                        </a>
                    </div>
                </form>
            </div>

            <!-- Enterprise Bug Reports Table Card -->
            <div class="table-card mb-4" id="adminBugTableCard" data-testid="admin-bug-table-card">
                <div class="table-responsive">
                    <table class="table saas-table align-middle" id="adminBugTable" data-testid="admin-bug-table">
                        <thead>
                            <tr>
                                <th style="width: 140px;">Ticket ID</th>
                                <th>Subject</th>
                                <th style="width: 150px;">Module</th>
                                <th style="width: 200px;">Reported By</th>
                                <th style="width: 110px;">Severity</th>
                                <th style="width: 125px;">Status</th>
                                <th style="width: 150px;">Created Date</th>
                                <th class="text-end" style="width: 150px;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($bugs)): ?>
                                <tr>
                                    <td colspan="8" class="text-center py-5 text-muted">
                                        <i class="bi bi-inbox fs-2 text-secondary d-block mb-2"></i>
                                        <span>No bug reports found matching the selected filters.</span>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($bugs as $b): ?>
                                    <tr data-testid="admin-bug-row-<?= $b['id'] ?>">
                                        <td>
                                            <a href="bug-details.php?id=<?= $b['id'] ?>" class="ticket-code text-decoration-none" data-testid="admin-ticket-id-<?= $b['id'] ?>">
                                                <?= htmlspecialchars($b['ticket_id']) ?>
                                            </a>
                                        </td>
                                        <td>
                                            <div class="fw-semibold text-slate-800 text-truncate" style="max-width: 320px;" title="<?= htmlspecialchars($b['subject']) ?>">
                                                <?= htmlspecialchars($b['subject']) ?>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge-module"><?= htmlspecialchars($b['module']) ?></span>
                                        </td>
                                        <td>
                                            <div>
                                                <div class="user-block-name"><?= htmlspecialchars($b['user_name']) ?></div>
                                                <div class="user-block-email"><?= htmlspecialchars($b['user_email']) ?></div>
                                            </div>
                                        </td>
                                        <td>
                                            <?php
                                            $sevClass = 'sev-low';
                                            if ($b['severity'] === 'Critical') $sevClass = 'sev-critical';
                                            elseif ($b['severity'] === 'High') $sevClass = 'sev-high';
                                            elseif ($b['severity'] === 'Medium') $sevClass = 'sev-medium';
                                            ?>
                                            <span class="badge-pill-custom <?= $sevClass ?>"><?= htmlspecialchars($b['severity']) ?></span>
                                        </td>
                                        <td>
                                            <?php
                                            $stClass = 'st-closed';
                                            if ($b['status'] === 'Open') $stClass = 'st-open';
                                            elseif ($b['status'] === 'In Progress') $stClass = 'st-progress';
                                            elseif ($b['status'] === 'Resolved') $stClass = 'st-resolved';
                                            elseif ($b['status'] === 'Archived') $stClass = 'st-archived';
                                            ?>
                                            <span class="badge-pill-custom <?= $stClass ?>"><?= htmlspecialchars($b['status']) ?></span>
                                        </td>
                                        <td>
                                            <span class="text-secondary small fw-medium"><?= date('M d, Y H:i', strtotime($b['created_at'])) ?></span>
                                        </td>
                                        <td class="text-end">
                                            <div class="btn-group gap-1">
                                                <a href="bug-details.php?id=<?= $b['id'] ?>" class="btn btn-action-view" data-testid="admin-view-bug-<?= $b['id'] ?>">
                                                    <i class="bi bi-eye me-1"></i> View
                                                </a>
                                                <?php if ($b['status'] !== 'Archived'): ?>
                                                    <button type="button" class="btn btn-action-archive" onclick="archiveBug(<?= $b['id'] ?>)" data-testid="admin-archive-bug-<?= $b['id'] ?>" title="Archive Ticket">
                                                        <i class="bi bi-archive"></i>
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
                    <ul class="pagination saas-pagination justify-content-center">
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
