<?php
/* REST API: GET baca, POST buat, PUT ubah, PATCH ubah sebagian, DELETE hapus (soft delete). */
require __DIR__ . '/../app/auth.php';
use MongoDB\BSON\ObjectId;
use MongoDB\BSON\UTCDateTime;

function kirim(array $data, int $kode = 200): never
{
    http_response_code($kode);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}
function gagal(string $pesan, int $kode = 422): never { kirim(['error' => $pesan], $kode); }
/** Hanya menerima teks biasa: mencegah NoSQL injection seperti {"$ne": null}. */
function teks(string $k, int $min = 1, int $maks = 100): string
{
    global $in;
    $v = $in[$k] ?? null;
    if (!is_string($v) || mb_strlen(trim($v)) < $min || mb_strlen($v) > $maks) gagal("Isian $k tidak valid.");
    return trim($v);
}
function angka($v): int
{
    $n = filter_var($v, FILTER_VALIDATE_INT, ['options' => ['min_range' => 0, 'max_range' => 100000000]]);
    if ($n === false) gagal('Harga, kuota, dan jumlah harus bilangan bulat 0 atau lebih.');
    return $n;
}
function wajib(?string $role = null): array
{
    if (!me()) gagal('Silakan masuk dulu.', 401);
    if ($role && me()['role'] !== $role) gagal('Akses ditolak.', 403);
    return me();
}
function masuk($u): never
{
    session_regenerate_id(true);
    $_SESSION['user'] = ['id' => (string) $u['_id'], 'nama' => $u['nama'], 'email' => $u['email'], 'hp' => $u['no_hp'], 'role' => $u['role']];
    kirim(['user' => $_SESSION['user']]);
}
function oid(): ObjectId
{
    $id = $_GET['id'] ?? '';
    if (!is_string($id) || !preg_match('/^[a-f0-9]{24}$/', $id)) gagal('ID tidak valid.');
    return new ObjectId($id);
}
/** Data konser dari form admin. */
function dataKonser(): array
{
    global $in;
    $tgl = DateTime::createFromFormat('Y-m-d\TH:i', teks('tanggal'), new DateTimeZone('Asia/Jakarta'));
    if (!$tgl) gagal('Tanggal tidak valid.');
    $kat = [];
    foreach (['VIP', 'CAT 1', 'CAT 2'] as $i => $nama) {
        $kat[] = ['nama' => $nama, 'harga' => angka($in['harga'][$i] ?? null), 'kuota' => angka($in['kuota'][$i] ?? null)];
    }
    $kota = teks('kota');
    $peta = ['jakarta' => [-6.2088, 106.8456], 'bandung' => [-6.9175, 107.6191], 'surabaya' => [-7.2575, 112.7521],
             'bali' => [-8.6705, 115.2126], 'yogyakarta' => [-7.7956, 110.3695], 'medan' => [3.5952, 98.6722]];
    [$lat, $lng] = $peta[strtolower($kota)] ?? $peta['jakarta'];
    $d = ['artis' => teks('artis'), 'judul' => teks('judul'), 'kota' => $kota, 'venue' => teks('venue'),
          'tanggal' => new UTCDateTime($tgl->getTimestamp() * 1000), 'latitude' => $lat, 'longitude' => $lng,
          'status_penjualan' => ($in['status'] ?? '') === 'segera' ? 'segera' : 'dibuka', 'kategori' => $kat];
    if (!empty($in['foto'])) $d['poster'] = simpanFoto($in['foto']);
    return $d;
}
function simpanFoto($data): string
{
    $biner = is_string($data) ? base64_decode(substr(strstr($data, ',') ?: '', 1), true) : false;
    $info = $biner ? @getimagesizefromstring($biner) : false;
    $ext = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'][$info['mime'] ?? ''] ?? null;
    if (!$ext || strlen($biner) > 2_000_000) gagal('Foto harus JPG, PNG, atau WEBP, maksimal 2 MB.');
    $nama = bin2hex(random_bytes(8)) . ".$ext";
    if (file_put_contents(__DIR__ . "/assets/img/$nama", $biner) === false) gagal('Foto gagal disimpan.', 500);
    return $nama;
}

