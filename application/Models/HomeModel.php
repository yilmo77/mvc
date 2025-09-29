<?php
declare(strict_types=1);

namespace MVC\Models;

use MVC\Core\Database;
use PDO;

/**
 * Song model for database operations
 */
class HomeModel
{
    private Database $db;

    /**
     * @param Database $db Database instance
     */
    public function __construct(Database $db)
    {
        $this->db = $db;
    }

    /**
     * Get all infos from database
     * @return array
     */
    public function getAll(): array
    {
        $sql = "SELECT id, name, text, link FROM blog";
        $stmt = $this->db->getPdo()->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}