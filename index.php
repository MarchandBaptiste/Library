<?php

declare(strict_types=1);
require_once __DIR__ . '/config/constants.php';
require DOCUMENT_ROOT . '/vendor/autoload.php';

$adresse = $_SERVER['REQUEST_URI'] ?? '/';
$path = parse_url($adresse, PHP_URL_PATH) ?: '/';
$segments = array_values(array_filter(
    explode('/', trim($path, '/')),
    static fn(string $segment): bool => $segment !== ''
));
$data = empty($segments) ? ['books', 'index'] : $segments;
var_dump($data);
$controllerName = 'Library\\Controllers\\'.$data[0].'Controller';
$methodeName = $data[1];
try{
    (new $controllerName)->$methodeName();
}
catch (error){
    echo 'error';
}