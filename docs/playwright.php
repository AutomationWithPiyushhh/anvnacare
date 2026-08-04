<?php
if (!defined('DOCS_PORTAL')) {
    exit('Direct access not permitted.');
}
?>
<h1 class="doc-title">Playwright TypeScript E2E Automation Guide</h1>
<p class="lead text-secondary">
    Complete E2E browser automation scripts using Playwright and predictable <code>data-testid</code> locators.
</p>

<h2 class="doc-heading">Playwright E2E Code Sample</h2>
<div class="code-block-wrapper">
    <button class="copy-btn" onclick="copyCode(this)">Copy Code</button>
    <pre>
import { test, expect } from '@playwright/test';

test.describe('ANVNA Care Purchase Suite', () => {

  test('Login and purchase medicine', async ({ page }) => {
    // 1. Open login portal
    await page.goto('https://anvnacare.alwaysdata.net/login.php');

    // 2. Click Patient tab and fill credentials
    await page.click('[data-testid="patient-tab-btn"]');
    await page.fill('[data-testid="email-input"]', 'amit.kumar@anvnacare.com');
    await page.fill('[data-testid="password-input"]', 'password123');
    await page.click('[data-testid="login-submit-btn"]');

    // 3. Verify dashboard URL
    await expect(page).toHaveURL(/.*dashboard.php/);

    // 4. Add medicine to cart
    await page.goto('https://anvnacare.alwaysdata.net/medicines.php');
    await page.click('[data-testid="add-cart-btn"] >> nth=0');

    // 5. Assert cart count badge
    await expect(page.locator('[data-testid="nav-cart-count"]')).not.hasText('0');
  });

});
    </pre>
</div>
