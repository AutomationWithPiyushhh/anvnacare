<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

define('DOCS_PORTAL', true);

// 1. Sanitize & Parse Route Parameter
$rawRoute = trim($_GET['route'] ?? 'introduction', '/');
// Prevent directory traversal attacks
$cleanSlug = preg_replace('/[^a-zA-Z0-9_-]/', '', $rawRoute);
if (empty($cleanSlug)) {
    $cleanSlug = 'introduction';
}

// 2. Define Master Documentation Registry (Metadata & Navigation Order)
$docsRegistry = [
    'introduction' => [
        'file' => 'introduction.php',
        'title' => 'Introduction to ANVNA Care — System Documentation',
        'description' => 'Enterprise overview and core testing features of ANVNA Care Healthcare Management Platform.',
        'prev' => null,
        'next' => 'product-overview'
    ],
    'product-overview' => [
        'file' => 'product-overview.php',
        'title' => 'Product Overview — ANVNA Care Docs',
        'description' => 'Detailed system capabilities, user roles, and module responsibilities.',
        'prev' => 'introduction',
        'next' => 'system-architecture'
    ],
    'system-architecture' => [
        'file' => 'system-architecture.php',
        'title' => 'System Architecture & Data Flow — ANVNA Care Docs',
        'description' => 'Layered MVC architecture blueprint, data flows, and database interactions.',
        'prev' => 'product-overview',
        'next' => 'technology-stack'
    ],
    'technology-stack' => [
        'file' => 'technology-stack.php',
        'title' => 'Technology Stack & Matrix — ANVNA Care Docs',
        'description' => 'Frameworks, PHP libraries, MySQL engines, and Bootstrap UI tokens.',
        'prev' => 'system-architecture',
        'next' => 'installation'
    ],
    'installation' => [
        'file' => 'installation.php',
        'title' => 'Installation & Setup Guide — ANVNA Care Docs',
        'description' => 'Local server installation steps, Apache configuration, and database setup.',
        'prev' => 'technology-stack',
        'next' => 'database-schema'
    ],
    'database-schema' => [
        'file' => 'database-schema.php',
        'title' => 'Database Schema & Data Dictionary — ANVNA Care Docs',
        'description' => 'Normalized MySQL tables, foreign keys, field types, and constraints.',
        'prev' => 'installation',
        'next' => 'security-auth'
    ],
    'security-auth' => [
        'file' => 'security-auth.php',
        'title' => 'Security & Authentication Protocols — ANVNA Care Docs',
        'description' => 'Bcrypt hashing, session persistence, CSRF tokens, and rate-limiting counters.',
        'prev' => 'database-schema',
        'next' => 'api-swagger'
    ],
    'api-swagger' => [
        'file' => 'api-swagger.php',
        'title' => 'Interactive Swagger REST API Suite — ANVNA Care Docs',
        'description' => 'Embedded OpenAPI 3.0 Swagger UI console for live REST API testing.',
        'prev' => 'security-auth',
        'next' => 'pharmacy'
    ],
    'pharmacy' => [
        'file' => 'pharmacy.php',
        'title' => 'Online Pharmacy & Medicines Module — ANVNA Care Docs',
        'description' => 'Pharmacy catalog, category filters, sorting, and infinite scroll toggle.',
        'prev' => 'api-swagger',
        'next' => 'doctors'
    ],
    'doctors' => [
        'file' => 'doctors.php',
        'title' => 'Doctor Consultation Module — ANVNA Care Docs',
        'description' => 'Specialist doctor search, fee sorting, and JSON schedule parsing.',
        'prev' => 'pharmacy',
        'next' => 'lab-tests'
    ],
    'lab-tests' => [
        'file' => 'lab-tests.php',
        'title' => 'Diagnostic Lab Tests Module — ANVNA Care Docs',
        'description' => 'Full-body health packages and sample collection mode controls.',
        'prev' => 'doctors',
        'next' => 'health-store'
    ],
    'health-store' => [
        'file' => 'health-store.php',
        'title' => 'Health Store & Devices Module — ANVNA Care Docs',
        'description' => 'Medical devices, supplements, and skeleton loader UI states.',
        'prev' => 'lab-tests',
        'next' => 'checkout'
    ],
    'checkout' => [
        'file' => 'checkout.php',
        'title' => 'Multi-step Checkout & Orders Engine — ANVNA Care Docs',
        'description' => 'Address selection, coupon verification, payment methods, and order placement.',
        'prev' => 'health-store',
        'next' => 'admin-bugs'
    ],
    'admin-bugs' => [
        'file' => 'admin-bugs.php',
        'title' => 'Admin Bug Reports & Support Center — ANVNA Care Docs',
        'description' => 'Linear/Stripe SaaS dashboard, ticket status pills, and archiving API.',
        'prev' => 'checkout',
        'next' => 'playwright'
    ],
    'playwright' => [
        'file' => 'playwright.php',
        'title' => 'Playwright TypeScript E2E Automation — ANVNA Care Docs',
        'description' => 'Automated Playwright browser test scripts using data-testid locators.',
        'prev' => 'admin-bugs',
        'next' => 'selenium'
    ],
    'selenium' => [
        'file' => 'selenium.php',
        'title' => 'Selenium Java Automation Guide — ANVNA Care Docs',
        'description' => 'W3C WebDriver TestNG Java suite for ANVNA Care UI automation.',
        'prev' => 'playwright',
        'next' => 'troubleshooting'
    ],
    'troubleshooting' => [
        'file' => 'troubleshooting.php',
        'title' => 'Troubleshooting & QA Reset Tool — ANVNA Care Docs',
        'description' => 'Error resolution matrix and 1-click database reset utility in QA Playground.',
        'prev' => 'selenium',
        'next' => 'faq'
    ],
    'faq' => [
        'file' => 'faq.php',
        'title' => 'Frequently Asked Questions — ANVNA Care Docs',
        'description' => 'Common questions regarding authentication, testing, and deployment.',
        'prev' => 'troubleshooting',
        'next' => null
    ]
];

