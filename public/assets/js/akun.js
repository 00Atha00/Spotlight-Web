/* Fitur yang berbicara dengan server (api.php). Dimuat setelah app.js. */
const esc=s=>String(s??'').replace(/[&<>"']/g,c=>'&#'+c.charCodeAt(0)+';');
async function api(a,method='GET',data){
 document.body.style.cursor='wait';
 try{
  const r=await fetch('/api.php?a='+a,{method,headers:{'Content-Type':'application/json'},body:data&&JSON.stringify(data)});
  const j=await r.json();
  if(!r.ok)throw new Error(j.error);
  return j;
 }finally{document.body.style.cursor=''}
}
const coba=f=>f().catch(e=>pesan(e.message));
function pesan(t){let el=$('toast');if(!el){el=document.body.appendChild(document.createElement('div'));el.id='toast';el.className='card';
 el.style.cssText='position:fixed;left:50%;bottom:24px;transform:translateX(-50%);z-index:300;background:#0E0820'}
 el.textContent=t;el.hidden=false;clearTimeout(el.t);el.t=setTimeout(()=>el.hidden=true,4000)}

/* ---- login, daftar, logout ---- */
if(ME){
 const b=$('bAuth');b.textContent=ME.nama.split(' ')[0];
 b.parentElement.insertAdjacentHTML('beforeend',`<div class="dd" id="ddAkun"><b>${esc(ME.nama)}</b><div class="mut">${esc(ME.email)}</div>
  ${ME.role==='admin'?'<a class="opt" href="/admin/index.php">Halaman Admin</a>':''}<a class="opt" href="/pesanan.php">Pesanan Saya</a><div class="opt" id="bKeluar">Keluar</div></div>`);
 b.onclick=e=>{e.stopPropagation();tog(b,'ddAkun')};
 $('bKeluar').onclick=()=>coba(async()=>{await api('logout','POST',{});location.href='/index.php'});
}
document.querySelector('.gbtn').onclick=()=>pesan('Masuk dengan Google belum tersedia.');
async function submitAuth(){
 const er=$('aErr'),btn=$('aBtn'),email=$('aEmail').value.trim(),sandi=$('aPass').value,nama=$('rNama').value.trim(),hp=$('rHp').value.replace(/\D/g,'');
 const salah=t=>{er.textContent=t;er.classList.toggle('show',!!t)};
 const t=!/^\S+@\S+\.\S+$/.test(email)?'Format email belum benar.':sandi.length<8?'Kata sandi minimal 8 karakter.':
  mode==='reg'&&!nama?'Nama lengkap wajib diisi.':mode==='reg'&&hp.length<10?'Nomor HP minimal 10 digit.':!$('aChk').checked?'Setujui syarat dan ketentuan dulu.':'';
 salah(t);if(t)return;
 btn.disabled=true;
 try{const {user}=await api(mode==='reg'?'daftar':'login','POST',{email,sandi,nama,hp});
  location.href=user.role==='admin'?'/admin/index.php':location.pathname==='/login.php'?'/index.php':location.href}
 catch(e){salah(e.message);btn.disabled=false}
}

/* ---- pesan dan bayar ---- */
function toCheckout(){
 if(ME&&ME.role==='admin')return pesan('Akun admin tidak bisa membeli tiket.');
 if(!pilih.length)return pesan('Pilih minimal 1 kursi.');
 if(!ME)return openAuth('Masuk dulu, lalu klik Lanjut ke checkout lagi.');
 coba(async()=>{const {id}=await api('pesanan','POST',{slug:C[sel].id,kursi:pilih});location.href='/checkout.php?id='+id})
}
const bayar=id=>coba(async()=>{await api('bayar&id='+id,'PATCH',{});location.href='/pesanan.php'});
function hitungMundur(el,detik){const f=()=>{el.textContent=String(Math.floor(detik/60)).padStart(2,'0')+':'+String(detik%60).padStart(2,'0');if(detik<=0){location.href='/pesanan.php'}detik--};f();setInterval(f,1000)}

/* ---- cek tiket ---- */
async function cekTiket(){
 const r=$('res');r.classList.add('show');r.innerHTML='Memeriksa...';
 try{const t=await api('cek&kode='+encodeURIComponent($('kode').value));
  r.innerHTML=(t.status==='aktif'?'<span class="badge b-ok">Asli</span><h3>Tiket valid dan belum dipakai</h3>':`<span class="badge b-warn">Sudah dipakai</span><h3>Tiket telah terpakai</h3><p class="mut">Dipindai pada ${esc(t.waktu)}</p>`)+`<p class="mut">${esc(t.konser)} · ${esc(t.kategori)} ${esc(t.kursi)}</p>`+(ME&&ME.role==='admin'&&t.status==='aktif'?'<button class="btn" onclick="klaim()">Klaim tiket (tandai dipakai)</button>':'')}
 catch(e){r.innerHTML=`<span class="badge b-bad">Gagal</span><h3>${esc(e.message)}</h3>`}
}
const kodeUrl=new URLSearchParams(location.search).get('kode');
if($('kode')&&kodeUrl){$('kode').value=kodeUrl;cekTiket()}
const klaim=()=>coba(async()=>{pesan((await api('validasi','PATCH',{kode:$('kode').value})).pesan);cekTiket()});
const hapusKonser=id=>{if(confirm('Hapus konser ini? Bisa dipulihkan di Dashboard.'))coba(async()=>{await api('konser&id='+id,'DELETE',{});location.reload()})};
