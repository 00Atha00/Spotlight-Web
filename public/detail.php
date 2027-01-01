<?php
require __DIR__ . '/../app/konser.php';
$judul = 'Detail konser';
$aktif = 'events';
require __DIR__ . '/../views/partials/header.php';
?>
<section class="page on" id="p-detail">
  <div class="wrap">
    <div class="crumb"><a href="/events.php">Events</a> / <span id="dCrumb"></span></div>
    <div class="two">
      <div>
        <div class="card" style="display:flex;gap:22px;flex-wrap:wrap">
          <div style="width:230px;flex:none" id="dPoster"></div>
          <div style="flex:1;min-width:220px">
            <span class="badge b-soon">K-pop</span>
            <h1 style="font-size:32px;margin:10px 0 6px" id="dTitle"></h1>
            <div class="mut" id="dMeta"></div>
            <p class="mut" style="margin-top:14px">Konser tur resmi dengan tiket QR code unik. Keaslian tiket bisa dicek di halaman Cek Tiket sebelum acara.</p>
          </div>
        </div>
        <div class="card" style="margin-top:18px"><h3>Prakiraan cuaca lokasi</h3>
          <div style="display:flex;gap:28px;margin-top:10px;align-items:center"><div><b style="font-size:26px" id="wSuhu">--°C</b><div class="mut" style="font-size:12px" id="wLangit">Memuat...</div></div><div class="mut" style="font-size:12px"><span id="wInfo"></span><br><span style="color:var(--pink)">Sumber: Open-Meteo</span></div></div></div>
      </div>
      <div><div class="card"><h3>Pilih kategori tiket</h3>
        <div id="cats"></div>
        <div class="row" style="border:0"><span class="mut">Total</span><b style="font-size:20px" id="dTotal">Rp0</b></div>
        <div class="errmsg" id="dErr"></div>
        <button class="btn w" onclick="toCheckout()">Lanjut ke checkout</button>
        <p class="mut" style="font-size:11px;margin-top:8px;text-align:center">Maksimal 4 tiket per pesanan</p></div></div>
    </div>
  </div>
</section>
<?php require __DIR__ . '/../views/partials/footer.php'; ?>
