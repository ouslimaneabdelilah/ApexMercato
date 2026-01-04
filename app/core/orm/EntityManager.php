<?php

use App\Core\Database\DatabaseInterface;

class EntityManager{
    public function __construct(private DatabaseInterface $db)
    {
        
    }

    public function save(){
    }
}