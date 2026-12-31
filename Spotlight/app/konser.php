<?php
require_once __DIR__ . '/../config/database.php';

/** Ambil konser yang belum di-soft-delete, urut tanggal, dalam bentuk siap tampil. */
function daftarKonser(): array
{
    static $hasil = null;
    if ($hasil !== null) return $hasil;

    $bulan = ['JAN','FEB','MAR','APR','MEI','JUN','JUL','AGU','SEP','OKT','NOV','DES'];
    $hari  = ['Min','Sen','Sel','Rab','Kam','Jum','Sab'];
    $warna = ['#FF9CF5', '#D400FF', '#8B3FD0'];
    $hasil = [];

    foreach (db()->selectCollection('concerts')->find(['deleted_at' => null], ['sort' => ['tanggal' => 1]]) as $i => $k) {
        $t = $k['tanggal']->toDateTime()->setTimezone(new DateTimeZone('Asia/Jakarta'));
        $bln = $bulan[$t->format('n') - 1];
        $kategori = [];
        foreach ($k['kategori'] as $c) {
            $kategori[] = ['k' => $c['nama'], 'h' => $c['harga'], 's' => $c['kuota']];
        }
        $sisa = array_sum(array_column($kategori, 's'));
        [$status, $kelas] = $k['status_penjualan'] === 'segera' ? ['Segera dibuka', 'b-soon']
            : ($sisa <= 100 ? ['Sisa sedikit', 'b-warn'] : ['Tersedia', 'b-ok']);
        $gambar = __DIR__ . '/../public/assets/img/' . $k['poster'];

        // Teks di-escape karena ditampilkan lewat innerHTML
        $hasil[] = [
            'id' => $k['slug'], 'a' => htmlspecialchars($k['artis']), 'n' => htmlspecialchars($k['judul']),
            'tour' => htmlspecialchars(explode(':', $k['judul'])[0]), 'y' => htmlspecialchars(strtoupper($k['kota'])) . ' ' . $t->format('Y'),
            'date' => $hari[$t->format('w')] . ', ' . $t->format('j') . ' ' . ucfirst(strtolower($bln)) . ' ' . $t->format('Y'),
            'mon' => $bln, 'day' => $t->format('d'),
            'venue' => htmlspecialchars($k['venue']), 'city' => htmlspecialchars($k['kota']),
            'lat' => $k['latitude'], 'lng' => $k['longitude'], 'kat' => $kategori,
            'price' => min(array_column($kategori, 'h')), 'st' => $status, 'bc' => $kelas,
            't' => $warna[$i % 3],
            'img' => is_file($gambar) ? '/assets/img/' . rawurlencode($k['poster']) : null,
        ];
    }
    return $hasil;
}
