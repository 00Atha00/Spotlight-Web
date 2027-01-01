<?php
require __DIR__ . '/../app/konser.php';
$judul = 'Events';
$aktif = 'events';
require __DIR__ . '/../views/partials/header.php';
?>
<section class="page on" id="p-events">
  <div class="wrap">
    <div class="crumb">Spotlite / Events</div>
    <div class="sbar"><div class="in"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg> <div class="cari" style="flex:1"><input id="qEvents" placeholder="Cari konser, penampil, atau kota..." autocomplete="off" style="width:100%;background:none;border:0;outline:0;color:#fff;font:inherit"><div class="saran"></div></div></div><span class="chip on">Daftar</span><span class="chip">Kalender</span></div>
    <div class="tabs4"><div class="on">Mendatang<small><?= count(daftarKonser()) ?> konser</small></div><div>Minggu ini<small>0 konser</small></div><div>Lalu<small>12 konser</small></div><div>Semua<small>20 konser</small></div></div>
    <div class="grid4" id="gridEvents"></div>
  </div>
</section>
<?php require __DIR__ . '/../views/partials/footer.php'; ?>
