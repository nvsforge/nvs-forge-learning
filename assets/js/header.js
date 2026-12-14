(()=>{const items=[...document.querySelectorAll('.nvs-header-detail')];const close=(except)=>items.forEach(d=>{if(d!==except)d.open=false;});items.forEach(d=>d.addEventListener('toggle',()=>{if(d.open){close(d);const h=document.querySelector('#masthead');if(h)d.style.setProperty('--nvs-panel-top',Math.max(0,h.getBoundingClientRect().bottom)+'px');}}));document.addEventListener('click',e=>{if(!e.target.closest('.nvs-header-detail'))close();});document.addEventListener('keydown',e=>{if(e.key==='Escape'){const d=items.find(x=>x.open);if(d){close();d.querySelector('summary').focus();}}});})();

// NVS Learning only accounts for its own store notice when fixing the header.
(()=>{
 const bar=document.querySelector('.nvs-topbar'), header=document.querySelector('#masthead.sticky');
 if(!bar||!header)return;
 const update=()=>{
  const admin=document.getElementById('wpadminbar');
  const adminBottom=admin?Math.max(0,admin.getBoundingClientRect().bottom):0;
  const visible=bar.getClientRects().length>0&&getComputedStyle(bar).visibility!=='hidden';
  header.classList.toggle('nvs-topbar-offset',visible);
  if(visible)header.style.setProperty('--nvs-sticky-top',Math.max(adminBottom,bar.getBoundingClientRect().bottom,0)+'px');
 };
 let pending=false;
 const schedule=()=>{if(!pending){pending=true;requestAnimationFrame(()=>{pending=false;update();});}};
 update();window.addEventListener('load',schedule);window.addEventListener('scroll',schedule,{passive:true});window.addEventListener('resize',schedule);
 if(typeof ResizeObserver!=='undefined'){const observer=new ResizeObserver(schedule);observer.observe(bar);const notice=document.getElementById('topbar');if(notice)observer.observe(notice);}
})();
