<?php

declare(strict_types=1);

namespace Library\Helpers;

use PDO;
use PDOException;

class Database
{
    private static ?PDO $instance = null;

    public static function db(): PDO
    {
        if (self::$instance === null) {
            try {
                self::$instance = new PDO(
                    'sqlite:' . __DIR__ . '/../../database/database.sqlite',
                    null,
                    null,
                    [
                        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    ]
                );
            } catch (PDOException $error) {
                var_dump($error);
                die;
            }
        }
        return self::$instance;
    }
}
