"""Request-level checks through PHP CGI, without a server socket.
This exercises PHP status/headers, not Apache rewrites or access controls.
Run: python tests/requests.py (php-cgi must be beside php or on PATH).
"""
from pathlib import Path
from html.parser import HTMLParser
from urllib.parse import urlsplit, parse_qs, urlencode, unquote
import base64
import hashlib
import json
import os
import re
import shutil
import subprocess

ROOT = Path(__file__).resolve().parents[1]
PHP = Path(shutil.which('php'))
CGI = shutil.which('php-cgi') or str(PHP.with_name('php-cgi.exe' if os.name == 'nt' else 'php-cgi'))
checks = 0
sessions = set()

def check(ok, label):
    global checks
    if not ok:
        raise AssertionError(label)
    checks += 1

class Markup(HTMLParser):
    def __init__(self, html):
        super().__init__(convert_charrefs=True)
        self.tags = []; self.text = ''; self.feed(html)
    def handle_starttag(self, tag, attrs):
        self.tags.append((tag, dict(attrs)))
    def handle_data(self, text):
        self.text += text
    def field(self, name):
        return next(a['value'] for t,a in self.tags if t=='input' and a.get('name')==name)

class Response:
    def __init__(self, raw):
        header, self.body = raw.decode('utf-8').replace('\r','').split('\n\n',1)
        self.headers = {}
        for line in header.splitlines():
            k,v=line.split(':',1); self.headers[k.lower()]=v.strip()
        self.status = int(self.headers.get('status','200').split()[0])
        self.cookie = self.headers.get('set-cookie','').split(';')[0]
        if self.cookie.startswith('onzil_session='):
            session = self.cookie.split('=',1)[1]
            if re.fullmatch('[a-zA-Z0-9,-]+',session): sessions.add(session)

def request(route='/', method='GET', data=None, cookie='', accept='text/html', production=False):
    base='' if production else '/onzil'; url=urlsplit(route)
    payload=urlencode(data or {}).encode('utf-8')
    env=dict(os.environ, REDIRECT_STATUS='200', GATEWAY_INTERFACE='CGI/1.1', SERVER_PROTOCOL='HTTP/1.1',
        SERVER_NAME='localhost',SERVER_PORT='80',HTTP_HOST='localhost',SCRIPT_FILENAME=str(ROOT/'public/index.php'),
        SCRIPT_NAME=base+'/index.php',REQUEST_METHOD=method,REQUEST_URI=base+route,QUERY_STRING=url.query,
        HTTP_COOKIE=cookie,HTTP_ACCEPT=accept,CONTENT_TYPE='application/x-www-form-urlencoded',CONTENT_LENGTH=str(len(payload)),
        APP_ENV='production' if production else 'local',APP_URL='http://localhost',APP_BASE_PATH=base, ONZIL_USE_LOCAL_MAIL='false')
    if production:
        env.update(HTTP_HOST='www.onzil.co.ke',SERVER_NAME='www.onzil.co.ke',SERVER_PORT='443',HTTPS='on')
    r=subprocess.run([CGI],cwd=ROOT,env=env,input=payload,capture_output=True,check=True)
    check(not r.stderr, 'no PHP diagnostics: '+route)
    return Response(r.stdout)

