<?php
require_once __DIR__ . '/../config/database.php';
session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
session_start();

use MongoDB\BSON\UTCDateTime;

function me(): ?array { return $_SESSION['user'] ?? null; }

/** Lindungi halaman: belum login atau salah role dialihkan. */
function wajibHalaman(?string $role = null): void
{
    if (!me()) { header('Location: /login.php'); exit; }
    if ($role && me()['role'] !== $role) { http_response_code(403); exit('Akses ditolak.'); }
}

/** Pesanan lewat batas bayar jadi kedaluwarsa dan kuotanya dikembalikan. */
function bersihkanPesanan(): void
{
    $orders = db()->selectCollection('orders');
    while ($o = $orders->findOneAndUpdate(
        ['status' => 'menunggu', 'batas_bayar' => ['$lt' => new UTCDateTime()]],
        ['$set' => ['status' => 'kedaluwarsa']]
    )) {
        foreach ($o['items'] as $i) {
            if (ubahKuota($o['concert_id'], $i['kategori'], $i['jumlah'])) lepasKursi($o['concert_id'], $i['kursi'] ?? []);
        }
    }
}

/** Tambah/kurangi kuota secara atomik. Pengurangan gagal jika kuota tidak cukup. */
function ubahKuota($concertId, string $nama, int $n): bool
{
    $filter = ['nama' => $nama];
    if ($n < 0) $filter['kuota'] = ['$gte' => -$n];
    return db()->selectCollection('concerts')->updateOne(
        ['_id' => $concertId, 'kategori' => ['$elemMatch' => $filter]],
        ['$inc' => ['kategori.$.kuota' => $n]]
    )->getModifiedCount() === 1;
}

/** Tag gambar poster konser untuk Checkout dan Pesanan; kosong jika fotonya belum ada. */
function fotoKonser($concertId): string
{
    $k = db()->selectCollection('concerts')->findOne(['_id' => $concertId]);
    $file = $k['poster'] ?? '';
    if (!$file || !is_file(__DIR__ . "/../public/assets/img/$file")) return '';
    return '<img src="/assets/img/' . rawurlencode($file) . '" alt="Poster" width="90" height="120" style="object-fit:cover;border-radius:12px;flex:none">';
}

function lepasKursi($concertId, $kursi): void
{
    db()->selectCollection('concerts')->updateOne(['_id' => $concertId], ['$pull' => ['kursi_terisi' => ['$in' => [...$kursi]]]]);
}

/** "CAT 1-12" ditampilkan sebagai "B2" (10 kursi per baris). */
function labelKursi(string $id): string
{
    $n = (int) substr($id, strrpos($id, '-') + 1) - 1;
    return chr(65 + intdiv($n, 10)) . ($n % 10 + 1);
}
