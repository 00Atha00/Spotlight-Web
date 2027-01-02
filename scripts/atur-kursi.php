<?php
/* Ubah kategori semua konser menjadi VIP, CAT 1, CAT 2 dengan jumlah kursi sesuai denah. Akun dan tiket tidak dihapus. */
require_once __DIR__ . '/../config/database.php';
$col = db()->selectCollection('concerts');
foreach ($col->find() as $k) {
    $lama = [];
    foreach ($k['kategori'] as $c) $lama[$c['nama']] = $c['harga'];
    if (isset($lama['CAT 2'])) continue; // sudah diubah
    $col->updateOne(['_id' => $k['_id']], ['$set' => ['kursi_terisi' => [], 'kategori' => [
        ['nama' => 'VIP', 'harga' => $lama['VIP'], 'kuota' => 20],
        ['nama' => 'CAT 1', 'harga' => $lama['CAT 1'], 'kuota' => 30],
        ['nama' => 'CAT 2', 'harga' => $lama['Festival'], 'kuota' => 40],
    ]]]);
}
echo "Denah kursi siap.\n";
