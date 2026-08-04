<?php
if (!defined('DOCS_PORTAL')) {
    exit('Direct access not permitted.');
}
?>
<h1 class="doc-title">Introduction to ANVNA Care</h1>
<p class="lead text-secondary">
    ANVNA Care is an integrated, multi-tenant digital healthcare management system designed to connect patients, medical specialists, diagnostic labs, and administrative operations into a single unified ecosystem.
</p>

<div class="doc-alert doc-alert-tip">
    <strong><i class="bi bi-info-circle-fill me-1"></i> Purpose of ANVNA Care:</strong> Beyond serving live healthcare functions, ANVNA Care is specifically engineered as a benchmark web application for testing high-concurrency browser automation (Playwright, Selenium), RESTful API integrations, and edge-case failure modes.
</div>

<h2 class="doc-heading">Key Features</h2>
<ul>
    <li><strong>Zero-Trust Role Access (RBAC):</strong> Public, Patient (<code>user</code>), and System Administrator (<code>admin</code>) privileges.</li>
    <li><strong>Stateless API & Session Authentication:</strong> PHP session cookies for web UI, JSON payloads for REST APIs.</li>
    <li><strong>Responsive Glassmorphism UI:</strong> Dynamic Bootstrap 5 layout tokens and smooth micro-animations.</li>
    <li><strong>Automation-First DOM Annotations:</strong> Explicit <code>data-testid</code> attributes across all components.</li>
    <li><strong>QA Sandbox & Self-Healing Utilities:</strong> Built-in <code>qa-playground.php</code> for 1-click database state resets.</li>
</ul>

<h2 class="doc-heading">Target Audience</h2>
<table class="doc-table">
    <thead>
        <tr>
            <th>Role</th>
            <th>Primary Use Case</th>
            <th>Default Test Credentials</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td><strong>QA Automation Engineers</strong></td>
            <td>Build Selenium, Playwright, and Cypress E2E test suites using predictable DOM test IDs.</td>
            <td><code>amit.kumar@anvnacare.com</code> / <code>password123</code></td>
        </tr>
        <tr>
            <td><strong>API & Backend Developers</strong></td>
            <td>Test REST API endpoints and swagger schemas with session cookies & CSRF tokens.</td>
            <td><code>piyush@anvnacare.com</code> / <code>admin@9986</code></td>
        </tr>
        <tr>
            <td><strong>System Administrators</strong></td>
            <td>Manage bug telemetry tickets, monitor user activity, and inspect platform metrics.</td>
            <td><code>piyush@anvnacare.com</code> / <code>admin@9986</code></td>
        </tr>
    </tbody>
</table>
