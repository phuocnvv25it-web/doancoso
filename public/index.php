<?php
/**
 * DaNang PC - Front Controller (Public)
 */

// Let PHP's built-in server serve CSS, JavaScript, images, and uploads directly
// when this file is used as its router script.
if (PHP_SAPI === 'cli-server') {
    $requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
    if (is_string($requestPath) && $requestPath !== '/') {
        $relativePath = ltrim(str_replace(['/', '\\'], DIRECTORY_SEPARATOR, rawurldecode($requestPath)), DIRECTORY_SEPARATOR);
        $requestedFile = realpath(__DIR__ . DIRECTORY_SEPARATOR . $relativePath);
        $publicRoot = realpath(__DIR__);

        if (
            is_string($requestedFile)
            && is_string($publicRoot)
            && is_file($requestedFile)
            && str_starts_with(strtolower($requestedFile), strtolower($publicRoot . DIRECTORY_SEPARATOR))
        ) {
            return false;
        }
    }
}

require_once dirname(__DIR__) . '/app/bootstrap.php';

/** @var \App\Router $router */
$router = require dirname(__DIR__) . '/routes/web.php';

$router->dispatch();
