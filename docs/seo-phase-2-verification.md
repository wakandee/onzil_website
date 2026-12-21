# Phase 2: homepage SEO and supplied images

Date: 22 November 2026 (Africa/Nairobi)

Status: completed locally and ready for review. No commit, push, remote preview
deployment or production deployment was performed. Phase 1 remains in the working
tree; the pre-existing seo-business-information.md draft remains untouched.

## Actual homepage changes

- Replaced "Home | ONZIL LIMITED" with **Building Materials & Tipper Hire in
  Kisii | ONZIL LIMITED**. Updated the description to name sand, ballast, murram,
  building stones, bricks and Isuzu FVZ/FVR90 tipper hire in the confirmed Kisii area.
- Updated the single main heading to **Building Materials & Tipper Truck Hire
  in Kisii** and rewrote the introduction with the actual materials and truck models.
  Added a crawlable link from the hero introduction to /tipper-truck-hire.
- Made the service overview heading descriptive and kept all nine linked services.
  The homepage About copy now names the confirmed Kisii area. No radius, address,
  further service area, prices, capacities or credentials were added.
- Kept the short **Home** label in main/footer navigation separately from its SEO
  title. Existing canonical and Open Graph rendering use the revised page metadata.
  Production-origin tests still verify https://www.onzil.co.ke/; live configuration
  was not altered.

## Supplied-image integration

- Reviewed all six supplied files visually and inspected dimensions and embedded
  metadata. The owner confirmed that all supplied files are originals and directed
  their use. Publication is based on that confirmation; separate licensing documents
  were not included. See photo-sources.md and supplied-image-manifest.json.
- Used the sand/ballast image on the homepage and matching service card. Added
  supplied images for building stones, bricks, concrete mixer and material transport.
  The visible FVZ badge supports using the truck photo in the FVZ model section.
- Left FVR90 text-only because no supplied photo confirms that model. Left the
  event photograph in its source folder. No ONZIL fleet, yard or event/project
  ownership is asserted from the supplied imagery; Gallery remains disabled.
- Created eight WebP outputs from five originals: five service/model derivatives
  and three 640/960/1024px hero variants. Original files were left untouched.
  Resizing preserved proportions; no generative edits or scene changes were made.
- Added accurate alt text, actual intrinsic dimensions, lazy loading below the fold
  and visible source/context captions. The hero stays eager/high priority. Its srcset
  now reads validated configured files, removing hardcoded references to the old hero.
- Added supplied-image credits without fake source/licence URLs and preserved
  original stock credits. Clarified editing instructions for responsive images and
  model-specific photos.

Five service/model WebPs total **413,894 bytes**, down from **2,782,512 bytes** for
the source JPEGs: **85.1% smaller**. The responsive hero variants are 66,640,
137,868 and 161,622 bytes. These are file-size reductions, not measured Core Web Vitals.

## Tests actually run

| Check | Result |
| --- | --- |
| php tests/foundation.php | 27 passed |
| php tests/content.php | 28 passed |
| php tests/enquiry.php | 66 passed |
| python tests/seo.py | 132 passed |
| python tests/requests.py | 704 CGI request/link assertions passed |
| node tests/enquiry-client.cjs | 54 interaction/parity assertions passed using DOM test doubles |
| Local Cloudflare export and tools/cloudflare/test.mjs | 117 passed; 8 pages, 9 service forms and 2 truck forms |
| tests/browser.cjs against temporary local PHP preview | 331 passed in installed Microsoft Edge |

**Total: 1,459 assertions passed**, plus PHP/JavaScript syntax checks and
git diff --check. The tests cover all nine services, model prefilling, preservation
of customer edits, call/WhatsApp URL formats, sitemap/canonicals, no-price rules,
image attributes, route/asset integrity and noindex staging.

Added regression checks cover correct FVZ-only photo placement, no inferred FVR90
photo, switching hero imagery without stale hardcoded candidates, and missing
responsive candidates. Browser verification decodes actual images on the homepage,
services, transport and truck pages to catch broken assets. It also checks all
eight routes at 320, 390, 768, 1024, 1280 and 1440px, menu/focus behaviour, horizontal
overflow, contact controls, edited enquiries and the no-JavaScript fallback.

Final measured CSS plus JavaScript: **29,603 bytes**, approximately **8,236 bytes
gzipped**. Largest rendered page: **22,526 bytes**. No production speed claims are made.

## Visual review and limits

Inspected full-page desktop/mobile homepage, truck and service page screenshots.
The hero preserves the full supplied image; cards and buttons remain readable.
Adjusted the truck figure styling and allowed the image-free model card to retain
its natural height. Final review images are ignored by Git under output/playwright/:

- phase2-home-desktop.png and phase2-home-mobile.png
- phase2-trucks-desktop.png and phase2-trucks-mobile.png
- phase2-materials.png

No real call, WhatsApp message or enquiry was sent. Browser form POSTs are
intercepted. Existing email submission still reports unavailable delivery; this
phase does not implement mail acceptance, abuse protection or conversion tracking.
Real devices, Apache configuration, production redirects/caching and Core Web Vitals
remain outside this check. The next increment is dedicated service landing pages,
retaining the existing hubs, fragments and nine service identifiers.
