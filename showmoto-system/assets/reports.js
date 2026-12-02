(async function(){
 const $=id=>document.getElementById(id),peso=n=>'₱'+Number(n).toLocaleString('en-PH',{minimumFractionDigits:2,maximumFractionDigits:2});
 try{let r=await fetch('api/index.php?action=reports'),d=await r.json();if(!r.ok)throw Error(d.error);let rows=d.rows||[],total=rows.reduce((n,x)=>n+Number(x.sales),0),bookings=rows.reduce((n,x)=>n+Number(x.bookings),0),seats=rows.reduce((n,x)=>n+Number(x.seats),0);
 $('kpis').innerHTML=[['Confirmed bookings',bookings],['Seats sold',seats],['Total sales',peso(total)]].map(x=>`<div class="card"><div class="meta">${x[0]}</div><h2>${x[1]}</h2></div>`).join('');
 $('rows').innerHTML=rows.map(x=>`<tr><td>${x.title}</td><td class="num">${x.bookings}</td><td class="num">${x.seats}</td><td class="num">${peso(x.sales)}</td><td class="num">${total?Math.round(x.sales/total*100)+'%':'—'}</td></tr>`).join('');
 $('foot').innerHTML=`<tr><td>Total</td><td class="num">${bookings}</td><td class="num">${seats}</td><td class="num">${peso(total)}</td><td class="num">${total?'100%':'—'}</td></tr>`;
 $('bars').innerHTML=rows.map(x=>`<div style="margin:10px 0"><b>${x.title}</b><div style="background:#ddd;height:12px;border-radius:8px;overflow:hidden"><div style="height:12px;width:${total?Number(x.sales)/total*100:0}%;background:var(--accent,#333)"></div></div><small>${peso(x.sales)}</small></div>`).join('');
 }catch(e){$('rows').innerHTML=`<tr><td colspan="5">${e.message}</td></tr>`}
})();
