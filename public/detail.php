<?php
require __DIR__ . '/../app/konser.php';
$judul = 'Detail konser';
$aktif = 'events';
require __DIR__ . '/../views/partials/header.php';
?>
<section class="page on" id="p-detail">
  <div class="wrap">
    <a class="back" href="/events.php" aria-label="Kembali"><svg viewBox="0 0 24 24"><path d="m15 5-7 7 7 7"/></svg></a>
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
      </div>
      <div><div class="card"><h3>Pilih kursi</h3>
        <div id="cats"></div>
        <div class="row" style="border:0"><span class="mut">Total</span><b style="font-size:20px" id="dTotal">Rp0</b></div>
        <div class="errmsg" id="dErr"></div>
        <button class="btn w" onclick="toCheckout()">Lanjut ke checkout</button>
        <p class="mut" style="font-size:11px;margin-top:8px;text-align:center">Maksimal 4 tiket per pesanan</p></div></div>
    </div>
  </div>
</section>
<?php require __DIR__ . '/../views/partials/footer.php'; ?>
