(async function(){
 const $=id=>document.getElementById(id), esc=s=>String(s??'').replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
 const peso=n=>'₱'+Number(n).toFixed(2),id=new URLSearchParams(location.search).get('id');
 const root=$('showRoot'),nf=$('notFound');
 try{
  const r=await fetch('api/index.php?action=production&id='+encodeURIComponent(id));const p=await r.json();if(!r.ok)throw Error(p.error);
  document.title='ShowMoTo | '+p.title;
  const rows=(p.schedules||[]).map(s=>{const left=Math.max(0,Number(s.seat_capacity)-Number(s.taken));return `<div class="schedule-card"><div class="when"><div class="date">${new Date(s.show_date+'T00:00:00').toLocaleDateString('en-PH',{weekday:'short',month:'short',day:'numeric',year:'numeric'})}</div><div class="time">${esc(s.show_time)} · Main Stage</div></div><div class="cost"><div class="price">${peso(s.ticket_price)} <span class="meta">per seat</span></div><div class="seats-left${left===0?' out':''}">${left===0?'Sold out':left+' seats left'}</div></div>${left?`<a class="btn" href="seatselect.php?schedule=${s.schedule_id}">View Seat Map</a>`:'<span class="btn btn-disabled">Sold Out</span>'}</div>`}).join('');
  root.innerHTML=`<div class="show-layout"><div class="show-poster">${p.poster_path?`<img src="${esc(p.poster_path)}" alt="${esc(p.title)}">`:'[Poster]'}</div><div class="show-info"><span class="eyebrow-dark">${esc(p.status)}</span><h1>${esc(p.title)}</h1><p class="synopsis">${esc(p.synopsis||'')}</p>${p.director?`<p>Director: ${esc(p.director)}</p>`:''}<div class="label">Schedules</div><div class="schedule-list">${rows||'<p>No schedules available.</p>'}</div></div></div>`;
 }catch(e){nf.hidden=false;root.innerHTML='';}
 const m=$('menuBtn'),n=$('navLinks');if(m&&n)m.addEventListener('click',()=>{let o=n.classList.toggle('open');m.setAttribute('aria-expanded',String(o));});
})();
