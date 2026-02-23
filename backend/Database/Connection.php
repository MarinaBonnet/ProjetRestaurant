<?php
namespace ProjetRestaurant\Database;

use PDO;
use PDOException;

class Connection {
    public static function get(): PDO {
        try {
            return new PDO(
                "mysql:host=" . getenv('DB_HOST') .
                ";dbname=" . getenv('DB_NAME').
                ";port=" . getenv('DB_PORT').
                ";charset=utf8mb4",
                getenv('DB_USER'),
                getenv('DB_PASS'),
                [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
            );
        } catch (PDOException $e) {
            die("Erreur de connexion : " . $e->getMessage());
        }
    }
}
