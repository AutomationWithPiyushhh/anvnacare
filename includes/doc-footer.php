<?php
if (!defined('DOCS_PORTAL')) {
    exit('Direct access not permitted.');
}
?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/swagger-ui-dist@5.9.0/swagger-ui-bundle.js"></script>
<script>
    // Global filter function for sidebar documentation search
    function filterDocs() {
        const query = document.getElementById('docSearchInput').value.toLowerCase();
        const navLinks = document.querySelectorAll('.doc-nav-link');
        navLinks.forEach(link => {
            const text = link.innerText.toLowerCase();
            link.style.display = text.includes(query) ? 'flex' : 'none';
        });
    }

    // Keyboard shortcut handler (Ctrl + K or Cmd + K)
    document.addEventListener('keydown', function(e) {
        if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
            e.preventDefault();
            const searchInput = document.getElementById('docSearchInput');
            if (searchInput) {
                searchInput.focus();
                searchInput.select();
            }
        }
    });

    // Copy code snippet to clipboard
    function copyCode(btn) {
        const pre = btn.nextElementSibling;
        if (pre) {
            navigator.clipboard.writeText(pre.innerText);
            const originalText = btn.innerText;
            btn.innerText = 'Copied!';
            setTimeout(() => btn.innerText = originalText, 2000);
        }
    }
</script>
</body>
</html>
