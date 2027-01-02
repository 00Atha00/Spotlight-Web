<?php
require __DIR__ . '/../../app/konser.php';
wajibHalaman('admin');
$semua = db()->selectCollection('concerts')->find([], ['sort' => ['tanggal' => 1]])->toArray();
$terjual = db()->selectCollection('tickets')->countDocuments();
$pendapatan = 0;
foreach (db()->selectCollection('orders')->find(['status' => 'lunas']) as $o) $pendapatan += $o['total'];
$data = [];
foreach ($semua as $k) {
    $data[] = ['id' => (string) $k['_id'], 'artis' => $k['artis'], 'judul' => $k['judul'], 'kota' => $k['kota'], 'venue' => $k['venue'],
        'tanggal' => $k['tanggal']->toDateTime()->setTimezone(new DateTimeZone('Asia/Jakarta'))->format('Y-m-d\TH:i'),
        'status' => $k['status_penjualan'], 'hapus' => $k['deleted_at'] !== null,
        'harga' => array_column($k['kategori']->getArrayCopy(), 'harga'), 'kuota' => array_column($k['kategori']->getArrayCopy(), 'kuota')];
}
$judul = 'Admin';
$aktif = 'admin';
require __DIR__ . '/../../views/partials/header.php';
?>
<section class="page on"><div class="wrap"><a class="back" href="/index.php" aria-label="Kembali"><svg viewBox="0 0 24 24"><path d="m15 5-7 7 7 7"/></svg></a>
  <div class="stats">
    <div class="card"><span class="mut">Konser aktif</span><b><?= count(daftarKonser()) ?></b></div>
    <div class="card"><span class="mut">Tiket terjual</span><b><?= $terjual ?></b></div>
    <div class="card"><span class="mut">Pendapatan</span><b>Rp<?= number_format($pendapatan, 0, ',', '.') ?></b></div>
  </div>
  <div class="card" style="margin-bottom:16px"><h3>Validasi tiket</h3>
    <div style="display:flex;gap:10px;flex-wrap:wrap;align-items:center"><input class="field" id="vKode" placeholder="SPL-XXXX-XXXX" style="flex:1"><button class="btn" id="vBtn">Validasi</button></div></div>
  <div class="card" style="margin-bottom:16px;overflow-x:auto"><h3>Daftar tiket</h3>
    <table><thead><tr><th>Kode</th><th>Konser</th><th>Status</th></tr></thead><tbody>
    <?php foreach (db()->selectCollection('tickets')->find([], ['sort' => ['_id' => -1], 'limit' => 100]) as $t): ?>
      <tr><td><?= htmlspecialchars($t['kode']) ?></td><td><?= htmlspecialchars($t['konser'] . ' · ' . $t['kategori']) ?></td>
        <td><?php if ($t['status'] === 'aktif'): ?><button class="chip" onclick="tandai('<?= htmlspecialchars($t['kode']) ?>')">Tandai dipakai</button><?php else: ?><span class="badge b-warn">Sudah dipakai</span><?php endif ?></td></tr>
    <?php endforeach ?></tbody></table></div>
  <div class="card" style="margin-bottom:16px"><h3 id="fJudul">Tambah konser</h3>
    <div id="form" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:0 12px">
      <label class="lb">Artis<input class="field" id="artis"></label><label class="lb">Judul tur<input class="field" id="judul"></label>
      <label class="lb">Kota<input class="field" id="kota"></label><label class="lb">Venue<input class="field" id="venue"></label>
      <label class="lb">Tanggal<input class="field" id="tanggal" type="datetime-local"></label>
      <label class="lb">Penjualan<select class="field" id="status"><option value="dibuka">Dibuka</option><option value="segera">Segera</option></select></label>
      <?php foreach (['VIP', 'CAT 1', 'CAT 2'] as $n): ?>
        <label class="lb">Harga <?= $n ?><input class="field harga" type="number" min="0"></label><label class="lb">Sisa kursi <?= $n ?><input class="field kuota" type="number" min="0"></label>
      <?php endforeach ?>
      <label class="lb">Foto poster (maks. 2 MB)<input class="field" id="foto" type="file" accept="image/jpeg,image/png,image/webp"></label>
    </div>
    <button class="btn" id="simpan" style="margin-top:12px">Simpan</button> <button class="chip" onclick="location.reload()">Batal</button></div>
  <div class="card" style="overflow-x:auto"><table><thead><tr><th>Konser</th><th>Tanggal</th><th>Kota</th><th>Aksi</th></tr></thead><tbody id="rows"></tbody></table></div>
</div></section>
<?php require __DIR__ . '/../../views/partials/footer.php'; ?>
<script>const K = <?= json_encode($data, JSON_HEX_TAG | JSON_HEX_AMP) ?>;</script>
<script src="/assets/js/admin.js"></script>
</body></html>
