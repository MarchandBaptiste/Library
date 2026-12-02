<?php

declare(strict_types=1);
require_once __DIR__ . '/config/constants.php';
require DOCUMENT_ROOT . '/vendor/autoload.php';

$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$segments = array_values(array_filter(explode('/', trim($path, '/'))));
$controllerName = 'Library\\Controllers\\' . ucfirst($segments[0] ?? 'books') . 'Controller';
$methodName = $segments[1] ?? 'index';
try {
    $controller = new $controllerName();

    if (!is_callable([$controller, $methodName])) {
        http_response_code(404);
        \Library\Utils\ViewsUtils::renderViews('404', [
            'title'   => 'Page introuvable',
            'heading' => 'Erreur 404',
        ]);
        exit;
    }

    $controller->$methodName();
} catch (Throwable $e) {
    http_response_code(404);
    \Library\Utils\ViewsUtils::renderViews('404', [
        'title'   => 'Page introuvable',
        'heading' => 'Erreur 404',
    ]);
    exit;
}
