<?php
/* Validasi tiket untuk admin: tiket belum dipakai di atas, riwayat klaim di bawah. */
wajibHalaman('admin');
$e = fn($s) => htmlspecialchars((string) $s);
$wib = fn($d) => $d->toDateTime()->setTimezone(new DateTimeZone('Asia/Jakarta'))->format('d-m-Y H:i');
$nama = [];
foreach (db()->selectCollection('users')->find() as $u) $nama[(string) $u['_id']] = $u['nama'];
$pemilik = [];
foreach (db()->selectCollection('orders')->find(['status' => 'lunas']) as $o) $pemilik[(string) $o['_id']] = $nama[(string) $o['user_id']] ?? '-';
$tiket = db()->selectCollection('tickets');
$aktifList = $tiket->find(['status' => 'aktif'], ['sort' => ['_id' => -1]])->toArray();
$riwayat = $tiket->find(['status' => 'dipakai'], ['sort' => ['dipindai_pada' => -1]])->toArray();
$kolom = function ($t) use ($e, $pemilik) {
    return '<td><b>' . $e($t['kode']) . '</b></td><td>' . $e($pemilik[(string) $t['order_id']] ?? '-') . '</td><td>' . $e($t['konser'])
        . '</td><td>' . $e($t['kategori']) . (empty($t['kursi']) ? '' : ' ' . $e(labelKursi($t['kursi']))) . '</td>';
};
$judul = 'Validasi tiket';
$aktif = 'cek';
require __DIR__ . '/partials/header.php';
?>
<section class="page on"><div class="wrap"><h2 style="margin-top:24px">Tiket belum dipakai (<?= count($aktifList) ?>)</h2>
  <input class="field" id="saring" placeholder="Saring: kode, nama pelanggan, atau konser" oninput="document.querySelectorAll('#antre tr').forEach(r=>r.hidden=!r.textContent.toLowerCase().includes(this.value.toLowerCase()))">
  <div class="card" style="overflow-x:auto;margin-top:12px"><table>
    <thead><tr><th>Kode</th><th>Pelanggan</th><th>Event</th><th>Kursi</th><th>Aksi</th></tr></thead><tbody id="antre">
    <?php if (!$aktifList): ?><tr><td colspan="5">Tidak ada tiket yang menunggu diklaim.</td></tr><?php endif ?>
    <?php foreach ($aktifList as $t): ?><tr><?= $kolom($t) ?><td><button class="btn sm" onclick="klaimKode('<?= $e($t['kode']) ?>')">Klaim</button></td></tr><?php endforeach ?>
    </tbody></table></div>
  <h2 style="margin-top:32px">Riwayat klaim</h2>
  <div class="card" style="overflow-x:auto;margin-top:12px"><table>
    <thead><tr><th>Kode</th><th>Pelanggan</th><th>Event</th><th>Kursi</th><th>Waktu klaim</th></tr></thead><tbody>
    <?php if (!$riwayat): ?><tr><td colspan="5">Belum ada tiket yang diklaim.</td></tr><?php endif ?>
    <?php foreach ($riwayat as $t): ?><tr><?= $kolom($t) ?><td><?= $wib($t['dipindai_pada']) ?></td></tr><?php endforeach ?>
    </tbody></table></div>
</div></section>
<?php require __DIR__ . '/partials/footer.php'; ?>
<script>const klaimKode=kode=>coba(async()=>{await api('validasi','PATCH',{kode});location.reload()});</script>
</body></html>
