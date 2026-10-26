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
    base='/onzil'; url=urlsplit(route)
    payload=urlencode(data or {}).encode('utf-8')
    env=dict(os.environ, REDIRECT_STATUS='200', GATEWAY_INTERFACE='CGI/1.1', SERVER_PROTOCOL='HTTP/1.1',
        SERVER_NAME='localhost',SERVER_PORT='80',HTTP_HOST='localhost',SCRIPT_FILENAME=str(ROOT/'public/index.php'),
        SCRIPT_NAME=base+'/index.php',REQUEST_METHOD=method,REQUEST_URI=base+route,QUERY_STRING=url.query,
        HTTP_COOKIE=cookie,HTTP_ACCEPT=accept,CONTENT_TYPE='application/x-www-form-urlencoded',CONTENT_LENGTH=str(len(payload)),
        APP_ENV='production' if production else 'local',APP_URL='http://localhost',APP_BASE_PATH=base)
    r=subprocess.run([CGI],cwd=ROOT,env=env,input=payload,capture_output=True,check=True)
    check(not r.stderr, 'no PHP diagnostics: '+route)
    return Response(r.stdout)

try:
    paths=['/','/materials-and-services','/transport-and-equipment','/about-us','/faqs','/contact','/privacy']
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
                seen_links.add(u.path.removeprefix('/onzil'))
                if 'service' in parse_qs(u.query):
                    key=parse_qs(u.query)['service'][0]
                    label=a.get('aria-label','').removeprefix('Request a quote for ')
                    services[key]=label
            if u.scheme=='tel': check(re.fullmatch(r'\+254[17]\d{8}',u.path) is not None,'Kenyan call target')
            if u.netloc=='wa.me':
                check(re.fullmatch(r'/254[17]\d{8}',u.path) is not None,'WhatsApp target')
                check(bool(parse_qs(u.query).get('text',[''])[0]),'WhatsApp draft')
        check(not re.search(r'(?:KES|KSh|Kshs|USD|\$)\s*[\d,]+',p.text), 'no monetary figures '+path)
        check(not any(x in p.text.lower() for x in ['lorem ipsum','coming soon','test mode','lowest prices','same-day delivery']), 'no placeholder or unsupported promise '+path)
    check(seen_links <= set(paths),'every internal page target is available')
    check(len(services)==9,'nine service enquiry links')
    for key,name in services.items():
        r=request('/contact?service='+key); p=Markup(r.body)
        check('I am interested in: '+name in p.text,'correct editable prefill '+key)
        check(sum(t=='label' for t,a in p.tags)==4,'four fields '+key)
        drafts=[parse_qs(urlsplit(a['href']).query)['text'][0] for t,a in p.tags if t=='a' and a.get('class')=='desktop-whatsapp']
        check(drafts==['Hello ONZIL, I would like a quote for '+name],'service WhatsApp '+key)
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
    for path in ['/missing','/gallery']:
        r=request(path,production=True)
        check(r.status==404 and r.headers.get('x-robots-tag')=='noindex, nofollow','production error noindex '+path)
    r=request('/contact','PUT'); check(r.status==405 and r.headers.get('allow')=='GET, HEAD, POST','contact allowed methods')
    r=request('/about-us','POST'); check(r.status==405 and r.headers.get('allow')=='GET, HEAD','static allowed methods')
    r=request('/about-us/'); check(r.status==308 and r.headers.get('location')=='/onzil/about-us','clean URL redirect')
    r=request('/',method='HEAD'); check(r.status==200 and r.body=='','HEAD without body')
    r=request('/',production=True);check('x-robots-tag' not in r.headers,'production page can be indexed')
    print(f'PASS: {checks} PHP CGI request/link assertions. Apache and browser behaviour not exercised.')
finally:
    for session in sessions:
        (ROOT/'storage/sessions'/('sess_'+session)).unlink(missing_ok=True)
