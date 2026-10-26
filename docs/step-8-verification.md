# Step 8 verification - 25 October 2026

Status: automated verification and fixes completed; visual/live checks pending.
Step 6 stays deferred until the client approves the look and feel.

## Results

| Area | Result | Evidence or limitation |
| --- | --- | --- |
| Foundation/config | Passed | 27 assertions; contacts/config visibility and URL helpers |
| Page and optional content | Passed | 21 assertions; approved-photo, testimonial and payment gates |
| Server enquiry handling | Passed within Step 5 scope | 47 assertions; validation, failures, preserved values, token handling |
| SEO/accessibility markup/budgets | Passed | 111 assertions; unique metadata, schema, sitemap/robots, labels, contrast and file sizes |
| Request handling and links | Passed in PHP CGI | 418 assertions; seven pages, nine prefills, contact links, status and PHP headers |
| Client interactions and validation parity | Passed with DOM test doubles | 54 assertions; pending clicks, recovery, draft encoding and shared validation cases |
| Syntax/configuration | Passed | PHP files, both browser scripts and test scripts; Apache Syntax OK |
| Visual layouts/keyboard/reduced motion | Pending | Edge cannot launch in this restricted session |
| Apache rewrites, private-file protection, cache/compression | Pending fresh verification | HTTP socket access blocked; earlier-phase results are historical only |
| Real photo layout and Gallery lightbox | Conditional/pending | No approved ONZIL photos configured |
| Real devices and slow-network metrics | Pending | No performance score or full WCAG conformance claim |
| Email acceptance, rate limits, accepted-token deduplication | Deferred | Step 6, after client design approval |
| Client approval | Pending | Not supplied |

Total: 678 automated assertions passed. Counts include repeated page/link checks;
they do not represent 678 separate features or a completed browser audit.

## Fixes

- Phone normalization now accepts the same whitespace as JavaScript, including
  nonbreaking spaces copied from messages. Required fields containing only that
  whitespace are rejected consistently. Failed entries retain their original text.
- Client/server validation agrees on conventional email syntax, dot placement,
  domain labels and length limits. Optional email remains optional.
- Contact's HTTP 405 Allow header correctly includes GET, HEAD and POST.
- Phone helper text now clearly says the accepted starting formats.

A customer's own message may mention a budget. No price fields, calculations or
quotation figures were added to published content, config or structured data.
All tests use synthetic data and send no email, call or WhatsApp message.

## Repeat the completed checks

Run from D:\Xampp\htdocs\onzil:

```powershell
php tests/foundation.php
php tests/content.php
php tests/enquiry.php
python tests/seo.py
python tests/requests.py
node tests/enquiry-client.cjs
```

PHP CGI exercises the real PHP entrypoint and status/headers locally. It bypasses
Apache and therefore cannot establish rewrite/access-rule or compression behaviour.
The client script tests use DOM test doubles and cannot establish visual layout,
actual browser focus, native email validity or assistive-technology behaviour.

## Finish outside the restricted tool session

With XAMPP Apache running:

```powershell
pwsh -File tests/http.ps1
node tests/browser.cjs
```

The browser runner uses existing Playwright and Microsoft Edge on Windows. It
installs nothing. ONZIL_TEST_URL can select a local/staging copy. Do not point the
HTTP script at a mail-enabled live site; it intentionally submits synthetic data.
The browser runner intercepts its enquiry POST and never delivers that enquiry.

Complete these checks before recording Step 8 as fully passed:

1. Seven pages at 320, 390, 768, 1024, 1280 and 1440px: no horizontal scrolling,
   readable navigation/icons, no clipped text, usable form and footer clearance.
2. Keyboard: skip link, menu open/Escape/focus return, visible focus, fields/errors;
   check zoom/reflow and reduced-motion preference. Check with a screen reader.
3. Mobile contact bar and desktop floating WhatsApp are mutually exclusive and
   never obscure fields, error messages or footer/privacy links; check phone keyboard.
4. Gallery, when approved photos exist: keyboard opening, arrows, Escape, focus
   containment/return and captions; check image dimensions/lazy loading.
5. Actual HTTP: private files denied, route redirects, no-store on enquiry,
   correct CSP and noindex, static asset caching and gzip where modules support it.
6. Slow mobile loading and real-device testing. Target LCP <=2.5s, CLS <=0.1 and
   INP <=200ms where measurable; current file-size checks do not prove those scores.
7. Client reviews the look and feel. Record explicit approval before Step 6.

Next sequence: finish visual review -> client design approval -> Step 6 -> backend
verification -> production deployment and final handover.
