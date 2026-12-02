(async function(){
 const $=id=>document.getElementById(id),esc=s=>String(s??'').replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
 const peso=n=>'₱'+Number(n).toFixed(2),params=new URLSearchParams(location.search),sid=params.get('schedule'),grid=$('seatGrid'),selected=new Set();let schedule=null,taken=new Map(),promo=null;
 const alert=(type,msg)=>{let e=$('formAlert');e.className='alert '+(type==='ok'?'alert-ok':'alert-error');e.textContent=msg;e.hidden=false;};
 const banner=(type,msg)=>{let e=$('banner');e.className='alert '+(type==='ok'?'alert-ok':'alert-error');e.textContent=msg;e.hidden=false;};
 try{
  let [sr,br]=await Promise.all([fetch('api/index.php?action=seatmap&schedule_id='+encodeURIComponent(sid))]);
  const seatdata=await sr.json();if(!sr.ok)throw Error(seatdata.error);
  // schedule data is retrieved through the production endpoint by resolving schedule id from the DB
  const rr=await fetch('api/index.php?action=schedule&schedule_id='+encodeURIComponent(sid));const sd=await rr.json();if(!rr.ok)throw Error(sd.error);schedule=sd;
  (seatdata.taken||[]).forEach(x=>taken.set(x.label,x.state));
 }catch(e){$('seatPage').hidden=true;$('backLink').hidden=true;$('notFound').hidden=false;return;}
 $('backLink').href='show.php?id='+schedule.production_id;$('showTitle').textContent=schedule.title;$('showWhen').textContent=schedule.show_date+' · '+schedule.show_time+' · Main Stage';$('seatPrice').textContent=peso(schedule.ticket_price);
 function render(){let html='<div class="col-labels"><span class="row-label"></span>'+Array.from({length:10},(_,i)=>`<span class="col-label">${i+1}</span>`).join('')+'</div>';for(const row of 'ABCDEFGH'){html+='<div class="seat-row"><span class="row-label">'+row+'</span>';for(let c=1;c<=10;c++){let id=row+c,st=taken.get(id)||(selected.has(id)?'sel':'a'),locked=!!taken.has(id);html+=`<button type="button" class="seat ${st}" data-seat="${id}" ${locked?'disabled':''} aria-pressed="${selected.has(id)}">${st==='booked'?'×':''}</button>`;}html+='</div>';}grid.innerHTML=html;update();}
 function update(){let list=[...selected].sort(),sub=list.length*Number(schedule.ticket_price),disc=promo&&list.length>=Number(promo.min_seats)?Math.round(sub*Number(promo.discount_percent))/100:0;$('seatList').textContent=list.join(', ')||'None yet';$('subtotal').textContent=peso(sub);$('discountRow').hidden=!disc;$('discount').textContent='-'+peso(disc);$('total').textContent=peso(sub-disc);$('proceed').disabled=!list.length;}
 grid.addEventListener('click',e=>{let b=e.target.closest('[data-seat]');if(!b)return;let id=b.dataset.seat;if(selected.has(id))selected.delete(id);else if(selected.size<10)selected.add(id);else return banner('error','Maximum 10 seats per booking.');render();});
 $('applyPromo').addEventListener('click',async()=>{let code=$('promoCode').value.trim().toUpperCase();let r=await fetch('api/index.php?action=promos'),d=await r.json();promo=(d.promos||[]).find(x=>x.code===code)||null;$('promoMsg').textContent=promo?'Promo selected. Eligibility will be checked when reserving.':'Invalid or expired promo code.';update();});
 $('proceed').addEventListener('click',async()=>{if(!selected.size)return;let token=document.querySelector('meta[name="csrf-token"]')?.content;try{let r=await fetch('api/index.php?action=reserve',{method:'POST',headers:{'Content-Type':'application/json','X-CSRF-Token':token},body:JSON.stringify({schedule_id:sid,seats:[...selected],promo_code:promo?.code||''})});let d=await r.json();if(!r.ok)throw Error(d.error);location.href='booking.php?ref='+encodeURIComponent(d.booking_ref);}catch(e){alert('error',e.message);await refreshTaken();}});
 async function refreshTaken(){let r=await fetch('api/index.php?action=seatmap&schedule_id='+sid),d=await r.json();taken.clear();(d.taken||[]).forEach(x=>taken.set(x.label,x.state));render();}
 render();
 const m=$('menuBtn'),n=$('navLinks');if(m&&n)m.addEventListener('click',()=>{let o=n.classList.toggle('open');m.setAttribute('aria-expanded',String(o));});
})();
