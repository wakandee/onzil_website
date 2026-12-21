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
const serviceRoutes=JSON.parse(await fs.readFile('tests/service-routes.json','utf8'));
check(new Set(Object.values(settings.routes)).size===Object.keys(settings.routes).length,'every route exports a distinct page asset');
for(const route of Object.keys(settings.routes)){
  const r=await get(route),body=await r.text();
  check(r.status===200,'page '+route);
  check(r.headers.get('x-robots-tag')==='noindex, nofollow','noindex '+route);
  check(!body.includes('localhost')&&!body.includes('/onzil/assets'),'no local URLs '+route);
  const schema=body.match(/<script type="application\/ld\+json">([\s\S]*?)<\/script>/)[1];
  const graph=JSON.parse(schema)['@graph'];
  check(graph.some(node=>node['@type']==='Organization') && graph.some(node=>node['@type']===(route==='/gallery'?'CollectionPage':'WebPage') && node.url===settings.origin+route),'page-specific graph '+route);
  if(Object.values(serviceRoutes).includes(route))check(graph.some(node=>node['@type']==='Service')&&graph.some(node=>node['@type']==='BreadcrumbList'),'service/breadcrumb graph '+route);
  const hash=createHash('sha256').update(schema).digest('base64');
  check(r.headers.get('content-security-policy').includes("'sha256-"+hash+"'"),'CSP schema '+route);
  check(!r.headers.has('set-cookie'),'no preview session cookie '+route);
}
for(const clip of ['loading','ballast','red-soil']){
  for(const ext of ['mp4','webp']){
    const response=await get('/assets/videos/'+clip+'.'+ext);
    check(response.ok && (await response.arrayBuffer()).byteLength>0,'clip asset '+clip+'.'+ext);
  }
}
for(const [serviceId,route] of Object.entries(serviceRoutes)){
  const response=await get(route), body=await response.text();
  check(response.status===200,'dedicated service page '+route);
  check(body.includes('href="/contact?service='+serviceId+'"'),'dedicated service enquiry '+serviceId);
  if(route!=='/tipper-truck-hire'){
    check(body.includes('aria-label="Breadcrumb"') && body.includes('id="service-title"'),'service content exported independently '+serviceId);
    check(body.includes('id="service-faqs-title"') && body.includes('id="related-services-title"'),'service FAQs and related links exported '+serviceId);
  }
}
for(const id of Object.keys(settings.services)){
  const r=await get('/contact?service='+id),body=await r.text();
  check(r.status===200 && /<textarea[^>]*>I am interested in: /.test(body),'prefill '+id);
  check(!body.includes('name="csrf_token"'),'no cached server tokens '+id);
}
check(Object.keys(settings.services).length===9,'nine existing service-prefilled forms remain');
check(Object.keys(settings.trucks).length===2,'two truck-prefilled forms exported separately');
for(const [id,name] of Object.entries({'isuzu-fvz':'Isuzu FVZ tipper truck hire','isuzu-fvr90':'Isuzu FVR90 tipper truck hire'})){
  const r=await get('/contact?service=transport-tippers&truck='+id),body=await r.text();
  check(r.status===200 && body.includes('I am interested in: '+name),'truck prefill '+id);
  check(body.includes(encodeURIComponent('Hello ONZIL, I would like a quote for '+name)),'truck quick WhatsApp draft '+id);
  check(body.includes(encodeURIComponent('I am interested in: '+name)),'truck form WhatsApp draft '+id);
  check((body.match(/<label /g)||[]).length===4,'four editable fields '+id);
  check(!body.includes('name="csrf_token"'),'no cached server tokens for truck '+id);
  check(body.includes('rel="canonical" href="'+settings.origin+'/contact"'),'truck query excluded from canonical '+id);
}
for(const query of ['service=transport-tippers&truck=unknown','service=transport-tippers&truck=__proto__','service=transport-tippers&truck[]=isuzu-fvz']){
  const body=await (await get('/contact?'+query)).text();
  check(body.includes('I am interested in: Material transportation and tipper truck services'),'invalid truck keeps service default '+query);
}
check(!(await (await get('/contact?truck=isuzu-fvz')).text()).includes('I am interested in:'),'truck alone is ignored');
check((await (await get('/contact?service=sand-ballast&truck=isuzu-fvz')).text()).includes('I am interested in: Sand and ballast'),'truck cannot replace another service');
for(const route of ['/.env','/app/bootstrap.php','/storage/cloudflare/auth-source','/tools/cloudflare/worker.mjs','/_pages/contact.html','/missing','/gallery-missing','/assets/../worker.mjs']){
  check((await get(route)).status===404,'private or missing route '+route);
}
check((await get('/assets/styles/site.css')).status===200,'CSS served');
check((await get('/contact?service=__proto__')).status===200,'unrecognised service is harmless');
const redirect=await get('/about-us/');check(redirect.status===308 && redirect.headers.get('location')==='/about-us','trailing slash');
const aliasQuery='?service=transport-tippers&truck=isuzu-fvz&gclid=a%2Bb';
for(const alias of ['/contact/','/index.php/contact/','/public/index.php/contact/']){
  const redirected=await get(alias+aliasQuery);
  check(redirected.status===308 && redirected.headers.get('location')==='/contact'+aliasQuery,'query-preserving alias '+alias);
}
check((await get('/assets/styles/site.css')).headers.get('cache-control')==='public, max-age=2592000','versioned assets cached');
check((await (await get('/robots.txt')).text()).includes('Disallow: /'),'staging robots');
check(!(await (await get('/privacy')).text()).includes('tokens expire after 30'),'privacy matches no-session preview');
check((await (await get('/','HEAD')).text())==='','HEAD body empty');
check((await get('/contact','PUT')).headers.get('allow')==='GET, HEAD, POST','allowed methods');
const base={name:'Test <customer> & "Co"',phone:'0716\u00a0519-223',email:'',message:'Budget KES 10000. </textarea><script>alert(1)</script>'};
for(const id of Object.keys(settings.trucks)){
  const r=await worker.fetch(new Request(settings.origin+'/contact?service=transport-tippers&truck='+id,{method:'POST',body:new URLSearchParams(base)}),env);
  const body=await r.text();
  check(r.status===503 && body.includes('&lt;/textarea&gt;&lt;script&gt;alert(1)&lt;/script&gt;'),'truck POST preserves edited message safely '+id);
  check(!body.includes('I am interested in:'),'truck POST does not restore the initial prefill '+id);
}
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
