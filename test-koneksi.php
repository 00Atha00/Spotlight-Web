<?php
require __DIR__ . '/vendor/autoload.php';

Dotenv\Dotenv::createImmutable(__DIR__)->load();

try {
    $client = new MongoDB\Client($_ENV['MONGO_URI']);
    $client->selectDatabase('admin')->command(['ping' => 1]);
    echo "Terhubung ke MongoDB. Database: " . htmlspecialchars($_ENV['DB_NAME']);
} catch (Throwable $e) {
    echo "Gagal terhubung: " . htmlspecialchars($e->getMessage());
}
