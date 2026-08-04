<?php
if (!defined('DOCS_PORTAL')) {
    exit('Direct access not permitted.');
}
?>
<h1 class="doc-title">Technology Stack</h1>
<p class="lead text-secondary">
    Comprehensive technology matrix detailing frameworks, libraries, servers, and database engines used across ANVNA Care.
</p>

<h2 class="doc-heading">Technology Matrix</h2>
<table class="doc-table">
    <thead>
        <tr>
            <th>Layer</th>
            <th>Technology / Library</th>
            <th>Version</th>
            <th>Usage & Rationale</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td><strong>Frontend Logic</strong></td>
            <td>Vanilla JavaScript (ES6+)</td>
            <td>ES2022 Standard</td>
            <td>Standard DOM manipulation without heavy framework overhead.</td>
        </tr>
        <tr>
            <td><strong>Styling Framework</strong></td>
            <td>Bootstrap CSS & Design Tokens</td>
            <td>5.3.0</td>
            <td>12-column responsive grid system, dynamic modal dialogs, utility classes.</td>
        </tr>
        <tr>
            <td><strong>Iconography</strong></td>
            <td>Bootstrap Icons</td>
            <td>1.10.5</td>
            <td>Clean vector icons across navigation headers, buttons, and stat widgets.</td>
        </tr>
        <tr>
            <td><strong>Typography</strong></td>
            <td>Google Fonts (Plus Jakarta Sans & JetBrains Mono)</td>
            <td>Web Fonts API</td>
            <td>High-legibility sans-serif fonts for UI & monospace font for ticket codes.</td>
        </tr>
        <tr>
            <td><strong>Backend Engine</strong></td>
            <td>PHP (PDO MySQL Extension)</td>
            <td>8.2+</td>
            <td>High-performance server-side rendering and REST API handlers.</td>
        </tr>
        <tr>
            <td><strong>Database Storage</strong></td>
            <td>MySQL / MariaDB (InnoDB Engine)</td>
            <td>8.0+ / 10.6+</td>
            <td>ACID-compliant relational database with foreign key constraints.</td>
        </tr>
        <tr>
            <td><strong>API Console</strong></td>
            <td>Swagger UI Bundle</td>
            <td>5.9.0</td>
            <td>Interactive OpenAPI 3.0 specification testing console embedded in docs.</td>
        </tr>
    </tbody>
</table>
