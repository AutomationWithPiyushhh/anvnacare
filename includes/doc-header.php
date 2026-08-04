<?php
if (!defined('DOCS_PORTAL')) {
    exit('Direct access not permitted.');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- SEO Meta Tags -->
    <title><?= htmlspecialchars($metaTitle ?? 'ANVNA Care Documentation Portal') ?></title>
    <meta name="description" content="<?= htmlspecialchars($metaDescription ?? 'Complete system architecture, API Swagger documentation, and QA testing guides for ANVNA Care Healthcare Management Platform.') ?>">
    <link rel="canonical" href="<?= htmlspecialchars($canonicalUrl ?? 'https://anvnacare.alwaysdata.net/docs/' . ($currentPageKey ?? 'introduction')) ?>">
    
    <!-- Open Graph / Social Media -->
    <meta property="og:type" content="article">
    <meta property="og:title" content="<?= htmlspecialchars($metaTitle ?? 'ANVNA Care Documentation Portal') ?>">
    <meta property="og:description" content="<?= htmlspecialchars($metaDescription ?? 'Enterprise documentation and interactive REST API testing suite for ANVNA Care.') ?>">
    <meta property="og:url" content="<?= htmlspecialchars($canonicalUrl ?? 'https://anvnacare.alwaysdata.net/docs/' . ($currentPageKey ?? 'introduction')) ?>">
    <meta property="og:site_name" content="ANVNA Care Docs">

    <!-- Favicon & Styles -->
    <link rel="icon" type="image/svg+xml" href="/assets/images/logo.svg">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swagger-ui-dist@5.9.0/swagger-ui.css" />

    <style>
        :root {
            --font-main: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
            --font-mono: 'JetBrains Mono', monospace;
            --primary: #0a6c42;
            --primary-dark: #074e30;
            --sidebar-width: 280px;
            --toc-width: 240px;
            --bg-body: #f8fafc;
            --border-color: #e2e8f0;
        }

        body {
            font-family: var(--font-main);
            background-color: var(--bg-body);
            color: #1e293b;
            overflow-x: hidden;
            font-size: 0.95rem;
            line-height: 1.6;
        }

        /* Top Header Navbar */
        .doc-header {
            height: 64px;
            background: #ffffff;
            border-bottom: 1px solid var(--border-color);
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1040;
            padding: 0 1.5rem;
        }
        .brand-logo-text {
            font-weight: 800;
            font-size: 1.2rem;
            color: #0f172a;
            letter-spacing: -0.02em;
        }
        .doc-search-box {
            position: relative;
            max-width: 380px;
            width: 100%;
        }
        .doc-search-box input {
            background: #f1f5f9;
            border: 1px solid transparent;
            border-radius: 8px;
            padding: 7px 12px 7px 36px;
            font-size: 0.88rem;
            transition: all 0.2s ease;
        }
        .doc-search-box input:focus {
            background: #ffffff;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(10, 108, 66, 0.15);
        }
        .doc-search-box i {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #64748b;
        }
        .kbd-shortcut {
            background: #e2e8f0;
            border-radius: 4px;
            padding: 2px 6px;
            font-size: 0.72rem;
            font-weight: 600;
            color: #475569;
            font-family: var(--font-mono);
        }

        /* Left Navigation Sidebar */
        .doc-sidebar {
            width: var(--sidebar-width);
            position: fixed;
            top: 64px;
            bottom: 0;
            left: 0;
            background: #ffffff;
            border-right: 1px solid var(--border-color);
            overflow-y: auto;
            padding: 1.5rem 1rem;
            z-index: 1030;
        }
        .nav-category-title {
            font-size: 0.75rem;
            text-transform: uppercase;
            font-weight: 800;
            color: #94a3b8;
            letter-spacing: 0.06em;
            margin: 1.25rem 0 0.5rem 0.75rem;
        }
        .nav-category-title:first-child {
            margin-top: 0;
        }
        .doc-nav-link {
            display: flex;
            align-items: center;
            padding: 7px 12px;
            color: #475569;
            font-weight: 500;
            font-size: 0.88rem;
            border-radius: 6px;
            text-decoration: none;
            transition: all 0.15s ease;
            margin-bottom: 2px;
        }
        .doc-nav-link:hover {
            color: var(--primary);
            background: #f0fdf4;
        }
        .doc-nav-link.active {
            color: var(--primary);
            background: #dcfce7;
            font-weight: 700;
        }

        /* Right Table of Contents Sidebar */
        .doc-toc {
            width: var(--toc-width);
            position: fixed;
            top: 64px;
            bottom: 0;
            right: 0;
            background: transparent;
            overflow-y: auto;
            padding: 2rem 1.25rem;
            z-index: 1020;
        }
        .toc-title {
            font-size: 0.8rem;
            font-weight: 700;
            text-transform: uppercase;
            color: #0f172a;
            letter-spacing: 0.04em;
            margin-bottom: 0.75rem;
        }
        .toc-link {
            display: block;
            font-size: 0.82rem;
            color: #64748b;
            text-decoration: none;
            padding: 3px 0 3px 12px;
            border-left: 2px solid #e2e8f0;
            transition: all 0.15s ease;
        }
        .toc-link:hover, .toc-link.active {
            color: var(--primary);
            border-left-color: var(--primary);
            font-weight: 600;
        }

        /* Main Content Container */
        .doc-main-content {
            margin-top: 64px;
            margin-left: var(--sidebar-width);
            margin-right: var(--toc-width);
            padding: 3rem 4rem;
            max-width: 1040px;
        }

        /* Breadcrumb Bar */
        .doc-breadcrumb {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 0.85rem;
            color: #64748b;
            margin-bottom: 1.5rem;
            font-weight: 500;
        }
        .doc-breadcrumb a {
            color: #64748b;
            text-decoration: none;
        }
        .doc-breadcrumb a:hover {
            color: var(--primary);
        }
        .doc-breadcrumb .separator {
            font-size: 0.75rem;
            color: #cbd5e1;
        }

        /* Markdown Typography & Blocks */
        h1.doc-title {
            font-size: 2.3rem;
            font-weight: 800;
            letter-spacing: -0.03em;
            color: #0f172a;
            margin-bottom: 1rem;
        }
        h2.doc-heading {
            font-size: 1.55rem;
            font-weight: 700;
            color: #0f172a;
            margin-top: 2.5rem;
            margin-bottom: 1rem;
            padding-bottom: 0.5rem;
            border-bottom: 1px solid var(--border-color);
            scroll-margin-top: 80px;
        }
        h3.doc-subheading {
            font-size: 1.18rem;
            font-weight: 600;
            color: #1e293b;
            margin-top: 1.75rem;
            margin-bottom: 0.75rem;
            scroll-margin-top: 80px;
        }
        code {
            font-family: var(--font-mono);
            background: #f1f5f9;
            color: #0f172a;
            padding: 2px 6px;
            border-radius: 4px;
            font-size: 0.88em;
        }
        pre code {
            background: transparent;
            padding: 0;
            color: inherit;
        }
        .code-block-wrapper {
            background: #0f172a;
            color: #f8fafc;
            border-radius: 10px;
            padding: 1.25rem;
            margin: 1.25rem 0;
            font-family: var(--font-mono);
            font-size: 0.85rem;
            overflow-x: auto;
            position: relative;
        }
        .code-block-wrapper .copy-btn {
            position: absolute;
            top: 10px;
            right: 10px;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: #94a3b8;
            font-size: 0.75rem;
            padding: 4px 8px;
            border-radius: 6px;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        .code-block-wrapper .copy-btn:hover {
            background: rgba(255, 255, 255, 0.2);
            color: white;
        }

        /* GitHub-style Alerts */
        .doc-alert {
            border-radius: 10px;
            padding: 1rem 1.25rem;
            margin: 1.25rem 0;
            border-left: 4px solid;
            font-size: 0.92rem;
        }
        .doc-alert-note { background: #f0f9ff; border-color: #0284c7; color: #0369a1; }
        .doc-alert-tip { background: #f0fdf4; border-color: #16a34a; color: #15803d; }
        .doc-alert-important { background: #fefce8; border-color: #ca8a04; color: #a16207; }
        .doc-alert-warning { background: #fff7ed; border-color: #ea580c; color: #c2410c; }

        /* Tables */
        .doc-table {
            width: 100%;
            margin: 1.5rem 0;
            border-collapse: separate;
            border-spacing: 0;
            border: 1px solid var(--border-color);
            border-radius: 10px;
            overflow: hidden;
        }
        .doc-table th {
            background: #f8fafc;
            padding: 10px 16px;
            font-weight: 700;
            font-size: 0.85rem;
            color: #475569;
            text-transform: uppercase;
            letter-spacing: 0.03em;
            border-bottom: 1px solid var(--border-color);
        }
        .doc-table td {
            padding: 12px 16px;
            border-bottom: 1px solid var(--border-color);
            font-size: 0.9rem;
            vertical-align: middle;
        }
        .doc-table tr:last-child td {
            border-bottom: none;
        }
        .doc-table tr:hover td {
            background: #f8fafc;
        }

        /* Next / Prev Navigation Buttons */
        .doc-page-nav {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-top: 3.5rem;
            padding-top: 1.5rem;
            border-top: 1px solid var(--border-color);
        }
        .doc-nav-btn {
            display: flex;
            flex-direction: column;
            padding: 10px 16px;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            text-decoration: none;
            color: #1e293b;
            transition: all 0.2s ease;
            max-width: 240px;
            width: 100%;
            background: #ffffff;
        }
        .doc-nav-btn:hover {
            border-color: var(--primary);
            background: #f0fdf4;
            color: var(--primary);
        }
        .doc-nav-btn .subtext {
            font-size: 0.75rem;
            text-transform: uppercase;
            font-weight: 700;
            color: #94a3b8;
        }
        .doc-nav-btn .title {
            font-size: 0.95rem;
            font-weight: 700;
            margin-top: 2px;
        }

        @media (max-width: 1200px) {
            .doc-toc { display: none; }
            .doc-main-content { margin-right: 0; }
        }
        @media (max-width: 768px) {
            .doc-sidebar { display: none; }
            .doc-main-content { margin-left: 0; padding: 2rem 1.5rem; }
        }
    </style>
</head>
<body>
