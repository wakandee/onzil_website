# Phase 1: Isuzu truck hire implementation and verification

Date: 22 November 2026 (Africa/Nairobi)

Status: implemented locally and ready for review. No commit, push, remote staging
deployment or production deployment was performed. Later SEO phases remain queued
in seo-enhancement-plan.md.

## Inspection before editing

- Read the referenced "Business description writing" conversation, including the
  preceding enhancement plan, and inspected this checkout and its Git remote:
  wakandee/onzil_website. Starting HEAD: ac2c90c.
- Live HTTPS homepage and /transport-and-equipment returned 200. They had no
  Isuzu FVZ/FVR90 copy. /tipper-truck-hire returned 404.
- The live phone/WhatsApp were +254727312507 and public email info@onzil.co.ke.
  Live canonical, sitemap and robots URLs used https://onzil.co.ke without www.
  The requested canonical origin is https://www.onzil.co.ke/.
- The repository contained nine services, licensed stock service/hero photographs
  and no verified owner truck photographs. Its optional Gallery remained disabled.
- The existing PHP and Cloudflare form backends cannot deliver enquiries: valid
  submissions truthfully return 503. This pre-existing limitation was retained.
- An untracked docs/seo-business-information.md file existed before this work and
  was left untouched.

## Actual changes

- Added /tipper-truck-hire with separate FVZ and FVR90 sections, model-specific
  enquiry and WhatsApp links, a call button, transport enquiry guidance, FAQs and
  related service links. Added a unique title and description; existing route-driven
  navigation, footer, sitemap, canonical and Open Graph rendering include the page.
- Added dedicated homepage and transport hub links and a short "Tipper Hire"
  main-navigation label, preserving existing page URLs and all nine service IDs.
- Stored the two truck models separately from services. Both enquiry journeys use
  /contact?service=transport-tippers&truck=MODEL_ID and prefill the editable message.
- Centralized approved enquiry selection in enquiry_service(). Unknown/non-scalar
  truck values cannot become model copy; a conflicting non-transport service keeps
  its own subject. Customer edits survive validation/delivery errors.
- Added two separate model-prefilled Cloudflare contact variants while retaining
  the nine existing service variants. The Worker selects a model only for the
  transport service. Its preview remains noindex and uses its staging origin.
- Reconciled local and sample public phone/WhatsApp with +254727312507 and public
  email with the observed live info@onzil.co.ke. No private recipient or credentials
  changed. Development origin/base path remain local.
- Recorded the owner's confirmed "Kisii area" coverage in configuration. Existing
  service-area content and LocalBusiness schema now use that exact area. No ad radius,
  address, additional coverage, business hours or credentials were inferred.
- Added responsive model cards without photographs. No stock photograph was
  presented as an ONZIL truck, and no prices/capacity/hire terms were added.
- Updated regression expectations for the added route and the already-existing
  service photos; kept coverage for missing-image fallback and all nine services.

## Automated checks

| Check | Actual result |
| --- | --- |
| php tests/foundation.php | 27 passed |
| php tests/content.php | 24 passed |
| php tests/enquiry.php | 66 passed |
| python tests/seo.py | 132 passed |
| python tests/requests.py | 703 PHP CGI request/link assertions passed |
| node tests/enquiry-client.cjs | 54 client interaction/parity assertions passed using DOM test doubles |
| Local Cloudflare build + node tools/cloudflare/test.mjs | 117 contract checks passed; 8 pages, 9 service forms, 2 truck forms |
| node tests/browser.cjs against a temporary local PHP preview | 327 browser assertions passed in installed Microsoft Edge |

Total: **1,450 assertions passed**, plus PHP/JavaScript syntax checks and
git diff --check. Browser tests used synthetic details and intercepted form POSTs;
no call, WhatsApp message or real enquiry was sent.

The browser suite checked all eight routes at widths 320, 390, 768, 1024, 1280 and
1440px, horizontal overflow, menu keyboard/focus behaviour, contact controls,
footer clearance, both model prefills and WhatsApp drafts, edited-message retention,
reduced motion and a JavaScript-disabled FVZ enquiry. An initial restricted browser
launch and a preview-address setup failed; after using an accessible temporary
local server at the configured /onzil base path, the complete suite passed.

Production-origin rendering tests explicitly use https://www.onzil.co.ke and
verify the new canonical, Open Graph URL and sitemap. The live host configuration
has not been changed. Queries do not appear in canonical URLs.

Measured local CSS plus JavaScript: 29,088 bytes, approximately 8,133 bytes gzipped.
Largest rendered page after public email alignment: 21,664 bytes. These are size checks, not Core Web Vitals or
production network measurements.

## Visual review

Inspected full-page desktop and mobile screenshots of the new truck page and
homepage, plus a mobile FVZ enquiry. Text, cards and buttons were readable and the
new navigation fit at desktop size. Local review images are ignored by Git under
output/playwright/:

- phase1-trucks-desktop.png
- phase1-trucks-mobile.png
- phase1-home-desktop.png
- phase1-home-mobile.png
- phase1-fvz-enquiry.png

Fixed mobile contact controls appear at the initial viewport bottom in full-page
screenshots. Their viewport/final-footer clearance was checked by the browser suite.

## Limits and next checkpoint

- Owner truck photos remain outstanding. Require actual model identification,
  permission to publish and source/credit records before using them.
- The enquiry email backend remains unavailable. Prefilling and editable WhatsApp
  drafts work; successful email delivery was not implemented or claimed.
- www canonical output is verified under the approved production configuration;
  updating the live host and coordinating host redirects belongs to a reviewed
  deployment/technical SEO increment.
- Apache rewrite/private-file controls, real devices, live mail delivery, deployed
  caching/compression and production speed were not verified by this phase.
- The next content increment is homepage SEO. Subsequent service pages, technical
  SEO, image work, resources and tracking require their own change/test records.
