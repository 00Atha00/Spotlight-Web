<?php
require __DIR__ . '/../../app/konser.php';
$judul = 'Admin';
$aktif = '';
require __DIR__ . '/../../views/partials/header.php';
?>
<section class="page on" id="p-admin">
  <div class="wrap"><div class="crumb">Spotlite / Admin</div>
    <div class="dash">
      <div class="card side" style="height:fit-content;padding:14px"><a class="on">Konser</a><a>Kategori tiket</a><a>Pesanan</a><a>Validasi tiket</a></div>
      <div>
        <div class="stats"><div class="card"><span class="mut">Konser aktif</span><b>8</b></div><div class="card"><span class="mut">Tiket terjual</span><b>1.284</b></div><div class="card"><span class="mut">Pendapatan</span><b>Rp812 jt</b></div></div>
        <div class="card"><div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px"><h3>Daftar konser</h3><button class="btn sm">+ Tambah konser</button></div>
          <div style="overflow-x:auto"><table><thead><tr><th>Konser</th><th>Tanggal</th><th>Kota</th><th>Status</th><th>Aksi</th></tr></thead><tbody id="tbody"></tbody></table></div></div>
      </div>
    </div></div>
</section>
<?php require __DIR__ . '/../../views/partials/footer.php'; ?>
