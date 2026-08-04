<?php
if (!defined('DOCS_PORTAL')) {
    exit('Direct access not permitted.');
}
?>
<h1 class="doc-title">Troubleshooting & QA Reset Utility</h1>
<p class="lead text-secondary">
    Diagnostic troubleshooting matrix and automated 1-click database state restoration tool.
</p>

<h2 class="doc-heading">QA Database Reset Tool</h2>
<p>
    If automated test runs modify stock counts or place test orders, open the <a href="/qa-playground.php" target="_blank" class="fw-bold text-success">QA Playground</a> and click <strong>Reset & Seed Database Now</strong> to execute <code>database/dummy_data.sql</code>.
</p>

<h2 class="doc-heading">Troubleshooting Matrix</h2>
<table class="doc-table">
    <thead>
        <tr>
            <th>Symptom</th>
            <th>Probable Cause</th>
            <th>Resolution</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td><strong>CSRF Token Error</strong></td>
            <td>Missing hidden token or expired session.</td>
            <td>Pass <code>csrf_token</code> parameter or <code>X-CSRF-Token</code> header.</td>
        </tr>
        <tr>
            <td><strong>HTTP 429 Too Many Requests</strong></td>
            <td>Failed password attempt limit exceeded.</td>
            <td>Wait 10 minutes for rate limit bucket reset.</td>
        </tr>
        <tr>
            <td><strong>Empty Product List</strong></td>
            <td>Data deleted during test execution.</td>
            <td>Execute 1-click Database Reset in QA Playground.</td>
        </tr>
    </tbody>
</table>
