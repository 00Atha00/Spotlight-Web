<?php
require __DIR__ . '/../config/database.php';

$sandi = $_ENV['ADMIN_PASSWORD'] ?? '';
if (strlen($sandi) < 8) exit("Isi ADMIN_PASSWORD di .env (minimal 8 karakter)\n");

db()->selectCollection('users')->updateOne(
    ['email' => 'admin@spotlite.test'],
    ['$set' => ['password_hash' => password_hash($sandi, PASSWORD_DEFAULT), 'role' => 'admin'],
     '$setOnInsert' => ['nama' => 'Admin Spotlite', 'no_hp' => '0800000000']],
    ['upsert' => true]
);
echo "Sandi admin sudah diganti.\n";
