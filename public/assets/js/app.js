const FEE=10000, idr=n=>'Rp'+n.toLocaleString('id-ID');
const $=id=>document.getElementById(id);
const simpan=(k,v)=>sessionStorage.setItem(k,JSON.stringify(v)), baca=k=>JSON.parse(sessionStorage.getItem(k));
const poster=c=>c.img?`<img class="poster" src="${c.img}" alt="Poster ${c.a}" style="padding:0;width:100%;object-fit:cover">`
 :`<div class="poster" style="--t:${c.t}"><div class="tour">${c.tour}</div><div class="art">${c.a}</div><div class="yr">${c.y}</div></div>`;
const evCard=(c,i)=>`<div class="ev" onclick="openDetail(${i})">${poster(c)}<h3>${c.a} - ${c.n}</h3><div class="mut" style="font-size:12px">${c.date}</div><span class="tag">K-pop · mulai dari ${idr(c.price)}</span><div class="bar"><div class="dt">${c.mon}<b>${c.day}</b></div><div><div style="font-size:12px;font-weight:600">${c.venue}</div><div class="mut" style="font-size:11px">${c.city}</div></div><span class="badge ${c.bc}" style="margin-left:auto;font-size:10px">${c.st}</span></div></div>`;

function openDetail(i){location.href='/detail.php?k='+C[i].id}
/* ---- pencarian: hanya dari data database ---- */
const rapi=t=>t.toLowerCase().replace(/[^a-z0-9 ]/g,'');
function cocok(c,q){const k=rapi(q).trim();return !k||[c.a,c.n,c.city,c.venue].some(t=>(' '+rapi(t)).includes(' '+k))}
const url=new URLSearchParams(location.search), kota=url.get('kota');
function tampilkan(q){if(!$('gridEvents'))return;
 $('gridEvents').innerHTML=C.map((c,i)=>cocok(c,q)&&(!kota||c.city===kota)?evCard(c,i):'').join('')||'<p class="mut">Konser tidak ditemukan.</p>'}
document.querySelectorAll('.cari').forEach(box=>{const input=box.querySelector('input'),saran=box.querySelector('.saran');
 input.addEventListener('input',()=>{const q=input.value;
  saran.innerHTML=rapi(q).trim()?C.map((c,i)=>cocok(c,q)?`<div class="opt" onclick="openDetail(${i})"><span>${c.a}</span><span class="mut">${c.city}</span></div>`:'').join(''):'';
  if(input.id==='qEvents')tampilkan(q)})});
if($('qEvents'))$('qEvents').value=url.get('q')||'';
tampilkan(url.get('q')||'');
if($('gridHome'))$('gridHome').innerHTML=C.slice(0,4).map(evCard).join('');
if($('oPoster2')&&C[1]){$('oPoster2').innerHTML=poster(C[0]);$('oPoster3').innerHTML=poster(C[1])}
if($('tbody')){
document.getElementById('tbody').innerHTML=C.map((c,i)=>`<tr id="r${i}"><td>${c.a} - ${c.n}</td><td>${c.date.split(', ')[1]}</td><td>${c.city}</td><td><span class="badge ${c.bc}" id="s${i}">${c.st}</span></td><td id="a${i}"><button class="chip">Ubah</button> <button class="chip" style="color:var(--bad)" onclick="softDel(${i})">Hapus</button></td></tr>`).join('');
}

function softDel(i){const r=document.getElementById('r'+i);r.classList.add('del');document.getElementById('s'+i).className='badge b-bad';document.getElementById('s'+i).textContent='Dihapus';document.getElementById('a'+i).innerHTML=`<button class="chip" onclick="restore(${i})">Pulihkan</button>`}
function restore(i){const c=C[i],r=document.getElementById('r'+i);r.classList.remove('del');document.getElementById('s'+i).className='badge '+c.bc;document.getElementById('s'+i).textContent=c.st;document.getElementById('a'+i).innerHTML=`<button class="chip">Ubah</button> <button class="chip" style="color:var(--bad)" onclick="softDel(${i})">Hapus</button>`}
/* QR contoh */
document.querySelectorAll('.qr').forEach(q=>{let s=7;const r=()=>{s=(s*9301+49297)%233280;return s/233280},N=21;
 const f=(x,y)=>{const b=(ox,oy)=>{const dx=x-ox,dy=y-oy;if(dx<0||dy<0||dx>6||dy>6)return null;return dx==0||dx==6||dy==0||dy==6||(dx>=2&&dx<=4&&dy>=2&&dy<=4)};
  for(const [ox,oy] of [[0,0],[14,0],[0,14]]){const v=b(ox,oy);if(v!==null)return v}
  if((x==7||x==13)&&y<8||(y==7||y==13)&&x<8)return false;return r()>.52};
 let h='';for(let y=0;y<N;y++)for(let x=0;x<N;x++)h+=`<s class="${f(x,y)?'k':''}"></s>`;q.innerHTML=h});

