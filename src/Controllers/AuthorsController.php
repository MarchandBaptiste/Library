<?php

declare(strict_types=1);

namespace Library\Controllers;
use Library\Models\Book;
use Library\Models\Author;
use function Library\Utils\renderViews;

class AuthorsController
{
    public function __construct(
        private Author $authorModel = new Author(),
    ) {}

    /**
     * Page d'un auteur et de ses livres
     */
    public function author_ctrl(): void
    {
        $author_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

        if (!$author_id || $author_id < 1) {
            http_response_code(400);
            die("Vous devez définir un paramètre id valide dans l'url");
        }

        $author = $this->authorModel->getAuthor($author_id);

        if (!$author) {
            http_response_code(404);
            die('Aucun auteur trouvé avec cet id.');
        }

        $books = $this->authorModel->getBooksAuthor($author_id);

        $title = $author->name;
        $heading = $author->name;

        renderViews("authors/author", compact('title', 'heading', 'books', 'author'));
    }
}
