<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= htmlspecialchars($judul) ?> - Spotlite</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>

<!-- ===== HEADER ===== -->
<header class="hd"><div class="wrap">
  <a href="/index.php" class="logo"><i></i><b>Spotlite</b></a>
  <nav class="nav">
    <a href="/index.php" class="<?= $aktif==='home'?'on':'' ?>">Home</a><a href="/events.php" class="<?= $aktif==='events'?'on':'' ?>">Events</a><a href="/cek-tiket.php" class="<?= $aktif==='cek'?'on':'' ?>">Cek Tiket</a><a href="/pesanan.php" class="<?= $aktif==='pesanan'?'on':'' ?>">Pesanan Saya</a>
  </nav>
  <div class="hr">
    <button class="ic" id="bSearch" aria-label="Cari"><svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg></button>
    <button class="ic" id="bLang" aria-label="Bahasa"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3a14 14 0 0 1 0 18M12 3a14 14 0 0 0 0 18"/></svg></button>
    <button class="btn sm" id="bAuth" onclick="openAuth()">Sign in</button>
    <div class="dd" id="ddSearch">
      <div class="cari"><input class="f" id="qHeader" placeholder="Cari konser atau penampil..." autocomplete="off"><div class="saran"></div></div>
      <select class="f" id="selCity" onchange="document.getElementById('selVenue').disabled=!this.value"><option value="">Kota</option><option>Jakarta</option><option>Bandung</option><option>Surabaya</option><option>Bali</option></select>
      <select class="f" id="selVenue" disabled><option>Pilih kota dulu</option><option>Semua venue</option></select>
      <button class="btn w" onclick="location.href='/events.php?q='+encodeURIComponent(document.getElementById('qHeader').value)+'&kota='+encodeURIComponent(document.getElementById('selCity').value)">Cari</button>
    </div>
    <div class="dd" id="ddLang" style="min-width:200px">
      <div class="mut" style="font-size:11px;letter-spacing:1px;margin-bottom:6px">BAHASA</div>
      <div class="opt on" onclick="pickLang(this)"><span>Bahasa Indonesia</span><span>&#10003;</span></div>
      <div class="opt" onclick="pickLang(this)"><span>English</span><span></span></div>
    </div>
  </div>
</div></header>

<main>
