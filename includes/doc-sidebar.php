<?php
if (!defined('DOCS_PORTAL')) {
    exit('Direct access not permitted.');
}

$sidebarMenu = [
    'Getting Started' => [
        'introduction' => ['title' => 'Introduction', 'icon' => 'bi-book'],
        'product-overview' => ['title' => 'Product Overview', 'icon' => 'bi-compass'],
        'system-architecture' => ['title' => 'System Architecture', 'icon' => 'bi-diagram-3'],
        'technology-stack' => ['title' => 'Technology Stack', 'icon' => 'bi-cpu'],
    ],
    'Setup & Infrastructure' => [
        'installation' => ['title' => 'Installation & Setup', 'icon' => 'bi-terminal'],
        'database-schema' => ['title' => 'Database Schema', 'icon' => 'bi-database'],
        'security-auth' => ['title' => 'Security & Auth', 'icon' => 'bi-shield-check'],
    ],
    'Interactive Testing' => [
        'api-swagger' => ['title' => 'Swagger API Suite', 'icon' => 'bi-lightning-charge', 'highlight' => true],
    ],
    'Core Modules' => [
        'pharmacy' => ['title' => 'Pharmacy & Medicines', 'icon' => 'bi-capsule'],
        'doctors' => ['title' => 'Doctor Consultations', 'icon' => 'bi-person-badge'],
        'lab-tests' => ['title' => 'Diagnostic Lab Tests', 'icon' => 'bi-virus'],
        'health-store' => ['title' => 'Health Equipment Store', 'icon' => 'bi-bag-plus'],
        'checkout' => ['title' => 'Multi-step Checkout', 'icon' => 'bi-credit-card'],
        'admin-bugs' => ['title' => 'Admin Bug Management', 'icon' => 'bi-bug'],
    ],
    'QA Automation' => [
        'playwright' => ['title' => 'Playwright E2E Guide', 'icon' => 'bi-code-square'],
        'selenium' => ['title' => 'Selenium Java Guide', 'icon' => 'bi-gear-wide-connected'],
        'troubleshooting' => ['title' => 'Troubleshooting & Reset', 'icon' => 'bi-arrow-counterclockwise'],
        'faq' => ['title' => 'Frequently Asked Questions', 'icon' => 'bi-question-circle'],
    ]
];
?>
<!-- Left Navigation Sidebar -->
<aside class="doc-sidebar">
    <?php foreach ($sidebarMenu as $category => $items): ?>
        <div class="nav-category-title"><?= htmlspecialchars($category) ?></div>
        <?php foreach ($items as $slug => $meta): ?>
            <?php
            $isActive = ($currentPageKey === $slug);
            $extraClass = isset($meta['highlight']) ? 'text-success fw-bold' : '';
            ?>
            <a href="/docs/<?= $slug ?>" class="doc-nav-link <?= $isActive ? 'active' : '' ?> <?= $extraClass ?>">
                <i class="bi <?= $meta['icon'] ?> me-2"></i> <?= htmlspecialchars($meta['title']) ?>
            </a>
        <?php endforeach; ?>
    <?php endforeach; ?>
</aside>
