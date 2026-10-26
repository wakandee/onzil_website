// Run against a generated release; no Cloudflare requests or messages are sent.
import assert from 'node:assert/strict';
import fs from 'node:fs/promises';
import path from 'node:path';
import {pathToFileURL} from 'node:url';
import {createHash} from 'node:crypto';
const release=path.resolve(process.argv[2] || (await fs.readFile('storage/cloudflare/current-release.txt','utf8')).trim());
const {default:worker,validate}=await import(pathToFileURL(path.join(release,'worker.mjs')));
const {default:settings}=await import(pathToFileURL(path.join(release,'settings.mjs')));
let count=0;
function check(ok,label){assert.ok(ok,label);count++;}
const env={ASSETS:{async fetch(request){
  try {
    const pathname=new URL(request.url).pathname;
    const p=path.resolve(release,'assets','.'+pathname);
    if(!p.startsWith(path.join(release,'assets')+path.sep))throw new Error();
    return new Response(await fs.readFile(p),{headers:{'content-type':pathname.endsWith('.html')?'text/html':'application/octet-stream'}});
  } catch {return new Response('Not found',{status:404});}
}}};
const get=(route,method='GET')=>worker.fetch(new Request(settings.origin+route,{method}),env);
for(const route of Object.keys(settings.routes)){
  const r=await get(route),body=await r.text();
  check(r.status===200,'page '+route);
  check(r.headers.get('x-robots-tag')==='noindex, nofollow','noindex '+route);
  check(!body.includes('localhost')&&!body.includes('/onzil/assets'),'no local URLs '+route);
  const schema=body.match(/<script type="application\/ld\+json">([\s\S]*?)<\/script>/)[1];
  const hash=createHash('sha256').update(schema).digest('base64');
  check(r.headers.get('content-security-policy').includes("'sha256-"+hash+"'"),'CSP schema '+route);
  check(!r.headers.has('set-cookie'),'no preview session cookie '+route);
}
for(const id of Object.keys(settings.services)){
  const r=await get('/contact?service='+id),body=await r.text();
  check(r.status===200 && /<textarea[^>]*>I am interested in: /.test(body),'prefill '+id);
  check(!body.includes('name="csrf_token"'),'no cached server tokens '+id);
}
for(const route of ['/.env','/app/bootstrap.php','/storage/cloudflare/auth-source','/tools/cloudflare/worker.mjs','/_pages/contact.html','/missing','/gallery','/assets/../worker.mjs']){
  check((await get(route)).status===404,'private or missing route '+route);
}
check((await get('/assets/styles/site.css')).status===200,'CSS served');
check((await get('/contact?service=__proto__')).status===200,'unrecognised service is harmless');
const redirect=await get('/about-us/');check(redirect.status===308 && redirect.headers.get('location')==='/about-us','trailing slash');
check((await (await get('/robots.txt')).text()).includes('Disallow: /'),'staging robots');
check(!(await (await get('/privacy')).text()).includes('tokens expire after 30'),'privacy matches no-session preview');
check((await (await get('/','HEAD')).text())==='','HEAD body empty');
check((await get('/contact','PUT')).headers.get('allow')==='GET, HEAD, POST','allowed methods');
const base={name:'Test <customer> & "Co"',phone:'0716\u00a0519-223',email:'',message:'Budget KES 10000. </textarea><script>alert(1)</script>'};
for(const accept of ['text/html','application/json']){
  const r=await worker.fetch(new Request(settings.origin+'/contact?service=formwork',{method:'POST',headers:{accept},body:new URLSearchParams(base)}),env);
  check(r.status===503,'no acceptance '+accept);
  check(r.headers.get('cache-control')==='no-store','private response '+accept);
  if(accept==='application/json'){
    const result=await r.json();check(result.ok===false && Object.keys(result.errors).length===0,'valid input including budget has truthful failure');
  }else{
    const body=await r.text();
    check(body.includes('value="Test &lt;customer&gt; &amp; &quot;Co&quot;"'),'name preserved safely');
    check(body.includes('&lt;/textarea&gt;&lt;script&gt;alert(1)&lt;/script&gt;'),'message escaped');
    check(!body.includes('<script>alert(1)</script>'),'no injected script');
    check(!body.match(/id="form-notice"[^>]*hidden/),'error visible without JS');
    check(body.includes('My%20name%20is%20Test'),'no-JS WhatsApp draft updated');
    check(!body.includes('I am interested in: Shuttering'),'service does not replace failed message');
    check(!body.includes('rel="canonical"'),'failure not canonicalised');
  }
}
for(const [key,value] of [['name','\u00a0'],['phone','bad'],['email','a..b@example.test'],['message','x'.repeat(2001)]]){
  const values={...base,[key]:value};
  const r=await worker.fetch(new Request(settings.origin+'/contact',{method:'POST',headers:{accept:'application/json'},body:new URLSearchParams(values)}),env);
  const result=await r.json();check(r.status===422 && result.errors[key],'invalid '+key);
}
let r=await worker.fetch(new Request(settings.origin+'/contact',{method:'POST',headers:{accept:'application/json','content-type':'application/x-www-form-urlencoded'},body:'x'.repeat(65537)}),env);
check(r.status===413,'oversized request');
r=await worker.fetch(new Request(settings.origin+'/contact',{method:'POST',headers:{accept:'application/json','content-type':'text/plain'},body:'bad'}),env);
check(r.status===415,'unsupported body');
check(Object.keys(validate({...base,email:'person+tag@example.test'})).length===0,'optional/valid email');
const cfg=JSON.parse(await fs.readFile(path.join(release,'wrangler.json'),'utf8'));
check(cfg.assets.run_worker_first && cfg.assets.html_handling==='none','all requests pass handler without internal HTML redirects');
check(cfg.name==='www','new Worker name');
console.log(`PASS: ${count} Cloudflare preview contract checks.`);
