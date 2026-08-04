<?php
if (!defined('DOCS_PORTAL')) {
    exit('Direct access not permitted.');
}
?>
<h1 class="doc-title">Doctor Consultation Module</h1>
<p class="lead text-secondary">
    Specialist doctor directory, consultation fee sorting, JSON schedule parsing, and appointment slot booking logic.
</p>

<h2 class="doc-heading">Slot Schedule Parsing</h2>
<p>Doctor availability is stored in MySQL as a JSON payload:</p>
<div class="code-block-wrapper">
    <button class="copy-btn" onclick="copyCode(this)">Copy JSON</button>
    <pre>
{
  "days": ["Mon", "Wed", "Fri"],
  "time": "09:00 AM - 01:00 PM"
}
    </pre>
</div>
<p>
    When a patient selects a date on <code>doctor-details.php</code>, JavaScript parses the day of the week and updates available time slots in the booking dropdown.
</p>
