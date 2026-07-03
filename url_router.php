<?php
/**
 * Clean URL Router for IIS
 * Handles direct access to clean URLs (e.g., /about-us -> /about-us.php)
 * Called by IIS httpErrors when a 404 occurs
 */

// Get the original requested URL
$requestUri = isset($_SERVER['HTTP_X_ORIGINAL_URL']) 
    ? $_SERVER['HTTP_X_ORIGINAL_URL'] 
    : (isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : '');

// Parse the path and query string
$parsed = parse_url($requestUri);
$path = isset($parsed['path']) ? $parsed['path'] : '/';
$query = isset($parsed['query']) ? $parsed['query'] : '';

// Remove trailing slash
$path = rtrim($path, '/');

// Home page
if (empty($path) || $path === '/') {
    include __DIR__ . '/index.php';
    exit;
}

// If URL already has a file extension, it's a genuinely missing file
$ext = pathinfo($path, PATHINFO_EXTENSION);
if (!empty($ext)) {
    http_response_code(404);
    showNotFound();
    exit;
}

// Try appending .php to find the actual file
$phpFile = $_SERVER['DOCUMENT_ROOT'] . $path . '.php';

if (file_exists($phpFile)) {
    // Restore query string so the included file can access $_GET params
    if ($query) {
        parse_str($query, $params);
        $_GET = array_merge($_GET, $params);
        $_SERVER['QUERY_STRING'] = $query;
        $_SERVER['REQUEST_URI'] = $path . '.php?' . $query;
    } else {
        $_SERVER['REQUEST_URI'] = $path . '.php';
    }

    // Update server variables for the included script
    $_SERVER['SCRIPT_NAME'] = $path . '.php';
    $_SERVER['SCRIPT_FILENAME'] = $phpFile;
    $_SERVER['PHP_SELF'] = $path . '.php';
    
    // Change directory to the file's directory so relative includes inside it work correctly
    chdir(dirname($phpFile));
    
    include $phpFile;
    exit;
}

// File not found
http_response_code(404);
showNotFound();

function showNotFound() {
    echo '<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page Not Found | Digisofts</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: "Inter", sans-serif; display: flex; justify-content: center; align-items: center; min-height: 100vh; background: #f8fafc; color: #334155; }
        .wrap { text-align: center; padding: 3rem 2rem; }
        .code { font-size: 6rem; font-weight: 800; background: linear-gradient(135deg, #6366f1, #8b5cf6); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
        h1 { font-size: 1.5rem; font-weight: 700; margin: 0.5rem 0 1rem; }
        p { color: #64748b; margin-bottom: 2rem; }
        a { display: inline-block; padding: 0.85rem 2.5rem; background: #6366f1; color: white; text-decoration: none; border-radius: 0.75rem; font-weight: 600; transition: background 0.2s; }
        a:hover { background: #4f46e5; }
    </style>
</head>
<body>
    <div class="wrap">
        <div class="code">404</div>
        <h1>Page Not Found</h1>
        <p>The page you are looking for does not exist or has been moved.</p>
        <a href="/">Back to Home</a>
    </div>
</body>
</html>';
}
