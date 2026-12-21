# Phase 4: technical SEO and performance

Date: 22 November 2026 (Africa/Nairobi)

Status: implemented locally and ready for review. No commit, push, remote preview
or production deployment was performed. The cumulative changes from phases 1–3
remain in the working tree. The pre-existing seo-business-information.md draft
and private mail settings were not changed.

## Read-only live audit

Before these changes, HTTP bare-domain, HTTPS bare-domain and HTTPS www homepage
requests each returned 200 rather than converging through a redirect. The live
page canonical used https://onzil.co.ke/ and contained LocalBusiness data without
a public address. A request to /contact/ with service and truck parameters returned
308 to /contact but dropped those parameters. Live CSS had a seven-day cache.
These observations describe the existing live release; it remains unchanged.

## Changes

- Added app/services/Seo.php to centralize known-route normalization and search
  data. Production canonicals, sitemap and graph URLs use the approved
  https://www.onzil.co.ke origin at the domain root, including when legacy
  APP_URL is non-www. A production subdirectory configuration fails safely.
- Known page, robots and sitemap GET/HEAD requests normalize HTTP/bare host,
  trailing/repeated slashes and legacy /public/index.php aliases with 308.
  The complete original query string survives, including FVZ/FVR90 selections
  and attribution parameters. Unknown URLs remain 404 rather than redirecting
  to Home. Invalid control/backslash paths are rejected. POST requests are
  processed in place to avoid forwarding customer form bodies across hosts.
- HTTPS forwarding headers are trusted only from explicitly configured literal
  APP_TRUSTED_PROXY_IPS. The default is empty. No host/proxy addresses were
  invented or added to private configuration.
- All sixteen successful pages have linked Organization, WebSite and WebPage
  JSON-LD. The nine service pages also have Service and BreadcrumbList nodes.
  Shared visible breadcrumbs, including on truck hire, match this data. There
  is no confirmed public address, so Organization replaces the earlier
  LocalBusiness type. No prices, offers, ratings, hours, coordinates, capacities,
  credentials or wider locations were invented. Kisii area is the only coverage.
- Each page's security policy permits its exact JSON-LD hash. Errors and failed
  enquiries have no canonical, social metadata or graph and are excluded from
  indexing. Contact remains no-store. Other production HTML revalidates;
  robots/sitemap have a one-hour cache. Local/staging remain noindex.
- CSS/JavaScript URL versions now depend on content rather than timestamps.
  Both Apache document-root layouts enable compression when mod_deflate is
  available and a 30-day public cache for successful static asset responses.
  CSS/JS use Last-Modified revalidation without ETag, avoiding the compressed
  ETag mismatch observed in Apache 2.4.58. Images retain their existing validators.
- Cloudflare staging exports now carry the correct per-page graph/security
  hash and equivalent query-preserving path normalization. Sixteen routes,
  nine service forms and two model forms export distinctly. It remains a
  noindex preview with its own origin; it is not the production deployment path.
- Added ten proportional 400px WebP alternatives and responsive image selection
  for cards, service/model photos and the homepage hero. Larger sources and all
  credits remain intact. The original/supplied image choices from phase 3 remain.
  FVR90 stays text-only. tools/images/build-responsive.cjs is an optional authoring
  helper; production has no Node/image-library dependency.

All nine services, the existing hubs/fragments, approved phone 0727 312507 and
model-prefilled enquiries are retained. No analytics or placeholder IDs were added.

## Verification

| Suite | Passing assertions |
| --- | ---: |
| PHP foundation | 27 |
| PHP content | 28 |
| PHP enquiry validation | 66 |
| Client enquiry/parity with DOM test doubles | 54 |
| Rendered SEO, sitemap and responsive markup | 294 |
| PHP CGI requests, links and enquiries | 1,400 |
| New technical SEO policy/graph/content-hash tests | 224 |
| Local Cloudflare export/Worker tests | 221 |
| Microsoft Edge browser checks against real local Apache | 678 |
| New real Apache HTTP/header/compression tests | 309 |
| New browser resource/cache/image checks | 12 |
| **Total** | **3,313** |

PHP/JavaScript syntax and git diff --check also passed. The Apache preview
configuration passed httpd validation. The image manifest's source/output hashes,
dimensions and byte counts were checked against disk.

