// Local network/resource checks, not field Core Web Vitals. No enquiry is submitted.
const assert = require('node:assert/strict');
const fs = require('node:fs');
const path = require('node:path');
let playwright;
try { playwright = require('playwright'); }
catch { playwright = require(path.resolve(path.dirname(process.execPath),'../node_modules/playwright')); }
const base = (process.env.ONZIL_PERFORMANCE_URL || 'http://127.0.0.1:8131').replace(/\/$/,'');
assert.ok(/^http:\/\/(?:127\.0\.0\.1|localhost)(?::\d+)?(?:\/[^?#]*)?$/.test(base),'Use the isolated local Apache preview.');
let checks=0;
function check(ok,label){assert.ok(ok,label);checks++;}
(async()=>{
  const browser=await playwright.chromium.launch({headless:true,...(process.platform==='win32'?{channel:'msedge'}:{})});
  try {
    const context=await browser.newContext({viewport:{width:390,height:900},deviceScaleFactor:1});
    const page=await context.newPage();
    await page.goto(base+'/',{waitUntil:'networkidle'});
    const hero=await page.locator('.hero-photo').evaluate(img=>({src:new URL(img.currentSrc).pathname,decoded:img.complete&&img.naturalWidth>0}));
    check(hero.decoded&&hero.src.endsWith('/hero-materials-400.webp'),'narrow screen selects the small decoded hero');
    const initial=await page.evaluate(()=>performance.getEntriesByType('resource').filter(r=>/\/assets\/(?:styles|scripts)\//.test(r.name)).map(r=>({asset:new URL(r.name).pathname,encodedBytes:r.encodedBodySize,transferBytes:r.transferSize})));
    check(initial.length===2&&initial.every(r=>r.encodedBytes>0),'homepage loads two small first-party text assets');
    const resources = await page.evaluate(() => performance.getEntriesByType('resource').map(r=>new URL(r.name).pathname));
    check(!resources.some(path=>path.endsWith('.mp4')), 'no initial video payload');
    const cards = await page.locator('.group-photo img').evaluateAll(images=>images.map(img=>img.currentSrc || img.src));
    check(cards.length===3 && cards.every(src=>src.endsWith('-400.webp')), 'mobile service card image sizes');
    await page.goto(base+'/about-us',{waitUntil:'networkidle'});
    const warm=await page.evaluate(()=>performance.getEntriesByType('resource').filter(r=>/\/assets\/(?:styles|scripts)\//.test(r.name)).map(r=>({asset:new URL(r.name).pathname,transferBytes:r.transferSize})));
    check(warm.length===2&&warm.every(r=>r.transferBytes===0),'warm navigation reuses CSS and JavaScript without network transfer');
    const services=JSON.parse(fs.readFileSync(path.join(__dirname,'service-routes.json'),'utf8'));
    const selected=[];
    for(const [id,route] of Object.entries(services)){
      await page.goto(base+route,{waitUntil:'networkidle'});
      const image=page.locator('main img').first();
      await image.evaluate(img=>{img.loading='eager';return img.decode();});
      const current=await image.evaluate(img=>new URL(img.currentSrc).pathname);
      check(current.endsWith('-400.webp'),'narrow service image selection '+id);
      selected.push({service:id,image:current});
    }
    const report={viewport:{width:390,height:900,deviceScaleFactor:1},hero:hero.src,initialTextAssets:initial,warmTextAssets:warm,serviceImages:selected,
      scope:'Local Apache resource checks only; no field Core Web Vitals, external TLS or production speed measurement.'};
    fs.writeFileSync(path.join(__dirname,'../docs/seo-phase-4-performance.json'),JSON.stringify(report,null,2)+'\n');
    console.log(`PASS: ${checks} browser resource checks. Warm CSS/JS transfer: zero bytes; mobile hero: ${hero.src}.`);
    await context.close();
  } finally {await browser.close();}
})().catch(error=>{console.error(error.message);process.exitCode=1;});
