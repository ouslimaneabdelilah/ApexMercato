<?php

namespace App\Core\Database;

use App\Core\Database\DatabaseInterface;
use PDOException;
use PDO;
use Exception;

class MySQLDatabase implements DatabaseInterface {
    private string $host = "localhost";
    private string $dbname = "db_apex"; 
    private string $user  = "root";     
    private string $pass  = "";         
    private int $port     = 3306;       
    private ?PDO $pdo = null;

    public function connect(): PDO
    {
        if ($this->pdo) {
            return $this->pdo;
        }

        try {
            $dsn = "mysql:host={$this->host};port={$this->port};dbname={$this->dbname};charset=utf8mb4";
            
            $this->pdo = new PDO($dsn, $this->user, $this->pass);

            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_OBJ);

            return $this->pdo;

        } catch (PDOException $e) {
            throw new Exception("MySQL Connection Error: " . $e->getMessage());
        }
    }
}