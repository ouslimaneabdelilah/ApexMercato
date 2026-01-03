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

    public function connect(): PDO
    {
        try {
            $dsn = "mysql:host={$this->host};port={$this->port};dbname={$this->dbname};charset=utf8mb4";
            
            $pdo = new PDO($dsn, $this->user, $this->pass);

            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_OBJ);

            return $pdo;

        } catch (PDOException $e) {
            throw new Exception("MySQL Connection Error: " . $e->getMessage());
        }
    }
}