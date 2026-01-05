<?php
use App\Core\Database\MySQLDatabase;
return [
    'default' => 'mysql',
    'connections' => [
        'mysql' => [
            'class' => MySQLDatabase::class,
            'host' => 'localhost',
            'dbname' => 'db_apex',
            'user' => 'root',
            'pass' => ''
        ],
    ]
];