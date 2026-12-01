<?php

declare(strict_types=1);

namespace Library\Models;
use PDO;
use Library\Helpers\Database;

class Author
{
    private PDO $pdo;

    public function __construct(
        public private(set) ?int $id = null,
        public private(set) ?string $name = null,
        public private(set) ?string $biography = null
    ) {
        $this->pdo = Database::db();
    }

    /**
     * On récupère un auteur par son id
     * @param int $id L'identifiant du l'auteur
     */
    public function getAuthor(int $id): Author|false
    {
        $stmt = $this->pdo->prepare('SELECT * FROM `authors` WHERE `id` = ?');
        $stmt->setFetchMode(PDO::FETCH_CLASS | PDO::FETCH_PROPS_LATE, Author::class);
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    /**
     * On récupère les livres d'un auteur
     * @param int $authorId L'identifiant de l'auteur
     */
    public function getBooksAuthor(int $authorId): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT * FROM `books` WHERE `author_id` = ? ORDER BY `title` ASC'
        );
        $stmt->execute([$authorId]);
        return $stmt->fetchAll(PDO::FETCH_CLASS | PDO::FETCH_PROPS_LATE, Book::class);
    }
    public function __call(string $method, array $args): string
    {
        return "la mathode $method n'existe pas";
    }
}
