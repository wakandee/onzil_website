# Production acceptance and analytics correction

Date: 22 November 2026 (Africa/Nairobi).

The owner uploaded directly to Truehost cPanel, then changed the live .env to
production, approved www origin, empty base path and enabled G-WG8M5PNJ7W without
test mode. The assistant ran read-only checks; no hosting, DNS or Google settings
were changed by the assistant.

## Hosted HTTP checks

393 assertions passed against https://www.onzil.co.ke with GET/HEAD only:

- Seventeen pages return 200 with approved canonicals, one primary heading,
  no production noindex and correct revalidation/no-store policies.
- All nine service selections and both truck-model enquiry prefills work.
- robots.txt allows crawling and identifies the correct seventeen-page sitemap.
  Crawl eligibility does not establish actual Google indexing.
- JSON-LD security hashes match response policies. Analytics uses the real ID
  with test mode off; public pages contain no dev-domain references.
- Forty-three assets match the frozen release by hash and have month-long caching.
- HTTP/non-www and route aliases permanently redirect to the approved origin;
  model/service query parameters survive normalization.
- Seven private paths returned 403/404 to HEAD requests. An unknown page stays
  a noindex 404 without analytics. No private response bodies were requested.

Command: python tools/release/verify-staging.py --base https://www.onzil.co.ke --production

## Browser finding and correction

The hosted mobile/desktop display, consent controls and contact events were
exercised in Edge. All third-party requests were intercepted; Google's official
library snapshot ran locally. No measurement events, enquiries, calls or messages
were sent. Screenshots at 390px and 1440px were inspected under output/playwright.

The original tag created parent-domain Analytics cookies without Secure despite
the later config options. The production-cookie assertion failed. The original
host-only deletion would not remove that parent-domain variant.

The prepared analytics.js applies cookie settings globally before tag loading
and the consent update, then retains them in the config command. Rejecting also
deletes the previous onzil.co.ke parent-domain variants of the two GA cookies.
Tracking still waits for permission and advertising storage remains denied.

Correction validation:

- 33 browser checks passed using hosted HTML with only the corrected local
  analytics.js substituted. Both cookies were host-only, Secure, SameSite=Lax,
  with the intended 180-day lifetime. Withdrawal removed the new cookies and
  synthetic copies of the prior parent-domain cookies, and persisted on reload.
  These tests establish the prepared correction, not its hosted deployment.
- All 35 existing local consent/privacy/real-library tests passed, including
  storage/tag failures, revocation while loading and false-lead prevention.
- All 21 PHP analytics configuration/privacy checks passed. JavaScript/Python
  syntax and git diff --check passed. Temporary local Apache was stopped.

## One-file patch uploaded and verified

Archive: storage/releases/onzil-production-analytics-20261122/ONZIL_Analytics_Cookie_Fix.zip.
Contents: only public/assets/scripts/analytics.js (7,797 bytes); no .env or mail settings.
ZIP SHA-256: ec79a53d618b924973e4441b080f00ccc74b4883b276a440f3185f4a0a3d9c76.
Asset SHA-256: 8cf978dccf94ecb70790e1efd910b12959be1246b657b9dc9117ac27798122bd.
The adjacent manifest identifies the original frozen release and exact patch.

Upload/extract this ZIP beside the existing app and public folders in cPanel,
replacing only public/assets/scripts/analytics.js. Keep the production .env.
PHP derives the asset URL from its content hash, giving the replacement a new URL.
The owner subsequently confirmed upload. Read-only checks retrieved the hosted
script, including its versioned URL, and both match the reviewed asset hash.
The assistant has not uploaded or changed hosted files.

The full HTTP verifier supports --patch-archive pointing to this ZIP. For the
one-file upload, targeted checks below were run instead of repeating unchanged
page/asset checks. The browser command was run without --local-analytics:
node tools/release/verify-production-browser.cjs.
The original staging ZIP/manifest remain unchanged historical artifacts.

## Hosted patch verification

After the owner's upload, 25 targeted GET/HEAD assertions passed:

- Homepage and model-prefilled Contact return 200, use the correct canonicals,
  omit noindex/dev references and retain the real Measurement ID without debug.
- Both pages reference analytics.js?v=8cf978dccf94, so cached copies of the prior
  script are avoided. Versioned/unversioned script bytes match the reviewed hash
  and retain month-long caching.
- FVR90 model/service context and the enquiry prefill remain correct. Analytics
  page locations omit the query string.
- robots.txt remains crawlable, the sitemap has seventeen www URLs, and a HEAD
  request confirms .env remains inaccessible without requesting its contents.

The output is stored under the patch directory as hosted-patch-checks.json.
All 33 browser assertions also passed using the actual hosted analytics.js,
without any local substitution of that application file. They verify desktop
and mobile layouts, no Google requests/cookies before permission, persistent
rejection, one page view after permission, sanitized model/contact-click events,
Secure host-only cookies with the approved lifetime, and withdrawal that removes
both new cookies and synthetic copies of the prior parent-domain variants.
There were no page errors or failed first-party assets in these browser checks.

All third-party browser requests were intercepted and the official Google
library snapshot was served locally. No measurement events reached Google;
no enquiry was submitted and no actual call/message was made. Google-account
receipt therefore remains a separate check. The owner was asked to make an
opted-in visit and check Reports > Realtime for an active user and page_view.
Google reference: https://support.google.com/analytics/answer/9271392?hl=en.

## Remaining acceptance

Basic Google-account receipt is now confirmed by the owner's screenshot on
22 November 2026: the ONZIL Website property displays two active users in the
last thirty minutes, both attributed to Kenya. The same screen shows the
approved Measurement ID. This is owner-provided account evidence; no assistant
test events were sent to Google. The screenshot does not show individual event
names or establish that either user is a customer.

The Home setup banner still says no data received, but its Realtime card already
shows activity. The main chart covers 15–21 November, before today's setup.
Google documents that processed reports can take 24–48 hours to update:
https://support.google.com/analytics/answer/11198161?hl=en.

- Inspect named events in the owner's account using View realtime > Event count
  by event name. Hosted intercepted tests already cover page_view, call_click and
  whatsapp_click; named-event receipt in Google has not yet been shown.
- Implement and test enquiry delivery. The backend is unimplemented; entering
  SMTP settings alone cannot activate it. Phone/WhatsApp remain available.
- Search Console ownership/sitemap submission and Google Ads measurement still
  require real account details and separate configuration. No IDs were invented.
