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

    def node(self, kind):
        return next((node for script in self.scripts for node in script.get('@graph', []) if node.get('@type') == kind), {})

def render(path, base='/onzil', overrides=None):
    env = dict(os.environ, APP_ENV='staging', APP_URL='https://example.test', APP_BASE_PATH=base)
    env.update(overrides or {})
    code = "register_shutdown_function(function(){fwrite(STDERR, (string)(http_response_code() ?: 200));}); $_SERVER['REQUEST_URI']=$argv[1]; $_SERVER['REQUEST_METHOD']='GET'; parse_str(parse_url($argv[1], PHP_URL_QUERY) ?? '', $_GET); require 'public/index.php';"
    r = subprocess.run(['php', '-r', code, base+path], cwd=ROOT, env=env, capture_output=True, check=True)
    return r.stdout.decode('utf-8'), r.stderr.decode('utf-8')

routes = ['/', '/materials-and-services', '/transport-and-equipment', '/tipper-truck-hire', '/about-us', '/faqs','/gallery', '/contact', '/privacy']
navigation_routes = routes.copy()
routes.append('/delivery-and-site-preparation')
guides = json.loads((ROOT/'tests/guide-routes.json').read_text())
watch = ['/gallery/loading', '/gallery/ballast', '/gallery/red-soil','/gallery/tipper-walkaround','/gallery/tipper-on-site','/gallery/rear-view']
routes += guides + watch
service_routes = json.loads((ROOT/'tests/service-routes.json').read_text())
routes += [r for r in service_routes.values() if r not in routes]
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
    check(len(p.scripts) == 1 and p.node('Organization').get('name') == 'ONZIL LIMITED', 'confirmed organization schema: '+route)
    check(p.node('CollectionPage' if route=='/gallery' else 'WebPage').get('url') == p.canonical()[0], 'page schema matches canonical: '+route)
    organization = p.node('Organization')
    contact = organization.get('contactPoint', {})
    check(organization.get('telephone') == '+254727312507' and contact.get('telephone') == organization['telephone']
          and contact.get('email') == organization.get('email') and contact.get('areaServed') == ['Kisii area']
          and contact.get('url') == 'https://example.test/onzil/contact', 'consistent public search contact: '+route)
    calls = [a['href'] for t,a in p.tags if t == 'a' and a.get('href','').startswith('tel:')]
    check(calls and set(calls) == {'tel:+254727312507'} and 'Call 0727 312507' in html, 'approved visible/clickable phone: '+route)
    footer = html.split('<footer class="site-footer">',1)[1]
    check('Service area: Kisii area.' in footer and '/onzil/contact#service-areas' in footer, 'local footer links to coverage details: '+route)
    if route in service_routes.values():
        check(p.node('Service').get('url') == p.canonical()[0] and p.node('Service').get('areaServed') == ['Kisii area'], 'service schema: '+route)
        check(len(p.node('BreadcrumbList').get('itemListElement',[])) == 3, 'visible service breadcrumb schema: '+route)
    elif route == '/gallery':
        check(sum(t=='video' and a.get('preload')=='none' for t,a in p.tags)==6,'six on-demand clips')
        check(len(p.node('CollectionPage')['hasPart'])==6 and all(v.get('uploadDate') for v in p.node('CollectionPage')['hasPart']), 'schema covers only dated videos')
        for clip in ['tipper-walkaround','tipper-on-site','rear-view']:
            check('/assets/videos/'+clip+'.mp4' in html and '/assets/videos/'+clip+'.webp' in html, 'supporting video '+clip)
    elif route in watch:
        video = p.node('VideoObject')
        expected_date = '2026-12-20T18:00:00+03:00' if route in watch[:3] else '2026-12-21T11:30:00+03:00'
        check(video.get('uploadDate') == expected_date and video['url'] == p.canonical()[0], 'video timestamp and page: '+route)
        if video:
            check(p.node('WebPage')['mainEntity']['@id'] == video['@id'], 'watch page graph: '+route)
        check(len(p.node('BreadcrumbList')['itemListElement']) == 3, 'watch page breadcrumbs: '+route)
        check(sum(t=='video' for t,a in p.tags)==1 and '/assets/videos/'+route.split('/')[-1]+'.mp4' in html, 'one matching clip: '+route)
        target, label = {
            '/gallery/loading': ('excavation-loading', 'Excavation and loading services'),
            '/gallery/ballast': ('sand-ballast', 'Sand and ballast'),
            '/gallery/tipper-walkaround': ('transport-tippers', 'Material transportation and tipper truck services'),
            '/gallery/tipper-on-site': ('supply-delivery', 'General construction material supply and delivery'),
            '/gallery/rear-view': ('transport-tippers', 'Material transportation and tipper truck services'),
            '/gallery/red-soil': ('transport-tippers', 'Material transportation and tipper truck services')
        }[route]
        quote = '/contact?service='+target
        check('/onzil'+quote in html and 'I am interested in: '+label in render(quote)[0], 'video quote prefill: '+route)
    elif route in guides:
        check(p.node('Article').get('url') == p.canonical()[0] and p.meta('og:type') == 'article', 'guide article metadata: '+route)
        check(len(p.node('BreadcrumbList').get('itemListElement',[])) == 3 and not p.node('Service'), 'guide breadcrumbs: '+route)
        check('Edit in WhatsApp' in html and 'Example enquiry' in html, 'usable guide draft: '+route)
    else:
        check(not p.node('Service') and not p.node('BreadcrumbList'), 'no unrelated service markup: '+route)
    check(p.meta('og:image') == 'https://example.test/onzil/assets/images/onzil-kisii.jpg' and p.meta('twitter:card') == 'summary_large_image', 'social sharing: '+route)
    check(sum(t == 'h1' for t,a in p.tags) == 1, 'one primary heading: '+route)
    check(''.join(p.titles).endswith(' | ONZIL LIMITED'), 'brand in page title: '+route)
    check(any(t=='link' and a.get('rel')=='icon' and a.get('type')=='image/png' and a.get('sizes')=='192x192' for t,a in p.tags), 'PNG icon: '+route)
    titles.append(''.join(p.titles)); descriptions.append(p.meta('description'))
    max_html = max(max_html, len(html.encode('utf-8')))
    check(not any(t == 'img' and not all(k in a for k in ['alt','width','height']) for t,a in p.tags), 'image attributes: '+route)
    check(not any(t == 'script' and 'src' in a and 'defer' not in a for t,a in p.tags), 'deferred scripts: '+route)
    nav = html.split('<nav id="main-navigation"',1)[1].split('</nav>',1)[0]
    n = Page(nav)
    links = [a for t,a in n.tags if t=='a' and 'class' in a]
    check(sorted(a['href'] for t,a in n.tags if t=='a' and 'class' not in a) == sorted('/onzil'+s for s in service_routes.values()), 'service menu: '+route)
    check(len(links) == len(navigation_routes)-1 and links[0]['href'] == '/onzil/', 'compact public navigation: '+route)
    check(sum(t == 'svg' and a.get('aria-hidden') == 'true' for t,a in n.tags) == len(links), 'decorative icons: '+route)
    check(sum(a.get('aria-current') == 'page' for a in links) == (1 if route in navigation_routes and route!='/privacy' else 0), 'active navigation: '+route)
    if route in service_routes.values() and route not in navigation_routes:
        check([a['href'] for a in links if a.get('aria-current') == 'location'] == ['/onzil/materials-and-services'], 'service page identifies its parent navigation: '+route)