try:
    paths=['/','/materials-and-services','/transport-and-equipment','/tipper-truck-hire','/about-us','/faqs','/gallery','/contact','/privacy','/delivery-and-site-preparation']
    paths += json.loads((ROOT/'tests/guide-routes.json').read_text()) + ['/gallery/loading','/gallery/ballast','/gallery/red-soil','/gallery/tipper-walkaround','/gallery/tipper-on-site','/gallery/rear-view']
    service_routes=json.loads((ROOT/'tests/service-routes.json').read_text())
    paths += [r for r in service_routes.values() if r not in paths]
    seen_links=set(); services={}
    for path in paths:
        r=request(path); p=Markup(r.body)
        check(r.status==200, 'GET '+path)
        check(r.headers.get('x-robots-tag')=='noindex, nofollow', 'local noindex '+path)
        check(r.headers.get('x-content-type-options')=='nosniff', 'nosniff '+path)
        schema=re.search(r'<script type="application/ld\+json">(.*?)</script>',r.body,re.S).group(1)
        digest=base64.b64encode(hashlib.sha256(schema.encode()).digest()).decode()
        check("'sha256-"+digest+"'" in r.headers['content-security-policy'], 'exact schema CSP hash '+path)
        ids=[a['id'] for t,a in p.tags if 'id' in a]
        check(len(ids)==len(set(ids)), 'unique HTML ids '+path)
        for t,a in p.tags:
            if t=='label': check(a.get('for') in ids, 'label target '+path)
            for ref in a.get('aria-describedby','').split(): check(ref in ids, 'description target '+ref)
            if t in ['script','link'] and (src:=a.get('src') or (a.get('href') if a.get('rel')=='stylesheet' else None)):
                local=urlsplit(src).path.removeprefix('/onzil')
                check((ROOT/'public'/local.lstrip('/')).is_file(), 'asset exists '+local)
            if t!='a': continue
            href=a.get('href',''); u=urlsplit(href)
            check(u.scheme in ['', 'https', 'http', 'mailto', 'tel'], 'safe link scheme')
            if href.startswith('#'): check(href[1:] in ids, 'fragment target')
            if href.startswith('/onzil/'):
                if u.path.startswith('/onzil/assets/'):
                    check((ROOT/'public'/u.path.removeprefix('/onzil/')).is_file(), 'linked media exists')
                else: seen_links.add(u.path.removeprefix('/onzil'))
                if 'service' in parse_qs(u.query) and 'truck' not in parse_qs(u.query):
                    key=parse_qs(u.query)['service'][0]
                    label=a.get('aria-label','').removeprefix('Request a quote for ')
                    if label: services[key]=label
            if u.scheme=='tel': check(re.fullmatch(r'\+254[17]\d{8}',u.path) is not None,'Kenyan call target')
            if u.netloc=='wa.me':
                check(re.fullmatch(r'/254[17]\d{8}',u.path) is not None,'WhatsApp target')
                check(bool(parse_qs(u.query).get('text',[''])[0]),'WhatsApp draft')
        check(not re.search(r'(?:KES|KSh|Kshs|USD|\$)\s*[\d,]+',p.text), 'no monetary figures '+path)
        check(not any(x in p.text.lower() for x in ['lorem ipsum','coming soon','test mode','lowest prices','same-day delivery']), 'no placeholder or unsupported promise '+path)
    check(seen_links <= set(paths),'every internal page target is available')
    hub=Markup(request('/materials-and-services').body)
    hub_ids={a['id'] for t,a in hub.tags if 'id' in a}
    check(set(service_routes) <= hub_ids,'all nine original hub service fragments retained')
    transport=Markup(request('/transport-and-equipment').body)
    transport_ids={a['id'] for t,a in transport.tags if 'id' in a}
    check({'transport-loading','concrete-formwork','site-access','transport-tippers','excavation-loading','mixer-vibrator','formwork'} <= transport_ids,'existing transport hub fragments retained')
    check(set(service_routes.values()) <= seen_links,'all nine dedicated services are linked internally')
    for service_id, service_path in service_routes.items():
        landing=request(service_path); content=Markup(landing.body)
        links=[a['href'] for t,a in content.tags if t=='a']
        check('/onzil/contact?service='+service_id in links,'dedicated page enquiry keeps stable service id '+service_id)
        quick=[a for t,a in content.tags if t=='a' and a.get('class')=='desktop-whatsapp']
        check(len(quick)==1 and services.get(service_id,'') in parse_qs(urlsplit(quick[0]['href']).query)['text'][0],'dedicated page WhatsApp context '+service_id)
        check(sum(t=='h1' for t,a in content.tags)==1,'dedicated page has one main heading '+service_id)
        clean=request(service_path+'/')
        check(clean.status==308 and clean.headers.get('location')=='/onzil'+service_path,'dedicated page clean URL '+service_id)
    check(len(services)==9,'nine service enquiry links')
    for key,name in services.items():
        r=request('/contact?service='+key); p=Markup(r.body)
        check('I am interested in: '+name in p.text,'correct editable prefill '+key)
        check(sum(t=='label' for t,a in p.tags)==4,'four fields '+key)
        drafts=[parse_qs(urlsplit(a['href']).query)['text'][0] for t,a in p.tags if t=='a' and a.get('class')=='desktop-whatsapp']
        check(drafts==['Hello ONZIL, I would like a quote for '+name],'service WhatsApp '+key)
    for truck, model in [('isuzu-fvz','Isuzu FVZ'), ('isuzu-fvr90','Isuzu FVR90')]:
        route='/contact?service=transport-tippers&truck='+truck
        r=request(route); p=Markup(r.body)
        message='I am interested in: '+model+' tipper truck hire'
        check(r.status==200 and message in p.text,'model-specific editable prefill '+truck)
        check(sum(t=='label' for t,a in p.tags)==4,'truck selection retains four fields '+truck)
        drafts=[parse_qs(urlsplit(a['href']).query)['text'][0] for t,a in p.tags if t=='a' and a.get('class')=='desktop-whatsapp']
        check(drafts==['Hello ONZIL, I would like a quote for '+model+' tipper truck hire'],'truck WhatsApp control '+truck)
        draft=next(a['href'] for t,a in p.tags if t=='a' and a.get('id')=='enquiry-whatsapp')
        check(message in parse_qs(urlsplit(draft).query)['text'][0],'truck form WhatsApp draft '+truck)
        custom={'name':'Synthetic truck request','phone':'0727312507','email':'','message':'Edited '+model+' request: narrow access, please confirm availability.',
            'csrf_token':p.field('csrf_token'),'submission_token':p.field('submission_token')}
        failed=request(route,'POST',custom,r.cookie)
        check(failed.status==503 and custom['message'] in failed.body,'truck POST preserves customer edit '+truck)
        check(message not in failed.body,'truck POST does not restore default model message '+truck)
    for query in ['service=transport-tippers&truck=unknown', 'service=transport-tippers&truck[]=isuzu-fvz', 'service=transport-tippers&truck=%3Cscript%3Ebad%3C/script%3E']:
        r=request('/contact?'+query); p=Markup(r.body)
        check(r.status==200 and 'I am interested in: Material transportation and tipper truck services' in p.text,'unknown/malformed truck falls back to selected service '+query)
        check('I am interested in: Isuzu' not in p.text and '<script>bad</script>' not in r.body,'untrusted truck query does not become model content '+query)
    r=request('/contact?service=sand-ballast&truck=isuzu-fvz')
    check('I am interested in: Sand and ballast' in Markup(r.body).text and 'I am interested in: Isuzu' not in Markup(r.body).text,'other selected service takes precedence over truck query')
    r=request('/contact?truck=isuzu-fvz')
    check('I am interested in:' not in Markup(r.body).text,'truck selection requires transport service')
    get=request('/contact'); p=Markup(get.body)
    check('no-store' in get.headers.get('cache-control',''),'contact no-store')
    check('HttpOnly' in get.headers.get('set-cookie','') and 'SameSite=Lax' in get.headers.get('set-cookie',''),'session cookie flags')
    data={'name':'Synthetic <customer>','phone':'0716\u00a0519-223','email':'','message':'My budget is KES 10000. <script>test</script>', 'csrf_token':p.field('csrf_token'),'submission_token':p.field('submission_token')}
    for mime in ['text/html','application/json']:
        r=request('/contact?service=formwork','POST',data,get.cookie,mime)
        check(r.status==503,'deferred transport remains failure '+mime)
        check('no-store' in r.headers.get('cache-control',''),'POST no-store '+mime)
        if mime=='application/json':
            body=json.loads(r.body)
            check(body['ok'] is False and not body['errors'],'budget message allowed, valid enquiry not falsely accepted')
            check(body['submission']==data['submission_token'],'retry token retained')
        else:
            check('Synthetic &lt;customer&gt;' in r.body and '&lt;script&gt;test&lt;/script&gt;' in r.body,'failed entries escaped and preserved')
            check('I am interested in: Shuttering' not in r.body,'failure does not overwrite message with service prefill')
    invalid=request('/contact','POST',dict(data,phone='bad',email='bad'),get.cookie,'application/json')
    check(invalid.status==422 and set(json.loads(invalid.body)['errors'])=={'phone','email'},'invalid fields receive structured errors')
    blank=request('/contact','POST',dict(data,name='\u00a0',message='\u2003'),get.cookie,'application/json')
    check(blank.status==422 and set(json.loads(blank.body)['errors'])=={'name','message'},'Unicode-whitespace-only required fields rejected')
    expired=request('/contact','POST',dict(data,csrf_token='wrong'),get.cookie,'application/json')
    check(expired.status==403 and json.loads(expired.body)['ok'] is False,'invalid token rejected')
    for path in ['/missing','/missing-gallery']:
        r=request(path,production=True)
        check(r.status==404 and r.headers.get('x-robots-tag')=='noindex, nofollow','production error noindex '+path)
    r=request('/contact','PUT'); check(r.status==405 and r.headers.get('allow')=='GET, HEAD, POST','contact allowed methods')
    r=request('/about-us','POST'); check(r.status==405 and r.headers.get('allow')=='GET, HEAD','static allowed methods')
    r=request('/about-us/'); check(r.status==308 and r.headers.get('location')=='/onzil/about-us','clean URL redirect')
    r=request('/tipper-truck-hire/'); check(r.status==308 and r.headers.get('location')=='/onzil/tipper-truck-hire','truck clean URL redirect')
    r=request('/contact/?service=transport-tippers&truck=isuzu-fvz&utm_source=ads&gclid=test-click')
    check(r.status==308 and r.headers.get('location')=='/onzil/contact?service=transport-tippers&truck=isuzu-fvz&utm_source=ads&gclid=test-click','redirect preserves truck selection and campaign query')
    r=request('/public/index.php?utm_source=test')
    check(r.status==308 and r.headers.get('location')=='/onzil/?utm_source=test','entry-point alias redirects to home with query')
    r=request('/index.php/sand-and-ballast/')
    check(r.status==308 and r.headers.get('location')=='/onzil/sand-and-ballast','entry-point and slash normalize together')
    r=request('/unknown-page/')
    check(r.status==404 and 'location' not in r.headers,'unknown route is not redirected to home')
    r=request('/',method='HEAD'); check(r.status==200 and r.body=='','HEAD without body')
    r=request('/',production=True);check('x-robots-tag' not in r.headers,'production page can be indexed')
    print(f'PASS: {checks} PHP CGI request/link assertions. Apache and browser behaviour not exercised.')
finally:
    for session in sessions:
        (ROOT/'storage/sessions'/('sess_'+session)).unlink(missing_ok=True)
