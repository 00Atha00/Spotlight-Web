<?php
require __DIR__ . '/../app/konser.php';
$judul = 'Events';
$aktif = 'events';
require __DIR__ . '/../views/partials/header.php';
?>
<section class="page on" id="p-events">
  <div class="wrap">
    <a class="back" href="/index.php" aria-label="Kembali"><svg viewBox="0 0 24 24"><path d="m15 5-7 7 7 7"/></svg></a>
    <div class="sbar"><div class="in"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg> <div class="cari" style="flex:1"><input id="qEvents" placeholder="Cari konser, penampil, atau kota..." autocomplete="off" style="width:100%;background:none;border:0;outline:0;color:#fff;font:inherit"><div class="saran"></div></div></div></div>
    <div class="tabs4"><div data-tab="depan">Mendatang<small></small></div><div data-tab="minggu">Minggu ini<small></small></div><div data-tab="lalu">Lalu<small></small></div><div data-tab="semua">Semua<small></small></div></div>
    <?php if ((me()['role'] ?? '') === 'admin'): ?><a class="btn" href="/admin/index.php#fJudul" style="margin-top:12px">+ Tambah konser</a><?php endif ?>
    <div class="grid4" id="gridEvents"></div>
  </div>
</section>
<?php require __DIR__ . '/../views/partials/footer.php'; ?>
