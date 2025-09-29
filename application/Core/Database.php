<?php

declare(strict_types=1);

namespace MVC\Core;

use PDO;
use PDOException;

/**
 * Database connection management using PDO
 */
class Database
{
    private static ?Database $instance = null;
    private PDO $pdo;

    /**
     * Initialize database connection
     */
    private function __construct()
    {
        $config = new Config(__DIR__ . '/../config/config.php');
        try {
            $this->pdo = new PDO(
                "mysql:host={$config->get('db.host')};dbname={$config->get('db.database')};charset=utf8mb4",
                $config->get('db.username'),
                $config->get('db.password'),
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_OBJ,
                    PDO::ATTR_EMULATE_PREPARES => false
                ]
            );
        } catch (PDOException $e) {
            exit('Database connection failed: ' . $e->getMessage());
        }
    }

    /**
     * Get singleton instance of Database
     * @return self
     */
    public static function getInstance(): self
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Get PDO instance
     * @return PDO
     */
    public function getPdo(): PDO
    {
        return $this->pdo;
    }
}