<?php
require __DIR__ . '/../config/database.php';
date_default_timezone_set('Asia/Jakarta');

use MongoDB\BSON\UTCDateTime;

$db = db();

$sandiAdmin = $_ENV['ADMIN_PASSWORD'] ?? '';
if (strlen($sandiAdmin) < 8) exit("Isi ADMIN_PASSWORD (min. 8 karakter) di file .env\n");

// Hanya untuk pengembangan: kosongkan data lama
foreach (['users', 'concerts', 'orders', 'tickets'] as $nama) {
    $db->selectCollection($nama)->deleteMany([]);
}

// Index: mencegah email, slug, dan kode tiket ganda
$db->selectCollection('users')->createIndex(['email' => 1], ['unique' => true]);
$db->selectCollection('concerts')->createIndex(['slug' => 1], ['unique' => true]);
$db->selectCollection('tickets')->createIndex(['kode' => 1], ['unique' => true]);
$db->selectCollection('orders')->createIndex(['user_id' => 1]);

// Akun admin (hanya untuk pengembangan, ganti sandinya sebelum deploy)
$db->selectCollection('users')->insertOne([
    'nama'          => 'Admin Spotlite',
    'email'         => 'admin@spotlite.test',
    'no_hp'         => '081200000000',
    'password_hash' => password_hash($sandiAdmin, PASSWORD_DEFAULT),
    'role'          => 'admin',
    'dibuat_pada'   => new UTCDateTime(),
]);

// Data konser: artis, tur, kota, venue, tanggal, harga Festival, kuota [Festival, CAT 1, VIP],
//              penjualan dibuka?, latitude, longitude, nama file poster
$konser = [
    ['ENHYPEN',    'BLOOD SAGA',     'Jakarta',    'Nusantara Arena',  '2027-01-23 19:00', 850000, [420, 180, 35], true,  -6.2088, 106.8456, 'enhypen-blood-saga-jakarta.jpg'],
    ['NCT 127',    'NEO CITY',       'Bandung',    'Sasana Arena',     '2026-12-19 19:00', 750000, [300, 150, 30], true,  -6.9175, 107.6191, 'nct-127-neo-city-bandung.jpg'],
    ['EXO',        'PLANET TOUR',    'Surabaya',   'Gelora Dome',      '2027-01-10 19:00', 950000, [40, 20, 8],    true,  -7.2575, 112.7521, 'exo-planet-tour-surabaya.jpg'],
    ['TXT',        'ACT',            'Bali',       'Pantai Hall',      '2027-02-06 19:00', 800000, [350, 160, 30], true,  -8.6705, 115.2126, 'txt-act-bali.jpg'],
    ['SEVENTEEN',  'FOLLOW',         'Yogyakarta', 'Jogja Expo Arena', '2027-03-20 19:00', 900000, [400, 200, 40], false, -7.7956, 110.3695, 'seventeen-follow-yogyakarta.jpg'],
    ['aespa',      'SYNK',           'Medan',      'Medan Sport Arena','2027-04-04 19:00', 700000, [300, 150, 25], true,   3.5952,  98.6722, 'aespa-synk-medan.jpg'],
    ['NCT DREAM',  'THE DREAM SHOW', 'Jakarta',    'Nusantara Arena',  '2027-04-24 19:00', 780000, [420, 180, 35], true,  -6.2088, 106.8456, 'nct-dream-the-dream-show-jakarta.jpg'],
    ['Stray Kids', 'DOMINATE',       'Bandung',    'Sasana Arena',     '2027-05-15 19:00', 820000, [380, 170, 30], false, -6.9175, 107.6191, 'stray-kids-dominate-bandung.jpg'],
];

$namaKategori = ['Festival', 'CAT 1', 'VIP'];
$pengali      = [1, 1.4, 2.2];

foreach ($konser as [$artis, $tur, $kota, $venue, $tgl, $harga, $kuota, $dibuka, $lat, $lng, $poster]) {
    $slug = trim(strtolower(preg_replace('/[^a-z0-9]+/i', '-', "$artis $tur $kota")), '-');

    $kategori = [];
    foreach ($namaKategori as $i => $nama) {
        $kategori[] = [
            'nama'  => $nama,
            'harga' => (int) (round($harga * $pengali[$i] / 1000) * 1000),
            'kuota' => $kuota[$i],
        ];
    }

    $db->selectCollection('concerts')->insertOne([
        'slug'             => $slug,
        'artis'            => $artis,
        'judul'            => "$tur: " . strtoupper($kota),
        'tanggal'          => new UTCDateTime(strtotime($tgl) * 1000),
        'venue'            => $venue,
        'kota'             => $kota,
        'latitude'         => $lat,
        'longitude'        => $lng,
        'poster'           => $poster,
        'status_penjualan' => $dibuka ? 'dibuka' : 'segera',
        'kategori'         => $kategori,
        'deleted_at'       => null,
        'dibuat_pada'      => new UTCDateTime(),
    ]);
}

echo "Seed selesai: 1 admin dan " . count($konser) . " konser.\n";
require __DIR__ . '/atur-kursi.php';
