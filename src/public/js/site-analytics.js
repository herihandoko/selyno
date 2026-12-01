(() => {
 const d = document.currentScript.dataset;
 const key = 'selyno-marketing-consent-v1';
 const id = document.documentElement.lang === 'id';
 const t = (en, indo) => id ? indo : en;
 const safePage = location.origin + location.pathname;
 const load = src => { const s = document.createElement('script'); s.async = true; s.src = src; document.head.append(s); };
 let prefs = null;
 try { prefs = JSON.parse(localStorage.getItem(key)); } catch (_) {}
 const panel = document.createElement('aside'); panel.className = 'marketing-consent'; panel.setAttribute('aria-label', t('Privacy preferences','Preferensi privasi'));
 const title = document.createElement('strong'); title.textContent = t('Privacy preferences','Preferensi privasi'); panel.append(title);
 const description = document.createElement('p'); description.textContent = t('Choose optional analytics and advertising. You can change your choices at any time.','Pilih analitik dan iklan opsional. Pilihan dapat diubah kapan saja.'); panel.append(description);
 const option = (text, checked) => { const label = document.createElement('label'); const input = document.createElement('input'); input.type='checkbox'; input.checked=checked; label.append(input, document.createTextNode(' '+text)); panel.append(label); return input; };
 const analytics = option(t('Analytics and behavior recording','Analitik dan rekaman perilaku'),prefs?.analytics===true);
 const advertising = option(t('Advertising measurement','Pengukuran iklan'),prefs?.advertising===true);
 const actions = document.createElement('div'); actions.className='marketing-consent-actions'; panel.append(actions);
 const button = (text, handler, parent=actions) => {const b=document.createElement('button'); b.type='button'; b.className='button'; b.textContent=text; b.onclick=handler; parent.append(b); return b;};
 const attribution = async allowed => {
  const payload={allowed};
  if(allowed){payload.page=location.pathname;try{payload.referrer=new URL(document.referrer).hostname;}catch(_){} const q=new URLSearchParams(location.search);for(const k of ['utm_source','utm_medium','utm_campaign','utm_content','utm_term']){const v=q.get(k);if(v && /^[a-zA-Z0-9][a-zA-Z0-9 _.-]{0,99}$/.test(v))payload[k]=v;}}
  try{await fetch(d.attribution,{method:'POST',credentials:'same-origin',headers:{'Content-Type':'application/json','Accept':'application/json','X-CSRF-TOKEN':d.csrf},body:JSON.stringify(payload)});}catch(_){}
 };
 let started = false;
 const start = () => {
  if(started) return; started=true; attribution(prefs?.analytics===true);
  if(prefs?.analytics===true && (d.ga || d.gtm)) {
   window.dataLayer=window.dataLayer||[]; window.gtag=function(){window.dataLayer.push(arguments);};
   gtag('consent','default',{analytics_storage:'granted',ad_storage:'denied',ad_user_data:'denied',ad_personalization:'denied'});
   if(d.gtm){window.dataLayer.push({'gtm.start':Date.now(),event:'gtm.js'});load('https://www.googletagmanager.com/gtm.js?id='+encodeURIComponent(d.gtm));}
   else {load('https://www.googletagmanager.com/gtag/js?id='+encodeURIComponent(d.ga));gtag('js',new Date());gtag('config',d.ga,{send_page_view:false,allow_google_signals:false,allow_ad_personalization_signals:false,page_location:safePage,page_referrer:''});}
   const emit=(event,params={})=>{const data={...params,page_location:safePage,page_referrer:''};if(d.gtm)window.dataLayer.push({event,...data});else gtag('event',event,data);};
   emit('page_view'); if(d.product)emit('view_item',{items:[{item_id:d.product}]}); if(d.success==='1')emit('generate_lead',{product_slug:d.product});
   document.addEventListener('click',e=>{if(e.target instanceof Element && e.target.closest('[data-demo-click]'))emit('demo_click',{product_slug:d.product});});
  }
  if(prefs?.analytics===true && d.clarity){window.clarity=window.clarity||function(){(window.clarity.q=window.clarity.q||[]).push(arguments);};load('https://www.clarity.ms/tag/'+encodeURIComponent(d.clarity));}
  if(prefs?.advertising===true && d.meta){const f=window.fbq=function(){f.callMethod?f.callMethod.apply(f,arguments):f.queue.push(arguments);};f.queue=[];f.push=f;f.loaded=true;f.version='2.0';window._fbq=f;load('https://connect.facebook.net/en_US/fbevents.js');f('init',d.meta);f('track','PageView');}
  if(prefs?.advertising===true && d.linkedin){window._linkedin_partner_id=d.linkedin;window._linkedin_data_partner_ids=[d.linkedin];window.lintrk=window.lintrk||function(a,b){(window.lintrk.q=window.lintrk.q||[]).push([a,b]);};load('https://snap.licdn.com/li.lms-analytics/insight.min.js');}
 };
 const save=async(a,b)=>{const wasStarted=started; prefs={analytics:a,advertising:b};try{localStorage.setItem(key,JSON.stringify(prefs));}catch(_){if(wasStarted){location.reload();return;}return;}panel.hidden=true;if(wasStarted){await attribution(a);location.reload();return;}start();};
 button(t('Reject optional','Tolak opsional'),()=>save(false,false));button(t('Save choices','Simpan pilihan'),()=>save(analytics.checked,advertising.checked));
 document.body.append(panel);const footer=document.querySelector('[data-privacy-slot]') || document.querySelector('footer');if(footer)button(t('Privacy preferences','Preferensi privasi'),()=>{panel.hidden=false;},footer);
 if(prefs && typeof prefs.analytics==='boolean' && typeof prefs.advertising==='boolean'){panel.hidden=true;start();}
})();
