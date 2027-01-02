<?php
require __DIR__ . '/../app/konser.php';
wajibHalaman();
bersihkanPesanan();
$id = $_GET['id'] ?? '';
$o = is_string($id) && preg_match('/^[a-f0-9]{24}$/', $id) ? db()->selectCollection('orders')->findOne(
    ['_id' => new MongoDB\BSON\ObjectId($id), 'user_id' => new MongoDB\BSON\ObjectId(me()['id']), 'status' => 'menunggu']) : null;
if (!$o) { header('Location: /pesanan.php'); exit; }
$rp = fn($n) => 'Rp' . number_format($n, 0, ',', '.');
$judul = 'Checkout';
$aktif = '';
require __DIR__ . '/../views/partials/header.php';
?>
<section class="page on"><div class="wrap"><a class="back" href="/events.php" aria-label="Kembali"><svg viewBox="0 0 24 24"><path d="m15 5-7 7 7 7"/></svg></a><h2>Checkout</h2><p class="mut">Periksa pesananmu lalu bayar sebelum waktu habis.</p>
  <div class="two">
    <div class="card"><?= fotoKonser($o['concert_id']) ?><h3><?= htmlspecialchars($o['konser']) ?></h3>
      <p class="mut" style="margin-top:12px"><?= htmlspecialchars(me()['nama']) ?><br><?= htmlspecialchars(me()['email']) ?><br><?= htmlspecialchars(me()['hp']) ?></p></div>
    <div class="card">
      <div class="timer">Bayar dalam <b id="tm"></b></div>
      <?php foreach ($o['items'] as $x): ?>
        <div class="row"><span class="mut"><?= htmlspecialchars($x['kategori']) ?> · <?= implode(', ', array_map('labelKursi', [...($x['kursi'] ?? [])])) ?></span><b><?= $rp($x['jumlah'] * $x['harga']) ?></b></div>
      <?php endforeach ?>
      <div class="row"><span class="mut">Biaya layanan</span><b>Rp10.000</b></div>
      <div class="row" style="border:0"><b>Total bayar</b><b style="font-size:20px;color:var(--pink)"><?= $rp($o['total']) ?></b></div>
      <button class="btn w" onclick="bayar('<?= $o['_id'] ?>')">Bayar sekarang</button>
      <p class="mut" style="font-size:11px;margin-top:8px;text-align:center">Pembayaran bersifat simulasi</p></div>
  </div></div></section>
<?php require __DIR__ . '/../views/partials/footer.php'; ?>
<script>hitungMundur($('tm'), <?= max(0, $o['batas_bayar']->toDateTime()->getTimestamp() - time()) ?>)</script>
</body></html>
