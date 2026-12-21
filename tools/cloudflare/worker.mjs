import settings from './settings.mjs';
const unavailable = "We couldn't send your enquiry. Your details are still here. Please try again, call us or send on WhatsApp instead.";
const limits = {name:100, phone:32, email:254, message:2000};
const escapeHTML = value => String(value).replace(/[&<>"']/g, c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#039;'}[c]));
export function validate(values) {
  const errors={};
  for(const [key,limit] of Object.entries(limits)) {
    const raw=values[key] || '', value=raw.trim();
    if([...raw].length>limit) errors[key]=`Use ${limit} characters or fewer.`;
    else if(key==='name' && !value) errors[key]='Enter your full name.';
    else if(key==='message' && !value) errors[key]='Briefly describe what you need.';
    else if(key==='phone' && !/^(?:0[17]\d{8}|\+254[17]\d{8})$/.test(value.replace(/[\s()-]+/g,''))) errors[key]='Enter a Kenyan number starting with 07, 01 or +254.';
    else if(key==='email' && value) {
      const parts=value.split('@'), [local='',domain='']=parts;
      if(parts.length!==2 || local.length>64 || domain.length>253
        || !/^[a-zA-Z0-9.!#$%&'*+\/=?^_`{|}~-]+$/.test(local)
        || local.startsWith('.') || local.endsWith('.') || local.includes('..')
        || !/^[a-z0-9](?:[a-z0-9-]{0,61}[a-z0-9])?(?:\.[a-z0-9](?:[a-z0-9-]{0,61}[a-z0-9])?)+$/i.test(domain)) errors.email='Enter a valid email address, or leave it blank.';
    }
  }
  return errors;
}
function headers(type='text/html; charset=UTF-8',schemaHash='') {
  return new Headers({'Content-Type':type,'X-Content-Type-Options':'nosniff',
    'Referrer-Policy':'strict-origin-when-cross-origin','X-Robots-Tag':'noindex, nofollow',
    'Content-Security-Policy':`default-src 'self'; img-src 'self'; style-src 'self'; script-src 'self'${schemaHash?" 'sha256-"+schemaHash+"'":''}; base-uri 'none'; object-src 'none'; frame-ancestors 'none'; form-action 'self'`,
    'Cache-Control':'no-store'});
}
function respond(request,body,status=200,type,schemaHash='') {
  return new Response(request.method==='HEAD'?null:body,{status,headers:headers(type,schemaHash)});
}
async function pageHTML(request,env,asset) {
  const url=new URL(request.url); url.pathname=asset;url.search='';
  const response=await env.ASSETS.fetch(new Request(url,{method:'GET'}));
  if(!response.ok) throw new Error('Missing page asset');
  return response.text();
}
export function populateFailure(html, values, errors, notice) {
  for(const key of ['name','phone','email']) {
    const pattern=new RegExp(`(<input\\b[^>]*id="enquiry-${key}"[^>]*value=")[^"]*("[^>]*>)`);
    html=html.replace(pattern,(_,before,after)=>before+escapeHTML(values[key]||'')+after);
  }
  html=html.replace(/(<textarea\b[^>]*id="enquiry-message"[^>]*>)[\s\S]*?(<\/textarea>)/,(_,start,end)=>start+escapeHTML(values.message||'')+end);
  for(const key of Object.keys(limits)) {
    if(errors[key]) {
      html=html.replace(new RegExp(`(<(?:input|textarea)\\b[^>]*id="enquiry-${key}"[^>]*)(>)`),(_,start,end)=>start+' aria-invalid="true"'+end);
    }
    html=html.replace(new RegExp(`(<span\\b[^>]*id="${key}-error"[^>]*>)[\\s\\S]*?(</span>)`),(_,start,end)=>start+escapeHTML(errors[key]||'')+end);
  }
  html=html.replace(/(<div\b[^>]*id="form-notice"[^>]*>)[\s\S]*?(<\/div>)/,(_,start,end)=>start.replace(/ hidden(?=>)/,'')+escapeHTML(notice)+end);
  if(settings.whatsapp) {
    const text='Hello ONZIL, I would like a quote.'+(values.name?'\nMy name is '+values.name+'.':'')+(values.message?'\n'+values.message:'');
    const href='https://wa.me/'+settings.whatsapp.slice(1)+'?text='+encodeURIComponent(text);
    html=html.replace(/(<a\b[^>]*id="enquiry-whatsapp"[^>]*href=")[^"]*(")/,(_,start,end)=>start+escapeHTML(href)+end);
  }
  return html.replace(/<link rel="canonical"[^>]*>\s*/g,'').replace(/<meta property="og:[^>]*>\s*/g,'').replace(/<script type="application\/ld\+json">[\s\S]*?<\/script>/g,'');
}
async function limitedBody(request) {
  if(Number(request.headers.get('content-length')||0)>65536) throw new RangeError('Request too large');
  const reader=request.body?.getReader(); if(!reader) return new Uint8Array();
  const chunks=[];let size=0;
  try {
    while(true) {
      const {done,value}=await reader.read();if(done)break;
      size+=value.byteLength;
      if(size>65536){await reader.cancel();throw new RangeError('Request too large');}
      chunks.push(value);
    }
  } finally {reader.releaseLock();}
  const body=new Uint8Array(size);let offset=0;
  for(const chunk of chunks){body.set(chunk,offset);offset+=chunk.byteLength;}
  return body;
}
async function enquiry(request,env) {
  const values={name:'',phone:'',email:'',message:''};let errors={};let status=503;let notice=unavailable;
  try {
    const contentType=request.headers.get('content-type')||'';
    if(!/^(?:application\/x-www-form-urlencoded|multipart\/form-data)(?:;|$)/i.test(contentType)) {
      status=415;notice='Please use the enquiry form, call us or send on WhatsApp instead.';
    } else {
      const bytes=await limitedBody(request);
      const data=await new Response(bytes,{headers:{'content-type':contentType}}).formData();
      for(const key of Object.keys(limits)) {
        const item=data.get(key);values[key]=typeof item==='string'?item:'';
        if(data.getAll(key).length>1 || (item!==null && typeof item!=='string'))errors[key]='Please enter a single text value.';
      }
      errors={...validate(values),...errors};
      if(Object.keys(errors).length){status=422;notice='Please check the highlighted fields.';}
    }
  } catch(error) {
    status=error instanceof RangeError?413:400;
    notice=status===413?'Your request is too large. Use the form limits, call us or send on WhatsApp instead.':'We could not read the form. Please try again, call us or send on WhatsApp instead.';
  }
  // Deliberately no acceptance/storage/mail path until Step 6 is approved and implemented.
  if((request.headers.get('accept')||'').includes('application/json'))return respond(request,JSON.stringify({ok:false,notice,errors}),status,'application/json; charset=UTF-8');
  const html=await pageHTML(request,env,settings.routes['/contact']);
  return respond(request,populateFailure(html,values,errors,notice),status);
}
export default {
  async fetch(request,env) {
    try {
      const url=new URL(request.url), rawPath=url.pathname;
      let path;
      try {path=decodeURIComponent(rawPath);} catch {return respond(request,'Invalid request.',400,'text/plain; charset=UTF-8');}
      if(/[\x00-\x1f\x7f\\]/.test(path))return respond(request,'Invalid request.',400,'text/plain; charset=UTF-8');
      let clean=path.replace(/\/{2,}/g,'/');
      for(const prefix of ['/public','/index.php']){
        if(clean===prefix || clean.startsWith(prefix+'/'))clean='/'+clean.slice(prefix.length).replace(/^\/+/, '');
      }
      clean=clean==='/'?clean:clean.replace(/\/+$/,'');
      const known=Object.hasOwn(settings.routes,clean)||['/robots.txt','/sitemap.xml'].includes(clean);
      if(known)path=clean;
      const isContact=path==='/contact';
      if(request.method==='POST' && isContact) return await enquiry(request,env);
      if(!['GET','HEAD'].includes(request.method)) {
        const response=respond(request,'This request could not be completed.',405,'text/plain; charset=UTF-8');
        response.headers.set('Allow',isContact?'GET, HEAD, POST':'GET, HEAD');return response;
      }
      if(rawPath!==clean && known) {
        const response=respond(request,'',308);response.headers.set('Location',clean+url.search);return response;
      }
      if(path==='/robots.txt')return respond(request,'User-agent: *\nDisallow: /\n',200,'text/plain; charset=UTF-8');
      if(path==='/sitemap.xml') {
        const xml='<?xml version="1.0" encoding="UTF-8"?><urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'+Object.keys(settings.routes).map(p=>'<url><loc>'+settings.origin+p+'</loc></url>').join('')+'</urlset>';
        return respond(request,xml,200,'application/xml; charset=UTF-8');
      }
      if(/^\/assets\/(?:images|styles|scripts|videos)\/[a-zA-Z0-9_.-]+\.(?:css|js|mp4|webp|png|jpe?g|svg|ico)$/.test(path)) {
        const asset=await env.ASSETS.fetch(request);
        if(!asset.ok)return respond(request,'Not found.',404,'text/plain; charset=UTF-8');
        const response=new Response(request.method==='HEAD'?null:asset.body,asset);
        response.headers.set('X-Content-Type-Options','nosniff');response.headers.set('X-Robots-Tag','noindex, nofollow');
        response.headers.set('Cache-Control','public, max-age=2592000');return response;
      }
      let asset=Object.hasOwn(settings.routes,path)?settings.routes[path]:null;
      const service=url.searchParams.get('service')||'';
      if(isContact && Object.hasOwn(settings.services,service))asset=settings.services[service];
      const truck=url.searchParams.get('truck')||'';
      if(isContact && service==='transport-tippers' && Object.hasOwn(settings.trucks||{},truck))asset=settings.trucks[truck];
      const html=await pageHTML(request,env,asset||'/_pages/not-found.html');
      return respond(request,html,asset?200:404,undefined,settings.schemaHashes?.[asset]||'');
    } catch {
      return respond(request,'We could not load this page. Please try again.',500,'text/plain; charset=UTF-8');
    }
  }
};
