</main>

<!-- Footer Section -->
<footer class="bg-dark text-white pt-5 pb-4 mt-5" id="footerSection" data-testid="footer-section">
    <div class="container text-center text-md-start">
        <!-- Issue Callout Banner -->
        <div class="p-3 mb-4 rounded-3 d-flex flex-column flex-md-row align-items-center justify-content-between text-white" style="background: rgba(255, 255, 255, 0.05); border: 1px solid rgba(255, 255, 255, 0.1);" id="footerIssueCallout" data-testid="footer-issue-callout">
            <div class="d-flex align-items-center mb-2 mb-md-0">
                <i class="bi bi-shield-exclamation text-warning fs-3 me-3"></i>
                <div>
                    <h6 class="mb-0 text-white fw-bold">Found an issue or technical bug?</h6>
                    <small class="text-white-50">Help us improve ANVNA Care by reporting problems directly to our technical support team.</small>
                </div>
            </div>
            <a href="bug-report" class="btn btn-sm btn-outline-warning text-nowrap d-flex align-items-center gap-2 fw-medium px-3 py-2" id="footerIssueReportBtn" data-testid="footer-issue-report-btn">
                <i class="bi bi-bug-fill"></i> Report a Bug
            </a>
        </div>

        <div class="row text-center text-md-start">
            <!-- Brand Info -->
            <div class="col-md-3 col-lg-3 col-xl-3 mx-auto mt-3">
                <h5 class="text-uppercase mb-4 font-weight-bold text-success">ANVNA Care</h5>
                <p class="text-white-50">
                    Your complete health companion. Buy medicines online, consult with experienced doctors, and book diagnostic lab tests from the comfort of your home.
                </p>
            </div>

            <!-- Services -->
            <div class="col-md-2 col-lg-2 col-xl-2 mx-auto mt-3">
                <h5 class="text-uppercase mb-4 font-weight-bold text-success">Services</h5>
                <p><a href="medicines" class="text-white-50 text-decoration-none hover-accent" id="footerPharmacy" data-testid="footer-pharmacy">Online Pharmacy</a></p>
                <p><a href="doctors" class="text-white-50 text-decoration-none hover-accent" id="footerDoctors" data-testid="footer-doctors">Doctor Consultations</a></p>
                <p><a href="lab-tests" class="text-white-50 text-decoration-none hover-accent" id="footerDiagnostics" data-testid="footer-diagnostics">Lab Diagnostics</a></p>
                <p><a href="health-store" class="text-white-50 text-decoration-none hover-accent" id="footerStore" data-testid="footer-store">Health Store</a></p>
            </div>

            <!-- Useful Links -->
            <div class="col-md-3 col-lg-2 col-xl-2 mx-auto mt-3">
                <h5 class="text-uppercase mb-4 font-weight-bold text-success">Support & Info</h5>
                <p><a href="about" class="text-white-50 text-decoration-none hover-accent" id="footerAbout" data-testid="footer-about">About Us</a></p>
                <p><a href="contact" class="text-white-50 text-decoration-none hover-accent" id="footerContact" data-testid="footer-contact">Contact Support</a></p>
                <p><a href="bug-report" class="text-white-50 text-decoration-none hover-accent text-warning" id="footerReportBug" data-testid="footer-report-bug"><i class="bi bi-bug me-1"></i> Report a Bug</a></p>
                <p><a href="faq" class="text-white-50 text-decoration-none hover-accent" id="footerFaq" data-testid="footer-faq">FAQs</a></p>
            </div>

            <!-- Legal and Policies -->
            <div class="col-md-4 col-lg-3 col-xl-3 mx-auto mt-3">
                <h5 class="text-uppercase mb-4 font-weight-bold text-success">Legal</h5>
                <p><a href="privacy" class="text-white-50 text-decoration-none hover-accent" id="footerPrivacy" data-testid="footer-privacy">Privacy Policy</a></p>
                <p><a href="terms" class="text-white-50 text-decoration-none hover-accent" id="footerTerms" data-testid="footer-terms">Terms & Conditions</a></p>
                <p class="text-white-50"><i class="bi bi-geo-alt-fill me-2 text-success"></i> Noida, Uttar Pradesh, 201301</p>
                <p class="text-white-50"><i class="bi bi-envelope-fill me-2 text-success"></i> automation.with.piyush@gmail.com</p>
            </div>
        </div>

        <hr class="mb-4 bg-white-50">

        <!-- Copyright and Social Icons -->
        <div class="row align-items-center">
            <div class="col-md-7 col-lg-8 text-md-start">
                <p class="text-white-50">© 2026 Copyright: <a href="https://anvnacare.alwaysdata.net/" class="text-success text-decoration-none fw-bold" id="footerCopyLink" data-testid="footer-copy-link">ANVNA Care</a>. Built for Future QA Automation Engineers</p>
            </div>
            <div class="col-md-5 col-lg-4 text-md-end">
                <ul class="list-unstyled list-inline">
                    <li class="list-inline-item">
                        <a href="https://x.com/Just_Automaton" class="btn-floating btn-sm text-white-50" style="font-size: 23px;" id="socialTwitter" data-testid="social-twitter" target="_blank"><i class="bi bi-twitter"></i></a>
                    </li>
                    <li class="list-inline-item">
                        <a href="https://github.com/AutomationWithPiyushhh" class="btn-floating btn-sm text-white-50" style="font-size: 23px;" id="socialGithub" data-testid="social-github" target="_blank"><i class="bi bi-github"></i></a>
                    </li>
                    <li class="list-inline-item">
                        <a href="https://www.linkedin.com/in/piyushbaldaniya/" class="btn-floating btn-sm text-white-50" style="font-size: 23px;" id="socialLinkedin" data-testid="social-linkedin" target="_blank"><i class="bi bi-linkedin"></i></a>
                    </li>
                    <li class="list-inline-item">
                        <a href="https://www.instagram.com/automation.with.piyush" class="btn-floating btn-sm text-white-50" style="font-size: 23px;" id="socialInstagram" data-testid="social-instagram" target="_blank"><i class="bi bi-instagram"></i></a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</footer>

