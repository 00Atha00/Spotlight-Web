<?php
require __DIR__ . '/../app/konser.php';
$judul = 'Checkout';
$aktif = '';
require __DIR__ . '/../views/partials/header.php';
?>
<section class="page on" id="p-checkout">
  <div class="wrap"><div class="crumb">Spotlite / Checkout</div><h2>Checkout</h2><p class="mut">Periksa pesananmu lalu bayar sebelum waktu habis.</p>
    <div class="two">
      <div>
        <div class="card" style="display:flex;gap:16px;align-items:center;margin-bottom:18px"><div style="width:84px;flex:none" id="cPoster"></div><div><h3 id="cTitle"></h3><div class="mut" id="cMeta" style="font-size:12px"></div></div></div>
        <div class="card"><h3>Data pembeli</h3>
          <label class="lb">Nama lengkap</label><input class="field" value="Athalia">
          <label class="lb">Email</label><input class="field" value="name@email.com">
          <label class="lb">Nomor HP</label><input class="field" id="cHp" value="0812">
          <div class="errmsg" id="hpErr">Nomor HP minimal 10 digit.</div></div>
      </div>
      <div><div class="card">
        <div class="timer"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg> Bayar dalam <b id="tm">15:00</b></div>
        <div class="row"><span class="mut" id="cLine"></span><b id="cSub"></b></div>
        <div class="row"><span class="mut">Biaya layanan</span><b>Rp10.000</b></div>
        <div class="row" style="border:0"><b>Total bayar</b><b style="font-size:20px;color:var(--pink)" id="cTot"></b></div>
        <button class="btn w" onclick="pay()">Bayar sekarang</button>
        <p class="mut" style="font-size:11px;margin-top:8px;text-align:center">Pembayaran bersifat simulasi</p></div></div>
    </div></div>
</section>
<?php require __DIR__ . '/../views/partials/footer.php'; ?>
