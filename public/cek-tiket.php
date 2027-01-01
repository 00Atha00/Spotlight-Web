<?php
require __DIR__ . '/../app/konser.php';
$judul = 'Cek tiket';
$aktif = 'cek';
require __DIR__ . '/../views/partials/header.php';
?>
<section class="page on" id="p-cek">
  <div class="wrap" style="max-width:760px"><div class="crumb">Spotlite / Cek Tiket</div><div class="eyebrow">ANTI PHISHING</div><h1 style="font-size:36px">Cek keaslian tiket</h1>
    <p class="mut" style="margin:8px 0 18px">Masukkan kode di tiketmu untuk memastikan tiket resmi dan belum dipakai.</p>
    <div style="display:flex;gap:10px;flex-wrap:wrap"><input class="field" id="kode" style="flex:1;min-width:220px;margin:0" placeholder="Contoh: SPL-8F2K-91QD"><button class="btn" onclick="cekTiket()">Periksa</button></div>
    <p class="mut" style="font-size:12px;margin-top:8px">Coba kode demo: <a href="#" style="color:var(--pink)" onclick="fill('SPL-8F2K-91QD');return false">SPL-8F2K-91QD</a> (asli), <a href="#" style="color:var(--pink)" onclick="fill('SPL-USED-0001');return false">SPL-USED-0001</a> (sudah dipakai), atau kode lain.</p>
    <div class="card res" id="res"></div>
  </div>
</section>
<?php require __DIR__ . '/../views/partials/footer.php'; ?>
