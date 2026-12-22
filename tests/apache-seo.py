"""Read-only HTTP checks against the isolated local Apache preview (no form POSTs).
Use tools/apache/prepare-seo-preview.ps1 -Serve in a separate terminal first.
"""
from pathlib import Path
from urllib.parse import urlsplit
import base64
import gzip
import hashlib
import http.client
import json
import os
import re
import xml.etree.ElementTree as ET

ROOT = Path(__file__).resolve().parents[1]
checks = 0
service_routes = json.loads((ROOT/'tests/service-routes.json').read_text())
routes = list(dict.fromkeys(['/', '/materials-and-services', '/transport-and-equipment', '/tipper-truck-hire', '/about-us', '/faqs', '/contact', '/privacy', '/delivery-and-site-preparation', '/gallery','/gallery/loading','/gallery/ballast','/gallery/red-soil','/gallery/tipper-walkaround','/gallery/tipper-on-site','/gallery/rear-view', *json.loads((ROOT/'tests/guide-routes.json').read_text()), *service_routes.values()]))

def check(ok, label):
    global checks
    if not ok:
        raise AssertionError(label)
    checks += 1

def request(base, path, method='GET', headers=None):
    target = urlsplit(base)
    # Never follow canonical redirects to the real business website.
    check(target.scheme == 'http' and target.hostname in ['127.0.0.1', 'localhost'], 'isolated loopback target')
    connection = http.client.HTTPConnection(target.hostname, target.port, timeout=15)
    try:
        connection.request(method, target.path.rstrip('/')+path, headers=headers or {})
        response = connection.getresponse()
        body = response.read()
        return response.status, {k.lower():v for k,v in response.getheaders()}, body
    finally:
        connection.close()

for base in [os.environ.get('ONZIL_APACHE_BASE', 'http://127.0.0.1:8130/onzil'),
             os.environ.get('ONZIL_PUBLIC_BASE', 'http://127.0.0.1:8131'),
             os.environ.get('ONZIL_RELEASE_BASE', 'http://127.0.0.1:8134')]:
    for route in routes:
        status, headers, body = request(base, route, headers={'Accept-Encoding':'gzip'})
        check(status == 200, 'Apache page '+base+route)
        check(headers.get('x-robots-tag') == 'noindex, nofollow', 'preview noindex '+route)
        check(headers.get('content-encoding') == 'gzip', 'HTML compressed '+route)
        html = gzip.decompress(body).decode()
        check('rel="canonical" href="'+base+route+'"' in html, 'preview canonical '+route)
        script = re.search(r'<script type="application/ld\+json">(.*?)</script>', html, re.S).group(1)
        digest = base64.b64encode(hashlib.sha256(script.encode()).digest()).decode()
        check("'sha256-"+digest+"'" in headers['content-security-policy'], 'page CSP matches graph '+route)
    for private in ['/.env','/.env.example','/.git/config','/app/bootstrap.php','/storage/apache-seo/httpd.conf','/tools/cloudflare/build.php','/tests/technical-seo.php','/docs/seo-phase-4-verification.md']:
        status, headers, body = request(base, private)
        check(status in [403,404], 'private path denied '+private)
    for asset in ['/assets/styles/site.css','/assets/scripts/site.js','/assets/scripts/enquiry.js','/assets/images/hero-materials-400.webp']:
        status, headers, body = request(base, asset, headers={'Accept-Encoding':'gzip'})
        check(status == 200 and headers.get('cache-control') == 'public, max-age=2592000', 'public asset cache '+asset)
        if asset.endswith(('.css','.js')):
            check(headers.get('content-encoding') == 'gzip' and 'Accept-Encoding' in headers.get('vary',''), 'compressed text asset '+asset)
            body = gzip.decompress(body)
        check(body == (ROOT/'public'/asset.lstrip('/')).read_bytes(), 'Apache serves exact asset '+asset)
        conditional = {'Accept-Encoding':'gzip'}
        if asset.endswith(('.css','.js')):
            check('etag' not in headers, 'compressed text uses Last-Modified instead of ambiguous gzip ETags')
            conditional['If-Modified-Since'] = headers['last-modified']
        else:
            conditional['If-None-Match'] = headers['etag']
        status, conditional_headers, body = request(base, asset, headers=conditional)
        check(status == 304 and not body, 'conditional asset request '+asset)
    query = '?service=transport-tippers&truck=isuzu-fvz&utm_source=ads&gclid=a%2Bb'
    for alias in ['/contact/','/index.php/contact/','/public/index.php/contact/']:
        status, headers, body = request(base, alias+query)
        check(status == 308 and headers.get('location') == urlsplit(base).path.rstrip('/')+'/contact'+query, 'alias retains enquiry/campaign query '+alias)
    status, headers, body = request(base, '/missing/')
    check(status == 404 and 'location' not in headers and headers.get('x-robots-tag') == 'noindex, nofollow', 'unknown route remains noindex 404')
    status, headers, body = request(base, '/', method='HEAD')
    check(status == 200 and not body, 'Apache HEAD has no body')

production = os.environ.get('ONZIL_PRODUCTION_BASE', 'http://127.0.0.1:8132')
query = '?service=transport-tippers&truck=isuzu-fvr90&gclid=test%2Bclick'
status, headers, body = request(production, '/public/index.php/contact/'+query, headers={'Host':'onzil.co.ke'})
check(status == 308 and headers.get('location') == 'https://www.onzil.co.ke/contact'+query, 'combined production scheme/host/path redirect')
secure = {'Host':'www.onzil.co.ke','X-Forwarded-Proto':'https'}
status, headers, body = request(production, '/', headers=secure)
check(status == 200 and 'x-robots-tag' not in headers, 'explicit trusted proxy renders production without a loop')
check(b'rel="canonical" href="https://www.onzil.co.ke/"' in body, 'production canonical ignores legacy non-www setting')
check(headers.get('cache-control') == 'no-cache', 'public HTML revalidates')
status, headers, body = request(production, '/contact', headers=secure)
check(status == 200 and 'no-store' in headers.get('cache-control','') and 'public' not in headers.get('cache-control',''), 'contact is never publicly cached')
status, headers, body = request(production, '/robots.txt', headers=secure)
check(status == 200 and b'Allow: /' in body and b'Sitemap: https://www.onzil.co.ke/sitemap.xml' in body, 'approved production robots')
status, headers, body = request(production, '/sitemap.xml', headers=secure)
urls = [node.text for node in ET.fromstring(body).iter('{http://www.sitemaps.org/schemas/sitemap/0.9}loc')]
check(status == 200 and set(urls) == {'https://www.onzil.co.ke'+route for route in routes}, 'production sitemap contains all current canonical routes')
check(headers.get('cache-control') == 'public, max-age=3600', 'sitemap cache policy')
print(f'PASS: {checks} isolated Apache HTTP checks. External TLS and production hosting were not exercised.')
