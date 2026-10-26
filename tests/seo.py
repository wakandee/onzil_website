"""Offline rendered-page checks. Run: python tests/seo.py (PHP on PATH)."""
from html.parser import HTMLParser
from pathlib import Path
import gzip
import json
import os
import subprocess
import xml.etree.ElementTree as ET

ROOT = Path(__file__).resolve().parents[1]
checks = 0

def check(ok, label):
    global checks
    if not ok:
        raise AssertionError(label)
    checks += 1

class Page(HTMLParser):
    def __init__(self, html):
        super().__init__(convert_charrefs=True)
        self.tags = []
        self.scripts = []
        self.script = None
        self.titles = []
        self.in_title = False
        self.feed(html)

    def handle_starttag(self, tag, attrs):
        attrs = dict(attrs)
        self.tags.append((tag, attrs))
        if tag == 'script' and attrs.get('type') == 'application/ld+json':
            self.script = ''
        if tag == 'title':
            self.in_title = True

    def handle_data(self, data):
        if self.script is not None:
            self.script += data
        if self.in_title:
            self.titles.append(data)

    def handle_endtag(self, tag):
        if tag == 'script' and self.script is not None:
            self.scripts.append(json.loads(self.script))
            self.script = None
        if tag == 'title':
            self.in_title = False

    def meta(self, key):
        return next((a['content'] for t,a in self.tags if t == 'meta' and (a.get('name') == key or a.get('property') == key)), None)

    def canonical(self):
        return [a['href'] for t,a in self.tags if t == 'link' and a.get('rel') == 'canonical']

def render(path, base='/onzil', overrides=None):
    env = dict(os.environ, APP_ENV='production', APP_URL='https://example.test', APP_BASE_PATH=base)
    env.update(overrides or {})
    code = "register_shutdown_function(function(){fwrite(STDERR, (string)(http_response_code() ?: 200));}); $_SERVER['REQUEST_URI']=$argv[1]; $_SERVER['REQUEST_METHOD']='GET'; parse_str(parse_url($argv[1], PHP_URL_QUERY) ?? '', $_GET); require 'public/index.php';"
    r = subprocess.run(['php', '-r', code, base+path], cwd=ROOT, env=env, capture_output=True, check=True)
    return r.stdout.decode('utf-8'), r.stderr.decode('utf-8')

routes = ['/', '/materials-and-services', '/transport-and-equipment', '/about-us', '/faqs', '/contact', '/privacy']
titles, descriptions = [], []
max_html = 0
for route in routes:
    html, status = render(route)
    p = Page(html)
    check(status == '200', 'page renders: '+route)
    check(p.canonical() == ['https://example.test/onzil'+route], 'canonical: '+route)
    check(p.meta('og:url') == p.canonical()[0], 'Open Graph canonical: '+route)
    check(p.meta('og:title') == ''.join(p.titles), 'Open Graph title: '+route)
    check(p.meta('og:description') == p.meta('description'), 'Open Graph description: '+route)
    check(len(p.scripts) == 1 and p.scripts[0]['@type'] == 'LocalBusiness', 'business schema: '+route)
    check(p.meta('og:image') is None, 'missing image omitted: '+route)
    check(sum(t == 'h1' for t,a in p.tags) == 1, 'one primary heading: '+route)
    titles.append(''.join(p.titles)); descriptions.append(p.meta('description'))
    max_html = max(max_html, len(html.encode('utf-8')))
    check(not any(t == 'img' and not all(k in a for k in ['alt','width','height']) for t,a in p.tags), 'image attributes: '+route)
    check(not any(t == 'script' and 'src' in a and 'defer' not in a for t,a in p.tags), 'deferred scripts: '+route)
    nav = html.split('<nav id="main-navigation"',1)[1].split('</nav>',1)[0]
    n = Page(nav)
    links = [a for t,a in n.tags if t=='a']
    check(len(links) == 6 and links[0]['href'] == '/onzil/', 'Home and five navigation links: '+route)
    check(sum(t == 'svg' and a.get('aria-hidden') == 'true' for t,a in n.tags) == 6, 'decorative icons: '+route)
    check(sum(a.get('aria-current') == 'page' for a in links) == (0 if route=='/privacy' else 1), 'active navigation: '+route)
