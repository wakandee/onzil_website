// Read-only live browser acceptance. All third-party requests are intercepted;
// the real Google tag runs from the local verification snapshot, without sending hits.
const assert = require('node:assert/strict');
const fs = require('node:fs/promises');
const path = require('node:path');
let playwright;
try { playwright = require('playwright'); }
catch { playwright = require(path.resolve(path.dirname(process.execPath), '../node_modules/playwright')); }
const base = 'https://www.onzil.co.ke';
const id = 'G-WG8M5PNJ7W';
const root = path.resolve(__dirname, '../..');
let checks = 0;
const check = (ok, label) => { assert.ok(ok, label); checks++; };
const delay = ms => new Promise(resolve => setTimeout(resolve, ms));
async function until(predicate) {
  for (let attempt = 0; attempt < 100; attempt++) {
    if (predicate()) return;
    await delay(100);
  }
  throw new Error('Timed out waiting for an intercepted collection event.');
}

(async () => {
  const tag = await fs.readFile(path.join(root, 'storage/analytics/gtag.js'), 'utf8');
  const localAnalytics = process.argv.includes('--local-analytics')
    ? await fs.readFile(path.join(root, 'public/assets/scripts/analytics.js'), 'utf8') : null;
  await fs.mkdir(path.join(root, 'output/playwright'), {recursive:true});
  const browser = await playwright.chromium.launch({headless:true, channel:'msedge'});
  async function session(width) {
    const context = await browser.newContext({viewport:{width,height:900}, serviceWorkers:'block'});
    const external = [], errors = [], failures = [];
    await context.route('**/*', async route => {
      const request = route.request(), url = new URL(request.url());
      if (url.origin === base) {
        if (localAnalytics && url.pathname === '/assets/scripts/analytics.js') {
          return route.fulfill({status:200,contentType:'application/javascript',body:localAnalytics});
        }
        // This acceptance check never submits an enquiry or writes to the live application.
        if (['GET','HEAD'].includes(request.method())) return route.continue();
        return route.abort();
      }
      external.push({url:request.url(),body:request.postData() || ''});
      if (url.hostname === 'www.googletagmanager.com' && url.pathname === '/gtag/js') {
        return route.fulfill({status:200,contentType:'application/javascript',body:tag});
      }
      return route.fulfill({status:204,headers:{'access-control-allow-origin':base,
        'access-control-allow-credentials':'true','access-control-allow-methods':'GET, POST, OPTIONS',
        'access-control-allow-headers':'*'}});
    });
    await context.addInitScript(() => document.addEventListener('click', event => {
      const href=event.target.closest?.('a')?.getAttribute('href') || '';
      if (href.startsWith('tel:') || href.startsWith('https://wa.me/')) event.preventDefault();
    }, true));
    const page = await context.newPage();
    page.on('pageerror', error => errors.push(error.message));
    page.on('response', response => { if(response.url().startsWith(base) && response.status()>=400) failures.push(response.status()); });
    return {context,page,external,errors,failures};
  }
  const hits = s => s.external.filter(item => new URL(item.url).pathname.includes('/collect'));
  const hitText = s => hits(s).map(item => decodeURIComponent(item.url+' '+item.body));
  try {
    for (const width of (process.argv.includes('--contact-only') ? [] : [390,1440])) {
      const s = await session(width);
      await s.page.goto(base+'/', {waitUntil:'networkidle'});
      check(await s.page.locator('#analytics-consent').isVisible(),'live consent visible at '+width);
      check(s.external.length===0,'no third-party requests before consent at '+width);
      check((await s.context.cookies()).every(cookie=>!cookie.name.startsWith('_ga')),'no analytics cookies before consent at '+width);
      check(await s.page.evaluate(()=>document.documentElement.scrollWidth<=innerWidth),'no horizontal overflow at '+width);
      check(await s.page.locator('img').evaluateAll(images=>images.filter(image=>image.getBoundingClientRect().top<innerHeight).every(image=>image.complete && image.naturalWidth>0)),'visible images loaded at '+width);
      const banner=await s.page.locator('#analytics-consent').boundingBox();
      check(banner.x>=0 && banner.x+banner.width<=width && banner.y>=0,'consent fits viewport at '+width);
      if(width<1024) {
        const bar=await s.page.locator('.mobile-contact-bar').boundingBox();
        check(banner.y+banner.height<=bar.y,'consent clears mobile contact controls');
      }
      await s.page.screenshot({path:path.join(root,'output/playwright/live-home-'+width+'.png'),fullPage:false});
      await s.page.getByRole('button',{name:'Reject analytics',exact:true}).click();
      await s.page.reload({waitUntil:'networkidle'});
      check(!(await s.page.locator('#analytics-consent').isVisible()) && s.external.length===0,'rejection persists without tracking at '+width);
      check(s.errors.length===0 && s.failures.length===0,'no page errors or failed assets at '+width);
      await s.context.close();
    }
    const s=await session(390);
    try {
      await s.page.goto(base+'/contact?service=transport-tippers&truck=isuzu-fvr90&utm_source=ONZIL_ACCEPTANCE_MARKER#ONZIL_ACCEPTANCE_MARKER',{waitUntil:'networkidle'});
      check((await s.page.locator('#enquiry-message').inputValue()).includes('Isuzu FVR90'),'live truck enquiry prefilled');
      check(s.external.length===0,'contact remains untracked before consent');
      await s.page.getByRole('button',{name:'Allow analytics',exact:true}).click();
      await until(()=>hitText(s).some(text=>text.includes('en=page_view')));
      check(hitText(s).some(text=>text.includes('tid='+id)),'real tag uses confirmed stream');
      check(hitText(s).some(text=>text.includes('dl='+base+'/contact')),'real tag receives canonical contact URL');
      check(!hitText(s).join(' ').includes('ONZIL_ACCEPTANCE_MARKER'),'query and fragment omitted from actual payloads');
      const events=()=>s.page.evaluate(()=>(window.dataLayer || []).filter(item=>item[0]==='event').map(item=>item[1]));
      check((await events()).filter(name=>name==='page_view').length===1,'one page view after opt-in');
      await s.page.locator('#enquiry-whatsapp').click();
      await s.page.locator('main a[href="tel:+254727312507"]').first().click();
      await until(()=>hitText(s).some(text=>text.includes('en=whatsapp_click')) && hitText(s).some(text=>text.includes('en=call_click')));
      check((await events()).filter(name=>name==='call_click').length===1 && (await events()).filter(name=>name==='whatsapp_click').length===1,'one event per contact click, no call or message opened');
      check(hitText(s).some(text=>text.includes('isuzu-fvr90')),'confirmed truck model included');
      check(!hitText(s).join(' ').includes('generate_lead') && !hitText(s).join(' ').includes('form_submit'),'no false lead or form-success events');
      const cookieMetadata=(await s.context.cookies()).filter(cookie=>cookie.name.startsWith('_ga'))
        .map(({name,domain,path,secure,sameSite,expires})=>({name,domain,path,secure,sameSite,expires}));
      check(cookieMetadata.some(cookie=>cookie.name==='_ga' && cookie.secure && cookie.domain==='www.onzil.co.ke'),
        'real tag sets secure first-party cookie after opt-in: '+JSON.stringify(cookieMetadata));
      check(cookieMetadata.length===2 && cookieMetadata.every(cookie=>cookie.domain==='www.onzil.co.ke' && cookie.secure
        && cookie.sameSite==='Lax' && cookie.expires>Date.now()/1000+179*86400 && cookie.expires<Date.now()/1000+181*86400),
        'both cookies use host-only HTTPS settings and the approved lifetime');
      await s.context.addCookies(['_ga','_ga_'+id.slice(2)].map(name=>({name,value:'synthetic-legacy-cookie',
        domain:'.onzil.co.ke',path:'/',sameSite:'Lax',secure:false})));
      check((await s.context.cookies()).some(cookie=>cookie.name==='_ga' && cookie.domain==='.onzil.co.ke'),
        'legacy parent-domain cookie present for withdrawal test');
      await s.page.getByRole('button',{name:'Analytics preferences',exact:true}).click();
      await s.page.getByRole('button',{name:'Reject analytics',exact:true}).click();
      await delay(500);
      const before=hits(s).length;
      await s.page.locator('main a[href="tel:+254727312507"]').first().click();
      await delay(500);
      check(hits(s).length===before && await s.page.evaluate(id=>window['ga-disable-'+id],id),'withdrawal stops further contact events');
      check((await s.context.cookies()).every(cookie=>!cookie.name.startsWith('_ga')),'withdrawal clears analytics cookies');
      await s.page.reload({waitUntil:'networkidle'});
      check(!(await s.page.locator('#analytics-consent').isVisible()) && hits(s).length===before,'withdrawal persists on reload');
      check(s.errors.length===0 && s.failures.length===0,'contact and tag execute without page errors or failed assets');
    } finally { await s.context.close(); }
    console.log(JSON.stringify({result:'passed',checks,base,local_analytics_override:!!localAnalytics,
      scope:'Live browser consent, layout and contact-intent checks; all third-party requests intercepted. No Google measurement, enquiry submission, call or message sent.'},null,2));
  } finally { await browser.close(); }
})().catch(error=>{console.error(error.stack);process.exitCode=1;});
