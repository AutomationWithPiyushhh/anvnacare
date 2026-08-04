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
            <a href="bug-report.php" class="btn btn-sm btn-outline-warning text-nowrap d-flex align-items-center gap-2 fw-medium px-3 py-2" id="footerIssueReportBtn" data-testid="footer-issue-report-btn">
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
                <p><a href="medicines.php" class="text-white-50 text-decoration-none hover-accent" id="footerPharmacy" data-testid="footer-pharmacy">Online Pharmacy</a></p>
                <p><a href="doctors.php" class="text-white-50 text-decoration-none hover-accent" id="footerDoctors" data-testid="footer-doctors">Doctor Consultations</a></p>
                <p><a href="lab-tests.php" class="text-white-50 text-decoration-none hover-accent" id="footerDiagnostics" data-testid="footer-diagnostics">Lab Diagnostics</a></p>
                <p><a href="health-store.php" class="text-white-50 text-decoration-none hover-accent" id="footerStore" data-testid="footer-store">Health Store</a></p>
            </div>

            <!-- Useful Links -->
            <div class="col-md-3 col-lg-2 col-xl-2 mx-auto mt-3">
                <h5 class="text-uppercase mb-4 font-weight-bold text-success">Support & Info</h5>
                <p><a href="about.php" class="text-white-50 text-decoration-none hover-accent" id="footerAbout" data-testid="footer-about">About Us</a></p>
                <p><a href="contact.php" class="text-white-50 text-decoration-none hover-accent" id="footerContact" data-testid="footer-contact">Contact Support</a></p>
                <p><a href="bug-report.php" class="text-white-50 text-decoration-none hover-accent text-warning" id="footerReportBug" data-testid="footer-report-bug"><i class="bi bi-bug me-1"></i> Report a Bug</a></p>
                <p><a href="faq.php" class="text-white-50 text-decoration-none hover-accent" id="footerFaq" data-testid="footer-faq">FAQs</a></p>
            </div>

            <!-- Legal and Policies -->
            <div class="col-md-4 col-lg-3 col-xl-3 mx-auto mt-3">
                <h5 class="text-uppercase mb-4 font-weight-bold text-success">Legal</h5>
                <p><a href="privacy.php" class="text-white-50 text-decoration-none hover-accent" id="footerPrivacy" data-testid="footer-privacy">Privacy Policy</a></p>
                <p><a href="terms.php" class="text-white-50 text-decoration-none hover-accent" id="footerTerms" data-testid="footer-terms">Terms & Conditions</a></p>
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
<a href="bug-report.php" class="btn btn-warning shadow-lg d-flex align-items-center gap-2 rounded-pill px-3 py-2 text-dark fw-bold position-fixed" style="bottom: 20px; left: 20px; z-index: 999; backdrop-filter: blur(10px); border: 2px solid rgba(255, 255, 255, 0.6);" id="floatingBugReportBtn" data-testid="floating-bug-report-btn">
    <i class="bi bi-bug-fill fs-5"></i>
    <span class="d-none d-sm-inline">Report a Bug</span>
</a>

<!-- Custom Toast Notification Container (Dynamic Alert Toasts) -->
<div id="customToastContainer" data-testid="toast-container"></div>

<!-- Bootstrap 5 JS Bundle with Popper -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<!-- Main Client JavaScript -->
<script src="assets/js/main.js"></script>
<!-- Bug Reporting Client JavaScript -->
<script src="assets/js/bug-report.js"></script>

</body>
</html>
