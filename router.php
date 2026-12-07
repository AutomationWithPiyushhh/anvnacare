<?php
// PHP Built-in Server Router for ANVNA Care

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$file = __DIR__ . $uri;

// If static asset exists, serve it
if ($uri !== '/' && file_exists($file) && !is_dir($file)) {
    return false;
}

// Check if .php extension exists (e.g., /register -> register.php)
if (file_exists($file . '.php') && !is_dir($file . '.php')) {
    require $file . '.php';
    return true;
}

// If root path
if ($uri === '/' || $uri === '/index') {
    require __DIR__ . '/index.php';
    return true;
}

// Fallback to custom 404 page
require __DIR__ . '/404.php';
return true;