check(len(set(titles)) == len(routes) and len(set(descriptions)) == len(routes), 'unique page metadata')
guide_html, guide_status = render('/delivery-and-site-preparation')
guide = Page(guide_html)
check(guide_status == '200' and guide.canonical() == ['https://example.test/onzil/delivery-and-site-preparation'], 'planning guide has its own canonical URL')
check(set(service_routes.values()) <= {a['href'].removeprefix('/onzil') for t,a in guide.tags if t == 'a' and a.get('href','').startswith('/onzil/')}, 'planning guide links to all nine services')
check(not guide.node('Service') and not guide.node('BreadcrumbList'), 'planning resource does not claim a tenth service')
for route in ['/materials-and-services','/transport-and-equipment','/about-us','/faqs','/contact']:
    html, status = render(route)
    check('Kisii area' in Page(html).meta('description'), 'local context in hub/contact metadata: '+route)
for route in ['/','/about-us','/contact']:
    html, status = render(route)
    p = Page(html)
    check(sum(a.get('id') == 'service-areas' for t,a in p.tags) == 1
          and 'town or nearby landmark' in html, 'accessible coverage section and site guidance: '+route)
for route in ['/missing','/missing-gallery']:
    html, status = render(route); p = Page(html)
    check(status == '404' and not p.canonical() and not p.scripts and not p.meta('og:url'), 'missing page has no indexable metadata: '+route)
