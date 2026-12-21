# ONZIL Analytics setup and release checks

Confirmed stream: G-WG8M5PNJ7W for https://www.onzil.co.ke/, supplied by the owner
on 22 November 2026. This is a public Measurement ID, not an API secret.
Enhanced measurement is off in the supplied screenshot. No Google account
settings have been changed by this repository work.

## Current state

The owner enabled the real ID on production; 393 hosted HTTP checks passed.
A production browser check found an initial cookie-scope problem. The owner
uploaded the corrected analytics.js; it passed 25 targeted HTTP and 33 hosted
browser checks without application-script substitution. See
seo-production-acceptance.md. Basic Google-account receipt is confirmed by the
owner's 22 November screenshot: the ONZIL Website Realtime card shows two active
users from Kenya in the last thirty minutes. Individual event names are not
visible in that screenshot and remain an account-level check. All assistant
test measurement requests were intercepted.

The code and .env.example contain the actual ID. GA4_ENABLED defaults false,
so existing local/staging pages do not collect data. Local private .env and mail
settings were left untouched. Cloudflare staging exports force analytics off.

## Production activation after review

Preserve the host's private configuration and add/update only the reviewed
analytics values:

    GA4_MEASUREMENT_ID=G-WG8M5PNJ7W
    GA4_ENABLED=true
    GA4_TEST_MODE=false

The existing release requirements also apply: APP_ENV=production,
APP_URL=https://www.onzil.co.ke and APP_BASE_PATH empty, valid HTTPS and verified
proxy/host handling. Turning GA4_ENABLED=false removes the initializer and optional
tracking UI on subsequent responses. The visitor's permission is required even
when the production flag is enabled.

Keep Enhanced measurement off and confirm one Google tag installation. This
integration sends its own query-free page/contact events; it does not need
Tag Manager, an Analytics API secret or a second pasted tag.

## Local verification

The isolated Apache helper now also prepares loopback port 8133 with analytics
test mode. Its normal local/staging/production-policy listeners remain disabled.
Use only intercepted browser tests on 8133 with the confirmed production ID:

    php tests/analytics.php
    node tests/analytics-browser.cjs

The browser suite uses an official Google tag snapshot under ignored
storage/analytics/gtag.js, fetched from the official tag URL for the confirmed ID.
Refresh that snapshot explicitly when testing a new provider version; it is not
a deployment asset. Every external browser request is intercepted. Do not use
unintercepted local browsing with this real stream as a report test.

If future testing sends events to Google, first use an actual separate test
property or verified developer-traffic filtering. Debug mode alone does not
exclude test traffic from business reports. Test mode is server configuration,
never a visitor query parameter, and is restricted to loopback origins.

## Live acceptance after the reviewed deployment

1. Start with fresh browser storage. Verify no Google tag/collection request or
   analytics cookie before choosing Allow analytics.
2. Reject analytics and navigate: contact actions work and Google remains unloaded.
3. Allow analytics: inspect the confirmed ID, normalized page address and one
   page_view. Check receipt in GA4 Realtime. The local test did not establish this.
4. Check Call/WhatsApp clicks without placing a real call or sending a message.
   Count clicks as intent, not completed conversations. Avoid recording customer
   enquiry text or full draft URLs in diagnostic notes.
5. Open Analytics preferences and reject. Confirm collection stops, website
   Analytics cookies are removed and the choice persists.
6. Recheck Contact validation/failures, privacy copy, seventeen routes, CSP,
   caching, HTTPS and rollback. A failed form is not a successful lead.

## Pending measurements

No Google Ads conversion ID/label or authorized account-link details have been
provided. No Ads conversion tags or campaign query values are forwarded. Confirm
the intended campaign attribution settings and data boundaries before adding them.
Search Console ownership verification also needs an actual account/token or DNS
verification. Successful enquiry tracking waits for working mail acceptance and
the separately tested enquiry backend.