if($('stage')&&C.length){
const stage=document.getElementById('stage');
stage.innerHTML=C.map((c,i)=>`<div class="c" data-i="${i}">${poster(c)}</div>`).join('');
const cards=[...stage.children];let act=0,timer;
function layout(){const N=C.length;
 cards.forEach((el,i)=>{let d=i-act;if(d>N/2)d-=N;if(d<-N/2)d+=N;const v=Math.abs(d)<=3;
  el.style.transform=`rotate(${d*17}deg)`;el.style.opacity=v?1-Math.abs(d)*.2:0;el.style.zIndex=10-Math.abs(d);el.style.pointerEvents=v?'auto':'none';el.classList.toggle('act',d===0)});
 const c=C[act];document.getElementById('now').innerHTML=`<h2>${c.a} - ${c.n}</h2><div class="meta">${c.date} · ${c.venue}, ${c.city} · mulai dari ${idr(c.price)}</div><button class="btn" onclick="openDetail(${act})">Beli tiket</button>`}
window.move=function move(n){act=(act+n+C.length)%C.length;layout();restart()}
function restart(){clearInterval(timer);timer=setInterval(()=>{if(true)move(1)},4500)}
cards.forEach((el,i)=>el.addEventListener('click',()=>{if(i===act)openDetail(i);else{act=i;layout();restart()}}));
let sx=null;const arc=document.getElementById('arc');
arc.addEventListener('pointerdown',e=>sx=e.clientX);
window.addEventListener('pointerup',e=>{if(sx===null)return;const d=e.clientX-sx;sx=null;if(Math.abs(d)>50)move(d<0?1:-1)});
layout();restart();

}

/* ---- detail ---- */
let sel=0,qty=[0,0,0];
const price=j=>C[sel].kat[j].h;
if($('cats')){
 sel=Math.max(0,C.findIndex(c=>c.id===new URLSearchParams(location.search).get('k')));
 const c=C[sel];qty=c.kat.map(()=>0);
 $('dCrumb').innerHTML=c.a;$('dPoster').innerHTML=poster(c);$('dTitle').innerHTML=c.a+' - '+c.n;$('dMeta').innerHTML=c.date+'<br>'+c.venue+', '+c.city;
 $('cats').innerHTML=c.kat.map((k,j)=>`<div class="row"><div><b>${k.k}</b><div class="mut" style="font-size:12px">Sisa ${k.s} tiket</div></div><div style="text-align:right"><b>${idr(k.h)}</b><div style="margin-top:4px"><span class="stepper"><button onclick="chg(${j},-1)">-</button><span id="q${j}">0</span><button onclick="chg(${j},1)">+</button></span></div></div></div>`).join('');
 if(c.st==='Segera dibuka'){const b=document.querySelector('[onclick="toCheckout()"]');b.disabled=true;b.textContent='Segera dibuka'}
 fetch(`https://api.open-meteo.com/v1/forecast?latitude=${c.lat}&longitude=${c.lng}&current=temperature_2m,wind_speed_10m,cloud_cover,precipitation`)
  .then(r=>{if(!r.ok)throw 0;return r.json()})
  .then(({current:w})=>{$('wSuhu').textContent=Math.round(w.temperature_2m)+'°C';
   $('wLangit').textContent=w.precipitation>0?'Hujan':w.cloud_cover>50?'Berawan':'Cerah';
   $('wInfo').textContent=`Hujan ${w.precipitation} mm · Angin ${Math.round(w.wind_speed_10m)} km/jam`})
  .catch(()=>$('wLangit').textContent='Gagal dimuat, coba muat ulang.');
}
function total(){$('dTotal').textContent=idr(qty.reduce((s,q,j)=>s+q*price(j),0));qty.forEach((q,j)=>$('q'+j).textContent=q)}
function chg(j,d){const t=qty.reduce((a,b)=>a+b,0),e=$('dErr');e.classList.remove('show');
 if(d>0&&(t>=4||qty[j]>=C[sel].kat[j].s)){e.textContent=t>=4?'Maksimal 4 tiket per pesanan.':'Kuota tidak mencukupi.';e.classList.add('show');return}
 qty[j]=Math.max(0,qty[j]+d);total()}
function toCheckout(){const e=$('dErr');
 if(!qty.some(q=>q>0)){e.textContent='Pilih minimal 1 tiket.';e.classList.add('show');return}
 simpan('pesan',{id:C[sel].id,qty});
 if(!baca('masuk')){openAuth('Masuk dulu untuk melanjutkan pembelian.');return}
 location.href='/checkout.php'}

