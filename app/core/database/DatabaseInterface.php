<?php 
namespace App\Core\Database;
use PDO;
interface DatabaseInterface{
    public function connect():PDO;
}