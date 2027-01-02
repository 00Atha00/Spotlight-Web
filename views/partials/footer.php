</main>
<!-- ===== FOOTER ===== -->
<footer class="ft"><div class="wrap"><div class="ftc">
  <div class="ftg">
    <div><div class="logo"><i></i><b>Spotlite</b></div><p class="mut" style="margin:10px 0 14px">Tiket konser K-pop resmi, cepat, dan bisa dicek keasliannya.</p><a class="btn sm" href="/events.php" style="display:inline-flex;color:#fff;margin:0">Lihat konser</a></div>
    <div><h4>Jelajahi</h4><a href="/index.php">Home</a><a href="/events.php">Events</a><a href="/cek-tiket.php">Cek Tiket</a></div>
    <div><h4>Akun</h4><a href="#" onclick="openAuth();return false">Sign in</a><a href="/pesanan.php">Pesanan Saya</a></div>
    <div><h4>Bantuan</h4><a href="/bantuan.php#panduan">Panduan</a><a href="/bantuan.php#privasi">Kebijakan Privasi</a><a href="/bantuan.php#syarat">Syarat dan Ketentuan</a></div>
  </div>
  <div class="word">SPOTLITE</div>
  <div class="cp"><span>© 2026 Spotlite · Aplikasi demo tugas. Nama artis dan data konser hanya contoh.</span></div>
</div></div></footer>

<!-- ===== MODAL SIGN IN ===== -->
<div class="modal" id="modal" onclick="if(event.target===this)closeAuth()">
  <div class="auth">
    <button class="x" onclick="closeAuth()" aria-label="Tutup">&#10005;</button>
    <div class="art">
      <div class="orb" style="width:260px;height:260px;left:-60px;top:-40px;background:radial-gradient(circle,rgba(255,255,255,.55),transparent 65%)"></div>
      <div class="orb" style="width:180px;height:180px;right:-40px;top:140px;background:radial-gradient(circle,rgba(255,156,245,.6),transparent 65%)"></div>
      <div class="orb" style="width:70px;height:70px;left:60px;top:150px;border:2px solid rgba(255,255,255,.7);box-shadow:0 0 30px rgba(255,156,245,.9)"></div>
      <h2>Masuk. Beli.<br>Nonton.</h2><p>Akun membuat pembelianmu tercatat dan bisa dikonfirmasi kalau ada kendala.</p>
    </div>
    <div class="frm">
      <div class="seg"><button class="on" id="tLogin" onclick="authTab('login')">Masuk</button><button id="tReg" onclick="authTab('reg')">Daftar</button></div>
      <div class="errmsg show" id="authNote" style="display:none;color:var(--pink)"></div>
      <button class="gbtn"><b style="font-size:16px;font-weight:700">G</b> Lanjut dengan Google</button>
      <div class="or">ATAU</div>
      <div id="fReg" style="display:none"><label class="lb">Nama lengkap</label><input class="field" id="rNama" placeholder="Nama lengkap"><label class="lb">Nomor HP</label><input class="field" id="rHp" placeholder="08xxxxxxxxxx"></div>
      <label class="lb">Email</label><input class="field" id="aEmail" placeholder="name@email.com">
      <label class="lb">Kata sandi</label><div class="pw"><input class="field" id="aPass" type="password" placeholder="Minimal 8 karakter"><button onclick="const i=document.getElementById('aPass');i.type=i.type==='password'?'text':'password'" aria-label="Lihat sandi">&#128065;</button></div>
      <div class="errmsg" id="aErr"></div>
      <label class="chk"><input type="checkbox" id="aChk" checked> <span>Saya menyetujui Syarat dan Ketentuan serta Kebijakan Privasi Spotlite.</span></label>
      <button class="btn w" id="aBtn" onclick="submitAuth()">Masuk</button>
    </div>
  </div>
</div>

<script>const C = <?= json_encode(daftarKonser(), JSON_HEX_TAG | JSON_HEX_AMP) ?>;</script>
<script>const ME = <?= json_encode(me(), JSON_HEX_TAG | JSON_HEX_AMP) ?>;</script>
<script src="/assets/js/app.js"></script>
<script src="/assets/js/akun.js"></script>