<!-- Floating Glassmorphic Bug Report Button (Bottom Left) -->
<a href="bug-report" class="btn btn-warning shadow-lg d-flex align-items-center gap-2 rounded-pill px-3 py-2 text-dark fw-bold position-fixed" style="bottom: 20px; left: 20px; z-index: 999; backdrop-filter: blur(10px); border: 2px solid rgba(255, 255, 255, 0.6);" id="floatingBugReportBtn" data-testid="floating-bug-report-btn">
    <i class="bi bi-bug-fill fs-5"></i>
    <span class="d-none d-sm-inline">Report a Bug</span>
</a>

<!-- Floating Smart Care Assistant Button (Bottom Right) -->
<button type="button" class="btn btn-success shadow-lg d-flex align-items-center gap-2 rounded-pill px-3 py-2 fw-bold position-fixed" style="bottom: 20px; right: 20px; z-index: 999;" id="careAssistantToggleBtn" data-testid="care-assistant-toggle-btn">
    <i class="bi bi-chat-heart-fill fs-5"></i>
    <span class="d-none d-sm-inline">Care Assistant</span>
</button>

<!-- Floating Smart Care Assistant Card -->
<div class="card shadow-lg border-0 d-none" id="careAssistantCard" data-testid="care-assistant-card">
    <div class="card-header bg-success text-white d-flex justify-content-between align-items-center py-2 px-3">
        <span class="fw-bold small"><i class="bi bi-stars me-1"></i> ANVNA Care Assistant</span>
        <button type="button" class="btn-close btn-close-white btn-sm" id="careAssistantCloseBtn" aria-label="Close"></button>
    </div>
    <div class="card-body p-3" id="careAssistantBody">
        <p class="small text-muted mb-2">Ask about a symptom, medicine, lab test, or specialist:</p>
        <div class="d-flex flex-wrap gap-1 mb-3">
            <button type="button" class="btn btn-outline-success btn-sm py-0 px-2 care-chip" data-query="Fever">Fever</button>
            <button type="button" class="btn btn-outline-success btn-sm py-0 px-2 care-chip" data-query="Heart">Heart</button>
            <button type="button" class="btn btn-outline-success btn-sm py-0 px-2 care-chip" data-query="Vitamin">Vitamin</button>
            <button type="button" class="btn btn-outline-success btn-sm py-0 px-2 care-chip" data-query="Diabetes">Diabetes</button>
        </div>
        <div id="careAssistantResults" class="small"></div>
    </div>
    <div class="card-footer p-2 bg-transparent">
        <form id="careAssistantForm" class="d-flex gap-2">
            <input type="text" class="form-control form-control-sm" id="careAssistantInput" placeholder="e.g. fever, vitamin, cardio..." required>
            <button type="submit" class="btn btn-success btn-sm"><i class="bi bi-send-fill"></i></button>
        </form>
    </div>
