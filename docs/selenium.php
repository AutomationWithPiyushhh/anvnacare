<?php
if (!defined('DOCS_PORTAL')) {
    exit('Direct access not permitted.');
}
?>
<h1 class="doc-title">Selenium Java Automation Guide</h1>
<p class="lead text-secondary">
    W3C WebDriver Java test suite using TestNG and ExpectedConditions.
</p>

<h2 class="doc-heading">Selenium WebDriver TestNG Sample</h2>
<div class="code-block-wrapper">
    <button class="copy-btn" onclick="copyCode(this)">Copy Code</button>
    <pre>
package com.anvnacare.tests;

import org.openqa.selenium.By;
import org.openqa.selenium.WebDriver;
import org.openqa.selenium.chrome.ChromeDriver;
import org.openqa.selenium.support.ui.ExpectedConditions;
import org.openqa.selenium.support.ui.WebDriverWait;
import org.testng.Assert;
import org.testng.annotations.Test;
import java.time.Duration;

public class AdminFilterTest {

    @Test
    public void testFilterCriticalBugs() {
        WebDriver driver = new ChromeDriver();
        WebDriverWait wait = new WebDriverWait(driver, Duration.ofSeconds(10));

        driver.get("https://anvnacare.alwaysdata.net/login.php");
        driver.findElement(By.cssSelector("[data-testid='admin-tab-btn']")).click();
        driver.findElement(By.cssSelector("[data-testid='email-input']")).sendKeys("piyush@anvnacare.com");
        driver.findElement(By.cssSelector("[data-testid='password-input']")).sendKeys("admin@9986");
        driver.findElement(By.cssSelector("[data-testid='login-submit-btn']")).click();

        wait.until(ExpectedConditions.urlContains("admin/index.php"));
        driver.get("https://anvnacare.alwaysdata.net/admin/bug-reports.php");

        wait.until(ExpectedConditions.presenceOfElementLocated(By.cssSelector("[data-testid='admin-bug-table']")));
        Assert.assertTrue(driver.getCurrentUrl().contains("bug-reports.php"));
        driver.quit();
    }
}
    </pre>
</div>
