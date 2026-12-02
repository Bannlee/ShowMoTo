(async function(){
 const $=id=>document.getElementById(id);
 const esc=s=>String(s??'').replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
 const token=()=>document.querySelector('meta[name="csrf-token"]')?.content||'';
 async function req(action,data){
  const r=await fetch('api/index.php?action='+encodeURIComponent(action)+(action==='promos'?'&admin=1':''),{
   method:data?'POST':'GET',
   headers:data?{'Content-Type':'application/json','X-CSRF-Token':token()}:{},
   body:data?JSON.stringify(data):undefined
  });
  let d;try{d=await r.json()}catch(_){throw Error('Server returned an invalid response. Check the PHP error log.')}
  if(!r.ok)throw Error(d.error||'Request failed.');return d;
 }
 async function load(){
  const d=await req('promos');window.showmotoPromos=d.promos;
  $('rows').innerHTML=d.promos.map(p=>`<tr>
   <td>${esc(p.code)}</td><td>${esc(p.title||p.code)}</td><td>${Number(p.discount_percent)}%</td>
   <td>${esc(p.valid_until||'No expiry')}</td><td>${Number(p.is_active)?'Active':'Inactive'}</td>
   <td><button type="button" class="btn btn-outline" data-edit="${p.promo_id}">Edit</button></td>
  </tr>`).join('')||'<tr><td colspan="6">No promos yet.</td></tr>';
 }
 function resetForm(){ $('promoForm').reset();$('promoForm').dataset.id='';$('pfHeading').textContent='Add Promo'; }
 $('addPromo').addEventListener('click',()=>{resetForm();$('promoDlg').showModal()});
 $('pfCancel').addEventListener('click',()=>$('promoDlg').close());
 $('rows').addEventListener('click',e=>{
  const b=e.target.closest('[data-edit]');if(!b)return;
  const p=(window.showmotoPromos||[]).find(x=>String(x.promo_id)===b.dataset.edit);if(!p)return;
  resetForm();$('promoForm').dataset.id=p.promo_id;$('pfHeading').textContent='Edit Promo';
  $('pf-code').value=p.code||'';$('pf-title').value=p.title||p.code||'';
  $('pf-desc').value=p.description||'';$('pf-percent').value=p.discount_percent||'';
  $('pf-until').value=p.valid_until||'';$('pf-active').value=String(p.is_active?1:0);
  $('promoDlg').showModal();
 });
 $('promoForm').addEventListener('submit',async e=>{
  e.preventDefault();
  const code=$('pf-code').value.trim().toUpperCase(),title=$('pf-title').value.trim();
  const pct=Number($('pf-percent').value);
  if(!/^[A-Z0-9_-]{3,40}$/.test(code)){alert('Promo code must be 3–40 letters, numbers, underscores or hyphens.');return}
  if(!title){alert('Enter a promo title.');return}
  if(!Number.isFinite(pct)||pct<=0||pct>100){alert('Discount must be between 1 and 100%.');return}
  const data={promo_id:$('promoForm').dataset.id||0,code,title,description:$('pf-desc').value.trim(),discount_percent:pct,min_seats:1,valid_until:$('pf-until').value,is_active:Number($('pf-active').value)};
  const save=$('promoForm').querySelector('button[type="submit"]');save.disabled=true;save.textContent='Saving…';
  try{await req('save_promo',data);$('promoDlg').close();await load();alert('Promo saved successfully.')}
  catch(x){alert(x.message)}
  finally{save.disabled=false;save.textContent='Save Promo'}
 });
 try{await load()}catch(e){alert(e.message)}
})();