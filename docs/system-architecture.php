<?php
if (!defined('DOCS_PORTAL')) {
    exit('Direct access not permitted.');
}
?>
<h1 class="doc-title">System Architecture</h1>
<p class="lead text-secondary">
    High-level architectural blueprint, component data flows, and layer separation of ANVNA Care.
</p>

<h2 class="doc-heading">Layered MVC Architecture Blueprint</h2>
<div class="code-block-wrapper">
    <button class="copy-btn" onclick="copyCode(this)">Copy Diagram</button>
    <pre>
┌─────────────────────────────────────────────────────────────────────────────┐
│                           CLIENT BROWSER / AUTOMATION                       │
│        (Playwright / Selenium / Postman / Swagger UI / Web Browser)         │
└──────────────────────────────────────┬──────────────────────────────────────┘
                                       │ HTTP / HTTPS (JSON & SSR HTML)
                                       ▼
┌─────────────────────────────────────────────────────────────────────────────┐
│                           APPLICATION LAYER (PHP 8.2)                      │
│   ├── Front Controller Router (index.php, .htaccess Rewrite Rules)           │
│   ├── User Web Pages (medicines.php, checkout.php, dashboard.php)           │
│   ├── Administrative Hub (admin/index.php, admin/bug-reports.php)           │
│   ├── RESTful API Endpoints (api/login.php, api/medicines.php, api/order.php)│
│   └── Security & Middleware (includes/csrf.php, Brute Force Rate Limits)   │
└──────────────────────────────────────┬──────────────────────────────────────┘
                                       │ PDO Prepared MySQL Statements
                                       ▼
┌─────────────────────────────────────────────────────────────────────────────┐
│                           DATABASE LAYER (MySQL 8.0)                        │
│   (users, medicines, doctors, products, tests, orders, order_items, bugs)  │
└─────────────────────────────────────────────────────────────────────────────┘
    </pre>
</div>

<h2 class="doc-heading">Core Components</h2>
<ul>
    <li><strong>Front Controller Router:</strong> Clean extensionless URL mapping using Apache <code>mod_rewrite</code> rules.</li>
    <li><strong>PDO MySQL Engine:</strong> Strongly-typed SQL parameters enforcing zero SQL injection risk.</li>
    <li><strong>RESTful API Subsystem:</strong> JSON-returning stateless endpoints authenticated via PHP Session Cookies.</li>
</ul>
