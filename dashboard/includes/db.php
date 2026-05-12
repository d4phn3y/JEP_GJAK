<?php

include __DIR__ . "/../../vendor/autoload.php";


use Dcblogdev\PdoWrapper\Database;


$options = [
    'database' => 'blooddonation',
    'type' => 'mysql',
    'charset' => 'utf8mb4',
    'host' => 'localhost',
    'port' => '3306',
    'username' => 'root',
    'password' => ''
];

$db = new Database($options);