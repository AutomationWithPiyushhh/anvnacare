<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Security: Restrict access to Admins only
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: ../login");
    exit;
}

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/../includes/live_announcement.php';

try {
    // 1. Gather Metrics
    $userCount = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'user'")->fetchColumn();
    $medCount = $pdo->query("SELECT COUNT(*) FROM medicines")->fetchColumn();
    $docCount = $pdo->query("SELECT COUNT(*) FROM doctors")->fetchColumn();
    $orderCount = $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
    $revenue = $pdo->query("SELECT SUM(net_amount) FROM orders WHERE payment_status = 'Paid'")->fetchColumn() ?: 0.00;
    $appCount = $pdo->query("SELECT COUNT(*) FROM appointments")->fetchColumn();
    $bugCount = $pdo->query("SELECT COUNT(*) FROM bug_reports")->fetchColumn();
    $openBugCount = $pdo->query("SELECT COUNT(*) FROM bug_reports WHERE status = 'Open'")->fetchColumn();
    $liveVisitorCount = track_and_count_live_visitors($pdo, '/admin/index');
    $recentVisitors = get_recent_visitors($pdo, 50);

    // Helper function to build page URL
    function getPageUrl($paramName, $pageValue) {
        $params = $_GET;
        $params[$paramName] = $pageValue;
        unset($params['status_updated']);
        return '?' . http_build_query($params);
    }

    // Windowed pagination helper (shows up to 10 page digits + <<, <, >, >>)
    function render_admin_pagination(string $paramName, int $currentPage, int $totalPages, string $hash, string $prefix): string {
        if ($totalPages <= 1) {
            return '';
        }
        $maxVisible = 10;
        $half = intdiv($maxVisible, 2);
        $start = max(1, $currentPage - $half);
        $end = min($totalPages, $start + $maxVisible - 1);
        if (($end - $start + 1) < $maxVisible) {
            $start = max(1, $end - $maxVisible + 1);
        }

        $prevDisabled = $currentPage <= 1 ? 'disabled' : '';
        $nextDisabled = $currentPage >= $totalPages ? 'disabled' : '';

        $html = '<nav aria-label="Page navigation" class="mt-4" data-testid="' . $prefix . '-pagination">';
        $html .= '<ul class="pagination pagination-sm flex-wrap justify-content-center mb-0">';
        $html .= '<li class="page-item ' . $prevDisabled . '"><a class="page-link" href="' . getPageUrl($paramName, 1) . $hash . '" data-testid="' . $prefix . '-first-page" title="First">&laquo;&laquo;</a></li>';
        $html .= '<li class="page-item ' . $prevDisabled . '"><a class="page-link" href="' . getPageUrl($paramName, max(1, $currentPage - 1)) . $hash . '" data-testid="' . $prefix . '-prev-page" title="Previous">&lt;</a></li>';

        for ($i = $start; $i <= $end; $i++) {
            $active = ($currentPage === $i) ? 'active' : '';
            $html .= '<li class="page-item ' . $active . '"><a class="page-link" href="' . getPageUrl($paramName, $i) . $hash . '" data-testid="' . $prefix . '-page-' . $i . '">' . $i . '</a></li>';
        }

        $html .= '<li class="page-item ' . $nextDisabled . '"><a class="page-link" href="' . getPageUrl($paramName, min($totalPages, $currentPage + 1)) . $hash . '" data-testid="' . $prefix . '-next-page" title="Next">&gt;</a></li>';
        $html .= '<li class="page-item ' . $nextDisabled . '"><a class="page-link" href="' . getPageUrl($paramName, $totalPages) . $hash . '" data-testid="' . $prefix . '-last-page" title="Last">&gt;&gt;</a></li>';
        $html .= '</ul></nav>';
        return $html;
    }

    // 2. Fetch Users (Paginated + Search)
    $searchUsers = trim($_GET['search_users'] ?? '');
    $pageUsers = max(1, isset($_GET['page_users']) ? (int)$_GET['page_users'] : 1);
    if ($searchUsers !== '') {
        $like = '%' . $searchUsers . '%';
        $cntStmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE role = 'user' AND (name LIKE ? OR email LIKE ? OR phone LIKE ?)");
        $cntStmt->execute([$like, $like, $like]);
        $totalUsers = (int)$cntStmt->fetchColumn();
    } else {
        $totalUsers = (int)$pdo->query("SELECT COUNT(*) FROM users WHERE role = 'user'")->fetchColumn();
    }
    $totalPagesUsers = max(1, (int)ceil($totalUsers / 10));
    if ($pageUsers > $totalPagesUsers) $pageUsers = $totalPagesUsers;
    $offsetUsers = ($pageUsers - 1) * 10;
    if ($searchUsers !== '') {
        $like = '%' . $searchUsers . '%';
        $uStmt = $pdo->prepare("SELECT id, name, email, phone, created_at FROM users WHERE role = 'user' AND (name LIKE ? OR email LIKE ? OR phone LIKE ?) ORDER BY id DESC LIMIT 10 OFFSET $offsetUsers");
        $uStmt->execute([$like, $like, $like]);
        $users = $uStmt->fetchAll();
    } else {
        $users = $pdo->query("SELECT id, name, email, phone, created_at FROM users WHERE role = 'user' ORDER BY id DESC LIMIT 10 OFFSET $offsetUsers")->fetchAll();
    }

    // 3. Fetch Medicines (Paginated + Search)
    $searchMeds = trim($_GET['search_meds'] ?? '');
    $pageMeds = max(1, isset($_GET['page_meds']) ? (int)$_GET['page_meds'] : 1);
    if ($searchMeds !== '') {
        $likeMed = '%' . $searchMeds . '%';
        $mCnt = $pdo->prepare("SELECT COUNT(*) FROM medicines WHERE name LIKE ? OR manufacturer LIKE ?");
        $mCnt->execute([$likeMed, $likeMed]);
        $totalMeds = (int)$mCnt->fetchColumn();
    } else {
        $totalMeds = (int)$pdo->query("SELECT COUNT(*) FROM medicines")->fetchColumn();
    }
    $totalPagesMeds = max(1, (int)ceil($totalMeds / 10));
    if ($pageMeds > $totalPagesMeds) $pageMeds = $totalPagesMeds;
    $offsetMeds = ($pageMeds - 1) * 10;
    if ($searchMeds !== '') {
        $likeMed = '%' . $searchMeds . '%';
        $mStmt = $pdo->prepare("SELECT id, name, manufacturer, mrp, discount_price, stock FROM medicines WHERE name LIKE ? OR manufacturer LIKE ? ORDER BY id ASC LIMIT 10 OFFSET $offsetMeds");
        $mStmt->execute([$likeMed, $likeMed]);
        $medicines = $mStmt->fetchAll();
    } else {
        $medicines = $pdo->query("SELECT id, name, manufacturer, mrp, discount_price, stock FROM medicines ORDER BY id ASC LIMIT 10 OFFSET $offsetMeds")->fetchAll();
    }

    // 4. Fetch Products (Paginated + Search)
    $searchProducts = trim($_GET['search_products'] ?? '');
    $pageProducts = max(1, isset($_GET['page_products']) ? (int)$_GET['page_products'] : 1);
    if ($searchProducts !== '') {
        $likeProd = '%' . $searchProducts . '%';
        $pCnt = $pdo->prepare("SELECT COUNT(*) FROM products WHERE name LIKE ? OR category LIKE ?");
        $pCnt->execute([$likeProd, $likeProd]);
        $totalProducts = (int)$pCnt->fetchColumn();
    } else {
        $totalProducts = (int)$pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
    }
    $totalPagesProducts = max(1, (int)ceil($totalProducts / 10));
    if ($pageProducts > $totalPagesProducts) $pageProducts = $totalPagesProducts;
    $offsetProducts = ($pageProducts - 1) * 10;
    if ($searchProducts !== '') {
        $likeProd = '%' . $searchProducts . '%';
        $pStmt = $pdo->prepare("SELECT id, name, category, mrp, discount_price, stock FROM products WHERE name LIKE ? OR category LIKE ? ORDER BY id ASC LIMIT 10 OFFSET $offsetProducts");
        $pStmt->execute([$likeProd, $likeProd]);
        $products = $pStmt->fetchAll();
    } else {
        $products = $pdo->query("SELECT id, name, category, mrp, discount_price, stock FROM products ORDER BY id ASC LIMIT 10 OFFSET $offsetProducts")->fetchAll();
    }

    // 5. Fetch Doctors
    $doctors = $pdo->query("SELECT id, name, specialization, experience, fee FROM doctors ORDER BY id ASC LIMIT 10")->fetchAll();

    // 5. Fetch Appointments (Paginated)
    $pageApps = max(1, isset($_GET['page_apps']) ? (int)$_GET['page_apps'] : 1);
    $totalApps = (int)$pdo->query("SELECT COUNT(*) FROM appointments")->fetchColumn();
    $totalPagesApps = max(1, (int)ceil($totalApps / 10));
    if ($pageApps > $totalPagesApps) $pageApps = $totalPagesApps;
    $offsetApps = ($pageApps - 1) * 10;
    $appointments = $pdo->query("
        SELECT a.id, a.appointment_date, a.appointment_time, a.status, u.name as user_name, d.name as doctor_name 
        FROM appointments a 
        JOIN users u ON a.user_id = u.id 
        JOIN doctors d ON a.doctor_id = d.id 
        ORDER BY a.id DESC LIMIT 10 OFFSET $offsetApps
    ")->fetchAll();

    // 6. Fetch Orders (Paginated)
    $pageOrders = max(1, isset($_GET['page_orders']) ? (int)$_GET['page_orders'] : 1);
    $totalOrders = (int)$pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
    $totalPagesOrders = max(1, (int)ceil($totalOrders / 10));
    if ($pageOrders > $totalPagesOrders) $pageOrders = $totalPagesOrders;
    $offsetOrders = ($pageOrders - 1) * 10;
    $orders = $pdo->query("
        SELECT o.id, o.order_number, o.net_amount, o.order_status, o.created_at, u.name as user_name 
        FROM orders o 
        JOIN users u ON o.user_id = u.id 
        ORDER BY o.id DESC LIMIT 10 OFFSET $offsetOrders
    ")->fetchAll();

} catch (PDOException $e) {
    error_log('Admin dashboard error: ' . $e->getMessage());
    http_response_code(500);
    die("A database error occurred. Please check server logs.");
}

// Handle Medicine Stock Update Request
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_medicine_stock') {
    if (!csrf_valid($_POST)) {
        http_response_code(403);
        die("Invalid or missing CSRF token.");
    }

    $medId = (int)($_POST['medicine_id'] ?? 0);
    $newStock = (int)($_POST['stock'] ?? -1);

    if ($medId <= 0 || $newStock < 0) {
        http_response_code(400);
        die("Invalid medicine stock request.");
    }

    try {
        $stmt = $pdo->prepare("UPDATE medicines SET stock = ? WHERE id = ?");
        $stmt->execute([$newStock, $medId]);
        header("Location: index?status_updated=1#v-pills-meds");
        exit;
    } catch (PDOException $e) {
        error_log("Admin medicine stock update error: " . $e->getMessage());
        die("Error updating medicine stock. Please try again.");
    }
}

// Handle Product Stock Update Request
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_product_stock') {
    if (!csrf_valid($_POST)) {
        http_response_code(403);
        die("Invalid or missing CSRF token.");
    }

    $productId = (int)($_POST['product_id'] ?? 0);
    $newStock = (int)($_POST['stock'] ?? -1);

    if ($productId <= 0 || $newStock < 0) {
        http_response_code(400);
        die("Invalid product stock request.");
    }

    try {
        $stmt = $pdo->prepare("UPDATE products SET stock = ? WHERE id = ?");
        $stmt->execute([$newStock, $productId]);
        header("Location: index?status_updated=1#v-pills-products");
        exit;
    } catch (PDOException $e) {
        error_log("Admin product stock update error: " . $e->getMessage());
        die("Error updating product stock. Please try again.");
    }
}

