<?php
/* Riwayat pelanggan dan penjualan per event (khusus admin). Dipanggil dari pesanan.php. */
wajibHalaman('admin');
$rp = fn($n) => 'Rp' . number_format($n, 0, ',', '.');
$e = fn($s) => htmlspecialchars((string) $s);
$wib = fn($d) => $d->toDateTime()->setTimezone(new DateTimeZone('Asia/Jakarta'));
$orders = db()->selectCollection('orders')->find([], ['sort' => ['dibuat_pada' => -1]])->toArray();
$pembeli = [];
foreach (db()->selectCollection('users')->find() as $u) $pembeli[(string) $u['_id']] = $u;
$terjual = $ditahan = [];
foreach ($orders as $o) {
    $id = (string) $o['concert_id'];
    $n = array_sum(array_column($o['items']->getArrayCopy(), 'jumlah'));
    if ($o['status'] === 'lunas') $terjual[$id] = ($terjual[$id] ?? 0) + $n;
    if ($o['status'] === 'menunggu') $ditahan[$id] = ($ditahan[$id] ?? 0) + $n;
}
$judul = 'Riwayat pelanggan';
$aktif = 'pesanan';
require __DIR__ . '/partials/header.php';
?>
<section class="page on"><div class="wrap"><h2 style="margin-top:24px">Penjualan per event</h2>
<?php foreach (db()->selectCollection('concerts')->find([], ['sort' => ['tanggal' => 1]]) as $k):
    $id = (string) $k['_id'];
    $laku = $terjual[$id] ?? 0;
    $sisa = array_sum(array_column($k['kategori']->getArrayCopy(), 'kuota'));
    $total = $laku + $sisa + ($ditahan[$id] ?? 0);
    $lewat = $wib($k['tanggal'])->getTimestamp() < time(); ?>
  <div class="card" style="margin-top:12px">
    <div style="display:flex;justify-content:space-between;gap:12px;flex-wrap:wrap"><h3><?= $e($k['artis'] . ' - ' . $k['judul']) ?></h3>
      <span class="badge <?= $k['deleted_at'] ? 'b-bad' : ($lewat ? 'b-warn' : 'b-ok') ?>"><?= $k['deleted_at'] ? 'Dihapus' : ($lewat ? 'Sudah berlangsung' : 'Akan datang') ?></span></div>
    <div class="mut"><?= $wib($k['tanggal'])->format('d-m-Y H:i') ?> · <?= $e($k['venue']) ?></div>
    <div class="bar-jual"><i style="width:<?= $total ? round($laku / $total * 100) : 0 ?>%"></i></div>
    <div class="mut">Terjual <b><?= $laku ?></b> · Menunggu bayar <?= $ditahan[$id] ?? 0 ?> · Belum terjual <b><?= $sisa ?></b> · Total <?= $total ?></div>
  </div>
<?php endforeach ?>
  <h2 style="margin-top:32px">Riwayat pembelian pelanggan</h2>
  <div class="card" style="overflow-x:auto;margin-top:12px"><table>
    <thead><tr><th>Tanggal</th><th>Pelanggan</th><th>Event</th><th>Tiket</th><th>Total</th><th>Status</th></tr></thead><tbody>
    <?php if (!$orders): ?><tr><td colspan="6">Belum ada pembelian.</td></tr><?php endif ?>
    <?php foreach ($orders as $o): $u = $pembeli[(string) $o['user_id']] ?? null; ?>
      <tr><td><?= $wib($o['dibuat_pada'])->format('d-m-Y H:i') ?></td>
        <td><?= $e($u['nama'] ?? '-') ?><div class="mut"><?= $e($u['email'] ?? '') ?></div></td>
        <td><?= $e($o['konser']) ?></td>
        <td><?php foreach ($o['items'] as $x): ?><div><?= $e($x['kategori']) ?> × <?= $x['jumlah'] ?></div><?php endforeach ?>
          <?php foreach (db()->selectCollection('tickets')->find(['order_id' => $o['_id']]) as $t): ?>
            <div class="mut"><?= $e($t['kode']) ?> · <?= $t['status'] === 'dipakai' ? 'sudah dipakai' : 'belum dipakai' ?></div><?php endforeach ?></td>
        <td><?= $rp($o['total']) ?></td><td><?= ucfirst($o['status']) ?></td></tr>
    <?php endforeach ?></tbody></table></div>
</div></section>
<?php require __DIR__ . '/partials/footer.php'; ?>
