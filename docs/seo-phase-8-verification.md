# Phase 8: GA4 integration with the confirmed stream

Date: 22 November 2026 (Africa/Nairobi)

Status: GA4 integration implemented locally and ready for review. The owner
provided G-WG8M5PNJ7W and a matching Web stream screenshot for
https://www.onzil.co.ke/. Enhanced measurement is off in that screenshot.
No deployment, Google account configuration change or external measurement
request was performed. Google Analytics receipt/Realtime remains a live-release
check; this record does not claim that the live website is tracking.

Google Ads conversion setup, paid-campaign attribution and Search Console
verification remain pending actual account/conversion details and ownership
verification. No placeholder IDs, Ads tags, verification tokens or fake leads
were added.

## Implementation

- Added app/services/Analytics.php and optional environment settings. The confirmed
  public Measurement ID is the default; GA4_ENABLED defaults false. Local/staging
  tracking stays disabled. An explicit test flag allows only loopback origins;
  Cloudflare export always forces tracking off.
- Successful known GET pages can offer analytics when production is enabled.
  Redirects, errors, HEAD and POST responses cannot load the tracker. A failed
  enquiry does not initialize analytics or record a success event.
- Added a first-party consent controller and accessible Allow/Reject controls,
  with Analytics preferences in the footer. Google is not contacted before
  permission, including no cookieless measurement pings.
- The browser remembers the choice for up to 180 days. Invalid/expired choices
  require a new choice. Browser storage failure does not break the page or form.
  Preference controls remain hidden when JavaScript is unavailable.
- Google loads asynchronously after opt-in. Repeated acceptance does not duplicate
  page views. Withdrawing consent disables collection, discards pending site
  events and removes the host-only _ga and stream cookie. A withdrawal while the
  library is still loading cannot replay an earlier page view.
- Analytics cookies use a 180-day expiry without renewal on each hit. Production
  cookies use Secure/SameSite=Lax. Advertising consent stays denied; Google Signals,
  advertising personalization and URL passthrough are disabled.
- Security policy opens only the documented Analytics origins on eligible pages.
  Exact JSON-LD hashes remain intact; no unsafe-inline/eval permissions were added.
- Updated the Privacy Notice with the actual optional tracking, browser choice,
  cookie behavior and limits of contact-click measurement.

## Events and data boundaries

| Event | Meaning |
| --- | --- |
| page_view | One page view per document after permission |
| call_click | A click on ONZIL's approved telephone link; not a completed call |
| whatsapp_click | A click on ONZIL's WhatsApp link; not a sent message |

Events include a normalized page address/title and, where applicable, validated
service/truck identifiers and a fixed placement label. Referrers are reduced to
their origin. Names, phone numbers, email addresses, form messages, link text and
full WhatsApp draft URLs are not event parameters.

Query strings/fragments, including UTM and click-ID values, are excluded from
tracking payloads. Paid-campaign attribution is therefore not completed by this
increment. There is no generate_lead, purchase or enquiry-success event. Existing
email delivery remains unavailable and truthfully reports failure.

All nine services, seventeen pages, truck prefills, approved public contacts,
Kisii-only coverage, existing images and production www canonicals remain.

## Verification

| Suite | Passing assertions |
| --- | ---: |
| PHP foundation | 33 |
| PHP content | 28 |
| PHP enquiry validation | 66 |
| Client enquiry/parity with DOM test doubles | 54 |
| Rendered SEO/accessibility | 371 |
| PHP CGI requests, links and enquiries | 1,544 |
| Technical SEO policy/graph/content hashes | 232 |
| Rebuilt Cloudflare preview/Worker contract | 227 |
| Existing Edge browser regression | 723 |
| Existing isolated Apache HTTP/header checks | 321 |
| New analytics configuration/privacy checks | 21 |
| New consent, privacy and real-tag browser checks | 35 |
| **Total** | **3,655** |

PHP syntax passed for 44 files; new JavaScript syntax and git diff --check passed.
The static preview still exports seventeen pages, nine service forms and two
truck forms, with no active analytics initializer or Google policy permissions.

The browser tests cover:

- No Google request/cookie before permission, persisted rejection and acceptance,
  expiry, duplicate prevention, preferences and withdrawal.
- Browser storage denial, blocked tag downloads and revocation during loading.
- A real Google library snapshot with all external requests intercepted locally.
  Captured collection requests target G-WG8M5PNJ7W and contain the normalized URL.
  Synthetic form, title, referrer, UTM, click-ID and WhatsApp draft markers are absent.
- A synthetic failed enquiry remains failed with no form_submit or generate_lead.
  Call/WhatsApp clicks keep their normal destinations and do not wait for tracking.
- Consent controls fit 320/390/768/1440px widths and clear the mobile contact bar.
  A no-JavaScript Contact page stays usable and does not load Google.

The official library was downloaded once for this controlled test into ignored
storage/analytics/gtag.js (480,823 bytes; SHA-256
0d6c1203823f1c1f160c307f66f3fbb1418b4712fb508f4b74aa154a26fa8d5e).
It was served to the local browser through request interception; every external
request from that browser was intercepted. No test events were sent to Google
reports, and no phone call or WhatsApp message was made. This snapshot is not
bundled with the production website or a substitute for live receipt checks.

Inspected consent previews at 320px and 1440px. Screenshots at all four widths
are ignored under output/playwright/phase8-consent-WIDTH.png. Temporary local
listeners 8130–8133 were stopped after verification; global XAMPP settings were
not modified.

CSS and all first-party JavaScript total 40,320 bytes (11,309-byte gzip estimate),
including the optional 7,301-byte controller. Default pages without the controller
use 33,019 bytes. Google's external library is requested only after permission
and is outside that first-party size budget. Largest default rendered HTML:
27,784 bytes. Production performance and field Core Web Vitals remain unmeasured.

## Reviewed activation and remaining work

Use analytics-setup.md for the concrete production settings and acceptance checks.
Keep Enhanced measurement off, as shown by the owner, to avoid automatic outbound
URL/form collection. Keep one Analytics installation and review the consent text
before activation. Do not copy the development .env over production or disclose
private mail settings.

The live interface may continue to show no data until the reviewed release is
deployed, GA4 is enabled and a visitor permits analytics. Live request/Realtime
verification must then confirm the ID, consent behavior and event counts.
No real Google Ads conversion or Search Console verification is complete.

## Primary implementation references

- [Google consent mode](https://developers.google.com/tag-platform/security/guides/consent)
- [Privacy controls and disabling collection](https://developers.google.com/tag-platform/security/guides/privacy)
- [GA4 page views](https://developers.google.com/analytics/devguides/collection/ga4/views)
- [GA4 configuration parameters](https://developers.google.com/analytics/devguides/collection/ga4/reference/config)
- [Google tag security policy](https://developers.google.com/tag-platform/security/guides/csp)
- [Avoiding personal information in Analytics](https://support.google.com/analytics/answer/6366371?hl=en)
