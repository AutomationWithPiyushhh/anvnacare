<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ANVNA Care - Complete System & API Swagger Documentation</title>
    <link rel="icon" type="image/svg+xml" href="assets/images/logo.svg">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swagger-ui-dist@5.9.0/swagger-ui.css" />
    <style>
        :root {
            --font-main: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
            --font-mono: 'JetBrains Mono', monospace;
            --primary: #0a6c42;
            --primary-dark: #074e30;
            --sidebar-width: 280px;
            --toc-width: 240px;
            --bg-body: #f8fafc;
            --border-color: #e2e8f0;
        }

        body {
            font-family: var(--font-main);
            background-color: var(--bg-body);
            color: #1e293b;
            overflow-x: hidden;
            font-size: 0.95rem;
            line-height: 1.6;
        }

        /* Top Header Navbar */
        .doc-header {
            height: 64px;
            background: #ffffff;
            border-bottom: 1px solid var(--border-color);
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1040;
            padding: 0 1.5rem;
        }
        .brand-logo-text {
            font-weight: 800;
            font-size: 1.2rem;
            color: #0f172a;
            letter-spacing: -0.02em;
        }
        .doc-search-box {
            position: relative;
            max-width: 380px;
            width: 100%;
        }
        .doc-search-box input {
            background: #f1f5f9;
            border: 1px solid transparent;
            border-radius: 8px;
            padding: 7px 12px 7px 36px;
            font-size: 0.88rem;
            transition: all 0.2s ease;
        }
        .doc-search-box input:focus {
            background: #ffffff;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(10, 108, 66, 0.15);
        }
        .doc-search-box i {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #64748b;
        }
        .kbd-shortcut {
            background: #e2e8f0;
            border-radius: 4px;
            padding: 2px 6px;
            font-size: 0.72rem;
            font-weight: 600;
            color: #475569;
            font-family: var(--font-mono);
        }

        /* Left Navigation Sidebar */
        .doc-sidebar {
            width: var(--sidebar-width);
            position: fixed;
            top: 64px;
            bottom: 0;
            left: 0;
            background: #ffffff;
            border-right: 1px solid var(--border-color);
            overflow-y: auto;
            padding: 1.5rem 1rem;
            z-index: 1030;
        }
        .nav-category-title {
            font-size: 0.75rem;
            text-transform: uppercase;
            font-weight: 800;
            color: #94a3b8;
            letter-spacing: 0.06em;
            margin: 1.25rem 0 0.5rem 0.75rem;
        }
        .nav-category-title:first-child {
            margin-top: 0;
        }
        .doc-nav-link {
            display: flex;
            align-items: center;
            padding: 6px 12px;
            color: #475569;
            font-weight: 500;
            font-size: 0.88rem;
            border-radius: 6px;
            text-decoration: none;
            transition: all 0.15s ease;
            margin-bottom: 2px;
        }
        .doc-nav-link:hover {
            color: var(--primary);
            background: #f0fdf4;
        }
        .doc-nav-link.active {
            color: var(--primary);
            background: #dcfce7;
            font-weight: 700;
        }

        /* Right Table of Contents Sidebar */
        .doc-toc {
            width: var(--toc-width);
            position: fixed;
            top: 64px;
            bottom: 0;
            right: 0;
            background: transparent;
            overflow-y: auto;
            padding: 2rem 1.25rem;
            z-index: 1020;
        }
        .toc-title {
            font-size: 0.8rem;
            font-weight: 700;
            text-transform: uppercase;
            color: #0f172a;
            letter-spacing: 0.04em;
            margin-bottom: 0.75rem;
        }
        .toc-link {
            display: block;
            font-size: 0.82rem;
            color: #64748b;
            text-decoration: none;
            padding: 3px 0 3px 12px;
            border-left: 2px solid #e2e8f0;
            transition: all 0.15s ease;
        }
        .toc-link:hover, .toc-link.active {
            color: var(--primary);
            border-left-color: var(--primary);
            font-weight: 600;
        }

        /* Main Content Container */
        .doc-main-content {
            margin-top: 64px;
            margin-left: var(--sidebar-width);
            margin-right: var(--toc-width);
            padding: 3rem 4rem;
            max-width: 1040px;
        }

        /* Markdown Typography & Blocks */
        h1.doc-title {
            font-size: 2.4rem;
            font-weight: 800;
            letter-spacing: -0.03em;
            color: #0f172a;
            margin-bottom: 1rem;
        }
        h2.doc-heading {
            font-size: 1.6rem;
            font-weight: 700;
            color: #0f172a;
            margin-top: 2.5rem;
            margin-bottom: 1rem;
            padding-bottom: 0.5rem;
            border-bottom: 1px solid var(--border-color);
            scroll-margin-top: 80px;
        }
        h3.doc-subheading {
            font-size: 1.2rem;
            font-weight: 600;
            color: #1e293b;
            margin-top: 1.75rem;
            margin-bottom: 0.75rem;
            scroll-margin-top: 80px;
        }
        code {
            font-family: var(--font-mono);
            background: #f1f5f9;
            color: #0f172a;
            padding: 2px 6px;
            border-radius: 4px;
            font-size: 0.88em;
        }
        pre code {
            background: transparent;
            padding: 0;
            color: inherit;
        }
        .code-block-wrapper {
            background: #0f172a;
            color: #f8fafc;
            border-radius: 10px;
            padding: 1.25rem;
            margin: 1.25rem 0;
            font-family: var(--font-mono);
            font-size: 0.85rem;
            overflow-x: auto;
            position: relative;
        }
        .code-block-wrapper .copy-btn {
            position: absolute;
            top: 10px;
            right: 10px;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: #94a3b8;
            font-size: 0.75rem;
            padding: 4px 8px;
            border-radius: 6px;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        .code-block-wrapper .copy-btn:hover {
            background: rgba(255, 255, 255, 0.2);
            color: white;
        }

        /* GitHub-style Alerts */
        .doc-alert {
            border-radius: 10px;
            padding: 1rem 1.25rem;
            margin: 1.25rem 0;
            border-left: 4px solid;
            font-size: 0.92rem;
        }
        .doc-alert-note { background: #f0f9ff; border-color: #0284c7; color: #0369a1; }
        .doc-alert-tip { background: #f0fdf4; border-color: #16a34a; color: #15803d; }
        .doc-alert-important { background: #fefce8; border-color: #ca8a04; color: #a16207; }
        .doc-alert-warning { background: #fff7ed; border-color: #ea580c; color: #c2410c; }

        /* Tables */
        .doc-table {
            width: 100%;
            margin: 1.5rem 0;
            border-collapse: separate;
            border-spacing: 0;
            border: 1px solid var(--border-color);
            border-radius: 10px;
            overflow: hidden;
        }
        .doc-table th {
            background: #f8fafc;
            padding: 10px 16px;
            font-weight: 700;
            font-size: 0.85rem;
            color: #475569;
            text-transform: uppercase;
            letter-spacing: 0.03em;
            border-bottom: 1px solid var(--border-color);
        }
        .doc-table td {
            padding: 12px 16px;
            border-bottom: 1px solid var(--border-color);
            font-size: 0.9rem;
            vertical-align: middle;
        }
        .doc-table tr:last-child td {
            border-bottom: none;
        }
        .doc-table tr:hover td {
            background: #f8fafc;
        }

        /* Swagger Section Container */
        #swagger-section-wrapper {
            background: #ffffff;
            border: 1px solid var(--border-color);
            border-radius: 12px;
            padding: 1.5rem;
            margin-top: 2rem;
            box-shadow: 0 4px 12px rgba(0,0,0,0.03);
        }

        @media (max-width: 1200px) {
            .doc-toc { display: none; }
            .doc-main-content { margin-right: 0; }
        }
        @media (max-width: 768px) {
            .doc-sidebar { display: none; }
            .doc-main-content { margin-left: 0; padding: 2rem 1.5rem; }
        }
    </style>
</head>
<body>

<!-- Header Navbar -->
<header class="doc-header d-flex align-items-center justify-content-between">
    <div class="d-flex align-items-center gap-3">
        <a href="index.php" class="d-flex align-items-center gap-2 text-decoration-none">
            <img src="assets/images/logo.svg" alt="ANVNA Care" height="32">
            <span class="brand-logo-text">ANVNA Care</span>
        </a>
        <span class="badge bg-success-subtle text-success fw-bold px-2 py-1" style="font-size: 0.75rem;">Docs v2.4</span>
    </div>

    <div class="doc-search-box">
        <i class="bi bi-search"></i>
        <input type="text" id="docSearchInput" placeholder="Search docs, endpoints, guides... (Ctrl+K)" onkeyup="filterDocs()">
        <span class="kbd-shortcut position-absolute end-0 top-50 translate-middle-y me-2">Ctrl K</span>
    </div>

    <div class="d-flex align-items-center gap-2">
        <a href="qa-playground.php" class="btn btn-sm btn-outline-success fw-semibold" target="_blank">
            <i class="bi bi-controller me-1"></i> QA Playground
        </a>
        <a href="admin/bug-reports.php" class="btn btn-sm btn-success fw-semibold">
            <i class="bi bi-bug me-1"></i> Admin Portal
        </a>
    </div>
</header>

<!-- Left Navigation Sidebar -->
<aside class="doc-sidebar">
    <div class="nav-category-title">Getting Started</div>
    <a href="#introduction" class="doc-nav-link active"><i class="bi bi-book me-2"></i> Introduction</a>
    <a href="#product-overview" class="doc-nav-link"><i class="bi bi-compass me-2"></i> Product Overview</a>
    <a href="#system-architecture" class="doc-nav-link"><i class="bi bi-diagram-3 me-2"></i> System Architecture</a>
    <a href="#technology-stack" class="doc-nav-link"><i class="bi bi-cpu me-2"></i> Technology Stack</a>
    
    <div class="nav-category-title">Setup & Infrastructure</div>
    <a href="#local-setup" class="doc-nav-link"><i class="bi bi-terminal me-2"></i> Local Setup & Installation</a>
    <a href="#database-schema" class="doc-nav-link"><i class="bi bi-database me-2"></i> Database Schema</a>
    <a href="#security-auth" class="doc-nav-link"><i class="bi bi-shield-check me-2"></i> Authentication & Security</a>

    <div class="nav-category-title">Interactive Testing</div>
    <a href="#swagger-ui" class="doc-nav-link text-success fw-bold"><i class="bi bi-lightning-charge me-2"></i> Swagger API Suite</a>

    <div class="nav-category-title">Core Modules</div>
    <a href="#pharmacy-module" class="doc-nav-link"><i class="bi bi-capsule me-2"></i> Pharmacy & Medicines</a>
    <a href="#doctors-module" class="doc-nav-link"><i class="bi bi-person-badge me-2"></i> Doctor Consultations</a>
    <a href="#labs-module" class="doc-nav-link"><i class="bi bi-virus me-2"></i> Diagnostic Lab Tests</a>
    <a href="#store-module" class="doc-nav-link"><i class="bi bi-bag-plus me-2"></i> Health Equipment Store</a>
    <a href="#checkout-orders" class="doc-nav-link"><i class="bi bi-credit-card me-2"></i> Multi-step Checkout</a>
    <a href="#admin-bugs" class="doc-nav-link"><i class="bi bi-bug me-2"></i> Admin Bug Management</a>

    <div class="nav-category-title">QA Automation</div>
    <a href="#playwright-guide" class="doc-nav-link"><i class="bi bi-code-square me-2"></i> Playwright E2E Guide</a>
    <a href="#selenium-guide" class="doc-nav-link"><i class="bi bi-gear-wide-connected me-2"></i> Selenium Java Guide</a>
    <a href="#qa-playground-tool" class="doc-nav-link"><i class="bi bi-arrow-counterclockwise me-2"></i> Database Reset Utility</a>
</aside>

<!-- Right Table of Contents -->
<nav class="doc-toc">
    <div class="toc-title">On this page</div>
    <a href="#introduction" class="toc-link">Introduction</a>
    <a href="#product-overview" class="toc-link">Product Overview</a>
    <a href="#system-architecture" class="toc-link">System Architecture</a>
    <a href="#swagger-ui" class="toc-link text-success fw-bold">Swagger API Testing</a>
    <a href="#database-schema" class="toc-link">Database Schema</a>
    <a href="#security-auth" class="toc-link">Security & Auth</a>
    <a href="#pharmacy-module" class="toc-link">Pharmacy Module</a>
    <a href="#admin-bugs" class="toc-link">Admin Bug Dashboard</a>
    <a href="#playwright-guide" class="toc-link">Playwright Automation</a>
</nav>

<!-- Main Documentation Content -->
<main class="doc-main-content">
    
    <!-- Title Section -->
    <h1 class="doc-title">ANVNA Care System Documentation</h1>
    <p class="lead text-secondary">
        Complete enterprise reference manual, architectural specification, database dictionary, QA test automation guide, and interactive Swagger REST API testing suite for the ANVNA Care Healthcare Management Ecosystem.
    </p>

    <div class="doc-alert doc-alert-tip">
        <strong><i class="bi bi-info-circle-fill me-1"></i> Interactive Reference:</strong> This unified document combines system architecture, module user journeys, automation hooks (`data-testid`), and live REST API testing into a single searchable workspace. Press <code>Ctrl + K</code> to instantly search.
    </div>

    <!-- Section 1: Introduction -->
    <section id="introduction">
        <h2 class="doc-heading">1. Introduction</h2>
        <p>
            <strong>ANVNA Care</strong> is a modern, enterprise-grade digital healthcare management software designed to integrate multi-tenant patient portals, specialist doctor booking engines, online pharmacy fulfillment networks, and diagnostic laboratory tracking into one coherent platform.
        </p>
        <p>
            Beyond its live healthcare capabilities, ANVNA Care is specifically engineered as a production-grade benchmark application for testing high-concurrency browser automation, W3C WebDriver test suites, RESTful API integrations, and edge-case failure modes.
        </p>
    </section>

    <!-- Section 2: Product Overview -->
    <section id="product-overview">
        <h2 class="doc-heading">2. Product Overview</h2>
        <h3 class="doc-subheading">Core Capabilities & Target Audience</h3>
        <p>The platform provides tailored interfaces for three core operational user personas:</p>
        <table class="doc-table">
            <thead>
                <tr>
                    <th>User Role</th>
                    <th>Default Test Credentials</th>
                    <th>Permissions & Functional Capabilities</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><strong>System Administrator</strong></td>
                    <td><code>piyush@anvnacare.com</code> / <code>admin@9986</code></td>
                    <td>Full platform management, telemetry inspection, ticket status updates, and database reset controls.</td>
                </tr>
                <tr>
                    <td><strong>Patient / User</strong></td>
                    <td><code>amit.kumar@anvnacare.com</code> / <code>password123</code></td>
                    <td>Medicine orders, doctor appointments, lab test bookings, address book updates, and issue submission.</td>
                </tr>
                <tr>
                    <td><strong>Guest User</strong></td>
                    <td><em>Public Unauthenticated Access</em></td>
                    <td>Catalog browsing, cart management (stored in guest session), search auto-suggestions, and registration.</td>
                </tr>
            </tbody>
        </table>
    </section>

    <!-- Section 3: System Architecture -->
    <section id="system-architecture">
        <h2 class="doc-heading">3. System Architecture & Component Flow</h2>
        <p>
            ANVNA Care follows a layered MVC architectural design backed by PHP 8.2+ PDO drivers and MySQL 8.0 ACID-compliant transactional tables.
        </p>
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
│   ├── User Web Pages (index.php, medicines.php, checkout.php, dashboard.php)│
│   ├── Administrative Hub (admin/index.php, admin/bug-reports.php)           │
│   ├── RESTful API Endpoints (api/login.php, api/medicines.php, api/order.php)│
│   └── Middleware & Protection (includes/csrf.php, Session Rate Limiting)   │
└──────────────────────────────────────┬──────────────────────────────────────┘
                                       │ PDO Prepared MySQL Statements
                                       ▼
┌─────────────────────────────────────────────────────────────────────────────┐
│                           DATABASE LAYER (MySQL 8.0)                        │
│   (users, medicines, doctors, products, tests, orders, order_items, bugs)  │
└─────────────────────────────────────────────────────────────────────────────┘
            </pre>
        </div>
    </section>

    <!-- Section 4: Swagger API Suite -->
    <section id="swagger-ui">
        <h2 class="doc-heading">4. Interactive Swagger REST API Test Suite</h2>
        <p>
            Use the embedded Swagger UI console below to inspect request schemas, execute live API calls against the server, inspect HTTP response status codes, and test authentication payloads.
        </p>

        <div id="swagger-section-wrapper">
            <div class="d-flex align-items-center justify-content-between mb-3 border-bottom pb-2">
                <div>
                    <h5 class="fw-bold mb-0 text-success"><i class="bi bi-lightning-charge-fill me-1"></i> Live Swagger OpenAPI Console</h5>
                    <small class="text-secondary">Connected Endpoint: <code>https://anvnacare.alwaysdata.net/api</code></small>
                </div>
                <a href="api-swagger-spec.json" target="_blank" class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-filetype-json me-1"></i> View Raw OpenAPI JSON
                </a>
            </div>
            <div id="swagger-ui-container"></div>
        </div>
    </section>

    <!-- Section 5: Database Schema -->
    <section id="database-schema">
        <h2 class="doc-heading">5. Database Schema & Data Dictionary</h2>
        <p>
            The relational database <code>anvnacare_db</code> enforces referential integrity through foreign key constraints on InnoDB tables.
        </p>

        <h3 class="doc-subheading">Core Entity Relations</h3>
        <table class="doc-table">
            <thead>
                <tr>
                    <th>Table Name</th>
                    <th>Primary Key</th>
                    <th>Foreign Keys</th>
                    <th>Record Count / Purpose</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><code>users</code></td>
                    <td><code>id</code></td>
                    <td><em>None</em></td>
                    <td>Stores patient and admin credentials with Bcrypt hashes.</td>
                </tr>
                <tr>
                    <td><code>medicines</code></td>
                    <td><code>id</code></td>
                    <td><em>None</em></td>
                    <td>Pharmaceutical catalog, prices, ratings, and stock levels.</td>
                </tr>
                <tr>
                    <td><code>doctors</code></td>
                    <td><code>id</code></td>
                    <td><em>None</em></td>
                    <td>Medical specialists, availability JSON, and fees.</td>
                </tr>
                <tr>
                    <td><code>orders</code></td>
                    <td><code>id</code></td>
                    <td><code>user_id</code> &rarr; <code>users.id</code></td>
                    <td>Master order records with net amounts and status states.</td>
                </tr>
                <tr>
                    <td><code>order_items</code></td>
                    <td><code>id</code></td>
                    <td><code>order_id</code> &rarr; <code>orders.id</code></td>
                    <td>Itemized order line entries for medicines and products.</td>
                </tr>
                <tr>
                    <td><code>bug_reports</code></td>
                    <td><code>id</code></td>
                    <td><code>user_id</code> &rarr; <code>users.id</code></td>
                    <td>Support tickets, error logs, and module telemetry.</td>
                </tr>
            </tbody>
        </table>
    </section>

    <!-- Section 6: Security & Auth -->
    <section id="security-auth">
        <h2 class="doc-heading">6. Authentication & Defensive Security</h2>
        <div class="doc-alert doc-alert-important">
            <strong><i class="bi bi-shield-lock-fill me-1"></i> Security Protocol:</strong> State-modifying requests (POST/PUT/DELETE) require valid anti-CSRF token parameters matching the server-side session variable.
        </div>
        <h3 class="doc-subheading">Security Best Practices Applied</h3>
        <ul>
            <li><strong>Brute-Force Lockout:</strong> IP-based bucket counters track failed password attempts. Exceeding 5 failures locks logins for 10 minutes (HTTP 429).</li>
            <li><strong>SQL Injection Shield:</strong> All SQL calls use PDO bound parameters (e.g. <code>$stmt->bindValue()</code>).</li>
            <li><strong>XSS Sanitization:</strong> Native DOM output is escaped using <code>htmlspecialchars()</code>.</li>
        </ul>
    </section>

    <!-- Section 7: Admin Bug Management Center -->
    <section id="admin-bugs">
        <h2 class="doc-heading">7. Admin Bug Reports & Support Center</h2>
        <p>
            The administrative support module (<a href="admin/bug-reports.php">admin/bug-reports.php</a>) features modern SaaS aesthetics inspired by Stripe and Linear:
        </p>
        <ul>
            <li><strong>Equal-Height Metric Cards:</strong> Real-time counts for Open, Critical, In-Progress, and Resolved support tickets.</li>
            <li><strong>Monospace Ticket IDs:</strong> Clean code layout using <code>JetBrains Mono</code>.</li>
            <li><strong>Pill Status Badges:</strong> Visual dot indicators matching ticket severity and resolution state.</li>
        </ul>
    </section>

    <!-- Section 8: QA Automation Guides -->
    <section id="playwright-guide">
        <h2 class="doc-heading">8. QA Automation Guide (Playwright TypeScript)</h2>
        <p>Below is an enterprise Playwright TypeScript script to automate end-to-end purchasing flows:</p>
        <div class="code-block-wrapper">
            <button class="copy-btn" onclick="copyCode(this)">Copy Code</button>
            <pre>
import { test, expect } from '@playwright/test';

test('ANVNA Care End-to-End E2E Shopping Test', async ({ page }) => {
    // 1. Open Login Portal
    await page.goto('https://anvnacare.alwaysdata.net/login.php');

    // 2. Select Patient Credential Tab & Login
    await page.click('[data-testid="patient-tab-btn"]');
    await page.fill('[data-testid="email-input"]', 'amit.kumar@anvnacare.com');
    await page.fill('[data-testid="password-input"]', 'password123');
    await page.click('[data-testid="login-submit-btn"]');

    // 3. Verify Redirection
    await expect(page).toHaveURL(/.*dashboard.php/);

    // 4. Add Medicine item to cart
    await page.goto('https://anvnacare.alwaysdata.net/medicines.php');
    await page.click('[data-testid="add-cart-btn"] >> nth=0');

    // 5. Assert Cart Badge Updated
    await expect(page.locator('[data-testid="nav-cart-count"]')).not.hasText('0');
});
            </pre>
        </div>
    </section>

</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/swagger-ui-dist@5.9.0/swagger-ui-bundle.js"></script>
<script>
    // Initialize Swagger UI Bundle
    window.onload = () => {
        window.ui = SwaggerUIBundle({
            url: 'api-swagger-spec.json',
            dom_id: '#swagger-ui-container',
            deepLinking: true,
            presets: [
                SwaggerUIBundle.presets.apis,
                SwaggerUIBundle.SwaggerUIStandalonePreset
            ],
            layout: "BaseLayout"
        });
    };

    // Filter documentation elements dynamically
    function filterDocs() {
        const query = document.getElementById('docSearchInput').value.toLowerCase();
        const navLinks = document.querySelectorAll('.doc-nav-link');
        navLinks.forEach(link => {
            const text = link.innerText.toLowerCase();
            link.style.display = text.includes(query) ? 'flex' : 'none';
        });
    }

    // Copy code snippet to clipboard
    function copyCode(btn) {
        const pre = btn.nextElementSibling;
        navigator.clipboard.writeText(pre.innerText);
        btn.innerText = 'Copied!';
        setTimeout(() => btn.innerText = 'Copy Code', 2000);
    }
</script>
</body>
</html>