check(len(set(titles)) == 7 and len(set(descriptions)) == 7, 'unique page metadata')
for route in ['/gallery','/missing']:
    html, status = render(route); p = Page(html)
    check(status == '404' and not p.canonical() and not p.scripts and not p.meta('og:url'), 'missing page has no indexable metadata: '+route)
html, status = render('/', base='')
check(Page(html).canonical() == ['https://example.test/'], 'root deployment canonical')
html, status = render('/contact?service=sand-ballast')
check(Page(html).canonical() == ['https://example.test/onzil/contact'], 'prefill URL canonical excludes query')
check('I am interested in: Sand and ballast' in html, 'prefill remains correct with canonical query stripping')
html, status = render('/', overrides={'ONZIL_PHONE':'','ONZIL_EMAIL':'','ENQUIRY_TO':'private@example.test','MAIL_PASSWORD':'secret-test-marker'})
schema = Page(html).scripts[0]
check('telephone' not in schema and 'email' not in schema, 'missing contacts excluded')
check(all(k not in schema for k in ['address','areaServed','openingHours','sameAs','logo','price','priceRange','offers','review','aggregateRating']), 'unconfirmed and commercial properties excluded')
check('private@example.test' not in html and 'secret-test-marker' not in html, 'private config never serialized')
html, status = render('/', overrides={'ONZIL_EMAIL':'</script><script>alert(1)</script>'})
check('email' not in Page(html).scripts[0] and 'alert(1)' not in html, 'invalid contact cannot inject markup')
xml, status = render('/sitemap.xml')
urls = [n.text for n in ET.fromstring(xml).iter('{http://www.sitemaps.org/schemas/sitemap/0.9}loc')]
check(set(urls) == {'https://example.test/onzil'+r for r in routes}, 'sitemap matches visible routes')
robots, status = render('/robots.txt')
check('Allow: /' in robots and 'https://example.test/onzil/sitemap.xml' in robots, 'production robots and sitemap')
robots, status = render('/robots.txt', overrides={'APP_ENV':'local'})
check('Disallow: /' in robots and 'Sitemap:' not in robots, 'local indexing disabled')
# Static text contrast only; this is not a substitute for a browser accessibility audit.
def luminance(hex_color):
    rgb = [int(hex_color[i:i+2],16)/255 for i in (1,3,5)]
    rgb = [v/12.92 if v <= .04045 else ((v+.055)/1.055)**2.4 for v in rgb]
    return sum(a*b for a,b in zip(rgb,[.2126,.7152,.0722]))
for fg,bg in [('#17252e','#f7f5ef'),('#52616a','#ffffff'),('#ffffff','#a73b0b'),('#17252e','#ffb34d'),('#d1dbe0','#17252e')]:
    a,b=sorted([luminance(fg),luminance(bg)])
    check((b+.05)/(a+.05)>=4.5, 'normal text contrast '+fg+'/'+bg)
assets = [ROOT/'public/assets/styles/site.css', ROOT/'public/assets/scripts/site.js', ROOT/'public/assets/scripts/enquiry.js']
raw = sum(p.stat().st_size for p in assets)
compressed = sum(len(gzip.compress(p.read_bytes())) for p in assets)
check(raw < 60000, 'CSS and JS budget under 60 KB')
check(max_html < 80000, 'largest supplied page HTML under 80 KB')
print(f'PASS: {checks} rendered SEO/accessibility checks; CSS+JS {raw} bytes ({compressed} bytes gzip estimate); largest HTML {max_html} bytes.')
