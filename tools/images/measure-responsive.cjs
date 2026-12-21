// Read-only loopback browser measurement. Installs nothing and submits no enquiries.
const fs = require('node:fs/promises');
const path = require('node:path');
const assert = require('node:assert/strict');
let playwright;
try { playwright = require('playwright'); }
catch { playwright = require(path.resolve(path.dirname(process.execPath), '../node_modules/playwright')); }
const root = path.resolve(__dirname, '../..');
const mode = process.argv[2] || 'after';
assert.ok(['before', 'after'].includes(mode), 'Use before or after for the measurement record.');
const base = (process.env.ONZIL_IMAGE_TEST_URL || 'http://127.0.0.1:8131').replace(/\/$/, '');
assert.ok(/^http:\/\/(?:127\.0\.0\.1|localhost)(?::\d+)?$/.test(base), 'Use the isolated local preview.');
const profiles = [
  {name:'mobile', width:390, dpr:1},
  {name:'mobile-retina', width:390, dpr:2},
  {name:'tablet-retina', width:768, dpr:2},
  {name:'desktop', width:1440, dpr:1},
];
(async () => {
  const services = JSON.parse(await fs.readFile(path.join(root, 'tests/service-routes.json'), 'utf8'));
  const routes = [...new Set(['/', '/materials-and-services', '/transport-and-equipment', ...Object.values(services)])];
  const browser = await playwright.chromium.launch({headless:true, ...(process.platform === 'win32' ? {channel:'msedge'} : {})});
  const samples = [];
  try {
    for (const profile of profiles) {
      for (const route of routes) {
        const context = await browser.newContext({viewport:{width:profile.width, height:900}, deviceScaleFactor:profile.dpr});
        try {
          const page = await context.newPage();
          assert.equal((await page.goto(base + route, {waitUntil:'networkidle'})).status(), 200);
          const images = page.locator('main img');
          for (let index=0; index<await images.count(); index++) {
            const image = images.nth(index);
            await image.scrollIntoViewIfNeeded();
            await image.evaluate(async img => { await img.decode(); });
            const details = await image.evaluate(img => ({
              source:new URL(img.src).pathname, selected:new URL(img.currentSrc).pathname,
              width:Number(img.getBoundingClientRect().width.toFixed(1)), alt:img.alt,
              decoded:img.complete && img.naturalWidth>0,
            }));
            assert.ok(details.decoded && details.alt.trim(), 'Image decodes with descriptive text.');
            const selected = path.resolve(root, 'public', '.' + details.selected);
            assert.ok(selected.startsWith(path.join(root, 'public/assets/images') + path.sep), 'Image stays in the public image directory.');
            details.bytes = (await fs.stat(selected)).size;
            samples.push({profile:profile.name, route, index, ...details});
          }
        } finally { await context.close(); }
      }
      console.log('Measured ' + profile.name + ' image selection.');
    }
  } finally { await browser.close(); }
  const report = {profiles, samples, scope:'Cold local Edge contexts with native image loading; selected file sizes are not production speed or field Core Web Vitals.'};
  const beforePath = path.join(root, 'output/playwright/phase6-images-before.json');
  if (mode === 'after') {
    try {
      const before = JSON.parse(await fs.readFile(beforePath, 'utf8'));
      report.comparisons = samples.map(sample => {
        const previous = before.samples.find(item => item.profile === sample.profile && item.route === sample.route && item.index === sample.index && item.source === sample.source);
        return previous ? {profile:sample.profile, route:sample.route, source:sample.source,
          before:previous.selected, after:sample.selected, beforeBytes:previous.bytes, afterBytes:sample.bytes} : null;
      }).filter(Boolean);
    } catch (error) { if (error.code !== 'ENOENT') { throw error; } }
  }
  const output = mode === 'before' ? beforePath : path.join(root, 'docs/seo-phase-6-image-performance.json');
  await fs.mkdir(path.dirname(output), {recursive:true});
  await fs.writeFile(output, JSON.stringify(report, null, 2) + '\n');
  console.log('PASS: ' + samples.length + ' image selections decoded; report: ' + path.relative(root, output));
})().catch(error => {console.error(error.message); process.exitCode=1;});
