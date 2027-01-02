const FEE=10000, idr=n=>'Rp'+n.toLocaleString('id-ID');
const $=id=>document.getElementById(id);
const simpan=(k,v)=>sessionStorage.setItem(k,JSON.stringify(v)), baca=k=>JSON.parse(sessionStorage.getItem(k));
const poster=c=>c.img?`<img class="poster" src="${c.img}" alt="Poster ${c.a}" style="padding:0;width:100%;object-fit:cover">`
 :`<div class="poster" style="--t:${c.t}"><div class="tour">${c.tour}</div><div class="art">${c.a}</div><div class="yr">${c.y}</div></div>`;
const evCard=(c,i)=>`<div class="ev" onclick="openDetail(${i})">${poster(c)}<h3>${c.a} - ${c.n}</h3><div class="mut" style="font-size:12px">${c.date}</div><span class="tag">K-pop · mulai dari ${idr(c.price)}</span><div class="bar"><div class="dt">${c.mon}<b>${c.day}</b></div><div><div style="font-size:12px;font-weight:600">${c.venue}</div><div class="mut" style="font-size:11px">${c.city}</div></div><span class="badge ${c.bc}" style="margin-left:auto;font-size:10px">${c.st}</span></div>${ME&&ME.role==='admin'?`<div onclick="event.stopPropagation()" style="display:flex;gap:8px"><a class="btn sm" href="/admin/index.php?edit=${c.oid}">Ubah</a><button class="btn ghost sm" onclick="hapusKonser('${c.oid}')">Hapus</button></div>`:''}</div>`;

function openDetail(i){location.href='/detail.php?k='+C[i].id}
/* ---- pencarian: hanya dari data database ---- */
const rapi=t=>t.toLowerCase().replace(/[^a-z0-9 ]/g,'');
function cocok(c,q){const k=rapi(q).trim();return !k||[c.a,c.n,c.city,c.venue].some(t=>(' '+rapi(t)).includes(' '+k))}
const url=new URLSearchParams(location.search), kota=url.get('kota');
const tabOk={depan:c=>c.sisaHari>=0,minggu:c=>c.sisaHari>=0&&c.sisaHari<7,lalu:c=>c.sisaHari<0,semua:()=>true};
let tab=url.get('q')||kota?'semua':'depan';
function tampilkan(q){if(!$('gridEvents'))return;
 $('gridEvents').innerHTML=C.map((c,i)=>cocok(c,q)&&tabOk[tab](c)&&(!kota||c.city===kota)?evCard(c,i):'').join('')||'<p class="mut">Konser tidak ditemukan.</p>'}
document.querySelectorAll('.cari').forEach(box=>{const input=box.querySelector('input'),saran=box.querySelector('.saran');
 input.addEventListener('input',()=>{const q=input.value;
  saran.innerHTML=rapi(q).trim()?C.map((c,i)=>cocok(c,q)?`<div class="opt" onclick="openDetail(${i})"><span>${c.a}</span><span class="mut">${c.city}</span></div>`:'').join(''):'';
  if(input.id==='qEvents')tampilkan(q)})});
document.querySelectorAll('[data-tab]').forEach(el=>{el.querySelector('small').textContent=C.filter(tabOk[el.dataset.tab]).length+' konser';
 el.classList.toggle('on',el.dataset.tab===tab);
 el.onclick=()=>{tab=el.dataset.tab;document.querySelectorAll('[data-tab]').forEach(x=>x.classList.toggle('on',x===el));tampilkan($('qEvents').value)}});
if($('qEvents'))$('qEvents').value=url.get('q')||'';
tampilkan(url.get('q')||'');
if($('gridHome'))$('gridHome').innerHTML=C.map((c,i)=>[c,i]).filter(([c])=>c.sisaHari>=0).slice(0,4).map(([c,i])=>evCard(c,i)).join('');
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

/* ---- detail: denah kursi ---- */
let sel=0,pilih=[];
if($('cats')){
 sel=Math.max(0,C.findIndex(c=>c.id===new URLSearchParams(location.search).get('k')));
 const c=C[sel],tutup=c.st==='Segera dibuka'||c.st==='Sudah lewat';
 $('dPoster').innerHTML=poster(c);$('dTitle').innerHTML=c.a+' - '+c.n;$('dMeta').innerHTML=c.date+'<br>'+c.venue+', '+c.city;
 $('cats').innerHTML='<div class="panggung">PANGGUNG</div>'+c.kat.map((k,j)=>{
  const jumlah=k.s+c.terisi.filter(id=>id.startsWith(k.k+'-')).length;
  return `<div class="blok"><div class="mut"><b>${k.k}</b> · ${idr(k.h)} · sisa ${k.s}</div><div class="denah k${j}">`+Array.from({length:jumlah},(_,n)=>{
   const id=k.k+'-'+(n+1),label=String.fromCharCode(65+Math.floor(n/10))+(n%10+1);
   return `<button class="kursi" data-id="${id}" data-h="${k.h}" title="${k.k} ${label}" ${tutup||c.terisi.includes(id)?'disabled':''}>${label}</button>`}).join('')+'</div></div>'}).join('')
  +'<p class="mut" id="dPilih">Belum ada kursi dipilih.</p>';
 $('cats').onclick=e=>{const b=e.target.closest('.kursi');if(!b)return;const er=$('dErr'),id=b.dataset.id;er.classList.remove('show');
  if(pilih.includes(id))pilih=pilih.filter(x=>x!==id);
  else if(pilih.length>=4){er.textContent='Maksimal 4 tiket per pesanan.';er.classList.add('show');return}
  else pilih.push(id);
  b.classList.toggle('dipilih');
  const dipilih=[...document.querySelectorAll('.kursi.dipilih')];
  $('dPilih').textContent=dipilih.length?'Kursi: '+dipilih.map(x=>x.title).join(', '):'Belum ada kursi dipilih.';
  $('dTotal').textContent=idr(dipilih.reduce((s,x)=>s+ +x.dataset.h,0))};
 if(tutup){const b=document.querySelector('[onclick="toCheckout()"]');b.disabled=true;b.textContent=c.st}
}
/* ---- sign in modal ---- */
let mode='login';
function openAuth(note){document.getElementById('modal').classList.add('open');const n=document.getElementById('authNote');n.style.display=note?'block':'none';n.textContent=note||''}
function closeAuth(){document.getElementById('modal').classList.remove('open');if($('halamanLogin'))location.href='/index.php'}
function authTab(m){mode=m;document.getElementById('tLogin').classList.toggle('on',m==='login');document.getElementById('tReg').classList.toggle('on',m==='reg');
 document.getElementById('fReg').style.display=m==='reg'?'block':'none';document.getElementById('aBtn').textContent=m==='reg'?'Buat akun':'Masuk'}
/* ---- dropdown header ---- */
function closeDD(){document.querySelectorAll('.dd').forEach(d=>d.classList.remove('open'));document.querySelectorAll('.ic').forEach(i=>i.classList.remove('on'))}
function tog(btn,id){const d=document.getElementById(id),o=d.classList.contains('open');closeDD();if(!o){d.classList.add('open');btn.classList.add('on')}}
document.getElementById('bSearch').onclick=e=>{e.stopPropagation();tog(e.currentTarget,'ddSearch')};
document.addEventListener('click',e=>{if(!e.target.closest('.dd'))closeDD();if(!e.target.closest('.cari'))document.querySelectorAll('.saran').forEach(x=>x.innerHTML='')});

if($('halamanLogin'))openAuth();
