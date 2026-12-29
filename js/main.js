// Purwa Engg Works — site interactions
document.documentElement.classList.add('js');

// Header: mobile menu + shadow on scroll
const header=document.querySelector('.site-header');
const toggle=document.querySelector('.menu-toggle');
if(toggle)toggle.addEventListener('click',()=>{const o=header.classList.toggle('open');toggle.setAttribute('aria-expanded',o);});
const onScroll=()=>header&&header.classList.toggle('scrolled',window.scrollY>10);
window.addEventListener('scroll',onScroll,{passive:true});onScroll();

// Scroll reveal (with fallbacks so content never stays hidden)
const reveals=document.querySelectorAll('.reveal');
const showVisible=()=>reveals.forEach(el=>{if(!el.classList.contains('in')&&el.getBoundingClientRect().top<window.innerHeight*0.95)el.classList.add('in');});
requestAnimationFrame(showVisible);
window.addEventListener('scroll',showVisible,{passive:true});
window.addEventListener('resize',showVisible);
if('IntersectionObserver' in window){
  const io=new IntersectionObserver(es=>es.forEach(e=>{if(e.isIntersecting){e.target.classList.add('in');io.unobserve(e.target);}}),{threshold:0.12});
  reveals.forEach(el=>io.observe(el));
}
setTimeout(()=>reveals.forEach(el=>el.classList.add('in')),2500);

// Showcase / gallery filter
document.querySelectorAll('.filters .filter').forEach(btn=>btn.addEventListener('click',()=>{
  btn.parentElement.querySelectorAll('.filter').forEach(b=>b.classList.toggle('active',b===btn));
  const f=btn.dataset.filter;
  document.querySelectorAll('.work-card').forEach(c=>c.classList.toggle('hide',f!=='all'&&c.dataset.cat!==f));
}));

// Contact form product chips — keep a hidden input in sync for submission
const productLineField=document.querySelector('input[name="product_line"]');
document.querySelectorAll('.filter.toggle').forEach(b=>b.addEventListener('click',()=>{
  b.classList.toggle('active');
  if(productLineField){
    const chosen=[...document.querySelectorAll('.filter.toggle.active')].map(x=>x.textContent.trim());
    productLineField.value=chosen.join(', ');
  }
}));

// Forms — POST to Web3Forms (https://web3forms.com) and show success/error inline.
// Works on any static host (Vercel, Netlify, GoDaddy, anywhere) — no backend required.
document.querySelectorAll('.js-form').forEach(form=>form.addEventListener('submit',async e=>{
  e.preventDefault();
  const errorBox=form.querySelector('.form-error');
  const submitBtn=form.querySelector('button[type="submit"]');
  const honeypot=form.querySelector('input[name="botcheck"]');
  if(honeypot&&honeypot.value)return; // bot caught by honeypot, silently drop
  if(errorBox)errorBox.hidden=true;
  if(submitBtn){submitBtn.disabled=true;submitBtn.dataset.label=submitBtn.dataset.label||submitBtn.innerHTML;submitBtn.firstChild.textContent='Sending… ';}
  try{
    const res=await fetch(form.action,{method:'POST',body:new FormData(form),headers:{'Accept':'application/json'}});
    const data=await res.json().catch(()=>({}));
    if(!res.ok||data.success===false)throw new Error(data.message||'bad status');
    form.hidden=true;
    const ok=form.parentElement.querySelector('.form-success');
    if(ok)ok.hidden=false;
  }catch(err){
    if(errorBox)errorBox.hidden=false;
    if(submitBtn){submitBtn.disabled=false;submitBtn.innerHTML=submitBtn.dataset.label;}
  }
}));
