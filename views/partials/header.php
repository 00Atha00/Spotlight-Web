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
<body class="<?= (me()['role'] ?? '') === 'admin' ? 'admin' : '' ?>">

<!-- ===== HEADER ===== -->
<header class="hd"><div class="wrap">
  <a href="/index.php" class="logo"><i></i><b>Spotlite</b></a>
  <?php if ((me()['role'] ?? '') === 'admin'): ?><nav class="nav">
    <?php foreach (['admin' => ['/admin/index.php', 'Dashboard'], 'events' => ['/events.php', 'Kelola Event'], 'cek' => ['/cek-tiket.php', 'Validasi Tiket'], 'pesanan' => ['/pesanan.php', 'Riwayat Pelanggan']] as $kunci => [$url, $label]): ?>
      <a href="<?= $url ?>" class="<?= $aktif === $kunci ? 'on' : '' ?>"><?= $label ?></a>
    <?php endforeach ?></nav>
  <?php else: ?><nav class="nav">
    <a href="/index.php" class="<?= $aktif==='home'?'on':'' ?>">Home</a><a href="/events.php" class="<?= $aktif==='events'?'on':'' ?>">Events</a><a href="/cek-tiket.php" class="<?= $aktif==='cek'?'on':'' ?>">Cek Tiket</a><a href="/pesanan.php" class="<?= $aktif==='pesanan'?'on':'' ?>">Pesanan Saya</a>
  </nav><?php endif ?>
  <div class="hr">
    <button class="ic" id="bSearch" aria-label="Cari"><svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg></button>
    <button class="btn sm" id="bAuth" onclick="openAuth()">Sign in</button>
    <div class="dd" id="ddSearch">
      <div class="cari"><input class="f" id="qHeader" placeholder="Cari konser atau penampil..." autocomplete="off"><div class="saran"></div></div>
      <select class="f" id="selCity"><option value="" selected hidden>Pilih kota</option><option>Jakarta</option><option>Bandung</option><option>Surabaya</option><option>Bali</option><option>Yogyakarta</option><option>Medan</option><option value="">Semua venue</option></select>
      <button class="btn w" onclick="location.href='/events.php?q='+encodeURIComponent(document.getElementById('qHeader').value)+'&kota='+encodeURIComponent(document.getElementById('selCity').value)">Cari</button>
    </div>
  </div>
</div></header>

<main>