/* ---- checkout ---- */
if($('cPoster')){
 const p=baca('pesan'),c=p&&C.find(x=>x.id===p.id);
 if(!c)location.replace('/events.php');else{
  const sub=p.qty.reduce((s,q,j)=>s+q*c.kat[j].h,0);
  $('cPoster').innerHTML=poster(c);$('cTitle').innerHTML=c.a+' - '+c.n;$('cMeta').innerHTML=c.date+' · '+c.venue+', '+c.city;
  $('cLine').textContent=p.qty.map((q,j)=>q?c.kat[j].k+' × '+q:'').filter(Boolean).join(', ');
  $('cSub').textContent=idr(sub);$('cTot').textContent=idr(sub+FEE);
  let s=900;setInterval(()=>{s=Math.max(0,s-1);$('tm').textContent=String(Math.floor(s/60)).padStart(2,'0')+':'+String(s%60).padStart(2,'0')},1000)}}
function pay(){const v=document.getElementById('cHp').value.replace(/\D/g,''),e=document.getElementById('hpErr'),f=document.getElementById('cHp');
 if(v.length<10){e.classList.add('show');f.classList.add('err');return}e.classList.remove('show');f.classList.remove('err');location.href='/pesanan.php'}

/* ---- cek tiket ---- */
function fill(v){document.getElementById('kode').value=v;cekTiket()}
function cekTiket(){const k=document.getElementById('kode').value.trim().toUpperCase(),r=document.getElementById('res');
 let h;if(!k){h=`<span class="badge b-warn">Kosong</span><h3 style="margin-top:8px">Masukkan kode tiket terlebih dahulu</h3>`}
 else if(k==='SPL-8F2K-91QD')h=`<span class="badge b-ok">Asli</span><h3 style="margin-top:8px">Tiket valid dan belum dipakai</h3><p class="mut" style="font-size:12px">ENHYPEN - WORLD TOUR: JAKARTA · CAT 1 · Pemegang: Athalia</p>`;
 else if(k==='SPL-USED-0001')h=`<span class="badge b-warn">Sudah dipakai</span><h3 style="margin-top:8px">Tiket ini sudah dipindai pada 12 Des 2026, 18.42</h3><p class="mut" style="font-size:12px">Waspada jika kamu membeli tiket ini dari pihak lain.</p>`;
 else h=`<span class="badge b-bad">Tidak ditemukan</span><h3 style="margin-top:8px">Kode tidak terdaftar di Spotlite</h3><p class="mut" style="font-size:12px">Tiket mungkin palsu. Jangan lakukan pembayaran lagi.</p>`;
 r.innerHTML=h;r.classList.add('show')}

/* ---- sign in modal ---- */
let mode='login';
function openAuth(note){document.getElementById('modal').classList.add('open');const n=document.getElementById('authNote');n.style.display=note?'block':'none';n.textContent=note||''}
function closeAuth(){document.getElementById('modal').classList.remove('open');if($('halamanLogin'))location.href='/index.php'}
function authTab(m){mode=m;document.getElementById('tLogin').classList.toggle('on',m==='login');document.getElementById('tReg').classList.toggle('on',m==='reg');
 document.getElementById('fReg').style.display=m==='reg'?'block':'none';document.getElementById('aBtn').textContent=m==='reg'?'Buat akun':'Masuk'}
function submitAuth(){const e=document.getElementById('aEmail'),p=document.getElementById('aPass'),er=document.getElementById('aErr');let msg='';
 [e,p].forEach(x=>x.classList.remove('err'));
 if(!/^\S+@\S+\.\S+$/.test(e.value)){msg='Format email belum benar.';e.classList.add('err')}
 else if(p.value.length<8){msg='Kata sandi minimal 8 karakter.';p.classList.add('err')}
 else if(mode==='reg'&&document.getElementById('rNama').value.trim()===''){msg='Nama lengkap wajib diisi.'}
 else if(!document.getElementById('aChk').checked){msg='Setujui syarat dan ketentuan dulu.'}
 er.textContent=msg;er.classList.toggle('show',!!msg);if(msg)return;
 simpan('masuk',true);
 location.href=baca('pesan')?'/checkout.php':'/index.php'}
/* ---- dropdown header ---- */
function closeDD(){document.querySelectorAll('.dd').forEach(d=>d.classList.remove('open'));document.querySelectorAll('.ic').forEach(i=>i.classList.remove('on'))}
function tog(btn,id){const d=document.getElementById(id),o=d.classList.contains('open');closeDD();if(!o){d.classList.add('open');btn.classList.add('on')}}
document.getElementById('bSearch').onclick=e=>{e.stopPropagation();tog(e.currentTarget,'ddSearch')};
document.getElementById('bLang').onclick=e=>{e.stopPropagation();tog(e.currentTarget,'ddLang')};
document.addEventListener('click',e=>{if(!e.target.closest('.dd'))closeDD();if(!e.target.closest('.cari'))document.querySelectorAll('.saran').forEach(x=>x.innerHTML='')});
function pickLang(el){document.querySelectorAll('#ddLang .opt').forEach(o=>{o.classList.remove('on');o.lastElementChild.textContent=''});el.classList.add('on');el.lastElementChild.innerHTML='&#10003;'}

if($('halamanLogin'))openAuth();