</div>

<!-- Custom Toast Notification Container (Dynamic Alert Toasts) -->
<div id="customToastContainer" data-testid="toast-container"></div>

<!-- Bootstrap 5 JS Bundle with Popper -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<!-- Main Client JavaScript -->
<script src="assets/js/main.js"></script>
<!-- Bug Reporting Client JavaScript -->
<script src="assets/js/bug-report.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // 1. Dark Mode Toggle
    const themeBtn = document.getElementById('themeToggleBtn');
    const themeIcon = document.getElementById('themeToggleIcon');
    function syncThemeIcon(theme) {
        if (!themeIcon) return;
        themeIcon.className = theme === 'dark' ? 'bi bi-sun-fill text-warning' : 'bi bi-moon-stars-fill';
    }
    syncThemeIcon(document.documentElement.getAttribute('data-bs-theme') || 'light');
    if (themeBtn) {
        themeBtn.addEventListener('click', function () {
            const current = document.documentElement.getAttribute('data-bs-theme') || 'light';
            const next = current === 'dark' ? 'light' : 'dark';
            document.documentElement.setAttribute('data-bs-theme', next);
            localStorage.setItem('anvna_theme', next);
            syncThemeIcon(next);
        });
    }

    // 2. Click-to-Copy Festival Coupon
    const copyCouponBtn = document.getElementById('copyFestivalCouponBtn');
    if (copyCouponBtn) {
        copyCouponBtn.addEventListener('click', async function () {
            const code = copyCouponBtn.getAttribute('data-coupon') || '';
            if (!code) return;
            try {
                await navigator.clipboard.writeText(code);
                if (typeof showToast === 'function') {
                    showToast('Coupon "' + code + '" copied! Apply it at checkout.', 'success');
                }
            } catch (e) {
                if (typeof showToast === 'function') {
                    showToast('Use coupon code: ' + code, 'info');
                }
            }
        });
    }

    // 3. Smart Care Assistant Widget
    const assistantToggle = document.getElementById('careAssistantToggleBtn');
    const assistantCard = document.getElementById('careAssistantCard');
    const assistantClose = document.getElementById('careAssistantCloseBtn');
    const assistantForm = document.getElementById('careAssistantForm');
    const assistantInput = document.getElementById('careAssistantInput');
    const assistantResults = document.getElementById('careAssistantResults');

    async function runAssistantQuery(query) {
        if (!assistantResults) return;
        assistantResults.innerHTML = '<div class="text-muted">Searching catalog...</div>';
        try {
            const res = await fetch('api/assistant.php?q=' + encodeURIComponent(query));
            const data = await res.json();
            if (!res.ok || !data.success) {
                assistantResults.innerHTML = '<div class="text-danger">' + (data.message || 'Unable to search.') + '</div>';
                return;
            }
            if (!data.items || data.items.length === 0) {
                assistantResults.innerHTML = '<div class="text-muted">' + (data.summary || 'No matches found.') + '</div>';
                return;
            }
            assistantResults.innerHTML = data.items.map(function (item) {
                const div = document.createElement('div');
                div.className = 'p-2 mb-2 rounded border d-flex justify-content-between align-items-center gap-2';
                const left = document.createElement('div');
                const title = document.createElement('div');
                title.className = 'fw-semibold';
                title.textContent = item.title;
                const sub = document.createElement('div');
                sub.className = 'text-muted';
                sub.style.fontSize = '0.75rem';
                sub.textContent = item.type + ' • ' + item.subtitle + ' • ' + item.price;
                left.appendChild(title);
                left.appendChild(sub);
                const link = document.createElement('a');
                link.href = item.url;
                link.className = 'btn btn-sm btn-outline-success py-0 px-2';
                link.textContent = 'View';
                div.appendChild(left);
                div.appendChild(link);
                return div.outerHTML;
            }).join('');
        } catch (e) {
            assistantResults.innerHTML = '<div class="text-danger">Network error. Please try again.</div>';
        }
    }

    if (assistantToggle && assistantCard) {
        assistantToggle.addEventListener('click', function () {
            assistantCard.classList.toggle('d-none');
            if (!assistantCard.classList.contains('d-none') && assistantInput) {
                assistantInput.focus();
            }
        });
    }
    if (assistantClose && assistantCard) {
        assistantClose.addEventListener('click', function () {
            assistantCard.classList.add('d-none');
        });
    }
    if (assistantForm && assistantInput) {
        assistantForm.addEventListener('submit', function (e) {
            e.preventDefault();
            const q = assistantInput.value.trim();
            if (q) runAssistantQuery(q);
        });
    }
    document.querySelectorAll('.care-chip').forEach(function (chip) {
        chip.addEventListener('click', function () {
            const q = chip.getAttribute('data-query') || '';
            if (assistantInput) assistantInput.value = q;
            if (q) runAssistantQuery(q);
        });
    });

    // 4. Register PWA Service Worker
    if ('serviceWorker' in navigator) {
        navigator.serviceWorker.register('sw.js').catch(function () {});
    }

    // 5. Heartbeat every 30s to keep live visitor activity updated (count shown to admins only)
    const liveEl = document.getElementById('liveTestersText');
    setInterval(async function () {
        try {
            const res = await fetch('api/live-visitors.php', { credentials: 'same-origin' });
            if (!res.ok) return;
            const data = await res.json();
            if (liveEl && data && data.success && data.text) {
                liveEl.textContent = data.text;
            }
        } catch (e) {
            // Ignore transient network errors
        }
    }, 30000);
});
</script>

