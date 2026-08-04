<?php
if (!defined('DOCS_PORTAL')) {
    exit('Direct access not permitted.');
}
?>
<h1 class="doc-title">Database Schema & Entity Dictionary</h1>
<p class="lead text-secondary">
    Data dictionary specifications, field types, constraints, and relationships for the <code>anvnacare_db</code> MySQL database.
</p>

<h2 class="doc-heading">Data Dictionary Tables</h2>
<h3 class="doc-subheading">1. Users Table (<code>users</code>)</h3>
<table class="doc-table">
    <thead>
        <tr>
            <th>Field</th>
            <th>Type</th>
            <th>Constraints</th>
            <th>Description</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td><code>id</code></td>
            <td>INT</td>
            <td>PRIMARY KEY, AUTO_INCREMENT</td>
            <td>Unique user identifier.</td>
        </tr>
        <tr>
            <td><code>name</code></td>
            <td>VARCHAR(100)</td>
            <td>NOT NULL</td>
            <td>Full name of user.</td>
        </tr>
        <tr>
            <td><code>email</code></td>
            <td>VARCHAR(150)</td>
            <td>UNIQUE, NOT NULL</td>
            <td>Authentication email login address.</td>
        </tr>
        <tr>
            <td><code>password</code></td>
            <td>VARCHAR(255)</td>
            <td>NOT NULL</td>
            <td>Bcrypt hashed password.</td>
        </tr>
        <tr>
            <td><code>role</code></td>
            <td>ENUM</td>
            <td>'user','admin'</td>
            <td>System authorization role.</td>
        </tr>
    </tbody>
</table>

<h3 class="doc-subheading">2. Medicines Table (<code>medicines</code>)</h3>
<table class="doc-table">
    <thead>
        <tr>
            <th>Field</th>
            <th>Type</th>
            <th>Constraints</th>
            <th>Description</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td><code>id</code></td>
            <td>INT</td>
            <td>PRIMARY KEY, AUTO_INCREMENT</td>
            <td>Unique medicine SKU ID.</td>
        </tr>
        <tr>
            <td><code>name</code></td>
            <td>VARCHAR(150)</td>
            <td>NOT NULL</td>
            <td>Brand name of medicine.</td>
        </tr>
        <tr>
            <td><code>mrp</code></td>
            <td>DECIMAL(10,2)</td>
            <td>NOT NULL</td>
            <td>Maximum retail price.</td>
        </tr>
        <tr>
            <td><code>discount_price</code></td>
            <td>DECIMAL(10,2)</td>
            <td>NOT NULL</td>
            <td>Final selling price after discount.</td>
        </tr>
        <tr>
            <td><code>category</code></td>
            <td>ENUM</td>
            <td>'OTC','Prescription','Vitamins'</td>
            <td>Pharmaceutical classification.</td>
        </tr>
    </tbody>
</table>
