// Run outside the restricted tool session: node tests/browser.cjs
// Requires an existing Playwright package and browser; installs nothing and sends no messages.
const assert = require('node:assert/strict');
const path = require('node:path');
const fs = require('node:fs');
let playwright;
try { playwright=require('playwright'); }
catch { playwright=require(path.resolve(path.dirname(process.execPath),'../node_modules/playwright')); }
const base=(process.env.ONZIL_TEST_URL || 'http://localhost/onzil').replace(/\/$/,'');
const serviceRoutes=JSON.parse(fs.readFileSync(path.join(__dirname,'service-routes.json'),'utf8'));
const guides=JSON.parse(fs.readFileSync(path.join(__dirname,'guide-routes.json'),'utf8'));
const routes=[...new Set(['/','/materials-and-services','/transport-and-equipment','/tipper-truck-hire','/about-us','/faqs','/gallery','/gallery/loading','/gallery/ballast','/gallery/red-soil','/gallery/tipper-walkaround','/gallery/tipper-on-site','/gallery/rear-view','/contact','/privacy','/delivery-and-site-preparation',...guides,...Object.values(serviceRoutes)])];
let checks=0;
function check(ok,label){assert.ok(ok,label);checks++;}
(async()=>{
  const browser=await playwright.chromium.launch({headless:true,...(process.platform==='win32'?{channel:process.env.ONZIL_BROWSER_CHANNEL || 'msedge'}:{})});
  try {
    const page=await browser.newPage();
    const errors=[];page.on('pageerror',e=>errors.push(e.message));
    for(const width of [320,390,768,1024,1280,1440]){
      await page.setViewportSize({width,height:900});
      for(const route of routes){
        const response=await page.goto(base+route);
        check(response.status()===200,`page ${width} ${route}`);
        check(await page.evaluate(()=>document.documentElement.scrollWidth<=window.innerWidth),`no horizontal overflow ${width} ${route}`);
        if(route==='/gallery'){
          const players=page.locator('.film-grid video');
          check(await players.count()===6,'six gallery videos');
          check(!await page.evaluate(()=>performance.getEntriesByType('resource').some(r=>r.name.endsWith('.mp4'))),'no automatic video downloads');
          if(width===390){
            const next=page.locator('.clip-controls button').last();
            for(let n=2;n<=6;n++){
              await next.click();
              await page.waitForFunction(n=>document.querySelector('.clip-controls span').textContent===n+' / 6',n,{timeout:4000});
              await page.waitForTimeout(400);
            }
            check(await next.isDisabled(),'last gallery clip reached');
            await page.locator('.clip-controls button').first().click();
            await page.waitForFunction(()=>document.querySelector('.clip-controls span').textContent==='5 / 6',null,{timeout:4000});
          }
          if(width===1280){
            for(let n=3;n<6;n++){
              await players.nth(n).evaluate(v=>v.play());
              check(await players.evaluateAll((vs,n)=>vs.every((v,i)=>i===n?!v.paused && v.duration>0:v.paused),n),'only selected clip plays');
            }
          }
        }
        const mobile=await page.locator('.mobile-contact-bar').isVisible();
        const floating=await page.locator('.desktop-whatsapp').isVisible();
        check(mobile === (width<1024) && floating === (width>=1024),`exclusive contact controls ${width} ${route}`);
        const toggle=page.locator('.menu-toggle');
        check(await toggle.isVisible()===(width<1280),`menu breakpoint ${width}`);
        if(width<1280){
          await toggle.focus();await page.keyboard.press('Enter');
          check(await toggle.getAttribute('aria-expanded')==='true','menu keyboard opens');
          check(await page.locator('#main-navigation a').first().isVisible(),'Home shortcut visible');
          await page.keyboard.press('Tab');await page.keyboard.press('Escape');
          check(await toggle.getAttribute('aria-expanded')==='false' && await toggle.evaluate(e=>e===document.activeElement),'Escape closes and restores focus');
        }
        await page.locator('.copyright').scrollIntoViewIfNeeded();
        if(mobile){
          const copyright=await page.locator('.copyright').boundingBox();
          const bar=await page.locator('.mobile-contact-bar').boundingBox();
          check(copyright.y+copyright.height<=bar.y+1,'footer clears mobile bar');
        }
      }
    }
    for(const route of ['/','/materials-and-services','/transport-and-equipment',...Object.values(serviceRoutes)]){
      await page.goto(base+route);
      const decoded=await page.locator('img').evaluateAll(async images=>{
        const results=await Promise.all(images.map(async img=>{
          img.loading='eager';
          try { await img.decode();return img.naturalWidth>0; } catch {return false;}
        }));
        return results.every(Boolean);
      });
      check(decoded,'service and responsive hero images decode '+route);
    }
    await page.setViewportSize({width:390,height:844});
    for(const [serviceId,route] of Object.entries(serviceRoutes)){
      await page.goto(base+route);
      const quote=page.locator('main a[href$="/contact?service='+serviceId+'"]').first();
      check(await quote.count()===1,'service-specific enquiry link '+serviceId);
      await quote.click();
      check((await page.locator('#enquiry-message').inputValue()).startsWith('I am interested in:'),'service enquiry opens editable message '+serviceId);
      check((await page.locator('.bar-quote').getAttribute('href'))===base.replace(/^https?:\/\/[^/]+/,'')+'/contact','contact form retains general reset link');
    }
    await page.goto(base+'/');
    await page.locator('main a[href$="/delivery-and-site-preparation"]').click();
    check(new URL(page.url()).pathname.endsWith('/delivery-and-site-preparation'),'home links to the planning guide');
    await page.getByRole('link',{name:'Location and access',exact:true}).click();
    check(new URL(page.url()).hash==='#delivery-access','guide topic link reaches access guidance');
    const guideDraft=new URL(await page.getByRole('link',{name:'Start a WhatsApp Draft',exact:true}).getAttribute('href'));
    check(guideDraft.hostname==='wa.me'&&guideDraft.pathname==='/254727312507','guide draft uses the approved WhatsApp number');
    check(['Material or service:','Site location and access notes:','Preferred timing:'].every(prompt=>guideDraft.searchParams.get('text').includes(prompt)),'guide draft contains editable enquiry prompts');
    for(const [truck,model] of [['isuzu-fvz','Isuzu FVZ'],['isuzu-fvr90','Isuzu FVR90']]){
      await page.goto(base+'/delivery-and-site-preparation');
      await page.getByRole('link',{name:'Enquire About '+model,exact:true}).click();
      check((await page.locator('#enquiry-message').inputValue())==='I am interested in: '+model+' tipper truck hire','guide preserves model selection '+truck);
    }
    await page.goto(base+'/contact?service=sand-ballast');
    check(await page.locator('#enquiry-message').inputValue()==='I am interested in: Sand and ballast','editable prefill');
    for(const [truck,model] of [['isuzu-fvz','Isuzu FVZ'],['isuzu-fvr90','Isuzu FVR90']]){
      await page.goto(base+'/contact?service=transport-tippers&truck='+truck);
      check(await page.locator('#enquiry-message').inputValue()==='I am interested in: '+model+' tipper truck hire','editable truck prefill '+truck);
      const modelDraft=new URL(await page.locator('#enquiry-whatsapp').getAttribute('href')).searchParams.get('text');
      check(modelDraft.includes(model+' tipper truck hire'),'truck WhatsApp draft '+truck);
    }
    await page.locator('#enquiry-name').fill('Synthetic browser test');
    await page.locator('#enquiry-phone').fill('0716\u00a0519-223');
    await page.locator('#enquiry-message').fill('Edited Isuzu FVR90 request');
    // Stub the response so this test never sends a real enquiry, even after Step 6.
    await page.route('**/contact',async route=>{
      if(route.request().method()!=='POST') return route.continue();
      await route.fulfill({status:503,contentType:'application/json',body:JSON.stringify({ok:false,notice:'Synthetic transport failure',errors:{}})});
    });
    if (await page.locator('#enquiry-submit').isHidden()) {
      check(await page.locator('#enquiry-email-draft').isVisible(),'email draft in fallback mode');
    } else {
      await page.locator('#enquiry-submit').click();
      await page.waitForFunction(()=>document.getElementById('form-notice').textContent==='Synthetic transport failure');
      check(await page.locator('#enquiry-message').inputValue()==='Edited Isuzu FVR90 request','failure preserves truck request edits');
      check(await page.locator('#enquiry-submit').isEnabled(),'retry enabled');
      check(await page.locator('#form-notice').evaluate(e=>e===document.activeElement),'failure notice focused');
    }
    const draft=new URL(await page.locator('#enquiry-whatsapp').getAttribute('href')).searchParams.get('text');
    check(draft.includes('Synthetic browser test') && draft.includes('Edited Isuzu FVR90 request'),'WhatsApp draft contents');
    await page.emulateMedia({reducedMotion:'reduce'});await page.goto(base+'/');
    check(await page.locator('.service-summary').first().evaluate(e=>getComputedStyle(e).transitionDuration==='0s'),'reduced motion');
    await page.keyboard.press('Tab');check(await page.locator('.skip-link').evaluate(e=>e===document.activeElement),'skip link keyboard access');
    const noJS=await browser.newContext({javaScriptEnabled:false,viewport:{width:390,height:844}});
    const fallback=await noJS.newPage();await fallback.goto(base+'/contact?service=transport-tippers&truck=isuzu-fvz');
    check(await fallback.locator('#main-navigation a').first().isVisible(),'navigation available without JS');
    check(await fallback.locator('#enquiry-form').getAttribute('method')==='post','HTML form fallback');
    check(await fallback.locator('#enquiry-message').inputValue()==='I am interested in: Isuzu FVZ tipper truck hire','truck prefill works without JavaScript');
    await noJS.close();check(errors.length===0,'no page JS errors');
    console.log(`PASS: ${checks} browser assertions. Gallery photos, real devices and network performance still require review.`);
  } finally {await browser.close();}
})().catch(e=>{console.error(e.message);process.exitCode=1;});
