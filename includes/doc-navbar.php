<?php
if (!defined('DOCS_PORTAL')) {
    exit('Direct access not permitted.');
}
?>
<!-- Header Navbar -->
<header class="doc-header d-flex align-items-center justify-content-between">
    <div class="d-flex align-items-center gap-3">
        <a href="/docs/introduction" class="d-flex align-items-center gap-2 text-decoration-none">
            <img src="/assets/images/logo.svg" alt="ANVNA Care" height="32">
            <span class="brand-logo-text">ANVNA Care Docs</span>
        </a>
        <span class="badge bg-success-subtle text-success fw-bold px-2 py-1" style="font-size: 0.75rem;">v2.4 Pro</span>
    </div>

    <div class="doc-search-box">
        <i class="bi bi-search"></i>
        <input type="text" id="docSearchInput" placeholder="Search docs, endpoints, guides... (Ctrl+K)" onkeyup="filterDocs()">
        <span class="kbd-shortcut position-absolute end-0 top-50 translate-middle-y me-2">Ctrl K</span>
    </div>

    <div class="d-flex align-items-center gap-2">
        <a href="/qa-playground.php" class="btn btn-sm btn-outline-success fw-semibold" target="_blank">
            <i class="bi bi-controller me-1"></i> QA Playground
        </a>
        <a href="/admin/bug-reports.php" class="btn btn-sm btn-success fw-semibold">
            <i class="bi bi-bug me-1"></i> Admin Portal
        </a>
    </div>
</header>
