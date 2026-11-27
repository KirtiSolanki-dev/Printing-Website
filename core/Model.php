<?php
namespace Core;

use PDO;

/**
 * Indu Printers - Base Model
 */
abstract class Model
{
    protected PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }
}
