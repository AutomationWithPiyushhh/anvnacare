<?php
if (!defined('DOCS_PORTAL')) {
    exit('Direct access not permitted.');
}
?>
<h1 class="doc-title">Interactive Swagger REST API Testing Console</h1>
<p class="lead text-secondary">
    Live interactive OpenAPI 3.0 specification suite. Test REST API request parameters, payload bodies, authentication sessions, and status codes.
</p>

<div class="doc-alert doc-alert-tip">
    <strong><i class="bi bi-shield-lock-fill me-1"></i> Session Authentication:</strong> Call the <code>POST /login.php</code> endpoint first to establish your PHP session cookie before testing protected cart, address, and order routes.
</div>

<div id="swagger-section-wrapper">
    <div class="d-flex align-items-center justify-content-between mb-3 border-bottom pb-2">
        <div>
            <h5 class="fw-bold mb-0 text-success"><i class="bi bi-lightning-charge-fill me-1"></i> Swagger OpenAPI Spec Console</h5>
            <small class="text-secondary">Host: <code>https://anvnacare.alwaysdata.net/api</code></small>
        </div>
        <a href="/api-swagger-spec.json" target="_blank" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-filetype-json me-1"></i> View Raw JSON Spec
        </a>
    </div>
    <div id="swagger-ui-container"></div>
</div>

<script>
    window.addEventListener('DOMContentLoaded', () => {
        if (typeof SwaggerUIBundle !== 'undefined') {
            window.ui = SwaggerUIBundle({
                url: '/api-swagger-spec.json',
                dom_id: '#swagger-ui-container',
                deepLinking: true,
                presets: [
                    SwaggerUIBundle.presets.apis,
                    SwaggerUIBundle.SwaggerUIStandalonePreset
                ],
                layout: "BaseLayout"
            });
        }
    });
</script>
