<?php

declare(strict_types=1);
define('DOCUMENT_ROOT', $_SERVER['DOCUMENT_ROOT']);
require DOCUMENT_ROOT . '/vendor/autoload.php';
require_once DOCUMENT_ROOT . '/src/Utils/viewsUtils.php';

use Library\Controllers\BooksController;
use Library\Controllers\AuthorsController;

$bookController = new BooksController();
$authorController = new AuthorsController();

$page = $_GET['page'] ?? '';

match ($page) {
    '', 'home' => $bookController->list_ctrl(),
    'book' => $bookController->book_ctrl(),
    'author' => $authorController->author_ctrl(),
    'delete' => $bookController->delete_ctrl(),
    default => $bookController->list_ctrl(),
};
