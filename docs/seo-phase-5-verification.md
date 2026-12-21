# Phase 5: local SEO and contact consistency

Date: 22 November 2026 (Africa/Nairobi)

Status: website changes implemented locally and ready for review. No commit,
push, remote preview deployment or production deployment was performed. Google
Business Profile and other external listings were not changed.

## Audit and factual limits

The owner confirmed **Kisii area**, phone **0727 312507** and the canonical
https://www.onzil.co.ke/. This confirms coverage, not a public office, yard,
base address, a county boundary or a 65 km delivery radius. No additional towns,
hours, map pin, storefront eligibility or profile URL were confirmed.

Read-only live requests to Contact, About, Materials and Services, and Transport
and Equipment returned 200 and contained the approved phone but no Kisii wording.
The live site still uses the older release. In the local code, the homepage and
service pages already contained Kisii context, while hub descriptions, About and
the delivery FAQ still used broad Kenya/general location wording.

Public email info@onzil.co.ke continues to match the observed live value.
It was not newly confirmed as a permanent directory contact. Private recipients
and mail credentials were not changed or included in public search data.

## Changes

- Rewrote descriptions for the two service hubs, About, FAQs and Contact to
  describe the confirmed Kisii area. Contact metadata uses the configured public
  phone rather than a separate hardcoded number. Existing titles and URLs remain.
- Updated the Materials, Transport, About and Contact introductions. Customers
  are asked for their town or nearby landmark, exact site location, access details
  and preferred timing. Coverage is not a guarantee of stock, delivery or scheduling.
- Updated the existing delivery FAQ with Kisii coverage and per-enquiry
  confirmation. The existing nine FAQ topics remain; this is not a new advice hub.
- Added a stable service-areas section anchor and clearer delivery/service
  guidance. The shared block appears on Home, About and Contact. Every page's
  footer displays the configured service area and links to Contact's coverage
  section. No extra location landing pages or map embeds were created.
- Standardized visible call labels to 0727 312507 while keeping international
  tel links and WhatsApp destinations intact. The formatter also handles future
  valid Kenyan numbers and omits invalid values; the truck page no longer has a
  one-number display exception.
- Added an Organization ContactPoint with the same public phone, email, Contact
  URL and confirmed area used by visible content. It is omitted when no public
  phone/email exists. No response hours, languages, private mail settings,
  address, geo coordinates or unverified profile links were added.
- Updated the factual reference for later listing alignment in
  local-seo-reference.md. This is a repository document, not an external submission.

All nine services, sixteen page routes, old hubs/fragments, FVZ/FVR90 enquiry
selections, approved www canonicals and source image choices are retained.
Prices, capacities, credentials and tracking IDs were not introduced.

## Verification

| Suite | Passing assertions |
| --- | ---: |
| PHP foundation, including dynamic phone/contact configuration | 33 |
| PHP content | 28 |
| PHP enquiry validation | 66 |
| Client enquiry/parity with DOM test doubles | 54 |
| Rendered SEO/accessibility and local contact consistency | 350 |
| PHP CGI requests, links, fragments and enquiries | 1,417 |
| Technical SEO policy/graph/content-hash tests | 224 |
| Rebuilt local Cloudflare export/Worker tests | 221 |
| Edge browser checks against isolated Apache | 678 |
| Real isolated Apache HTTP/header/compression checks | 309 |
| **Total** | **3,380** |

PHP syntax and git diff --check also passed. The local Cloudflare export produced
sixteen pages, nine service-prefilled forms and two truck-prefilled forms, with
the revised content and matching per-page security hashes. Nothing was uploaded.

Rendered checks verify public phone links/labels, Organization contact data and
footer coverage links across all sixteen routes. They also verify Kisii metadata
on the updated hubs/pages and one coverage section on Home, About and Contact.
Alternate-contact tests prove labels/search data follow configuration and do not
expose the private recipient; missing public contacts omit the ContactPoint.

Browser checks cover all sixteen routes at 320, 390, 768, 1024, 1280 and 1440px,
menu/focus, overflow, contact controls, images and service/model enquiry journeys.
Synthetic browser submissions are intercepted. No real enquiry, call or WhatsApp
message was sent. Captured and inspected Contact at 390px and About at 1440px:
output/playwright/phase5-contact-mobile.png and phase5-about-desktop.png.
Footer coverage links were also clicked in both layouts and reached the correct
Contact section. Temporary Apache listeners were stopped after verification.

CSS/JS remains 32,103 bytes; the largest rendered HTML is 26,689 bytes. Phase 4
resource measurements were not rerun because this increment changes no image,
CSS or JavaScript assets. No production speed, rankings or indexing claim is made.

## Remaining external and release work

No Business Profile URL/account or storefront/customer-visit details were
provided. Before a separate authorized listing update, confirm the actual profile,
public email, operating model and any public address/hours. Use the real business
name and confirmed areas; ad targeting or photo locations do not establish coverage.
Google distinguishes service-area and hybrid businesses by how customers are
served, and requires actual service areas rather than a radius. Follow its
[service-area guidance](https://support.google.com/business/answer/9157481/) and
[business representation rules](https://support.google.com/business/answer/3038177?hl=en).

Organization contact data uses only relevant visible facts, following
[Google's Organization guidance](https://developers.google.com/search/docs/appearance/structured-data/organization).
No LocalBusiness rich-result eligibility or completed profile verification is claimed.

The existing form still truthfully reports unavailable email delivery. Calls and
WhatsApp remain available. Existing production TLS/proxy/static-asset checks and
reviewed deployment requirements from phase 4 still apply.

Next: phase 6, review remaining image needs and authentic photography. Responsive
image work is partly complete; no confirmed FVR90 photo is available.
