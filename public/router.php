<?php

/**
 * Laravel Router for PHP Built-in Server
 * 
 * This router ensures all requests are routed through Laravel,
 * even if physical directories exist with the same name as routes.
 */

$uri = urldecode(
    parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH)
);

// Handle routes that might conflict with physical directories
$routeConflicts = ['/downloads'];

// Check if this is a route that conflicts with a physical directory
foreach ($routeConflicts as $route) {
    // Exact match or starts with the route path
    if ($uri === $route || strpos($uri, $route . '/') === 0) {
        // Always route through Laravel for these paths
        $_SERVER['SCRIPT_NAME'] = '/index.php';
        require_once __DIR__ . '/index.php';
        return false;
    }
}

// If the URI matches a real file (not a directory), serve it directly
if ($uri !== '/' && file_exists(__DIR__ . $uri)) {
    if (!is_dir(__DIR__ . $uri)) {
        // It's a file, serve it
        return false;
    }
    // It's a directory - check if it should be routed or served
    // If directory listing is disabled, route through Laravel
    if (!file_exists(__DIR__ . $uri . '/index.php') && !file_exists(__DIR__ . $uri . '/index.html')) {
        $_SERVER['SCRIPT_NAME'] = '/index.php';
        require_once __DIR__ . '/index.php';
        return false;
    }
}

// For all other requests, route through Laravel
$_SERVER['SCRIPT_NAME'] = '/index.php';
require_once __DIR__ . '/index.php';
return false;
