(async function(){
 const $=id=>document.getElementById(id), esc=s=>String(s??'').replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
 const peso=n=>'₱'+Number(n).toLocaleString('en-PH',{minimumFractionDigits:2,maximumFractionDigits:2});
 const cards=$('cards'), promos=$('promos');
 try{
  const r=await fetch('api/index.php?action=productions');const data=await r.json();
  cards.innerHTML=(data.productions||[]).map(p=>`<article class="card" data-status="${esc(p.status)}" data-title="${esc(p.title.toLowerCase())}">
   <div class="poster">${p.poster_path?`<img src="${esc(p.poster_path)}" alt="${esc(p.title)}">`:'[Poster]'}</div>
   <h3>${esc(p.title)}</h3><div class="meta">${p.first_date?new Date(p.first_date+'T00:00:00').toLocaleDateString('en-PH'):'Schedule to be announced'} · Main Stage</div>
   <span class="pill">${esc(p.status)}</span><a class="btn btn-block" href="show.php?id=${p.production_id}">View Schedules</a></article>`).join('')||'<p>No productions are currently listed.</p>';
  const promoCards=(data.promos||[]).map(p=>`<article class="card promo"><div class="code">${esc(p.code)}</div><h3>${esc(p.description)}</h3><div class="meta">${Number(p.discount_percent)}% off · Minimum ${p.min_seats} seat(s)${p.valid_until?' · Valid until '+esc(p.valid_until):''}</div></article>`).join('');
  const grid=promos.querySelector('.grid'); if(grid)grid.innerHTML=promoCards||'<p>No active promos.</p>';
 }catch(e){console.error(e)}
 const menuBtn=$('menuBtn'),navLinks=$('navLinks');if(menuBtn&&navLinks)menuBtn.addEventListener('click',()=>{const o=navLinks.classList.toggle('open');menuBtn.setAttribute('aria-expanded',String(o));});
 const search=$('search');if(search)search.addEventListener('input',()=>{const q=search.value.toLowerCase();let n=0;cards.querySelectorAll('.card').forEach(c=>{c.hidden=!c.dataset.title.includes(q);if(!c.hidden)n++;});$('noResults').hidden=n>0;});
})();