<?php if (isset($pdo) && function_exists('should_show_restock_notice') && should_show_restock_notice($pdo, isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : null)): ?>
<!-- One-Time Medicine Restock Announcement Modal -->
<div class="modal fade" id="restockNoticeModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="restockNoticeTitle" aria-hidden="true" data-testid="restock-notice-modal">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-body p-4 text-center">
                <div class="mb-3">
                    <span class="d-inline-flex align-items-center justify-content-center rounded-circle bg-success bg-opacity-10 text-success" style="width: 64px; height: 64px;">
                        <i class="bi bi-capsule-pill fs-2"></i>
                    </span>
                </div>
                <h5 class="fw-bold text-dark mb-2" id="restockNoticeTitle">All Medicines Restocked!</h5>
                <p class="text-muted mb-4">
                    Good news! We have added <strong>+50 units</strong> of stock to every medicine so you can order without any interruption.
                </p>
                <button type="button" class="btn btn-success px-4 py-2 fw-semibold rounded-pill" id="restockNoticeThanksBtn" data-testid="restock-notice-thanks-btn">
                    Thanks
                </button>
            </div>
        </div>
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const noticeKey = <?= json_encode(RESTOCK_NOTICE_KEY) ?>;
    const storageKey = 'anvna_notice_' + noticeKey;
    if (localStorage.getItem(storageKey) === '1') {
        return;
    }
    const modalEl = document.getElementById('restockNoticeModal');
    const thanksBtn = document.getElementById('restockNoticeThanksBtn');
    if (!modalEl || !thanksBtn || typeof bootstrap === 'undefined') {
        return;
    }
    const modal = new bootstrap.Modal(modalEl);
    modal.show();

    thanksBtn.addEventListener('click', async function () {
        thanksBtn.disabled = true;
        localStorage.setItem(storageKey, '1');
        try {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
            await fetch('api/ack-notice.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-Token': csrfToken
                },
                body: JSON.stringify({ notice_key: noticeKey })
            });
        } catch (e) {
            // localStorage already prevents showing again in this browser
        }
        modal.hide();
    });
});
</script>
<?php endif; ?>

</body>
</html>
