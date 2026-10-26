// Run outside the restricted tool session: node tests/browser.cjs
// Requires an existing Playwright package and browser; installs nothing and sends no messages.
const assert = require('node:assert/strict');
const path = require('node:path');
let playwright;
try { playwright=require('playwright'); }
catch { playwright=require(path.resolve(path.dirname(process.execPath),'../node_modules/playwright')); }
const base=(process.env.ONZIL_TEST_URL || 'http://localhost/onzil').replace(/\/$/,'');
const routes=['/','/materials-and-services','/transport-and-equipment','/about-us','/faqs','/contact','/privacy'];
let checks=0;
function check(ok,label){assert.ok(ok,label);checks++;}
(async()=>{
  const browser=await playwright.chromium.launch({headless:true,...(process.platform==='win32'?{channel:'msedge'}:{})});
  try {
    const page=await browser.newPage();
    const errors=[];page.on('pageerror',e=>errors.push(e.message));
    for(const width of [320,390,768,1024,1280,1440]){
      await page.setViewportSize({width,height:900});
      for(const route of routes){
        const response=await page.goto(base+route);
        check(response.status()===200,`page ${width} ${route}`);
        check(await page.evaluate(()=>document.documentElement.scrollWidth<=window.innerWidth),`no horizontal overflow ${width} ${route}`);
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
    await page.setViewportSize({width:390,height:844});
    await page.goto(base+'/contact?service=sand-ballast');
    check(await page.locator('#enquiry-message').inputValue()==='I am interested in: Sand and ballast','editable prefill');
    await page.locator('#enquiry-name').fill('Synthetic browser test');
    await page.locator('#enquiry-phone').fill('0716\u00a0519-223');
    await page.locator('#enquiry-message').fill('Edited request');
    // Stub the response so this test never sends a real enquiry, even after Step 6.
    await page.route('**/contact',async route=>{
      if(route.request().method()!=='POST') return route.continue();
      await route.fulfill({status:503,contentType:'application/json',body:JSON.stringify({ok:false,notice:'Synthetic transport failure',errors:{}})});
    });
    await page.locator('#enquiry-submit').click();
    await page.waitForFunction(()=>document.getElementById('form-notice').textContent==='Synthetic transport failure');
    check(await page.locator('#enquiry-message').inputValue()==='Edited request','failure preserves edits');
    check(await page.locator('#enquiry-submit').isEnabled(),'retry enabled');
    check(await page.locator('#form-notice').evaluate(e=>e===document.activeElement),'failure notice focused');
    const draft=new URL(await page.locator('#enquiry-whatsapp').getAttribute('href')).searchParams.get('text');
    check(draft.includes('Synthetic browser test') && draft.includes('Edited request'),'WhatsApp draft contents');
    await page.emulateMedia({reducedMotion:'reduce'});await page.goto(base+'/');
    check(await page.locator('.service-summary').first().evaluate(e=>getComputedStyle(e).transitionDuration==='0s'),'reduced motion');
    await page.keyboard.press('Tab');check(await page.locator('.skip-link').evaluate(e=>e===document.activeElement),'skip link keyboard access');
    const noJS=await browser.newContext({javaScriptEnabled:false,viewport:{width:390,height:844}});
    const fallback=await noJS.newPage();await fallback.goto(base+'/contact');
    check(await fallback.locator('#main-navigation a').first().isVisible(),'navigation available without JS');
    check(await fallback.locator('#enquiry-form').getAttribute('method')==='post','HTML form fallback');
    await noJS.close();check(errors.length===0,'no page JS errors');
    console.log(`PASS: ${checks} browser assertions. Gallery photos, real devices and network performance still require review.`);
  } finally {await browser.close();}
})().catch(e=>{console.error(e.message);process.exitCode=1;});
