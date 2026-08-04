<?php
if (!defined('DOCS_PORTAL')) {
    exit('Direct access not permitted.');
}
?>
<h1 class="doc-title">Admin Bug Reports & Support Center</h1>
<p class="lead text-secondary">
    Administrative ticket management, metric cards, status pills, and ticket archiving.
</p>

<h2 class="doc-heading">SaaS Dashboard Features</h2>
<ul>
    <li><strong>Equal-Height Metric Cards:</strong> Real-time counts for Open, Critical, In-Progress, and Resolved tickets.</li>
    <li><strong>Monospace Ticket IDs:</strong> Rendered in <code>JetBrains Mono</code> font (e.g. <code>BUG-20260803-1001</code>).</li>
    <li><strong>Pill Status Badges:</strong> Visual dot bullet indicators matching severity and resolution states.</li>
    <li><strong>1-Click Archiving:</strong> Triggers <code>POST /api/admin-bugs.php</code> asynchronously with CSRF protection.</li>
</ul>
