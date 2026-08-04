<?php
if (!defined('DOCS_PORTAL')) {
    exit('Direct access not permitted.');
}
?>
<h1 class="doc-title">Frequently Asked Questions (FAQ)</h1>
<p class="lead text-secondary">
    Common operational questions regarding authentication, testing, and deployment.
</p>

<h2 class="doc-heading">General Questions</h2>
<h3 class="doc-subheading">Q: What authentication credentials should I use for testing?</h3>
<p>
    Use <code>piyush@anvnacare.com</code> / <code>admin@9986</code> for System Administrator access and <code>amit.kumar@anvnacare.com</code> / <code>password123</code> for Patient testing.
</p>

<h3 class="doc-subheading">Q: How do I test the REST APIs using Postman or Swagger?</h3>
<p>
    Navigate to the <a href="/docs/api-swagger">Swagger API Suite</a> or download the Postman collection located at <code>API_DOCUMENTATION/POSTMAN_COLLECTION.json</code>.
</p>

<h3 class="doc-subheading">Q: Are URLs extensionless?</h3>
<p>
    Yes! All documentation URLs use clean paths like <code>/docs/introduction</code> or <code>/docs/pharmacy</code> handled by Apache URL rewriting and the central router.
</p>
