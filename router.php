<?php
/**
 * Router untuk PHP built-in development server:
 * php -S localhost:8000 router.php
 */
$uri = urldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '/');

if (preg_match('#^/(css|js|images)/(.*)$#', $uri, $matches)) {
    $file = __DIR__ . '/public/' . $matches[1] . '/' . $matches[2];
    if (is_file($file)) {
        $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
        $mimeTypes = [
            'css'  => 'text/css; charset=utf-8',
            'js'   => 'application/javascript; charset=utf-8',
            'png'  => 'image/png',
            'jpg'  => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'webp' => 'image/webp',
            'svg'  => 'image/svg+xml',
        ];
        if (isset($mimeTypes[$ext])) {
            header('Content-Type: ' . $mimeTypes[$ext]);
        }
        readfile($file);
        exit;
    }
}

if ($uri === '/favicon.svg' && is_file(__DIR__ . '/public/favicon.svg')) {
    header('Content-Type: image/svg+xml');
    readfile(__DIR__ . '/public/favicon.svg');
    exit;
}

require __DIR__ . '/api/index.php';
