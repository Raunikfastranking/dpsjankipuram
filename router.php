<?php
// Dev server router: emulates .htaccess rewrite rules for `php -S`

$uri  = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$path = rtrim($uri, '/');
$docroot = __DIR__;
$file = realpath($docroot . $path);

// Serve real files/directories directly (assets, css, js, images, pdf, apk)
if ($path !== '' && $file !== false && is_file($file) && !preg_match('/\.php$/i', $file)) {
    return false;
}

// Friendly routes
if (preg_match('#^/home$#i', $path)) {
    require $docroot . '/index.php';
    return true;
}
if (preg_match('#^/blog/([A-Za-z0-9-]+)$#i', $path, $m)) {
    $_GET['slug'] = $m[1];
    require $docroot . '/detail.php';
    return true;
}
if (preg_match('#^/view/([A-Za-z0-9-]+)$#i', $path, $m)) {
    $_GET['slug'] = $m[1];
    require $docroot . '/detail-view.php';
    return true;
}

// Clean URL -> .php file (e.g. /about-us -> /about-us.php)
if ($path === '' || $path === '/index') {
    require $docroot . '/index.php';
    return true;
}
if ($file !== false && is_file($file) && preg_match('/\.php$/i', $file)) {
    require $file;
    return true;
}
$phpFile = $docroot . $path . '.php';
if (is_file($phpFile)) {
    require $phpFile;
    return true;
}

// Fallback: 404 page
http_response_code(404);
if (is_file($docroot . '/404.php')) {
    require $docroot . '/404.php';
} else {
    echo '404 Not Found';
}
return true;