set_exception_handler(function (Throwable $e) {
    error_log($e->getMessage());
    gagal('Terjadi kesalahan server. Coba lagi.', 500);
});
$m = $_SERVER['REQUEST_METHOD'];
$in = [];
if ($m !== 'GET') {
    // Wajib JSON: form dari situs lain tidak bisa mengirim permintaan ini (CSRF)
    if (!str_starts_with($_SERVER['CONTENT_TYPE'] ?? '', 'application/json')) gagal('Format harus JSON.', 415);
    $in = json_decode(file_get_contents('php://input'), true) ?: [];
}
$users = db()->selectCollection('users');
$concerts = db()->selectCollection('concerts');
$orders = db()->selectCollection('orders');
$tickets = db()->selectCollection('tickets');
bersihkanPesanan();

switch ("$m " . ($_GET['a'] ?? '')) {
    case 'POST daftar':
        $email = strtolower(teks('email'));
        $hp = preg_replace('/\D/', '', teks('hp'));
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) gagal('Format email belum benar.');
        if (strlen($hp) < 10) gagal('Nomor HP minimal 10 digit.');
        $sandi = teks('sandi', 8, 72);
        if ($users->findOne(['email' => $email])) gagal('Email sudah terdaftar.', 409);
        $u = ['nama' => teks('nama'), 'email' => $email, 'no_hp' => $hp, 'role' => 'user',
              'password_hash' => password_hash($sandi, PASSWORD_DEFAULT), 'dibuat_pada' => new UTCDateTime()];
        $u['_id'] = $users->insertOne($u)->getInsertedId();
        masuk($u);

    case 'POST login':
        $u = $users->findOne(['email' => strtolower(teks('email'))]);
        if (!$u || !password_verify(teks('sandi', 1, 72), $u['password_hash'])) gagal('Email atau kata sandi salah.', 401);
        masuk($u);

    case 'POST logout':
        $_SESSION = [];
        session_destroy();
        kirim(['ok' => true]);

    case 'POST pesanan':
        $user = wajib('user');
        $k = $concerts->findOne(['slug' => teks('slug'), 'deleted_at' => null]);
        if (!$k || $k['status_penjualan'] === 'segera') gagal('Penjualan tiket belum dibuka.');
        if ($k['tanggal']->toDateTime()->getTimestamp() < time()) gagal('Konser ini sudah lewat.');
        $pilih = $in['kursi'] ?? null;
        if (!is_array($pilih) || count($pilih) < 1 || count($pilih) > 4 || $pilih !== array_filter($pilih, 'is_string')) gagal('Pilih 1 sampai 4 kursi.');
        $pilih = array_values(array_unique($pilih));
        $terisi = isset($k['kursi_terisi']) ? $k['kursi_terisi']->getArrayCopy() : [];
        $perKategori = [];
        foreach ($pilih as $id) {
            if (!preg_match('/^(VIP|CAT 1|CAT 2)-([1-9][0-9]{0,2})$/', $id, $x)) gagal('Kursi tidak valid.');
            $perKategori[$x[1]][] = $id;
        }
        $items = [];
        $batal = function () use (&$items, $k) {
            foreach ($items as $x) { ubahKuota($k['_id'], $x['kategori'], $x['jumlah']); lepasKursi($k['_id'], $x['kursi']); }
        };
        foreach ($k['kategori'] as $c) {
            $ids = $perKategori[$c['nama']] ?? [];
            if (!$ids) continue;
            $kapasitas = $c['kuota'] + count(preg_grep('/^' . $c['nama'] . '-/', $terisi));
            foreach ($ids as $id) if ((int) substr($id, strrpos($id, '-') + 1) > $kapasitas) { $batal(); gagal('Kursi tidak valid.'); }
            // Satu operasi atomik: gagal jika salah satu kursi sudah diambil orang lain
            $r = $concerts->updateOne(
                ['_id' => $k['_id'], 'kursi_terisi' => ['$nin' => $ids], 'kategori' => ['$elemMatch' => ['nama' => $c['nama'], 'kuota' => ['$gte' => count($ids)]]]],
                ['$inc' => ['kategori.$.kuota' => -count($ids)], '$push' => ['kursi_terisi' => ['$each' => $ids]]]);
            if (!$r->getModifiedCount()) { $batal(); gagal('Kursi sudah diambil. Muat ulang halaman.', 409); }
            $items[] = ['kategori' => $c['nama'], 'jumlah' => count($ids), 'harga' => $c['harga'], 'kursi' => $ids];
        }
        if (!$items) gagal('Kategori tiket tidak valid.');
        $total = 10000;
        foreach ($items as $x) $total += $x['jumlah'] * $x['harga'];
        $id = $orders->insertOne(['user_id' => new ObjectId($user['id']), 'concert_id' => $k['_id'],
            'konser' => $k['artis'] . ' - ' . $k['judul'], 'items' => $items, 'total' => $total, 'status' => 'menunggu',
            'batas_bayar' => new UTCDateTime((time() + 900) * 1000), 'dibuat_pada' => new UTCDateTime()])->getInsertedId();
        kirim(['id' => (string) $id], 201);

    case 'PATCH bayar':
        $user = wajib();
        $o = $orders->findOneAndUpdate(['_id' => oid(), 'user_id' => new ObjectId($user['id']), 'status' => 'menunggu'],
            ['$set' => ['status' => 'lunas', 'dibayar_pada' => new UTCDateTime()]]);
        if (!$o) gagal('Pesanan tidak bisa dibayar (sudah lunas atau kedaluwarsa).', 409);
        foreach ($o['items'] as $x) {
            for ($i = 0; $i < $x['jumlah']; $i++) {
                $kode = 'SPL-' . strtoupper(bin2hex(random_bytes(2)) . '-' . bin2hex(random_bytes(2)));
                $tickets->insertOne(['kode' => $kode, 'order_id' => $o['_id'], 'konser' => $o['konser'],
                    'kategori' => $x['kategori'], 'kursi' => $x['kursi'][$i] ?? '', 'status' => 'aktif', 'dipindai_pada' => null]);
            }
        }
        kirim(['ok' => true]);

    case 'GET cek':
    case 'PATCH validasi':
        if ($m === 'PATCH') wajib('admin');
        $kode = $m === 'GET' ? ($_GET['kode'] ?? '') : teks('kode');
        if (!is_string($kode) || $kode === '') gagal('Masukkan kode tiket.');
        $t = $tickets->findOne(['kode' => strtoupper(trim($kode))]);
        if (!$t) gagal('Tiket tidak ditemukan.', 404);
        $waktu = $t['dipindai_pada']?->toDateTime()->setTimezone(new DateTimeZone('Asia/Jakarta'))->format('d-m-Y H:i');
        if ($m === 'PATCH') {
            $r = $tickets->updateOne(['_id' => $t['_id'], 'status' => 'aktif'], ['$set' => ['status' => 'dipakai', 'dipindai_pada' => new UTCDateTime()]]);
            if (!$r->getModifiedCount()) gagal("Tiket sudah dipakai ($waktu).", 409);
            kirim(['pesan' => 'Tiket valid. Silakan masuk.']);
        }
        kirim(['status' => $t['status'], 'waktu' => $waktu, 'konser' => $t['konser'], 'kategori' => $t['kategori'], 'kursi' => empty($t['kursi']) ? '' : labelKursi($t['kursi'])]);

    case 'POST konser':
        wajib('admin');
        $d = dataKonser();
        $d['slug'] = trim(preg_replace('/[^a-z0-9]+/', '-', strtolower($d['artis'] . ' ' . $d['judul'] . ' ' . $d['kota'])), '-');
        if ($concerts->findOne(['slug' => $d['slug']])) gagal('Konser ini sudah ada.', 409);
        $concerts->insertOne($d + ['poster' => '', 'deleted_at' => null, 'dibuat_pada' => new UTCDateTime()]);
        kirim(['ok' => true], 201);

    case 'PUT konser':
        wajib('admin');
        $concerts->updateOne(['_id' => oid()], ['$set' => dataKonser()]);
        kirim(['ok' => true]);

    case 'DELETE konser':   // soft delete
    case 'PATCH konser':    // pulihkan
        wajib('admin');
        $concerts->updateOne(['_id' => oid()], ['$set' => ['deleted_at' => $m === 'DELETE' ? new UTCDateTime() : null]]);
        kirim(['ok' => true]);
}
gagal('Alamat tidak ditemukan.', 404);
