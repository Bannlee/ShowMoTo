(async function(){
 const $=id=>document.getElementById(id);
 const esc=s=>String(s??'').replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
 const token=()=>document.querySelector('meta[name="csrf-token"]')?.content||'';
 async function req(action,data){
  const r=await fetch('api/index.php?action='+encodeURIComponent(action),{
   method:data?'POST':'GET',
   headers:data?{'Content-Type':'application/json','X-CSRF-Token':token()}:{},
   body:data?JSON.stringify(data):undefined
  });
  let d;try{d=await r.json()}catch(_){throw Error('Server returned an invalid response. Check the PHP error log.')}
  if(!r.ok)throw Error(d.error||'Request failed.');return d;
 }
 async function load(){
  const d=await req('admin_productions');
  $('rows').innerHTML=d.productions.map(p=>`<tr>
   <td>${esc(p.title)}</td><td>${esc(p.start_date||'—')} – ${esc(p.end_date||'—')}</td>
   <td>${Number(p.schedule_count)||0} schedule(s)</td><td>${esc(p.status)}</td>
   <td><button type="button" class="btn btn-outline" data-edit="${p.production_id}">Edit</button>
   <button type="button" class="btn" data-schedule="${p.production_id}" data-name="${esc(p.title)}">Schedules</button></td>
  </tr>`).join('')||'<tr><td colspan="5">No productions yet.</td></tr>';
  window.showmotoProductions=d.productions;
 }
 function resetForm(){
  $('prodForm').reset();$('prodForm').dataset.id='';$('pfHeading').textContent='Add Production';
  $('pf-poster-hint').textContent='';$('pf-poster-err').textContent='';
 }
 $('addProd').addEventListener('click',()=>{resetForm();$('prodDlg').showModal()});
 $('pfCancel').addEventListener('click',()=>$('prodDlg').close());
 $('prodForm').addEventListener('submit',async e=>{
  e.preventDefault();
  const title=$('pf-title').value.trim();
  if(!title){alert('Production title is required.');return}
  const fd=new FormData();
  fd.append('production_id',$('prodForm').dataset.id||'0');
  fd.append('title',title);fd.append('synopsis',$('pf-synopsis').value);
  fd.append('status',$('pf-status').value);
  fd.append('start_date',$('pf-start').value);fd.append('end_date',$('pf-end').value);
  if($('pf-poster').files[0])fd.append('poster',$('pf-poster').files[0]);
  const save=$('pfSave');save.disabled=true;save.textContent='Saving…';
  try{
   const r=await fetch('api/index.php?action=save_production',{method:'POST',headers:{'X-CSRF-Token':token()},body:fd});
   let d;try{d=await r.json()}catch(_){throw Error('Server returned an invalid response.')}
   if(!r.ok)throw Error(d.error||'Could not save production.');
   $('prodDlg').close();await load();alert('Production saved successfully.');
  }catch(x){alert(x.message)}
  finally{save.disabled=false;save.textContent='Save Production'}
 });
 $('rows').addEventListener('click',async e=>{
  const b=e.target.closest('button');if(!b)return;
  if(b.dataset.edit){
   const p=(window.showmotoProductions||[]).find(x=>String(x.production_id)===b.dataset.edit);if(!p)return;
   resetForm();$('prodForm').dataset.id=p.production_id;$('pfHeading').textContent='Edit Production';
   $('pf-title').value=p.title||'';$('pf-synopsis').value=p.synopsis||'';
   $('pf-status').value=p.status||'Showing Soon';$('pf-start').value=p.start_date||'';
   $('pf-end').value=p.end_date||'';$('pf-poster-hint').textContent=p.poster_path?'A poster is already saved. Choose a new file only to replace it.':'No poster saved yet.';
   $('prodDlg').showModal();
  }
  if(b.dataset.schedule){
   $('schedTitle').textContent=b.dataset.name;$('schedPanel').hidden=false;
   $('schedPanel').dataset.production=b.dataset.schedule;
   $('schedList').innerHTML='<p>Schedules currently saved for this production. Add another schedule below.</p>';
  }
 });
 $('schedForm').addEventListener('submit',async e=>{
  e.preventDefault();
  const date=$('sc-date').value,time=$('sc-time').value,price=Number($('sc-price').value);
  if(!date||!time||!Number.isFinite(price)||price<=0){alert('Enter a valid date, time and ticket price.');return}
  try{await req('save_schedule',{production_id:$('schedPanel').dataset.production,show_date:date,show_time:time,ticket_price:price});$('schedForm').reset();await load();alert('Schedule saved.')}
  catch(x){alert(x.message)}
 });
 $('schedClose').addEventListener('click',()=>{$('schedPanel').hidden=true});
 try{await load()}catch(e){alert(e.message)}
})();