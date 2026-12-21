"""Read-only hosted acceptance: GET/HEAD only; never submits enquiries or follows redirects."""
from pathlib import Path
from html.parser import HTMLParser
from urllib.parse import urlsplit, urljoin
import argparse
import base64
import gzip
import hashlib
import json
import re
import urllib.request
import urllib.error
import xml.etree.ElementTree as ET
import zipfile

ROOT = Path(__file__).resolve().parents[2]

class NoRedirect(urllib.request.HTTPRedirectHandler):
    def redirect_request(self, request, fp, code, message, headers, newurl):
        return None

class Page(HTMLParser):
    def __init__(self, html):
        super().__init__(convert_charrefs=True)
        self.tags = []
        self.feed(html)
    def handle_starttag(self, tag, attrs):
        self.tags.append((tag,dict(attrs)))

def run(base, archive, allow_local=False, production=False, patch_archive=None):
    parsed = urlsplit(base)
    local = parsed.scheme == 'http' and parsed.hostname in ['127.0.0.1','localhost'] and allow_local
    approved = base == ('https://www.onzil.co.ke' if production else 'https://dev.onzil.co.ke')
    if not (approved or (local and not production)) or parsed.query or parsed.fragment or parsed.username:
        raise ValueError('Use the approved staging/production origin, or explicitly allow an isolated staging loopback preview.')
    opener = urllib.request.build_opener(NoRedirect())
    checks = 0
    def check(ok,label):
        nonlocal checks
        if not ok:
            raise AssertionError(label)
        checks += 1
    def fetch(path, method='GET', origin=None):
        request = urllib.request.Request((origin or base)+path,method=method,
            headers={'Accept-Encoding':'gzip','User-Agent':'ONZIL hosted acceptance (read-only)'})
        try:
            response = opener.open(request,timeout=20)
        except urllib.error.HTTPError as error:
            response = error
        with response:
            headers = {key.lower():value for key,value in response.headers.items()}
            body = b'' if method == 'HEAD' or response.status in [301,302,303,307,308] else response.read()
            if headers.get('content-encoding') == 'gzip' and body:
                body = gzip.decompress(body)
            return response.status,headers,body
    with zipfile.ZipFile(archive) as bundle:
        files = {name:bundle.read(name) for name in bundle.namelist()}
    if patch_archive:
        if not production:
            raise ValueError('The reviewed cookie patch is for production acceptance only.')
        patch_manifest=json.loads(patch_archive.with_suffix('.manifest.json').read_text())
        check(hashlib.sha256(archive.read_bytes()).hexdigest()==patch_manifest['base_zip_sha256'],'Patch identifies the tested baseline release')
        check(hashlib.sha256(patch_archive.read_bytes()).hexdigest()==patch_manifest['zip_sha256'],'Patch archive matches its manifest')
        with zipfile.ZipFile(patch_archive) as patch:
            check(patch.namelist()==['public/assets/scripts/analytics.js'],'Patch changes only the reviewed analytics asset')
            data=patch.read('public/assets/scripts/analytics.js')
        check(hashlib.sha256(data).hexdigest()==patch_manifest['files'][0]['sha256'],'Patch asset matches its reviewed hash')
        files['public/assets/scripts/analytics.js']=data
    metadata = json.loads(archive.with_suffix('.manifest.json').read_text())['public']
    for route in metadata['routes']:
        status,headers,body = fetch(route)
        check(status == 200,'Expected public page, without redirect: '+route)
        html = body.decode('utf-8')
        page = Page(html)
        if production:
            check('noindex' not in headers.get('x-robots-tag',''),'Production allows page indexing: '+route)
            check(not any(t=='meta' and a.get('name')=='robots' and 'noindex' in a.get('content','') for t,a in page.tags),'No production meta noindex: '+route)
            check(('no-store' if route=='/contact' else 'no-cache') in headers.get('cache-control',''),'Production HTML cache policy: '+route)
        else:
            check('noindex' in headers.get('x-robots-tag',''),'Staging noindex: '+route)
            check('no-store' in headers.get('cache-control',''),'Staging HTML stays out of shared caches: '+route)
        check([a.get('href') for t,a in page.tags if t=='link' and a.get('rel')=='canonical']==[base+route],'Approved canonical: '+route)
        check(sum(t=='h1' for t,a in page.tags)==1,'One primary heading: '+route)
        if production:
            configs=[a for t,a in page.tags if t=='script' and a.get('id')=='onzil-analytics']
            check(len(configs)==1 and configs[0].get('data-measurement-id')==metadata['analytics_id'] and configs[0].get('data-test')=='false','Confirmed production analytics ID, no debug mode: '+route)
            check(configs[0].get('data-page-location')==base+route,'Query-free analytics page location: '+route)
            check('id="analytics-consent"' in html,'Analytics consent controls present: '+route)
            check('https://dev.onzil.co.ke' not in html,'No dev origin in public page: '+route)
        else:
            check('id="onzil-analytics"' not in html and 'googletagmanager.com' not in html,'Analytics disabled: '+route)
        calls=[a['href'] for t,a in page.tags if t=='a' and a.get('href','').startswith('tel:')]
        check(set(calls)=={'tel:+254727312507'},'Approved phone: '+route)
        schema=re.search(r'<script type="application/ld\+json">(.*?)</script>',html,re.S)
        check(schema is not None and "'sha256-"+base64.b64encode(hashlib.sha256(schema[1].encode()).digest()).decode()+"'" in headers.get('content-security-policy',''),'Exact schema security hash: '+route)
        for tag,attrs in page.tags:
            for attribute in (['src'] if tag in ['script','img'] else ['href'] if tag=='link' and attrs.get('rel')=='stylesheet' else []):
                if not attrs.get(attribute):
                    continue
                asset=urlsplit(urljoin(base+'/',attrs.get(attribute,'')))
                check(asset.netloc==parsed.netloc and asset.path.startswith(parsed.path.rstrip('/')+'/assets/'),'First-party asset namespace: '+route)
    for service in metadata['services']:
        status,headers,body=fetch('/contact?service='+service)
        check(status==200 and b'I am interested in:' in body,'Service prefill: '+service)
    for truck,model in [('isuzu-fvz','Isuzu FVZ'),('isuzu-fvr90','Isuzu FVR90')]:
        status,headers,body=fetch('/contact?service=transport-tippers&truck='+truck)
        check(status==200 and (model+' tipper truck hire').encode() in body,'Truck prefill: '+truck)
    status,headers,body=fetch('/robots.txt')
    if production:
        check(status==200 and b'Allow: /' in body and b'Disallow: /' not in body and ('Sitemap: '+base+'/sitemap.xml').encode() in body,'Production robots allows crawling and identifies the www sitemap')
    else:
        check(status==200 and b'Disallow: /' in body,'Staging robots block crawling')
    status,headers,body=fetch('/sitemap.xml')
    urls={node.text for node in ET.fromstring(body).iter('{http://www.sitemaps.org/schemas/sitemap/0.9}loc')}
    check(status==200 and urls=={base+route for route in metadata['routes']},'All seventeen approved sitemap entries')
    for path in ['/.env','/.env.example','/app/bootstrap.php','/storage/','/.git/config','/public/.env','/public/assets/.htaccess']:
        status,headers,body=fetch(path,'HEAD')
        check(status in [403,404],'Private path protected: '+path)
    status,headers,body=fetch('/not-an-onzil-page')
    check(status==404 and 'noindex' in headers.get('x-robots-tag',''),'Unknown URL remains noindex 404')
    check(b'id="onzil-analytics"' not in body,'No analytics on the error page')
    for name,expected in files.items():
        if not name.startswith('public/assets/') or name.endswith('/.htaccess'):
            continue
        status,headers,body=fetch('/'+name.removeprefix('public/'))
        check(status==200 and hashlib.sha256(body).digest()==hashlib.sha256(expected).digest(),'Published asset matches release: '+name)
        check('max-age=2592000' in headers.get('cache-control',''),'Public asset cache policy: '+name)
    if production:
        query='?service=transport-tippers&truck=isuzu-fvz'
        for path,target,origin in [
            ('/tipper-truck-hire/','/tipper-truck-hire',base),
            ('/index.php/contact'+query,'/contact'+query,base),
            ('/public/index.php/contact'+query,'/contact'+query,base),
            ('/','/','http://www.onzil.co.ke'),
            ('/','/','https://onzil.co.ke'),
            ('/','/','http://onzil.co.ke'),
        ]:
            status,headers,body=fetch(path,origin=origin)
            check(status in [301,308] and headers.get('location')==base+target,'Canonical permanent redirect preserving query: '+origin+path)
    return {'base':base,'checks':checks,'result':'passed','methods':['GET','HEAD'],
        'public_pages':len(metadata['routes']),'services':len(metadata['services']),
        'assets':sum(name.startswith('public/assets/') and not name.endswith('/.htaccess') for name in files),
        'scope':('Production HTTP acceptance' if production else 'Staging checks')+' only; no email delivery, Google account receipt, or browser consent assertion.'}

if __name__ == '__main__':
    parser=argparse.ArgumentParser(description=__doc__)
    parser.add_argument('--base',default='https://dev.onzil.co.ke')
    parser.add_argument('--archive',type=Path)
    parser.add_argument('--allow-local',action='store_true')
    parser.add_argument('--production',action='store_true',help='Verify the approved live www site, including production analytics configuration and redirects.')
    parser.add_argument('--patch-archive',type=Path,help='Include the reviewed, manifest-verified one-file production cookie correction.')
    args=parser.parse_args()
    archive=args.archive or Path((ROOT/'storage/releases/current-release.txt').read_text().strip())
    result=run(args.base.rstrip('/'),archive,args.allow_local,args.production,args.patch_archive)
    print(json.dumps(result,indent=2))
