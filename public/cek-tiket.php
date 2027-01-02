<?php
require __DIR__ . '/../app/konser.php';
if ((me()['role'] ?? '') === 'admin') { require __DIR__ . '/../views/validasi.php'; exit; }
$judul = 'Cek tiket';
$aktif = 'cek';
require __DIR__ . '/../views/partials/header.php';
?>
<section class="page on" id="p-cek">
  <div class="wrap" style="max-width:760px"><a class="back" href="/index.php" aria-label="Kembali"><svg viewBox="0 0 24 24"><path d="m15 5-7 7 7 7"/></svg></a><div class="eyebrow">ANTI PHISHING</div><h1 style="font-size:36px">Cek keaslian tiket</h1>
    <p class="mut" style="margin:8px 0 18px">Masukkan kode di tiketmu untuk memastikan tiket resmi dan belum dipakai.</p>
    <div style="display:flex;gap:10px;flex-wrap:wrap"><input class="field" id="kode" style="flex:1;min-width:220px;margin:0" placeholder="Contoh: SPL-8F2K-91QD"><button class="btn" onclick="cekTiket()">Periksa</button></div>
    <div class="card res" id="res"></div>
  </div>
</section>
<?php require __DIR__ . '/../views/partials/footer.php'; ?>
