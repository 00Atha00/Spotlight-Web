<?php
require __DIR__ . '/../app/konser.php';
if ((me()['role'] ?? '') === 'admin') { header('Location: /admin/index.php'); exit; }
$judul = 'Home';
$aktif = 'home';
require __DIR__ . '/../views/partials/header.php';
?>
<section class="page on" id="p-home">
  <div class="wrap hero">
    <div class="eyebrow">TIKET RESMI · ANTI PHISHING</div>
    <h1>Temukan konser K-pop<br>berikutnya</h1>
    <p>Pilih konser, beli tiket resmi, dan cek keasliannya kapan saja.</p>
    <div class="arcwrap">
      <button class="arrow l" onclick="move(-1)" aria-label="Sebelumnya"><svg viewBox="0 0 24 24"><path d="m15 5-7 7 7 7"/></svg></button>
      <button class="arrow r" onclick="move(1)" aria-label="Berikutnya"><svg viewBox="0 0 24 24"><path d="m9 5 7 7-7 7"/></svg></button>
      <div class="arc" id="arc"><div class="stage" id="stage"></div></div>
    </div>
    <div class="now" id="now"></div>
  </div>
  <div class="wrap sec">
    <div class="eyebrow">POPULER</div><h2>Konser pilihan untukmu</h2>
    <div class="grid4" id="gridHome"></div>
  </div>
  <div class="wrap sec">
    <div class="eyebrow">PANDUAN</div><h2>Cara beli tiket</h2>
    <div class="steps">
      <div class="card step"><b>1</b><h3>Pilih konser</h3><p class="mut">Telusuri jadwal dan buka halaman acara.</p></div>
      <div class="card step"><b>2</b><h3>Sign in</h3><p class="mut">Masuk agar pembelianmu tercatat dan bisa dikonfirmasi.</p></div>
      <div class="card step"><b>3</b><h3>Checkout</h3><p class="mut">Pilih kategori, isi jumlah, periksa total.</p></div>
      <div class="card step"><b>4</b><h3>Bayar tepat waktu</h3><p class="mut">Selesaikan sebelum batas waktu habis.</p></div>
    </div>
  </div>
  <div class="wrap sec">
    <div class="banner"><div><div class="eyebrow">CEK KEASLIAN</div><h2>Ragu dengan tiketmu?</h2><p class="mut" style="margin-top:4px">Masukkan kode tiket dan pastikan tiketnya asli.</p></div><a class="btn" href="/cek-tiket.php">Cek tiket sekarang</a></div>
  </div>
</section>
<?php require __DIR__ . '/../views/partials/footer.php'; ?>
