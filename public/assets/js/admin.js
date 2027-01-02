let edit=null;
$('rows').innerHTML=K.map((k,i)=>`<tr class="${k.hapus?'del':''}"><td>${esc(k.artis)} - ${esc(k.judul)}</td><td>${esc(k.tanggal.replace('T',' '))}</td><td>${esc(k.kota)}</td><td>${k.hapus
 ?`<button class="chip" onclick="aksi(${i},'PATCH')">Pulihkan</button>`
 :`<button class="chip" onclick="ubah(${i})">Ubah</button> <button class="chip" onclick="aksi(${i},'DELETE')">Hapus</button>`}</td></tr>`).join('');
const aksi=(i,m)=>coba(async()=>{await api('konser&id='+K[i].id,m,{});location.reload()});
function ubah(i){const k=K[i];edit=k.id;$('fJudul').textContent='Ubah konser';
 ['artis','judul','kota','venue','tanggal','status'].forEach(f=>$(f).value=k[f]);
 ['harga','kuota'].forEach(f=>document.querySelectorAll('.'+f).forEach((el,j)=>el.value=k[f][j]));
 $('form').scrollIntoView()}
const baca64=f=>new Promise((ok,no)=>{const r=new FileReader();r.onload=()=>ok(r.result);r.onerror=no;r.readAsDataURL(f)});
$('simpan').onclick=()=>coba(async()=>{
 const d={};for(const f of ['artis','judul','kota','venue','tanggal','status']){d[f]=$(f).value.trim();if(!d[f])throw new Error('Isian '+f+' wajib diisi.')}
 for(const f of ['harga','kuota'])d[f]=[...document.querySelectorAll('.'+f)].map(el=>{if(el.value===''||+el.value<0)throw new Error('Lengkapi harga dan kuota.');return +el.value});
 const file=$('foto').files[0];
 if(file){if(file.size>2e6)throw new Error('Foto maksimal 2 MB.');d.foto=await baca64(file)}
 $('simpan').disabled=true;
 try{await api(edit?'konser&id='+edit:'konser',edit?'PUT':'POST',d);location.reload()}finally{$('simpan').disabled=false}
});
$('vBtn').onclick=()=>coba(async()=>pesan((await api('validasi','PATCH',{kode:$('vKode').value})).pesan));
const tandai=kode=>coba(async()=>{await api('validasi','PATCH',{kode});location.reload()});
const idUbah=new URLSearchParams(location.search).get('edit');
if(idUbah){const i=K.findIndex(k=>k.id===idUbah);if(i>=0)ubah(i)}
