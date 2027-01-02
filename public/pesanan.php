<?php
require __DIR__ . '/../app/konser.php';
wajibHalaman();
bersihkanPesanan();
if (me()['role'] === 'admin') { require __DIR__ . '/../views/riwayat.php'; exit; }
$daftar = db()->selectCollection('orders')->find(['user_id' => new MongoDB\BSON\ObjectId(me()['id'])], ['sort' => ['dibuat_pada' => -1]])->toArray();
$judul = 'Pesanan saya';
$aktif = 'pesanan';
require __DIR__ . '/../views/partials/header.php';
?>
<section class="page on"><div class="wrap"><a class="back" href="/index.php" aria-label="Kembali"><svg viewBox="0 0 24 24"><path d="m15 5-7 7 7 7"/></svg></a><h2>Pesanan saya</h2>
<?php if (!$daftar): ?><p class="mut">Belum ada pesanan. <a href="/events.php" style="color:var(--pink)">Cari konser</a></p><?php endif ?>
<?php foreach ($daftar as $o): ?>
  <div class="card order"><?= fotoKonser($o['concert_id']) ?><div style="flex:1;min-width:200px">
    <span class="badge <?= ['lunas' => 'b-ok', 'menunggu' => 'b-warn'][$o['status']] ?? 'b-bad' ?>"><?= ucfirst($o['status']) ?></span>
    <h3 style="margin-top:8px"><?= htmlspecialchars($o['konser']) ?></h3>
    <p class="mut">Total Rp<?= number_format($o['total'], 0, ',', '.') ?></p>
    <?php if ($o['status'] === 'lunas'): foreach (db()->selectCollection('tickets')->find(['order_id' => $o['_id']]) as $t): ?>
      <div style="display:flex;gap:12px;align-items:center;margin-top:10px">
        <img src="https://api.qrserver.com/v1/create-qr-code/?size=100x100&data=<?= urlencode($t['kode']) ?>" width="100" height="100" alt="QR <?= htmlspecialchars($t['kode']) ?>" style="background:#fff;padding:6px">
        <div><b><?= htmlspecialchars($t['kode']) ?></b><div class="mut"><?= htmlspecialchars($t['kategori']) ?><?= empty($t['kursi']) ? '' : ' · Kursi ' . labelKursi($t['kursi']) ?> · <?= $t['status'] === 'dipakai' ? 'Sudah dipakai' : 'Belum dipakai' ?></div>
        <a class="btn ghost sm" href="/cek-tiket.php?kode=<?= urlencode($t['kode']) ?>">Cek keaslian tiket</a></div></div>
    <?php endforeach; endif ?>
  </div>
  <?php if ($o['status'] === 'menunggu'): ?><a class="btn" href="/checkout.php?id=<?= $o['_id'] ?>">Bayar sekarang</a><?php endif ?>
  </div>
<?php endforeach ?>
</div></section>
<?php require __DIR__ . '/../views/partials/footer.php'; ?>
