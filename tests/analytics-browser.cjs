// Every external request is intercepted. No test events reach Google or WhatsApp.
const assert = require('node:assert/strict');
const fs = require('node:fs/promises');
const path = require('node:path');
let playwright;
try { playwright = require('playwright'); }
catch { playwright = require(path.resolve(path.dirname(process.execPath), '../node_modules/playwright')); }
const base = 'http://127.0.0.1:8133';
const id = 'G-WG8M5PNJ7W';
const key = 'onzil.analytics-consent.v1';
let checks = 0;
function check(ok, label) { assert.ok(ok, label); checks++; }
const delay = ms => new Promise(resolve => setTimeout(resolve, ms));
async function until(predicate) {
  for (let attempt=0; attempt<100; attempt++) { if (await predicate()) return; await delay(100); }
  throw new Error('Timed out waiting for an intercepted analytics event after '+checks+' completed checks.');
}
(async () => {
  const officialTag = await fs.readFile(path.join(__dirname, '../storage/analytics/gtag.js'), 'utf8');
  const browser = await playwright.chromium.launch({headless:true, channel:'msedge'});
  async function session(options={}) {
    const context = await browser.newContext({viewport:{width:390,height:900}, ...options.context});
    const external = [], errors = [];
    await context.route('**/*', async route => {
      const request = route.request(), url = new URL(request.url());
      if (url.protocol==='http:' && url.hostname==='127.0.0.1') return route.continue();
      external.push({url:request.url(), body:request.postData() || ''});
      if (url.hostname==='www.googletagmanager.com' && url.pathname==='/gtag/js') {
        if (options.hold) await options.hold;
        if (options.block) return route.abort();
        return route.fulfill({status:200,contentType:'application/javascript',body:options.real ? officialTag : 'window.onzilMockTagLoaded=true;'});
      }
      return route.fulfill({status:204,headers:{'access-control-allow-origin':request.headers().origin || base,
        'access-control-allow-credentials':'true','access-control-allow-methods':'GET, POST, OPTIONS','access-control-allow-headers':'*'}});
    });
    // Exercise click measurement without launching a phone handler or external messaging app.
    await context.addInitScript(() => document.addEventListener('click', event => {
      const href=event.target.closest?.('a')?.getAttribute('href') || '';
      if (href.startsWith('tel:') || href.startsWith('https://wa.me/')) event.preventDefault();
    }, true));
    const page = await context.newPage();
    page.on('pageerror', error => errors.push(error.message));
    return {context,page,external,errors};
  }
  const events = page => page.evaluate(() => (window.dataLayer || []).filter(item => item[0]==='event').map(item => ({name:item[1],parameters:item[2]})));
  const accept = page => page.getByRole('button',{name:'Allow analytics',exact:true}).click();
  const preferences = page => page.getByRole('button',{name:'Analytics preferences',exact:true}).click();
  const reject = page => page.getByRole('button',{name:'Reject analytics',exact:true}).click();
  try {
    // Default local/staging pages have neither tracking UI nor Google requests.
    {
      const s=await session();
      await s.page.goto('http://127.0.0.1:8131/contact');
      check(await s.page.locator('#onzil-analytics').count()===0 && s.external.length===0,'ordinary staging is untracked');
      await s.context.close();
    }
    // Consent, persistence, safe payloads, duplicate prevention and revocation.
    {
      const s=await session();
      await s.page.goto(base+'/contact?service=transport-tippers&truck=isuzu-fvr90&email=NEVER_SEND_EMAIL&gclid=NEVER_SEND_CLICK#NEVER_SEND_FRAGMENT');
      check(await s.page.locator('#analytics-consent').isVisible() && s.external.length===0,'no Google request before opt-in');
      check((await s.context.cookies()).every(c=>!c.name.startsWith('_ga')),'no analytics cookie before opt-in');
      await reject(s.page);
      await s.page.reload();
      check(!(await s.page.locator('#analytics-consent').isVisible()) && s.external.length===0,'rejection persists without loading Google');
      await preferences(s.page); await accept(s.page);
      await s.page.waitForFunction(()=>window.onzilMockTagLoaded);
      let measured=await events(s.page);
      check(measured.filter(e=>e.name==='page_view').length===1,'one page view after opt-in');
      check(measured[0].parameters.page_location===base+'/contact' && measured[0].parameters.truck_model==='isuzu-fvr90','query-free URL and validated model context');
      await s.page.locator('#enquiry-name').fill('NEVER_SEND_NAME');
      await s.page.locator('#enquiry-phone').fill('0727312507');
      await s.page.locator('#enquiry-message').fill('NEVER_SEND_MESSAGE');
      await s.page.locator('#enquiry-whatsapp').click();
      await s.page.locator('main a[href="tel:+254727312507"]').first().click();
      measured=await events(s.page);
      check(measured.filter(e=>e.name==='whatsapp_click').length===1 && measured.filter(e=>e.name==='call_click').length===1,'contact clicks recorded once');
      check(!JSON.stringify(measured).includes('NEVER_SEND_') && !JSON.stringify(measured).includes('0727312507'),'enquiry values and link drafts excluded');
      check(measured.every(e=>['page_view','quote_start','call_click','whatsapp_click'].includes(e.name)),'no enquiry-success or sales events');
      const commands=await s.page.evaluate(()=>window.dataLayer.map(item=>Array.from(item)));
      const config=commands.find(item=>item[0]==='config');
      check(config[1]===id && config[2].send_page_view===false && config[2].allow_google_signals===false,'confirmed ID, manual views and ads disabled');
      await preferences(s.page); await accept(s.page);
      check((await events(s.page)).filter(e=>e.name==='page_view').length===1,'repeated acceptance does not duplicate views');
      const tagCount=s.external.length;
      await s.page.reload(); await s.page.waitForFunction(()=>window.onzilMockTagLoaded);
      check(s.external.length===tagCount+1 && !(await s.page.locator('#analytics-consent').isVisible())
        && (await events(s.page)).filter(e=>e.name==='page_view').length===1,'acceptance persists with one view on the next page');
      await s.page.evaluate(()=>{document.cookie='_ga=synthetic; Path=/';document.cookie='_ga_WG8M5PNJ7W=synthetic; Path=/';});
      await preferences(s.page); await reject(s.page);
      const count=(await events(s.page)).length;
      await s.page.locator('main a[href="tel:+254727312507"]').first().click();
      check((await events(s.page)).length===count && await s.page.evaluate(id=>window['ga-disable-'+id],id),'withdrawal blocks further events');
      check((await s.context.cookies()).every(c=>!c.name.startsWith('_ga')),'withdrawal removes the website analytics cookies');
      check(s.errors.length===0,'consent and form interactions have no script errors');
      await s.context.close();
    }
    {
      const s=await session();
      await s.context.addInitScript(key=>localStorage.setItem(key,JSON.stringify({version:1,value:'granted',expires:Date.now()-1000})),key);
      await s.page.goto(base+'/');
      check(await s.page.locator('#analytics-consent').isVisible() && s.external.length===0,'expired consent requires a new choice');
      await s.context.close();
    }
    // Native failures never become leads; blocked storage and tag remain usable.
    {
      const s=await session({block:true});
      await s.context.addInitScript(()=>Object.defineProperty(window,'localStorage',{get(){throw new Error('Storage unavailable');}}));
      await s.page.goto(base+'/contact');
      await accept(s.page); await delay(300);
      await s.page.locator('#enquiry-name').fill('Synthetic browser test');
      check(await s.page.locator('#enquiry-name').inputValue()==='Synthetic browser test' && s.errors.length===0,'blocked storage/tag do not break contact form');
      check((await events(s.page)).length===0,'blocked Google tag cannot claim successful measurement');
      await s.context.close();
    }
    // Withdrawing while the tag is in flight cannot replay a queued page view.
    {
      let release;
      const hold=new Promise(resolve=>{release=resolve;});
      const s=await session({hold});
      try {
        await s.page.goto(base+'/');
        await accept(s.page);
        await until(()=>s.external.length>0);
        await preferences(s.page); await reject(s.page);
        release();
        await s.page.waitForFunction(()=>window.onzilMockTagLoaded);
        check((await events(s.page)).length===0,'revocation during loading prevents queued views');
      } finally { release(); await s.context.close(); }
    }
    // The actual downloaded Google library runs here, but all its network calls stay intercepted.
    {
      const s=await session({real:true});
      await s.page.goto(base+'/contact?service=transport-tippers&truck=isuzu-fvz&email=NEVER_SEND_EMAIL&gclid=NEVER_SEND_CLICK&utm_source=NEVER_SEND_SOURCE&utm_medium=NEVER_SEND_MEDIUM&utm_campaign=NEVER_SEND_CAMPAIGN&utm_term=NEVER_SEND_TERM#NEVER_SEND_FRAGMENT',
        {referer:'https://referrer.example.test/private-path?email=NEVER_SEND_REFERRER'});
      await s.page.evaluate(()=>{document.title='NEVER_SEND_TITLE';});
      await accept(s.page);
      const hits=()=>s.external.filter(request=>new URL(request.url).pathname.includes('/collect'));
      const hitText=()=>hits().map(request=>decodeURIComponent(request.url+' '+request.body));
      await until(()=>hitText().some(text=>text.includes('en=page_view')));
      check(hitText().some(text=>text.includes('tid='+id)),'actual tag targets the confirmed GA4 stream');
      await s.page.locator('#enquiry-name').fill('NEVER_SEND_NAME');
      await s.page.locator('#enquiry-phone').fill('0727312507');
      await s.page.locator('#enquiry-message').fill('NEVER_SEND_MESSAGE');
      await s.page.locator('#enquiry-whatsapp').click();
      await s.page.locator('main a[href="tel:+254727312507"]').first().click();
      await until(()=>hitText().some(text=>text.includes('en=call_click')) && hitText().some(text=>text.includes('en=whatsapp_click')));
      await s.page.route('**/contact',route=>route.request().method()==='POST'
        ? route.fulfill({status:503,contentType:'application/json',body:JSON.stringify({ok:false,notice:"We couldn't send your enquiry. Your details are still here.",errors:{},csrf:'',submission:''})})
        : route.continue());
      if (await s.page.locator('#enquiry-submit').isVisible()) {
        await s.page.getByRole('button',{name:'Send enquiry',exact:true}).click();
        await s.page.locator('#form-notice').waitFor({state:'visible'});
        check((await s.page.locator('#form-notice').innerText()).includes("couldn't send"),'failed enquiry stays a failure with tracking enabled');
      } else {
        check(await s.page.locator('#enquiry-email-draft').isVisible(),'draft fallback with tracking enabled');
      }
      check(!hitText().join(' ').includes('NEVER_SEND_') && !hitText().join(' ').includes('0727312507'),'actual collection payloads omit private/query/title/draft markers');
      check(hitText().some(text=>text.includes('dl='+base+'/contact')),'actual tag sends the normalized page address');
      check(!hitText().join(' ').includes('generate_lead') && !hitText().join(' ').includes('form_submit'),'actual tag emits no false form conversions');
      await preferences(s.page); await reject(s.page); await delay(500);
      const before=hits().length;
      await s.page.locator('main a[href="tel:+254727312507"]').first().click(); await delay(500);
      check(hits().length===before,'actual tag sends no contact hit after withdrawal');
      check((await s.context.cookies()).every(c=>!c.name.startsWith('_ga')),'actual tag cookies cleared on withdrawal');
      check(s.errors.length===0,'actual Google library has no page errors');
      await s.context.close();
    }
    for (const width of [320,390,768,1440]) {
      const s=await session({context:{viewport:{width,height:700}}});
      await s.page.goto(base+'/');
      const box=await s.page.locator('#analytics-consent').boundingBox();
      check(box.x>=0 && box.x+box.width<=width && box.y>=0,'consent fits viewport '+width);
      if(width<1024) {
        const bar=await s.page.locator('.mobile-contact-bar').boundingBox();
        check(box.y+box.height<=bar.y,'consent clears mobile contact bar '+width);
      }
      await s.page.screenshot({path:path.join(__dirname,'../output/playwright/phase8-consent-'+width+'.png'),fullPage:false});
      await s.context.close();
    }
    {
      const s=await session({context:{javaScriptEnabled:false}});
      await s.page.goto(base+'/contact');
      check(s.external.length===0 && await s.page.locator('#enquiry-message').isVisible(),'no-JavaScript contact works without analytics');
      await s.context.close();
    }
    console.log('PASS: '+checks+' consent, privacy, real-tag interception and layout assertions. No external measurement requests were sent.');
  } finally { await browser.close(); }
})().catch(error=>{console.error(error.message);process.exitCode=1;});
