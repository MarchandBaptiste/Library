<?php

// Configuration
require_once __DIR__ . '/config/constants.php';

// Connexion à la base de données
require_once DOCUMENT_ROOT . '/helpers/db_connect.php';
$pdo = db();

// Modèles
require_once DOCUMENT_ROOT . '/models/book.php';
require_once DOCUMENT_ROOT . '/models/author.php';

// Utils
require_once DOCUMENT_ROOT . "/utils/viewsUtils.php";

// Contrôleurs
require_once DOCUMENT_ROOT . '/controllers/books.php';
require_once DOCUMENT_ROOT . '/controllers/authors.php';

$bookController = new BookController();
$authorController = new AuthorController();

// Paramètre de routage
$page = $_GET['page'] ?? '';

// Routeur
match ($page) {
    '', 'home' => $bookController->list_ctrl(),
    'book' => $bookController->book_ctrl(),
    'author' => $authorController->author_ctrl(),
    'delete' => $bookController->delete_ctrl(),
    default => $bookController->list_ctrl(),
};