// 3. Check if Route Exists
if (!isset($docsRegistry[$cleanSlug])) {
    header("HTTP/1.1 404 Not Found");
    $pageTitle = "404 Page Not Found — ANVNA Care Docs";
    $metaDescription = "The requested documentation page could not be found.";
    $currentPageKey = '404';
    include __DIR__ . '/includes/doc-header.php';
    include __DIR__ . '/includes/doc-navbar.php';
    include __DIR__ . '/includes/doc-sidebar.php';
    echo '<main class="doc-main-content">';
    echo '<h1 class="doc-title text-danger"><i class="bi bi-exclamation-triangle-fill me-2"></i> 404 - Page Not Found</h1>';
    echo '<p class="lead">The documentation page you requested does not exist or has been moved.</p>';
    echo '<a href="/docs/introduction" class="btn btn-success fw-semibold mt-3"><i class="bi bi-arrow-left me-1"></i> Back to Documentation</a>';
    echo '</main>';
    include __DIR__ . '/includes/doc-footer.php';
    exit;
}

$pageData = $docsRegistry[$cleanSlug];
$currentPageKey = $cleanSlug;
$metaTitle = $pageData['title'];
$metaDescription = $pageData['description'];
$canonicalUrl = "https://anvnacare.alwaysdata.net/docs/" . $cleanSlug;

// 4. Load Layout Header, Navbar, Sidebar
include __DIR__ . '/includes/doc-header.php';
include __DIR__ . '/includes/doc-navbar.php';
include __DIR__ . '/includes/doc-sidebar.php';

// 5. Render Main Content & Breadcrumbs
?>
<main class="doc-main-content">
    
    <!-- Automatic Breadcrumb -->
    <div class="doc-breadcrumb">
        <a href="/docs/introduction">Docs</a>
        <span class="separator"><i class="bi bi-chevron-right"></i></span>
        <span class="text-dark fw-bold"><?= htmlspecialchars($pageData['title']) ?></span>
    </div>

    <!-- Page Content File Inclusion -->
    <?php
    $targetFilePath = __DIR__ . '/docs/' . $pageData['file'];
    if (file_exists($targetFilePath)) {
        include $targetFilePath;
    } else {
        echo '<div class="alert alert-warning">Content file missing for this topic.</div>';
    }
    ?>

    <!-- Previous & Next Navigation Buttons -->
    <div class="doc-page-nav">
        <?php if ($pageData['prev'] && isset($docsRegistry[$pageData['prev']])): ?>
            <?php $prevMeta = $docsRegistry[$pageData['prev']]; ?>
            <a href="/docs/<?= $pageData['prev'] ?>" class="doc-nav-btn text-start">
                <span class="subtext">← Previous</span>
                <span class="title"><?= htmlspecialchars(str_replace(' — ANVNA Care Docs', '', $prevMeta['title'])) ?></span>
            </a>
        <?php else: ?>
            <div></div>
        <?php endif; ?>

        <?php if ($pageData['next'] && isset($docsRegistry[$pageData['next']])): ?>
            <?php $nextMeta = $docsRegistry[$pageData['next']]; ?>
            <a href="/docs/<?= $pageData['next'] ?>" class="doc-nav-btn text-end">
                <span class="subtext">Next →</span>
                <span class="title"><?= htmlspecialchars(str_replace(' — ANVNA Care Docs', '', $nextMeta['title'])) ?></span>
            </a>
        <?php endif; ?>
    </div>

</main>

<?php
// 6. Include Footer Layout
include __DIR__ . '/includes/doc-footer.php';
?>
