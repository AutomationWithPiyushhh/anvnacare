<?php
if (!defined('DOCS_PORTAL')) {
    exit('Direct access not permitted.');
}
?>
<h1 class="doc-title">Multi-Step Checkout & Orders Engine</h1>
<p class="lead text-secondary">
    Address selection, promotional coupon verification, payment dispatches, and transactional order placement.
</p>

<h2 class="doc-heading">Checkout Workflow</h2>
<ol>
    <li><strong>Address Selection / Addition:</strong> Save or pick shipping destination via <code>api/address.php</code>.</li>
    <li><strong>Coupon Validation:</strong> Apply codes (<code>SAVE10</code>, <code>WELCOME</code>, <code>FLAT200</code>) via <code>api/coupon.php</code>.</li>
    <li><strong>Payment Method:</strong> Select Card, UPI, NetBanking, or COD.</li>
    <li><strong>Order Submission:</strong> <code>POST /api/order.php</code> executes database transaction across <code>orders</code> and <code>order_items</code> tables.</li>
</ol>
