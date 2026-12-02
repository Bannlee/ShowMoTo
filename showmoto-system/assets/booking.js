(async function(){
 const $=id=>document.getElementById(id),peso=n=>'₱'+Number(n).toFixed(2),params=new URLSearchParams(location.search);
 const root=document.querySelector('main .container')||document.querySelector('main');
 try{
  const r=await fetch('api/index.php?action=my_bookings'),d=await r.json();if(!r.ok)throw Error(d.error);
  const list=d.bookings||[];if(!list.length){root.insertAdjacentHTML('beforeend','<section class="card"><h2>No bookings yet</h2><p>Your reservations will appear here.</p><a class="btn" href="index.php#productions">Browse productions</a></section>');return;}
  const chosen=params.get('ref');const rows=list.filter(b=>!chosen||b.booking_ref===chosen);
  rows.forEach(b=>{let box=document.createElement('section');box.className='card';box.style.margin='18px 0';box.innerHTML=`<h2>${b.title}</h2><p><b>Reference:</b> ${b.booking_ref}</p><p>${b.show_date} · ${b.show_time}</p><p><b>Seats:</b> ${b.seats||'—'}</p><p><b>Total:</b> ${peso(b.total_amount)}</p><p><b>Status:</b> ${b.status}</p>${b.status==='Pending'?`<form class="proof-form" enctype="multipart/form-data"><input type="hidden" name="booking_ref" value="${b.booking_ref}"><label>Payment proof (JPG/PNG/WEBP, max 5MB)</label><input type="file" name="proof" accept="image/png,image/jpeg,image/webp" required><button class="btn" type="submit">Upload payment proof</button></form>`:''}`;root.appendChild(box);});
  root.querySelectorAll('.proof-form').forEach(f=>f.addEventListener('submit',async e=>{e.preventDefault();let fd=new FormData(f);fd.append('csrf',document.querySelector('meta[name="csrf-token"]').content);let r=await fetch('api/index.php?action=upload_proof',{method:'POST',body:fd});let d=await r.json();if(!r.ok)alert(d.error);else location.reload();}));
 }catch(e){root.insertAdjacentHTML('beforeend',`<p class="alert alert-error">${e.message}</p>`);}
})();
