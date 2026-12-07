/**
 * ANVNA Care - Bug Reporting Client Script
 * Telemetry Auto-capture, Drag & Drop Screenshot Preview, and Asynchronous Form Handler
 */

document.addEventListener('DOMContentLoaded', function () {
    // 1. Auto-Capture Browser & System Telemetry
    const browserInput = document.getElementById('autoBrowser');
    const browserVerInput = document.getElementById('autoBrowserVersion');
    const osInput = document.getElementById('autoOS');
    const deviceInput = document.getElementById('autoDevice');
    const resInput = document.getElementById('autoScreenRes');
    const userAgentInput = document.getElementById('autoUserAgent');
    const currentUrlInput = document.getElementById('autoCurrentUrl');

    if (currentUrlInput && !currentUrlInput.value) {
        currentUrlInput.value = window.location.href;
    }

    if (resInput) {
        resInput.value = `${window.screen.width}x${window.screen.height}`;
    }

    if (userAgentInput) {
        userAgentInput.value = navigator.userAgent;
    }

    // Detect OS & Browser details
    const ua = navigator.userAgent;
    let browserName = 'Other';
    let browserVer = 'Unknown';
    let osName = 'Unknown OS';
    let deviceType = 'Desktop';

    // Device Detection
    if (/Mobi|Android|iPhone|iPad|iPod/i.test(ua)) {
        deviceType = /iPad|Tablet/i.test(ua) ? 'Tablet' : 'Mobile';
    }

    // OS Detection
    if (ua.indexOf('Win') !== -1) osName = 'Windows';
    else if (ua.indexOf('Mac') !== -1) osName = 'MacOS';
    else if (ua.indexOf('Linux') !== -1) osName = 'Linux';
    else if (ua.indexOf('Android') !== -1) osName = 'Android';
    else if (ua.indexOf('like Mac') !== -1) osName = 'iOS';

    // Browser Detection
    if (ua.indexOf('Edg/') !== -1) {
        browserName = 'Edge';
        const match = ua.match(/Edg\/([\d.]+)/);
        if (match) browserVer = match[1];
    } else if (ua.indexOf('Chrome/') !== -1 && ua.indexOf('Chromium/') === -1) {
        browserName = 'Chrome';
        const match = ua.match(/Chrome\/([\d.]+)/);
        if (match) browserVer = match[1];
    } else if (ua.indexOf('Firefox/') !== -1) {
        browserName = 'Firefox';
        const match = ua.match(/Firefox\/([\d.]+)/);
        if (match) browserVer = match[1];
    } else if (ua.indexOf('Safari/') !== -1 && ua.indexOf('Chrome/') === -1) {
        browserName = 'Safari';
        const match = ua.match(/Version\/([\d.]+)/);
        if (match) browserVer = match[1];
    }

    if (browserInput) browserInput.value = browserName;
    if (browserVerInput) browserVerInput.value = browserVer;
    if (osInput) osInput.value = osName;
    if (deviceInput) deviceInput.value = deviceType;

    // 2. Screenshot File Upload Preview & Drag-and-Drop Handler
    const screenshotInput = document.getElementById('bugScreenshotInput');
    const dropZone = document.getElementById('bugDropZone');
    const previewContainer = document.getElementById('bugPreviewContainer');
    const previewImage = document.getElementById('bugPreviewImg');
    const removePreviewBtn = document.getElementById('removePreviewBtn');

    if (screenshotInput && dropZone) {
        // Drag over effects
        ['dragenter', 'dragover'].forEach(eventName => {
            dropZone.addEventListener(eventName, function (e) {
                e.preventDefault();
                e.stopPropagation();
                dropZone.classList.add('dragover');
            }, false);
        });

        ['dragleave', 'drop'].forEach(eventName => {
            dropZone.addEventListener(eventName, function (e) {
                e.preventDefault();
                e.stopPropagation();
                dropZone.classList.remove('dragover');
            }, false);
        });

        // Drop files
        dropZone.addEventListener('drop', function (e) {
            const dt = e.dataTransfer;
            const files = dt.files;
            if (files.length > 0) {
                screenshotInput.files = files;
                handleFilePreview(files[0]);
            }
        });

        // File input change
        screenshotInput.addEventListener('change', function () {
            if (this.files && this.files[0]) {
                handleFilePreview(this.files[0]);
            }
        });

        if (removePreviewBtn) {
            removePreviewBtn.addEventListener('click', function () {
                screenshotInput.value = '';
                previewImage.src = '';
                previewContainer.classList.add('d-none');
                dropZone.classList.remove('d-none');
            });
        }
    }

    function handleFilePreview(file) {
        const validTypes = ['image/png', 'image/jpeg', 'image/jpg', 'image/webp'];
        if (!validTypes.includes(file.type)) {
            showToast('Invalid file format. Please upload a PNG, JPG, or WEBP image.', 'danger');
            screenshotInput.value = '';
            return;
        }

        if (file.size > 5 * 1024 * 1024) { // 5MB limit
            showToast('File is too large. Screenshot size must be under 5MB.', 'danger');
            screenshotInput.value = '';
            return;
        }

        const reader = new FileReader();
        reader.onload = function (e) {
            if (previewImage) previewImage.src = e.target.result;
            if (previewContainer) previewContainer.classList.remove('d-none');
            if (dropZone) dropZone.classList.add('d-none');
        };
        reader.readAsDataURL(file);
    }

    // 3. Bug Report Form Submission Handler
    const bugForm = document.getElementById('bugReportForm');
    const confirmationBox = document.getElementById('bugConfirmationCard');

    if (bugForm) {
        bugForm.addEventListener('submit', function (e) {
            e.preventDefault();

            // Client Validation
            const subject = document.getElementById('bugSubject').value.trim();
            const moduleName = document.getElementById('bugModule').value;
            const severity = document.getElementById('bugSeverity').value;
            const description = document.getElementById('bugDescription').value.trim();

            if (!subject || !moduleName || !severity || !description) {
                showToast('Please complete all mandatory form fields.', 'danger');
                return;
            }

            const formData = new FormData(bugForm);
            const submitBtn = bugForm.querySelector('button[type="submit"]');
            if (submitBtn) submitBtn.disabled = true;

            showLoader();

            fetch('api/bug-report.php', {
                method: 'POST',
                headers: {
                    'X-CSRF-Token': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
                },
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                hideLoader();
                if (submitBtn) submitBtn.disabled = false;
                if (data.success) {
                    showToast(data.message, 'success');
                    bugForm.reset();
                    if (previewContainer) previewContainer.classList.add('d-none');
                    if (dropZone) dropZone.classList.remove('d-none');
                    
                    // Show confirmation card with ticket ID
                    if (confirmationBox) {
                        document.getElementById('confirmationTicketId').innerText = data.ticket_id;
                        confirmationBox.classList.remove('d-none');
                        bugForm.classList.add('d-none');
                        window.scrollTo({ top: confirmationBox.offsetTop - 100, behavior: 'smooth' });
                    }
                } else {
                    showToast(data.message || 'Failed to submit bug report. Please try again.', 'danger');
                }
            })
            .catch(err => {
                hideLoader();
                if (submitBtn) submitBtn.disabled = false;
                console.error('Bug report submission error:', err);
                showToast('Connection error. Could not submit report.', 'danger');
            });
        });
    }
});