// Handle Appointment Status Update Request
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_appointment_status') {
    if (!csrf_valid($_POST)) {
        http_response_code(403);
        die("Invalid or missing CSRF token.");
    }

    $appId = (int)($_POST['appointment_id'] ?? 0);
    $newStatus = trim($_POST['status'] ?? '');
    $allowedAppStatuses = ['Upcoming', 'Completed', 'Cancelled'];

    if ($appId <= 0 || !in_array($newStatus, $allowedAppStatuses, true)) {
        http_response_code(400);
        die("Invalid appointment status request.");
    }

    try {
        $stmt = $pdo->prepare("UPDATE appointments SET status = ? WHERE id = ?");
        $stmt->execute([$newStatus, $appId]);
        header("Location: index?status_updated=1#v-pills-apps");
        exit;
    } catch (PDOException $e) {
        error_log("Admin appointment status update error: " . $e->getMessage());
        die("Error updating appointment status. Please try again.");
    }
}

// Handle Order Status Update Request
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_order_status') {
    if (!csrf_valid($_POST)) {
        http_response_code(403);
        die("Invalid or missing CSRF token.");
    }

    $orderId = (int)$_POST['order_id'];
    $newStatus = trim($_POST['status'] ?? '');
    $allowedStatuses = ['Placed', 'Processing', 'Shipped', 'Delivered', 'Cancelled'];

    if ($orderId <= 0 || !in_array($newStatus, $allowedStatuses, true)) {
        http_response_code(400);
        die("Invalid order status request.");
    }

    try {
        $stmt = $pdo->prepare("UPDATE orders SET order_status = ? WHERE id = ?");
        $stmt->execute([$newStatus, $orderId]);
        header("Location: index?status_updated=1");
        exit;
    } catch (PDOException $e) {
        error_log("Admin order status update error: " . $e->getMessage());
        die("Error updating status. Please try again.");
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ANVNA Care - Administrator Dashboard</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        :root {
            --primary: #0a6c42;
            --dark-slate: #0f172a;
            --light-bg: #f8fafc;
            --border-radius: 12px;
        }
        body {
            background-color: var(--light-bg);
            font-family: system-ui, -apple-system, sans-serif;
        }
        .admin-sidebar {
            background-color: var(--dark-slate);
            min-height: 100vh;
            color: #f8fafc;
        }
        .nav-link-admin {
            color: #94a3b8;
            padding: 12px 20px;
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            border-radius: 8px;
            margin-bottom: 5px;
            transition: all 0.2s ease;
        }
        .nav-link-admin:hover, .nav-link-admin.active {
            background-color: rgba(255, 255, 255, 0.08);
            color: #fff;
        }
        .admin-card {
            border: none;
            border-radius: var(--border-radius);
            box-shadow: 0 4px 20px rgba(0,0,0,0.02);
        }
        .metric-icon {
            font-size: 2.2rem;
            opacity: 0.85;
        }
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="row">
        <!-- Sidebar Navigation -->
        <nav class="col-md-3 col-lg-2 d-md-block admin-sidebar px-3 py-4" id="adminSidebar" data-testid="admin-sidebar">
            <div class="d-flex align-items-center gap-2 mb-4 px-2">
                <i class="bi bi-shield-lock-fill text-success fs-3"></i>
                <div>
                    <h5 class="fw-bold mb-0">ANVNA Admin</h5>
                    <span class="small text-muted">Portal Panel</span>
                </div>
            </div>
            
            <hr class="text-secondary">

            <div class="nav flex-column" id="v-pills-tab" role="tablist" aria-orientation="vertical">
                <a class="nav-link-admin active" id="v-pills-dash-tab" data-bs-toggle="pill" href="#v-pills-dash" role="tab" aria-controls="v-pills-dash" aria-selected="true" data-testid="tab-dash">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </a>
                <a class="nav-link-admin" id="v-pills-users-tab" data-bs-toggle="pill" href="#v-pills-users" role="tab" aria-controls="v-pills-users" aria-selected="false" data-testid="tab-users">
                    <i class="bi bi-people"></i> Manage Users
                </a>
                <a class="nav-link-admin" id="v-pills-meds-tab" data-bs-toggle="pill" href="#v-pills-meds" role="tab" aria-controls="v-pills-meds" aria-selected="false" data-testid="tab-meds">
                    <i class="bi bi-capsule"></i> Medicines Catalog
                </a>
                <a class="nav-link-admin" id="v-pills-products-tab" data-bs-toggle="pill" href="#v-pills-products" role="tab" aria-controls="v-pills-products" aria-selected="false" data-testid="tab-products">
                    <i class="bi bi-bag-heart"></i> Health Store
                </a>
                <a class="nav-link-admin" id="v-pills-docs-tab" data-bs-toggle="pill" href="#v-pills-docs" role="tab" aria-controls="v-pills-docs" aria-selected="false" data-testid="tab-docs">
                    <i class="bi bi-person-heart"></i> Manage Doctors
                </a>
                <a class="nav-link-admin" id="v-pills-apps-tab" data-bs-toggle="pill" href="#v-pills-apps" role="tab" aria-controls="v-pills-apps" aria-selected="false" data-testid="tab-apps">
                    <i class="bi bi-calendar-check"></i> Appointments
                </a>
                <a class="nav-link-admin" id="v-pills-orders-tab" data-bs-toggle="pill" href="#v-pills-orders" role="tab" aria-controls="v-pills-orders" aria-selected="false" data-testid="tab-orders">
                    <i class="bi bi-box-seam"></i> Patient Orders
                </a>
                <a class="nav-link-admin" id="v-pills-visitors-tab" data-bs-toggle="pill" href="#v-pills-visitors" role="tab" aria-controls="v-pills-visitors" aria-selected="false" data-testid="tab-visitors">
                    <i class="bi bi-activity text-success"></i> Live Visitors <span class="badge bg-success ms-1" data-testid="live-visitors-badge"><?= $liveVisitorCount ?></span>
                </a>
                <a class="nav-link-admin" href="bug-reports" id="adminNavBugsLink" data-testid="tab-bugs">
                    <i class="bi bi-bug-fill text-warning"></i> Bug Reports <span class="badge bg-warning text-dark ms-1" data-testid="open-bugs-badge"><?= $openBugCount ?></span>
                </a>
            </div>

            <hr class="text-secondary mt-5">
            <div class="px-2">
                <a href="../index" class="btn btn-outline-light btn-sm w-100 mb-2" id="backToHomeBtn" data-testid="admin-home-btn">Exit Portal</a>
                <a href="../logout" class="btn btn-danger btn-sm w-100" id="logoutBtn" data-testid="admin-logout-btn">Log Out</a>
            </div>
        </nav>

        <!-- Main Panel Body -->
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4" id="adminMain" data-testid="admin-main">
            
            <!-- Success Status alert -->
            <?php if (isset($_GET['status_updated'])): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert" id="statusAlert" data-testid="status-alert">
                    <i class="bi bi-check-circle-fill me-1"></i> Order status updated successfully.
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <div class="tab-content" id="v-pills-tabContent">
                
                <!-- 1. DASHBOARD OVERVIEW PANEL -->
                <div class="tab-pane fade show active" id="v-pills-dash" role="tabpanel" aria-labelledby="v-pills-dash-tab">
                    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pb-2 mb-4 border-bottom">
                        <h1 class="h2 fw-bold text-dark" data-testid="dash-header">Management Metrics</h1>
                    </div>

                    <!-- Stats Cards -->
                    <div class="row g-4 mb-4">
                        <div class="col-md-4 col-lg-3">
                            <div class="card admin-card p-3 bg-white d-flex flex-row align-items-center justify-content-between">
                                <div>
                                    <span class="text-muted small fw-bold">TOTAL PATIENTS</span>
                                    <h3 class="fw-bold text-dark mt-1" data-testid="metric-users"><?= $userCount ?></h3>
                                </div>
                                <span class="text-success metric-icon"><i class="bi bi-people-fill"></i></span>
                            </div>
                        </div>
                        <div class="col-md-4 col-lg-3">
                            <div class="card admin-card p-3 bg-white d-flex flex-row align-items-center justify-content-between">
                                <div>
                                    <span class="text-muted small fw-bold">ACTIVE CONSULTANTS</span>
                                    <h3 class="fw-bold text-dark mt-1" data-testid="metric-doctors"><?= $docCount ?></h3>
                                </div>
                                <span class="text-primary metric-icon"><i class="bi bi-person-fill-add"></i></span>
                            </div>
                        </div>
                        <div class="col-md-4 col-lg-3">
                            <div class="card admin-card p-3 bg-white d-flex flex-row align-items-center justify-content-between">
                                <div>
                                    <span class="text-muted small fw-bold">APPOINTMENTS</span>
                                    <h3 class="fw-bold text-dark mt-1" data-testid="metric-appointments"><?= $appCount ?></h3>
                                </div>
                                <span class="text-info metric-icon"><i class="bi bi-calendar-event-fill"></i></span>
                            </div>
                        </div>
                        <div class="col-md-4 col-lg-3">
                            <div class="card admin-card p-3 bg-white d-flex flex-row align-items-center justify-content-between">
                                <div>
                                    <span class="text-muted small fw-bold">TOTAL REVENUE</span>
                                    <h3 class="fw-bold text-dark mt-1" data-testid="metric-revenue">₹<?= number_format($revenue, 2) ?></h3>
                                </div>
                                <span class="text-success metric-icon"><i class="bi bi-currency-rupee"></i></span>
                            </div>
                        </div>
                        <div class="col-md-4 col-lg-3">
                            <a href="bug-reports" class="text-decoration-none">
                                <div class="card admin-card p-3 bg-white d-flex flex-row align-items-center justify-content-between border-start border-warning border-4">
                                    <div>
                                        <span class="text-muted small fw-bold">BUG REPORTS</span>
                                        <h3 class="fw-bold text-dark mt-1" data-testid="metric-bugs"><?= $bugCount ?> <span class="fs-6 text-warning fw-normal">(<?= $openBugCount ?> Open)</span></h3>
                                    </div>
                                    <span class="text-warning metric-icon"><i class="bi bi-bug-fill"></i></span>
                                </div>
                            </a>
                        </div>
                    </div>

                    <!-- Welcome Box -->
                    <div class="card bg-success text-white p-4 border-0 mb-4">
                        <h4 class="fw-bold">Hello, Administrator!</h4>
                        <p class="mb-0">This portal allows monitoring and executing status updates for orders and appointments during test automation scenarios.</p>
                    </div>
                </div>

                <!-- 2. MANAGE USERS PANEL -->
                <div class="tab-pane fade" id="v-pills-users" role="tabpanel" aria-labelledby="v-pills-users-tab" data-testid="panel-users">
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
                        <h3 class="fw-bold mb-0">Registered Patient Directory</h3>
                        <form method="GET" action="index#v-pills-users" class="d-flex gap-2">
                            <input type="text" class="form-control form-control-sm" name="search_users" value="<?= htmlspecialchars($searchUsers) ?>" placeholder="Search name, email, phone..." data-testid="admin-users-search">
                            <button type="submit" class="btn btn-sm btn-success">Search</button>
                            <?php if ($searchUsers !== ''): ?>
                                <a href="index#v-pills-users" class="btn btn-sm btn-outline-secondary">Reset</a>
                            <?php endif; ?>
                        </form>
                    </div>
                    <div class="card admin-card p-4 bg-white">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle" data-testid="admin-users-table">
                                <thead>
                                    <tr class="text-muted small">
                                        <th>ID</th>
                                        <th>Patient Name</th>
                                        <th>Email</th>
                                        <th>Phone</th>
                                        <th>Joined Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($users as $u): ?>
                                        <tr data-testid="user-row">
                                            <td><?= $u['id'] ?></td>
                                            <td class="fw-bold text-dark"><?= htmlspecialchars($u['name']) ?></td>
                                            <td><?= htmlspecialchars($u['email']) ?></td>
                                            <td><?= htmlspecialchars($u['phone']) ?></td>
                                            <td><?= $u['created_at'] ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        
                        <!-- Pagination for Users -->
                        <?= render_admin_pagination('page_users', $pageUsers, $totalPagesUsers, '#v-pills-users', 'users') ?>
                    </div>
                </div>

                <!-- 3. MEDICINES CATALOG PANEL -->
                <div class="tab-pane fade" id="v-pills-meds" role="tabpanel" aria-labelledby="v-pills-meds-tab" data-testid="panel-meds">
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
                        <h3 class="fw-bold mb-0">Pharmacy Medicines List</h3>
                        <form method="GET" action="index#v-pills-meds" class="d-flex gap-2">
                            <input type="text" class="form-control form-control-sm" name="search_meds" value="<?= htmlspecialchars($searchMeds) ?>" placeholder="Search medicine or brand..." data-testid="admin-meds-search">
                            <button type="submit" class="btn btn-sm btn-success">Search</button>
                            <?php if ($searchMeds !== ''): ?>
                                <a href="index#v-pills-meds" class="btn btn-sm btn-outline-secondary">Reset</a>
                            <?php endif; ?>
                        </form>
                    </div>
                    <div class="card admin-card p-4 bg-white">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle" data-testid="admin-meds-table">
                                <thead>
                                    <tr class="text-muted small">
                                        <th>ID</th>
                                        <th>Medicine Name</th>
                                        <th>Manufacturer</th>
                                        <th>MRP</th>
                                        <th>Discount Price</th>
                                        <th>Stock Qty</th>
                                        <th class="text-end">Update Stock</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($medicines as $m): ?>
                                        <tr data-testid="medicine-row">
                                            <td><?= $m['id'] ?></td>
                                            <td class="fw-bold text-dark"><?= htmlspecialchars($m['name']) ?></td>
                                            <td><?= htmlspecialchars($m['manufacturer']) ?></td>
                                            <td>₹<?= number_format($m['mrp'], 2) ?></td>
                                            <td class="text-success fw-bold">₹<?= number_format($m['discount_price'], 2) ?></td>
                                            <td class="fw-bold">
                                                <span class="badge <?= (int)$m['stock'] > 0 ? 'bg-success bg-opacity-10 text-success' : 'bg-danger bg-opacity-10 text-danger' ?>">
                                                    <?= (int)$m['stock'] ?>
                                                </span>
                                            </td>
                                            <td class="text-end">
                                                <form method="POST" action="index#v-pills-meds" class="d-inline-flex gap-2 align-items-center">
                                                    <?= csrf_field() ?>
                                                    <input type="hidden" name="action" value="update_medicine_stock">
                                                    <input type="hidden" name="medicine_id" value="<?= $m['id'] ?>">
                                                    <input type="number" name="stock" min="0" value="<?= (int)$m['stock'] ?>" class="form-control form-control-sm" style="width: 90px;" data-testid="med-stock-input-<?= $m['id'] ?>">
                                                    <button type="submit" class="btn btn-success btn-sm" data-testid="med-stock-save-<?= $m['id'] ?>">Save</button>
                                                </form>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        <?= render_admin_pagination('page_meds', $pageMeds, $totalPagesMeds, '#v-pills-meds', 'meds') ?>
                    </div>
                </div>

                <!-- 3B. HEALTH STORE PRODUCTS PANEL -->
                <div class="tab-pane fade" id="v-pills-products" role="tabpanel" aria-labelledby="v-pills-products-tab" data-testid="panel-products">
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
                        <h3 class="fw-bold mb-0">Health Store Products</h3>
                        <form method="GET" action="index#v-pills-products" class="d-flex gap-2">
                            <input type="text" class="form-control form-control-sm" name="search_products" value="<?= htmlspecialchars($searchProducts) ?>" placeholder="Search product or category..." data-testid="admin-products-search">
                            <button type="submit" class="btn btn-sm btn-success">Search</button>
                            <?php if ($searchProducts !== ''): ?>
                                <a href="index#v-pills-products" class="btn btn-sm btn-outline-secondary">Reset</a>
                            <?php endif; ?>
                        </form>
                    </div>
                    <div class="card admin-card p-4 bg-white">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle" data-testid="admin-products-table">
                                <thead>
                                    <tr class="text-muted small">
                                        <th>ID</th>
                                        <th>Product Name</th>
                                        <th>Category</th>
                                        <th>MRP</th>
                                        <th>Discount Price</th>
                                        <th>Stock Qty</th>
                                        <th class="text-end">Update Stock</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($products as $p): ?>
                                        <tr data-testid="product-row">
                                            <td><?= $p['id'] ?></td>
                                            <td class="fw-bold text-dark"><?= htmlspecialchars($p['name']) ?></td>
                                            <td><?= htmlspecialchars($p['category']) ?></td>
                                            <td>₹<?= number_format($p['mrp'], 2) ?></td>
                                            <td class="text-success fw-bold">₹<?= number_format($p['discount_price'], 2) ?></td>
                                            <td class="fw-bold">
                                                <span class="badge <?= (int)$p['stock'] > 0 ? 'bg-success bg-opacity-10 text-success' : 'bg-danger bg-opacity-10 text-danger' ?>">
                                                    <?= (int)$p['stock'] ?>
                                                </span>
                                            </td>
                                            <td class="text-end">
                                                <form method="POST" action="index#v-pills-products" class="d-inline-flex gap-2 align-items-center">
                                                    <?= csrf_field() ?>
                                                    <input type="hidden" name="action" value="update_product_stock">
                                                    <input type="hidden" name="product_id" value="<?= $p['id'] ?>">
                                                    <input type="number" name="stock" min="0" value="<?= (int)$p['stock'] ?>" class="form-control form-control-sm" style="width: 90px;" data-testid="product-stock-input-<?= $p['id'] ?>">
                                                    <button type="submit" class="btn btn-success btn-sm" data-testid="product-stock-save-<?= $p['id'] ?>">Save</button>
                                                </form>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        <?= render_admin_pagination('page_products', $pageProducts, $totalPagesProducts, '#v-pills-products', 'products') ?>
                    </div>
                </div>

                <!-- 4. MANAGE DOCTORS PANEL -->
                <div class="tab-pane fade" id="v-pills-docs" role="tabpanel" aria-labelledby="v-pills-docs-tab" data-testid="panel-docs">
                    <h3 class="fw-bold mb-4">Doctor Specialists Panel</h3>
                    <div class="card admin-card p-4 bg-white">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle" data-testid="admin-docs-table">
                                <thead>
                                    <tr class="text-muted small">
                                        <th>ID</th>
                                        <th>Doctor Name</th>
                                        <th>Specialization</th>
                                        <th>Experience</th>
                                        <th>Consultation Fee</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($doctors as $d): ?>
                                        <tr data-testid="doctor-row">
                                            <td><?= $d['id'] ?></td>
                                            <td class="fw-bold text-dark"><?= htmlspecialchars($d['name']) ?></td>
                                            <td><span class="badge bg-success-subtle text-success border"><?= $d['specialization'] ?></span></td>
                                            <td><?= $d['experience'] ?> Years</td>
                                            <td class="fw-bold">₹<?= number_format($d['fee'], 2) ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- 5. APPOINTMENTS PANEL -->
                <div class="tab-pane fade" id="v-pills-apps" role="tabpanel" aria-labelledby="v-pills-apps-tab" data-testid="panel-apps">
                    <h3 class="fw-bold mb-4">Scheduled Consultations List</h3>
                    <div class="card admin-card p-4 bg-white">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle" data-testid="admin-apps-table">
                                <thead>
                                    <tr class="text-muted small">
                                        <th>ID</th>
                                        <th>Patient Name</th>
                                        <th>Doctor Name</th>
                                        <th>Date</th>
                                        <th>Time Slot</th>
                                        <th>Status</th>
                                        <th class="text-end">Update Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($appointments as $a): ?>
                                        <tr data-testid="appointment-row">
                                            <td><?= $a['id'] ?></td>
                                            <td class="fw-semibold"><?= htmlspecialchars($a['user_name']) ?></td>
                                            <td><?= htmlspecialchars($a['doctor_name']) ?></td>
                                            <td><?= $a['appointment_date'] ?></td>
                                            <td><?= $a['appointment_time'] ?></td>
                                            <td>
                                                <?php 
                                                $badgeClass = 'bg-secondary';
                                                if ($a['status'] === 'Upcoming') $badgeClass = 'bg-info text-dark';
                                                if ($a['status'] === 'Completed') $badgeClass = 'bg-success';
                                                if ($a['status'] === 'Cancelled') $badgeClass = 'bg-danger';
                                                ?>
                                                <span class="badge <?= $badgeClass ?>"><?= $a['status'] ?></span>
                                            </td>
                                            <td class="text-end">
                                                <form method="POST" action="index#v-pills-apps" class="d-inline-flex gap-2 align-items-center">
                                                    <?= csrf_field() ?>
                                                    <input type="hidden" name="action" value="update_appointment_status">
                                                    <input type="hidden" name="appointment_id" value="<?= $a['id'] ?>">
                                                    <select class="form-select form-select-sm" name="status" style="width: 130px;" data-testid="app-status-dropdown-<?= $a['id'] ?>">
                                                        <option value="Upcoming" <?= $a['status'] === 'Upcoming' ? 'selected' : '' ?>>Upcoming</option>
                                                        <option value="Completed" <?= $a['status'] === 'Completed' ? 'selected' : '' ?>>Completed</option>
                                                        <option value="Cancelled" <?= $a['status'] === 'Cancelled' ? 'selected' : '' ?>>Cancelled</option>
                                                    </select>
                                                    <button type="submit" class="btn btn-success btn-sm" data-testid="app-status-save-<?= $a['id'] ?>">Update</button>
                                                </form>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        
                        <!-- Pagination for Appointments -->
                        <?= render_admin_pagination('page_apps', $pageApps, $totalPagesApps, '#v-pills-apps', 'apps') ?>
                    </div>
                </div>

                <!-- 6. PATIENT ORDERS PANEL -->
                <div class="tab-pane fade" id="v-pills-orders" role="tabpanel" aria-labelledby="v-pills-orders-tab" data-testid="panel-orders">
                    <h3 class="fw-bold mb-4">Patient Orders Management</h3>
                    <div class="card admin-card p-4 bg-white">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle" id="adminOrdersTable" data-testid="admin-orders-table">
                                <thead>
                                    <tr class="text-muted small">
                                        <th>Order #</th>
                                        <th>Patient Name</th>
                                        <th>Date</th>
                                        <th>Net Amount</th>
                                        <th>Current Status</th>
                                        <th class="text-end">Update Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($orders as $order): ?>
                                        <tr data-testid="order-row" id="admin-order-row-<?= $order['id'] ?>">
                                            <td class="fw-bold text-success"><?= $order['order_number'] ?></td>
                                            <td><?= htmlspecialchars($order['user_name']) ?></td>
                                            <td class="small"><?= date('Y-m-d H:i', strtotime($order['created_at'])) ?></td>
                                            <td class="fw-bold">₹<?= number_format($order['net_amount'], 2) ?></td>
                                            <td>
                                                <?php 
                                                $badgeClass = 'bg-secondary';
                                                if ($order['order_status'] === 'Placed') $badgeClass = 'bg-info text-dark';
                                                if ($order['order_status'] === 'Processing') $badgeClass = 'bg-warning text-dark';
                                                if ($order['order_status'] === 'Shipped') $badgeClass = 'bg-primary';
                                                if ($order['order_status'] === 'Delivered') $badgeClass = 'bg-success';
                                                if ($order['order_status'] === 'Cancelled') $badgeClass = 'bg-danger';
                                                ?>
                                                <span class="badge <?= $badgeClass ?>" data-testid="order-status-<?= $order['id'] ?>"><?= $order['order_status'] ?></span>
                                            </td>
                                            <td class="text-end">
                                                <form method="POST" action="index" class="d-inline-flex gap-2 align-items-center">
                                                    <?= csrf_field() ?>
                                                    <input type="hidden" name="action" value="update_order_status">
                                                    <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                                                    <select class="form-select form-select-sm" name="status" data-testid="update-status-dropdown-<?= $order['id'] ?>" style="width: 130px;">
                                                        <option value="Placed" <?= $order['order_status'] === 'Placed' ? 'selected' : '' ?>>Placed</option>
                                                        <option value="Processing" <?= $order['order_status'] === 'Processing' ? 'selected' : '' ?>>Processing</option>
                                                        <option value="Shipped" <?= $order['order_status'] === 'Shipped' ? 'selected' : '' ?>>Shipped</option>
                                                        <option value="Delivered" <?= $order['order_status'] === 'Delivered' ? 'selected' : '' ?>>Delivered</option>
                                                        <option value="Cancelled" <?= $order['order_status'] === 'Cancelled' ? 'selected' : '' ?>>Cancelled</option>
                                                    </select>
                                                    <button type="submit" class="btn btn-success btn-sm" id="updateStatusBtn-<?= $order['id'] ?>" data-testid="update-status-btn-<?= $order['id'] ?>">Update</button>
                                                </form>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        
                        <!-- Pagination for Orders -->
                        <?= render_admin_pagination('page_orders', $pageOrders, $totalPagesOrders, '#v-pills-orders', 'orders') ?>
                    </div>
                </div>

                <!-- 7. LIVE & RECENT VISITORS PANEL -->
                <div class="tab-pane fade" id="v-pills-visitors" role="tabpanel" aria-labelledby="v-pills-visitors-tab" data-testid="panel-visitors">
                    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
                        <h3 class="fw-bold mb-0">Live &amp; Recent Visitors</h3>
                        <span class="badge bg-success fs-6 px-3 py-2" data-testid="admin-live-count-badge">
                            <?= htmlspecialchars(format_live_testers_text($liveVisitorCount)) ?>
                        </span>
                    </div>
                    <div class="card admin-card p-4 bg-white">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle" data-testid="admin-visitors-table">
                                <thead>
                                    <tr class="text-muted small">
                                        <th>Status</th>
                                        <th>User / Visitor</th>
                                        <th>Email</th>
                                        <th>IP Address</th>
                                        <th>Last Page</th>
                                        <th>Last Visited (IST)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $onlineCutoff = time() - LIVE_VISITOR_TTL_SECONDS;
                                    $istTz = new DateTimeZone('Asia/Kolkata');
                                    foreach ($recentVisitors as $v):
                                        $isOnline = ((int)$v['last_seen'] >= $onlineCutoff);
                                        $dt = (new DateTimeImmutable('@' . (int)$v['last_seen']))->setTimezone($istTz);
                                    ?>
                                        <tr data-testid="visitor-row">
                                            <td>
                                                <?php if ($isOnline): ?>
                                                    <span class="badge bg-success">Online</span>
                                                <?php else: ?>
                                                    <span class="badge bg-secondary">Offline</span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="fw-semibold text-dark"><?= htmlspecialchars($v['user_name'] ?: 'Guest') ?></td>
                                            <td><?= htmlspecialchars($v['user_email'] ?: '-') ?></td>
                                            <td><code><?= htmlspecialchars($v['ip_address'] ?: '-') ?></code></td>
                                            <td class="small text-muted"><?= htmlspecialchars($v['last_page'] ?: '/') ?></td>
                                            <td class="small"><?= $dt->format('d M Y, h:i:s A') ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            </div>
        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener("DOMContentLoaded", function() {
    // Restore active tab from hash
    const hash = window.location.hash;
    if (hash) {
        const tabEl = document.querySelector(`a[href="${hash}"]`);
        if (tabEl) {
            const tab = new bootstrap.Tab(tabEl);
            tab.show();
        }
    }

    // Update URL hash when a tab is clicked
    const tabLinks = document.querySelectorAll('.nav-link-admin');
    tabLinks.forEach(link => {
        link.addEventListener('click', function() {
            window.location.hash = this.getAttribute('href');
        });
    });
});
</script>
</body>
</html>
