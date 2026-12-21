# Phase 3: dedicated service landing pages

Date: 22 November 2026 (Africa/Nairobi)

Status: implemented locally and ready for review. No commit, push, remote preview
deployment or production deployment was performed. Earlier phase changes remain
in the working tree. The pre-existing seo-business-information.md draft is untouched.

## Nine services and their URLs

| Stable service id | Dedicated landing page |
| --- | --- |
| sand-ballast | /sand-and-ballast |
| murram-foundation-stones | /murram-and-foundation-stones |
| machine-cut-stones | /machine-cut-stones |
| building-bricks | /building-bricks |
| transport-tippers | /tipper-truck-hire — existing page retained |
| excavation-loading | /excavation-and-loading |
| supply-delivery | /construction-material-delivery |
| mixer-vibrator | /concrete-mixer-and-vibrator |
| formwork | /formwork-materials |

Eight new pages plus the existing truck page cover all nine services. The site now
has sixteen public page routes. /materials-and-services and
/transport-and-equipment remain available, along with the nine service card ids
and existing transport/category/site-access fragments. No old URL was replaced.

## Actual changes

- Added service-specific titles, descriptions, primary headings and introductions.
  Each new page contains two useful guidance sections, typical applications,
  enquiry details, three service-specific FAQs, related links and contact actions.
  The existing truck page now links directly to related service landing pages.
- Content is restricted to confirmed services and the Kisii area. Material sizes,
  stock options, equipment capacities, operator/fuel arrangements, hire terms and
  scheduling are left for confirmation per enquiry. No prices, credentials,
  new service locations, project claims or tracking IDs were introduced.
- Added breadcrumbs returning to the original service hub/card. Primary/footer
  navigation stays compact; the Services item identifies the parent section on
  detailed service pages. Every landing page is reachable from the homepage
  service list and/or hub cards, with additional related-service links.
- Kept all nine original enquiry identifiers. Landing-page buttons, mobile quote
  controls and direct WhatsApp drafts carry the service context; the existing
  editable four-field enquiry form and FVZ/FVR90 selections remain intact.
- Added app/config/service-pages.php, loaded through the business configuration,
  and a shared service-detail.php template. Metadata and sitemap derive from the
  route map; existing query-free canonical and Open Graph rendering also cover
  the new pages. Production rendering was checked with https://www.onzil.co.ke/.
- Updated the Cloudflare export to create a distinct HTML asset for each service
  page even though the pages share a template. Its preview remains noindex;
  sixteen pages, nine service-prefilled forms and two truck forms were exported
  locally. Nothing was uploaded or deployed.

## Image choices

The owner allowed existing images where they communicate the service better.
The existing close-up brick and red drum-mixer photos now illustrate those
services and their hub cards. Their recorded licences/credits are retained.
The supplied sand/ballast, stone and FVZ images remain in use; excavation,
murram, delivery and formwork keep the existing illustrative images.

No source files or supplied derivatives were deleted. Images retain alt text,
actual dimensions and context captions. Detail-page lead images load eagerly;
hub card images remain lazy. FVR90 remains text-only. Image use does not assert
an ONZIL project, yard or equipment ownership.

## Verification

| Check | Actual result |
| --- | --- |
| php tests/foundation.php | 27 passed |
| php tests/content.php | 28 passed |
| php tests/enquiry.php | 66 passed |
| python tests/seo.py | 253 passed |
| python tests/requests.py | 1,390 CGI request/link assertions passed |
| node tests/enquiry-client.cjs | 54 interaction/parity assertions passed using DOM test doubles |
| Local Cloudflare export and tools/cloudflare/test.mjs | 192 passed |
| tests/browser.cjs against temporary local PHP preview | 678 passed in installed Microsoft Edge |

Total: **2,688 assertions passed**, plus PHP/JavaScript syntax checks and
git diff --check. The public route contract is recorded in tests/service-routes.json.

Checks cover all sixteen routes, unique titles/descriptions, one primary heading,
canonicals and sitemap, correct parent navigation, safe call/WhatsApp links, all
nine original service prefills, model prefills, preservation of customer edits,
old hub/transport fragments, service-specific enquiries and distinct static exports.
All nine service pages were also rendered with the approved www production origin.

Browser checks cover widths 320, 390, 768, 1024, 1280 and 1440px, keyboard menu/focus,
horizontal overflow, contact controls/footer clearance, image decoding on the hubs
and every service page, service-to-enquiry journeys and the no-JavaScript fallback.
Synthetic form submissions are intercepted; no real enquiry, call or WhatsApp
message was sent.

CSS plus JavaScript: **32,103 bytes**, approximately **8,629 bytes gzipped**.
Largest rendered HTML: **23,863 bytes**. These are local size measurements, not
Core Web Vitals or production speed results.

## Visual review and limits

Captured desktop (1440px) and mobile (390px) screenshots for all eight new pages.
Inspected representative material/equipment pages and long headings. Text,
enquiry guidance, images and related links fit the existing design. Final previews
are ignored by Git under output/playwright/phase3-SERVICE_ID-desktop.png and
phase3-SERVICE_ID-mobile.png.

Existing email-form delivery remains unavailable and truthfully returns failure.
This phase does not implement mail acceptance, abuse protection, tracking or
production redirects. Real devices, Apache hosting rules, production caching,
Core Web Vitals and the final hosted release remain outside this verification.
The next increment is technical SEO: canonical/host handling, redirects,
structured data, sitemap/robots audit and performance review.
