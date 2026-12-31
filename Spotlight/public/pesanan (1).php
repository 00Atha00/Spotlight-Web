<?php
require __DIR__ . '/../app/konser.php';
$judul = 'Pesanan saya';
$aktif = 'pesanan';
require __DIR__ . '/../views/partials/header.php';
?>
<section class="page on" id="p-pesanan">
  <div class="wrap"><div class="crumb">Spotlite / Pesanan Saya</div><h2>Pesanan saya</h2>
    <div style="display:flex;gap:8px;margin:14px 0 18px;flex-wrap:wrap"><span class="chip on">Semua</span><span class="chip">Menunggu bayar</span><span class="chip">Lunas</span><span class="chip">Kedaluwarsa</span></div>
    <div class="card order"><div class="qr"></div><div style="flex:1;min-width:200px"><span class="badge b-ok">Lunas</span><h3 style="margin-top:8px">ENHYPEN - WORLD TOUR: JAKARTA</h3><div class="mut" style="font-size:12px">CAT 1 × 2 · 12 Des 2026 · Kode: SPL-8F2K-91QD</div></div><a class="btn ghost" href="/cek-tiket.php">Cek keaslian</a></div>
    <div class="card order"><div style="width:100px;flex:none" id="oPoster2"></div><div style="flex:1;min-width:200px"><span class="badge b-warn">Menunggu pembayaran</span><h3 style="margin-top:8px">NCT 127 - NEO CITY: BANDUNG</h3><div class="mut" style="font-size:12px">Festival × 1 · Sisa waktu 09:41</div></div><button class="btn" onclick="location.href='/checkout.php'">Bayar sekarang</button></div>
    <div class="card order"><div style="width:100px;flex:none" id="oPoster3"></div><div style="flex:1;min-width:200px"><span class="badge b-bad">Kedaluwarsa</span><h3 style="margin-top:8px">EXO - PLANET TOUR: SURABAYA</h3><div class="mut" style="font-size:12px">VIP × 2 · Waktu pembayaran habis</div></div><button class="btn ghost" onclick="location.href='/events.php'">Pesan lagi</button></div>
  </div>
</section>
<?php require __DIR__ . '/../views/partials/footer.php'; ?>
