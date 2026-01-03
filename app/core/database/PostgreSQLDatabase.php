<?php

namespace App\Core\Database;
use App\Core\Database\DatabaseInterface;
use PDOException;
use PDO;
class PostgreSQLDatabase implements DatabaseInterface{
    private string $host = "localhost";
    private string $dbname = "apx_db";
    private string $user  = "postgres";
    private string $pass = "admin";
    private int $port = 5432;
    public function connect(): PDO
    {
        try{
            $dsn = "pgsql:host={$this->host};port={$this->port};dbname={$this->dbname}";
            $pdo = new PDO($dsn,$this->user,$this->pass);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
            return $pdo;
        }catch(PDOException $e){
            throw new \Exception("Error in connection in data base" . $e->getMessage());
        }
    }
}