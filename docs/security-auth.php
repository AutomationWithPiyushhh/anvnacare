<?php
if (!defined('DOCS_PORTAL')) {
    exit('Direct access not permitted.');
}
?>
<h1 class="doc-title">Security & Authentication Protocols</h1>
<p class="lead text-secondary">
    Defensive security mechanisms, CSRF protection, rate limiting, and RBAC authorization policies.
</p>

<h2 class="doc-heading">Security Defensive Layers</h2>
<ul>
    <li><strong>Anti-CSRF Token Generation (<code>includes/csrf.php</code>):</strong> Uses <code>random_bytes(32)</code> hex tokens validated via <code>hash_equals()</code>.</li>
    <li><strong>PDO Prepared Statements:</strong> 100% parameter type binding preventing SQL Injection attacks.</li>
    <li><strong>XSS Output Sanitization:</strong> DOM variables escaped via <code>htmlspecialchars()</code>.</li>
    <li><strong>Brute Force IP Rate Limiting:</strong> Failed logins track IP counters in session, locking access after 5 failures for 10 minutes (HTTP 429).</li>
    <li><strong>RBAC Session Protection:</strong> Admin pages execute strict role checks before rendering HTML.</li>
</ul>

<div class="doc-alert doc-alert-warning">
    <strong><i class="bi bi-shield-exclamation me-1"></i> Admin Credentials Note:</strong> Use system test credentials <code>piyush@anvnacare.com</code> / <code>admin@9986</code> for authorized admin portal access.
</div>