html, status = render('/', base='')
check(Page(html).canonical() == ['https://example.test/'], 'root deployment canonical')
html, status = render('/contact?service=sand-ballast')
check(Page(html).canonical() == ['https://example.test/onzil/contact'], 'prefill URL canonical excludes query')
check('I am interested in: Sand and ballast' in html, 'prefill remains correct with canonical query stripping')
for truck, model in [('isuzu-fvz', 'Isuzu FVZ'), ('isuzu-fvr90', 'Isuzu FVR90')]:
    html, status = render('/contact?service=transport-tippers&truck='+truck)
    check(status == '200' and model+' tipper truck hire' in html, 'truck prefill: '+truck)
    check(Page(html).canonical() == ['https://example.test/onzil/contact'], 'truck canonical excludes selection query: '+truck)
html, status = render('/tipper-truck-hire', base='', overrides={'APP_ENV':'production','APP_URL':'https://www.onzil.co.ke'})
check(status == '200' and Page(html).canonical() == ['https://www.onzil.co.ke/tipper-truck-hire'], 'approved production truck canonical')
check(Page(html).meta('og:url') == 'https://www.onzil.co.ke/tipper-truck-hire', 'approved production truck Open Graph URL')
for route in service_routes.values():
    html, status = render(route, base='', overrides={'APP_ENV':'production','APP_URL':'https://www.onzil.co.ke'})
    check(status == '200' and Page(html).canonical() == ['https://www.onzil.co.ke'+route], 'approved production service canonical: '+route)
html, status = render('/', overrides={'ONZIL_PHONE':'','ONZIL_EMAIL':'','ENQUIRY_TO':'private@example.test','MAIL_PASSWORD':'secret-test-marker'})
schema = Page(html).node('Organization')
check('telephone' not in schema and 'email' not in schema and 'contactPoint' not in schema, 'missing contacts excluded')
check(schema.get('logo') == 'https://example.test/onzil/assets/images/onzil-mark.webp', 'confirmed brand logo')
check(schema.get('areaServed') == ['Kisii area'], 'only confirmed Kisii area in schema')
check(all(k not in schema for k in ['address','openingHours','sameAs','price','priceRange','offers','review','aggregateRating']), 'unconfirmed and commercial properties excluded')
check('private@example.test' not in html and 'secret-test-marker' not in html, 'private config never serialized')
html, status = render('/', overrides={'ONZIL_EMAIL':'</script><script>alert(1)</script>'})
check('email' not in Page(html).node('Organization') and 'alert(1)' not in html, 'invalid contact cannot inject markup')
xml, status = render('/sitemap.xml')
check(len(ET.fromstring(xml).findall('.//{http://www.google.com/schemas/sitemap-video/1.1}video')) == len(watch), 'six video sitemap entries')
for item in ET.fromstring(xml).findall('.//{*}video'):
    slug = item.findtext('{*}content_loc').split('/')[-1].split('.')[0]
    expected = '2026-12-20T18:00:00+03:00' if '/gallery/'+slug in watch[:3] else '2026-12-21T11:30:00+03:00'
    check(item.findtext('{*}publication_date') == expected, 'sitemap timestamp: '+slug)
urls = [n.text for n in ET.fromstring(xml).iter('{http://www.sitemaps.org/schemas/sitemap/0.9}loc')]
check(set(urls) == {'https://example.test/onzil'+r for r in routes}, 'sitemap matches visible routes')
xml, status = render('/sitemap.xml', base='', overrides={'APP_ENV':'production','APP_URL':'https://www.onzil.co.ke'})
check(set(n.text for n in ET.fromstring(xml).iter('{http://www.sitemaps.org/schemas/sitemap/0.9}loc')) == {'https://www.onzil.co.ke'+r for r in routes}, 'approved production sitemap includes truck page and retains existing URLs')
robots, status = render('/robots.txt', base='', overrides={'APP_ENV':'production','APP_URL':'https://onzil.co.ke'})
check('Allow: /' in robots and 'https://www.onzil.co.ke/sitemap.xml' in robots, 'production robots use approved www origin even with a legacy origin setting')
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
assets = [ROOT/'public/assets/styles/site.css', ROOT/'public/assets/scripts/site.js', ROOT/'public/assets/scripts/enquiry.js', ROOT/'public/assets/scripts/analytics.js']
raw = sum(p.stat().st_size for p in assets)
compressed = sum(len(gzip.compress(p.read_bytes())) for p in assets)
check(raw < 60000, 'CSS and JS budget under 60 KB')
check(max_html < 80000, 'largest supplied page HTML under 80 KB')
print(f'PASS: {checks} rendered SEO/accessibility checks; CSS+JS {raw} bytes ({compressed} bytes gzip estimate); largest HTML {max_html} bytes.')
