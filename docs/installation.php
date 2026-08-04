<?php
if (!defined('DOCS_PORTAL')) {
    exit('Direct access not permitted.');
}
?>
<h1 class="doc-title">Installation & Local Setup</h1>
<p class="lead text-secondary">
    Step-by-step instructions to configure, run, and host ANVNA Care on a local development server or Apache web host.
</p>

<h2 class="doc-heading">Prerequisites</h2>
<ul>
    <li>PHP 8.1 or higher (with <code>pdo_mysql</code> extension enabled)</li>
    <li>MySQL 8.0+ or MariaDB 10.4+</li>
    <li>Apache Web Server (with <code>mod_rewrite</code> module enabled)</li>
    <li>Web browser (Chrome, Firefox, Edge, Safari)</li>
</ul>

<h2 class="doc-heading">Step-by-Step Installation</h2>
<div class="code-block-wrapper">
    <button class="copy-btn" onclick="copyCode(this)">Copy Commands</button>
    <pre>
# 1. Clone the repository into your web server document root
git clone https://github.com/AutomationWithPiyushhh/anvnacare.git
cd anvnacare

# 2. Configure Database Parameters in config/database.php
# Edit database credentials (host, dbname, username, password)

# 3. Import Initial Seed Schema into MySQL
mysql -u root -p anvnacare_db < database/dummy_data.sql

# 4. Verify Apache mod_rewrite is enabled for extensionless URLs
a2enmod rewrite
systemctl restart apache2
    </pre>
</div>
