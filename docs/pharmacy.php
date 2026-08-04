<?php
if (!defined('DOCS_PORTAL')) {
    exit('Direct access not permitted.');
}
?>
<h1 class="doc-title">Pharmacy & Medicines Module</h1>
<p class="lead text-secondary">
    Functional logic, UI controls, filters, pagination modes, and REST API calls for the Online Pharmacy module.
</p>

<h2 class="doc-heading">Module Features</h2>
<ul>
    <li><strong>Category Filters:</strong> OTC, Prescription, Vitamins (<code>[data-testid="filter-category-*"]</code>).</li>
    <li><strong>Sorting Options:</strong> Price (Low to High, High to Low), Customer Rating.</li>
    <li><strong>Infinite Scroll Toggle Mode:</strong> Client-side scroll trigger for dynamic testing (<code>[data-testid="toggle-infinite-scroll"]</code>).</li>
</ul>

<h2 class="doc-heading">API Specification</h2>
<p><code>GET /api/medicines.php</code></p>
<div class="code-block-wrapper">
    <button class="copy-btn" onclick="copyCode(this)">Copy Response</button>
    <pre>
{
  "success": true,
  "count": 8,
  "total": 20,
  "page": 1,
  "medicines": [
    {
      "id": 1,
      "name": "Paracetamol 650mg (Crocin)",
      "mrp": "30.00",
      "discount_price": "24.00",
      "category": "OTC"
    }
  ]
}
    </pre>
</div>
