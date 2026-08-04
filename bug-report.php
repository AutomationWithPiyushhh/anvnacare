<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/csrf.php';

// Pre-fill logged in user info if available
$userName = $_SESSION['user_name'] ?? '';
$userEmail = $_SESSION['user_email'] ?? '';
$userPhone = '';

if (isset($_SESSION['user_id'])) {
    $stmt = $pdo->prepare("SELECT phone FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $userPhone = $stmt->fetchColumn() ?: '';
}

require_once __DIR__ . '/includes/header.php';
?>

<div class="container py-4" id="bugReportContainer" data-testid="bug-report-container">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.php" class="text-success text-decoration-none"><i class="bi bi-house-door me-1"></i> Home</a></li>
            <li class="breadcrumb-item"><a href="contact.php" class="text-success text-decoration-none">Support</a></li>
            <li class="breadcrumb-item active" aria-current="page">Report a Bug</li>
        </ol>
    </nav>

    <!-- Hero Header Banner -->
    <div class="hero-section mb-4 text-center text-md-start" id="bugReportHero" data-testid="bug-report-hero">
        <div class="row align-items-center">
            <div class="col-md-8">
                <span class="badge bg-warning text-dark px-3 py-2 rounded-pill fw-bold mb-3"><i class="bi bi-shield-exclamation me-1"></i> Technical Support</span>
                <h1 class="hero-title text-success">Report an Issue or Technical Bug</h1>
                <p class="lead text-secondary mb-0">Encountered an issue, broken page, or transaction failure? Submit a bug report below to notify our engineering team.</p>
            </div>
            <div class="col-md-4 text-center mt-3 mt-md-0 d-none d-md-block">
                <i class="bi bi-bug text-success display-1 opacity-25"></i>
            </div>
        </div>
    </div>

    <!-- Confirmation Success Card (Hidden by default, shown upon successful submit) -->
    <div class="glass-card p-5 mb-5 text-center d-none border-success" id="bugConfirmationCard" data-testid="bug-confirmation-card">
        <div class="mb-3">
            <i class="bi bi-check-circle-fill text-success" style="font-size: 4rem;"></i>
        </div>
        <h2 class="fw-bold text-success mb-2">Thank You! Your Report Has Been Received</h2>
        <p class="text-secondary fs-5 mb-4">Our technical support team will investigate your report and update its status.</p>
        
        <div class="p-3 bg-light rounded-3 d-inline-block mx-auto mb-4 border" style="min-width: 320px;">
            <span class="text-muted d-block small text-uppercase fw-bold mb-1">Generated Ticket Number</span>
            <span class="fs-3 fw-bold text-dark font-monospace" id="confirmationTicketId" data-testid="confirmation-ticket-id">BUG-20260803-0000</span>
        </div>
        
        <p class="text-muted small mb-4"><i class="bi bi-envelope-check me-1 text-success"></i> A confirmation receipt has been generated. You can track this ticket's status anytime under your user dashboard.</p>
        
        <div class="d-flex justify-content-center gap-3 flex-wrap">
            <a href="my-bug-reports.php" class="btn btn-primary-custom d-flex align-items-center gap-2" id="viewMyReportsBtn" data-testid="view-my-reports-btn">
                <i class="bi bi-journal-text"></i> View My Bug Reports
            </a>
            <button type="button" class="btn btn-outline-primary-custom d-flex align-items-center gap-2" onclick="location.reload()" id="submitAnotherReportBtn" data-testid="submit-another-report-btn">
                <i class="bi bi-plus-circle"></i> Submit Another Report
            </button>
        </div>
    </div>

    <!-- Bug Report Main Form -->
    <div class="glass-card p-4 p-md-5 mb-5" id="bugReportFormCard" data-testid="bug-report-form-card">
        <div class="border-bottom pb-3 mb-4 d-flex align-items-center justify-content-between flex-wrap gap-2">
            <div>
                <h3 class="mb-1 text-success fw-bold"><i class="bi bi-file-earmark-medical me-2"></i> Support Ticket Form</h3>
                <p class="text-muted small mb-0">Complete the details below to submit a ticket. Takes under 2 minutes.</p>
            </div>
            <span class="badge bg-light text-secondary border px-3 py-2 rounded-pill"><i class="bi bi-clock me-1"></i> Average Response: < 24 Hours</span>
        </div>

        <form id="bugReportForm" data-testid="bug-report-form" enctype="multipart/form-data" novalidate>
            <?= csrf_field() ?>

            <!-- Hidden Telemetry Fields (Populated automatically by JS) -->
            <input type="hidden" name="browser" id="autoBrowser">
            <input type="hidden" name="browser_version" id="autoBrowserVersion">
            <input type="hidden" name="os" id="autoOS">
            <input type="hidden" name="device" id="autoDevice">
            <input type="hidden" name="screen_resolution" id="autoScreenRes">
            <input type="hidden" name="user_agent" id="autoUserAgent">
            <input type="hidden" name="current_url" id="autoCurrentUrl" value="<?= htmlspecialchars($_SERVER['HTTP_REFERER'] ?? '') ?>">

            <!-- User Details Section -->
            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <label for="reporterName" class="form-label fw-semibold text-dark">Full Name <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="reporterName" name="user_name" value="<?= htmlspecialchars($userName) ?>" placeholder="Enter your name" required data-testid="reporter-name" style="border-radius: var(--border-radius-sm);">
                </div>
                <div class="col-md-4">
                    <label for="reporterEmail" class="form-label fw-semibold text-dark">Email Address <span class="text-danger">*</span></label>
                    <input type="email" class="form-control" id="reporterEmail" name="user_email" value="<?= htmlspecialchars($userEmail) ?>" placeholder="Enter your email" required data-testid="reporter-email" style="border-radius: var(--border-radius-sm);">
                </div>
                <div class="col-md-4">
                    <label for="reporterPhone" class="form-label fw-semibold text-dark">Phone Number (Optional)</label>
                    <input type="tel" class="form-control" id="reporterPhone" name="user_phone" value="<?= htmlspecialchars($userPhone) ?>" placeholder="Enter contact number" data-testid="reporter-phone" style="border-radius: var(--border-radius-sm);">
                </div>
            </div>

            <!-- Subject & Category -->
            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label for="bugSubject" class="form-label fw-semibold text-dark">Bug Subject / Short Title <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="bugSubject" name="subject" placeholder="e.g. Unable to complete payment during checkout" required data-testid="bug-subject" style="border-radius: var(--border-radius-sm);">
                </div>
                <div class="col-md-3">
                    <label for="bugModule" class="form-label fw-semibold text-dark">Application Module <span class="text-danger">*</span></label>
                    <select class="form-select" id="bugModule" name="module" required data-testid="bug-module" style="border-radius: var(--border-radius-sm);">
                        <option value="" selected disabled>Select Module...</option>
                        <option value="Pharmacy">Pharmacy / Medicines</option>
                        <option value="Doctor Consultation">Doctor Consultation</option>
                        <option value="Lab Tests">Lab Tests</option>
                        <option value="Health Store">Health Store</option>
                        <option value="Appointments">Appointments</option>
                        <option value="Cart">Shopping Cart</option>
                        <option value="Wishlist">Wishlist</option>
                        <option value="Payments">Payments & Checkout</option>
                        <option value="Dashboard">User Dashboard</option>
                        <option value="Login">Login</option>
                        <option value="Registration">Registration</option>
                        <option value="Other">Other</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="bugSeverity" class="form-label fw-semibold text-dark">Severity Level <span class="text-danger">*</span></label>
                    <select class="form-select" id="bugSeverity" name="severity" required data-testid="bug-severity" style="border-radius: var(--border-radius-sm);">
                        <option value="Low">Low - Minor cosmetic glitch</option>
                        <option value="Medium" selected>Medium - Functional inconvenience</option>
                        <option value="High">High - Feature failure</option>
                        <option value="Critical">Critical - System / Payment blocker</option>
                    </select>
                </div>
            </div>

            <!-- Issue Description & Steps -->
            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label for="bugDescription" class="form-label fw-semibold text-dark">Describe the Issue <span class="text-danger">*</span></label>
                    <textarea class="form-control" id="bugDescription" name="description" rows="4" placeholder="Describe what went wrong in detail..." required data-testid="bug-description" style="border-radius: var(--border-radius-sm);"></textarea>
                </div>
                <div class="col-md-6">
                    <label for="bugSteps" class="form-label fw-semibold text-dark">Steps to Reproduce</label>
                    <textarea class="form-control" id="bugSteps" name="steps_to_reproduce" rows="4" placeholder="1. Go to page X&#10;2. Click on button Y&#10;3. Observe error Z" data-testid="bug-steps" style="border-radius: var(--border-radius-sm);"></textarea>
                </div>
            </div>

            <!-- Expected vs Actual Result -->
            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label for="bugExpected" class="form-label fw-semibold text-dark">Expected Result</label>
                    <input type="text" class="form-control" id="bugExpected" name="expected_result" placeholder="What should have happened?" data-testid="bug-expected" style="border-radius: var(--border-radius-sm);">
                </div>
                <div class="col-md-6">
                    <label for="bugActual" class="form-label fw-semibold text-dark">Actual Result</label>
                    <input type="text" class="form-control" id="bugActual" name="actual_result" placeholder="What actually happened?" data-testid="bug-actual" style="border-radius: var(--border-radius-sm);">
                </div>
            </div>

            <!-- Screenshot Upload (Drag and Drop Zone) -->
            <div class="mb-4">
                <label class="form-label fw-semibold text-dark">Attach Screenshot (Optional)</label>
                <div class="drag-drop-zone p-4 text-center rounded-3 position-relative" id="bugDropZone" data-testid="bug-drop-zone">
                    <i class="bi bi-cloud-arrow-up display-5 text-success mb-2 d-block"></i>
                    <h6 class="fw-bold mb-1">Drag and drop your screenshot here</h6>
                    <p class="text-muted small mb-3">Supports PNG, JPG, or WEBP images up to 5MB.</p>
                    <button type="button" class="btn btn-sm btn-outline-success px-3" onclick="document.getElementById('bugScreenshotInput').click()" id="browseScreenshotBtn" data-testid="browse-screenshot-btn">
                        <i class="bi bi-folder2-open me-1"></i> Browse File
                    </button>
                    <input type="file" class="d-none" id="bugScreenshotInput" name="screenshot" accept="image/png, image/jpeg, image/webp" data-testid="bug-screenshot">
                </div>

                <!-- Preview Container (Hidden by default) -->
                <div id="bugPreviewContainer" class="d-none mt-3 p-3 bg-light rounded-3 border d-flex align-items-center justify-content-between" data-testid="bug-preview-container">
                    <div class="d-flex align-items-center gap-3">
                        <img id="bugPreviewImg" src="" alt="Screenshot Preview" class="rounded border" style="max-height: 80px; max-width: 120px; object-fit: cover;">
                        <div>
                            <span class="fw-bold text-dark d-block small">Screenshot Selected</span>
                            <small class="text-muted">Ready for upload</small>
                        </div>
                    </div>
                    <button type="button" class="btn btn-sm btn-outline-danger" id="removePreviewBtn" data-testid="remove-preview-btn">
                        <i class="bi bi-trash me-1"></i> Remove
                    </button>
                </div>
            </div>

            <!-- Additional Notes -->
            <div class="mb-4">
                <label for="bugNotes" class="form-label fw-semibold text-dark">Additional Notes (Optional)</label>
                <textarea class="form-control" id="bugNotes" name="additional_notes" rows="2" placeholder="Any additional information, error messages, or transaction reference numbers..." data-testid="bug-notes" style="border-radius: var(--border-radius-sm);"></textarea>
            </div>

            <!-- Submit Buttons -->
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 pt-3 border-top">
                <a href="index.php" class="btn btn-outline-secondary px-4" id="cancelReportBtn" data-testid="cancel-report-btn">
                    Cancel
                </a>
                <button type="submit" class="btn btn-primary-custom px-5 py-2 fw-bold d-flex align-items-center gap-2" id="bugSubmitBtn" data-testid="bug-submit-btn">
                    <i class="bi bi-send-fill"></i> Submit Bug Report
                </button>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
