<?php
if (!defined('DOCS_PORTAL')) {
    exit('Direct access not permitted.');
}
?>
<h1 class="doc-title">Product Overview</h1>
<p class="lead text-secondary">
    Overview of system components, functional requirements, and operational workflows across ANVNA Care modules.
</p>

<h2 class="doc-heading">Core Ecosystem Modules</h2>
<table class="doc-table">
    <thead>
        <tr>
            <th>Module Name</th>
            <th>Primary Responsibility</th>
            <th>Key Technical Features</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td><strong>Pharmacy Module</strong></td>
            <td>Browse and purchase prescription and OTC medicines.</td>
            <td>Category filtering (OTC, Prescription, Vitamins), sorting, Infinite Scroll mode.</td>
        </tr>
        <tr>
            <td><strong>Doctor Consultations</strong></td>
            <td>Search medical specialists and schedule appointments.</td>
            <td>JSON time slot availability schedules, specialization filters, fee sorting.</td>
        </tr>
        <tr>
            <td><strong>Diagnostic Labs</strong></td>
            <td>Book full-body checkups and lab packages.</td>
            <td>Toggle between Home Sample Collection and Lab Center Visit modes.</td>
        </tr>
        <tr>
            <td><strong>Health Store</strong></td>
            <td>Purchase medical equipment and supplements.</td>
            <td>1.2s skeleton loader for dynamic UI state validation.</td>
        </tr>
        <tr>
            <td><strong>Admin Bug Support</strong></td>
            <td>Manage user-reported telemetry tickets and issues.</td>
            <td>SaaS dashboard layout, status pills, monospace ticket code display, 1-click archive.</td>
        </tr>
    </tbody>
</table>

<div class="doc-alert doc-alert-note">
    <strong><i class="bi bi-shield-check me-1"></i> Data Reset Guarantee:</strong> Any modifications or cart transactions performed during testing can be completely reset using the <a href="/qa-playground.php">QA Playground tool</a>.
</div>