Real isolated Apache 2.4.58/PHP 8.2.12 listeners covered both a /onzil repository
layout and the preferred public document root. A third loopback listener simulated
production host/proxy policy. Checks include all sixteen pages, protected private
paths, exact query redirects, gzip HTML/CSS/JS, public asset caching, conditional
304 responses, contact no-store, robots and sixteen sitemap entries. Redirects
to the public domain were inspected without following them.

Browser checks cover sixteen routes at 320, 390, 768, 1024, 1280 and 1440px,
navigation/focus, overflow, contact controls, decoded images, all service enquiries
and model selections. Synthetic browser form requests are intercepted; no real
enquiry, call or WhatsApp message was sent. Captured and visually inspected
output/playwright/phase4-home-mobile.png and phase4-trucks-desktop.png.

## Measured local resource results

- At 390px/DPR 1, the homepage selects the 400px image: 22,480 bytes rather than
  the previous smallest 640px candidate at 66,640 bytes (66.3% smaller).
- All nine service pages select and decode their 400px image at that viewport.
- Ten small variants total 195,972 bytes versus 740,912 for their full-size
  sources (73.5% smaller in aggregate; a visitor downloads selected candidates).
- Apache served initial CSS at 5,658 compressed body bytes and site JavaScript
  at 1,079. Subsequent About navigation transferred zero bytes for those cached
  resources in the same browser context.
- CSS plus JavaScript source totals 32,103 bytes. Largest rendered HTML is
  26,321 bytes. The older gzip size estimate is superseded by actual Apache
  resource measurements for the tested requests.

Raw browser results: seo-phase-4-performance.json.
Source/output hashes and sizes: responsive-image-manifest.json.
These are local checks, not production speed or field Core Web Vitals results.

## Repeating the checks

Run php tests/foundation.php, php tests/content.php, php tests/enquiry.php,
php tests/technical-seo.php, python tests/seo.py, python tests/requests.py and
node tests/enquiry-client.cjs from the repository. Use the installed XAMPP PHP
executable if PHP is absent from PATH.

For Apache HTTP/browser checks, run tools/apache/prepare-seo-preview.ps1 -Serve
in a separate local terminal, with the existing XAMPP installation. This creates
only a private storage/apache-seo configuration, uses loopback ports 8130–8132,
and does not edit/start/stop the global XAMPP service. Stop the owned foreground
preview after testing. Then run:

    python tests/apache-seo.py
    $env:ONZIL_TEST_URL = 'http://127.0.0.1:8130/onzil'
    node tests/browser.cjs
    node tests/performance.cjs

The browser requires the existing Playwright package and Edge; it installs
nothing. Rebuild the Cloudflare preview locally with tools/cloudflare/build.php
and the already confirmed preview origin, then run node tools/cloudflare/test.mjs.
Do not publish the generated release as part of verification.

## Release boundaries

No hosting-level changes were made. PHP normalizes known dynamic endpoints;
static assets are served directly. Verify the production certificate, TLS
termination, actual proxy IPs and HTTPS/www host rules for static assets at the
hosting edge before a reviewed release. Compression requires the host modules.
The isolated test does not establish external TLS, CDN behavior or real devices.

Google Rich Results Test, Search Console submission/indexing and field Core Web
Vitals were not run. Local schema parsing/references/content checks do not
guarantee rich-result eligibility, indexing or rankings. The sitemap contains
no fabricated modification dates and the robots file is not used as a substitute
for canonicalization.

Existing email delivery is still unavailable and truthfully returns failure.
Mail acceptance and abuse protection require their own reviewed implementation.
Call/WhatsApp links remain available. No successful form conversion is tracked.

## Primary guidance consulted

- [Google: consolidate duplicate URLs](https://developers.google.com/search/docs/crawling-indexing/consolidate-duplicate-urls)
- [Google: redirects](https://developers.google.com/search/docs/crawling-indexing/301-redirects)
- [Google: LocalBusiness required properties](https://developers.google.com/search/docs/appearance/structured-data/local-business)
- [Google: breadcrumb data](https://developers.google.com/search/docs/appearance/structured-data/breadcrumb)
- [Schema.org: Service](https://schema.org/Service)
- [Apache: response headers](https://httpd.apache.org/docs/2.4/mod/mod_headers.html)
- [Apache: compression and ETag variants](https://httpd.apache.org/docs/2.4/mod/mod_deflate.html)
