<?php
require_once __DIR__ . '/../vendor/autoload.php';

Dotenv\Dotenv::createImmutable(__DIR__ . '/..')->safeLoad();

function db(): MongoDB\Database
{
    static $db = null;
    if ($db === null) {
        $client = new MongoDB\Client($_ENV['MONGO_URI']);
        $db = $client->selectDatabase($_ENV['DB_NAME']);
    }
    return $db;
}