<?php
require __DIR__ . '/../app/konser.php';
$judul = 'Bantuan';
$aktif = '';
require __DIR__ . '/../views/partials/header.php';
?>
<section class="page on"><div class="wrap">
  <a class="back" href="/index.php" aria-label="Kembali"><svg viewBox="0 0 24 24"><path d="m15 5-7 7 7 7"/></svg></a>
  <div class="card" id="panduan"><h2>Panduan</h2><p>Pilih konser, masuk ke akunmu, pilih maksimal 4 tiket, lalu bayar dalam 15 menit.</p></div>
  <div class="card" id="privasi" style="margin-top:16px"><h2>Kebijakan Privasi</h2><p>Nama, email, dan nomor HP dipakai untuk akun dan pesanan. Kata sandi disimpan dalam bentuk hash. QR Code dibuat lewat layanan pihak ketiga.</p></div>
  <div class="card" id="syarat" style="margin-top:16px"><h2>Syarat dan Ketentuan</h2><p>Satu tiket untuk satu kali masuk. Tidak ada refund atau pindah kepemilikan. Pembayaran hanya simulasi.</p></div>
</div></section>
<?php require __DIR__ . '/../views/partials/footer.php'; ?>
