# Phase 7: useful customer planning content

Date: 22 November 2026 (Africa/Nairobi)

Status: implemented locally and ready for review. No commit, push, remote preview
or production deployment was performed. Earlier phase changes remain in the
working tree. The pre-existing business-information draft and private mail
settings were not changed.

## New customer resource

Added /delivery-and-site-preparation with its own title, description, query-free
canonical and WebPage data. The website now has seventeen public page routes;
all nine service landing pages and the existing hubs/fragments remain.

The guide helps customers:

- List materials separately, using the quantities/units and specifications they
  already have, and identify what they still need to clarify.
- Share collection/delivery locations, town or landmark, site observations,
  access restrictions and the receiving contact.
- Describe the task for transport, excavation/loading, concrete equipment or
  formwork enquiries.
- Check material/work scope, what is included, the quotation, payment
  arrangements and the schedule before agreeing to proceed.
- Report changes in destination, timing or access so arrangements can be reviewed.

It includes five section links, direct FVZ/FVR90 enquiry buttons, a WhatsApp
draft with editable prompts, Contact/FAQ links and links to all nine services.
The draft contains no invented customer details and sends nothing automatically.
Vehicle choice, load arrangements, material options and availability remain
subject to ONZIL's response.

Copy was developed from the existing approved services, FAQs and enquiry
requirements. It provides practical enquiry guidance without dimensions,
load capacities, engineering calculations, material substitutions or a claim
that a site has been assessed. No professional byline/credential, project
history, price, availability guarantee or wider service location was invented.
Kisii area remains the only confirmed coverage.

## Integration

- Home, FAQs, Contact, Materials and Services, Transport and Equipment, truck
  hire and the eight other service pages link to the relevant guide or section.
- A shared footer link makes the resource available from every page. Primary
  navigation stays compact, with service/resource pages reached through content.
- The guide is a resource rather than a tenth service. Existing service IDs,
  model-prefilled enquiries and all old URLs are unchanged.
- Sitemap, canonical handling, JSON-LD/security hashes and Cloudflare staging
  export include the new route through the existing route map. The guide has
  Organization/WebSite/WebPage data; it does not claim Service/FAQ rich results.
- The existing #site-access section and checklist remain available on Transport.
  The guide links back to that section.

No CSS, JavaScript, image asset, analytics ID, tracking snippet or external
listing was added or changed by this increment. The phone remains 0727 312507
and production canonicals use https://www.onzil.co.ke/.

## Verification

| Suite | Passing assertions |
| --- | ---: |
| PHP foundation | 33 |
| PHP content | 28 |
| PHP enquiry validation | 66 |
| Client enquiry/parity with DOM test doubles | 54 |
| Rendered SEO/accessibility | 371 |
| PHP CGI requests, links and enquiries | 1,544 |
| Technical SEO policy/graph/content-hash checks | 232 |
| Rebuilt Cloudflare preview/Worker contract | 227 |
| Edge browser checks against isolated Apache | 723 |
| Real isolated Apache HTTP/header/compression checks | 321 |
| **Total** | **3,599** |

PHP syntax passed for 41 files; browser-script syntax and git diff --check also
passed. Cloudflare exported seventeen distinct pages, nine service-prefilled
forms and two model-prefilled forms locally, without uploading.

The expanded route checks cover sitemap, canonical, security hash, status,
noindex staging behavior, HTML IDs, internal links and safe contact destinations
for all seventeen pages. Guide-specific checks verify all nine service links and
that the resource is not represented as an extra service.

Browser checks cover seventeen routes at 320, 390, 768, 1024, 1280 and 1440px.
The guide journey opens from Home, follows the access section link, reads the
correct WhatsApp number/prompts and opens the matching FVZ/FVR90 enquiries.
WhatsApp was not opened or sent. Synthetic form submissions are intercepted;
no real enquiry, phone call or message was made.

Captured and inspected desktop and mobile guide pages under ignored
output/playwright/phase7-guide-desktop.png and phase7-guide-mobile.png. Text,
topic links, model buttons, service summaries and contact controls fit the
existing design without horizontal overflow. The owned temporary Apache preview
was stopped after verification.

CSS/JS remains 32,103 bytes (8,629-byte gzip estimate). Largest rendered HTML:
27,784 bytes. Phase 6 image comparisons were not repeated because no image
asset/sizing changes were made. These are local checks, not production speed,
field Core Web Vitals, indexing or ranking results.

## Editing and release boundaries

Content lives in app/pages/planning-guide.php; metadata is in app/helpers.php.
Keep the five published section IDs stable. Model links use the existing truck
configuration and Contact parameters. Service links reuse service-summary.php.
Review operational wording with the owner as part of content/release review.
New technical specifications or project advice require a confirmed factual basis.

This resource follows the audience/task focus in
[Google's helpful-content guidance](https://developers.google.com/search/docs/fundamentals/creating-helpful-content).
No external article was copied and no ranking benefit is promised.

Existing email-form delivery remains unavailable and truthfully reports failure.
Production TLS/proxy/static-asset checks and review/rollback requirements remain
for the deployment phase. The live website has not been changed.

Next: phase 8, measurement/tracking using actual approved account IDs and privacy
decisions. No placeholder IDs or success events for undelivered enquiries exist.
