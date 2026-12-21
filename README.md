# ONZIL LIMITED

**V2 installed locally on 20 December 2026** · [Home](http://localhost/onzil/) · [Gallery](http://localhost/onzil/gallery) · [Request a quote](http://localhost/onzil/contact)

The XAMPP installation serves 24 pages, including nine service pages, Gallery, three video pages, the delivery checklist and three buying guides. Customers can prepare WhatsApp and email drafts. Direct email submission is disabled. The December 21 SEO update requires deployment to production.

The Gallery shows six videos. The Isuzu body, site and tailgate clips are supporting footage with no confirmed first-publication date. The Gallery links to individual watch pages at `/gallery/loading`, `/gallery/ballast` and `/gallery/red-soil`. Each page has one primary video, a related quotation link and a video entry in the main sitemap. The favicon and Apple touch icon are PNG versions of the existing brand mark.

## Run locally

1. Start Apache in XAMPP with the project at `D:\Xampp\htdocs\onzil`.
2. On a fresh checkout, copy [.env.example](.env.example) to `.env` in the project root. Preserve any existing `.env`. Use `APP_ENV=local`, `APP_URL=http://localhost` and `APP_BASE_PATH=/onzil`.
3. Ensure PHP has mbstring enabled and can write to `storage/sessions`. Open [the local site](http://localhost/onzil/).

No database or asset build is required. JavaScript enhances navigation, video controls, drafts, validation and analytics consent.

## V2 features

- The homepage combines shorter copy, service photographs and prominent quotation links. The sticky header provides a dropdown for [all nine services](tests/service-routes.json). The footer links back to the top.
- The three silent clips have mobile previous and next controls, a position indicator and automatic pausing when another clip starts. Gallery links each clip to a relevant service and publishes VideoObject structured data.
- The pages include updated titles and [a large social preview image](public/assets/images/onzil-kisii.jpg).
- Local corrections separate the email draft link from the input, track the correct action, style successful submissions and fix the Back to top target.

## Kisii buying guides

The [delivery planning page](http://localhost/onzil/delivery-and-site-preparation#buying-guides) links to three buying guides. Each includes a sample enquiry, a matching WhatsApp draft and links to relevant services.

| Customer question | Local page |
| --- | --- |
| What is included in the cost per load? | [Sand and ballast delivery](http://localhost/onzil/guides/sand-ballast-delivery-cost) |
| Who supplies the material and who transports it? | [Tipper hire or delivered material](http://localhost/onzil/guides/tipper-hire-or-material-delivery) |
| How do I specify sizes, piece counts and stages? | [Ordering stones and bricks](http://localhost/onzil/guides/ordering-building-stones-and-bricks) |

Edit [buying-guides.php](app/config/buying-guides.php) for guide text, related service IDs and draft messages. Each entry creates a public route. Keep unpublished drafts outside this file. Quantity examples illustrate comparisons only. They do not specify vehicle capacities. When adding pages, update [guide route expectations](tests/guide-routes.json) and the release route count.

In [business.php](app/config/business.php), `video_published_at` records the first publication of each clip. The original three clips went live on 20 December 2026. Use an ISO 8601 timestamp with seconds and a numeric time zone offset when known, or a Kenyan calendar date (`YYYY-MM-DD`) when only the day is confirmed. Leave unknown dates absent. Re-encoding a clip does not change its publication date.

After deployment, verify the production sitemap contains all 21 canonical addresses before submitting it in Search Console. Check the three new addresses in URL Inspection. Review impressions, clicks and queries by landing page alongside consented enquiry actions. A WhatsApp click alone cannot confirm an enquiry.

## Enquiries

Set `ONZIL_PHONE` and `ONZIL_WHATSAPP` in +254 format. `ONZIL_EMAIL` is public. `ENQUIRY_TO` is the private destination for direct submissions. Never commit `.env` or place secrets in `public/`.

The four fields are name, phone, optional email and message. Service and truck links prefill an editable message. [Try the Isuzu FVZ example](http://localhost/onzil/contact?service=transport-tippers&truck=isuzu-fvz). WhatsApp drafts include the name and message. With JavaScript enabled, email drafts include all four fields. Customers review and send the draft in their chosen app.

### Enable direct delivery

1. Confirm that the host provides a working PHP `mail()` transport. The current application does not use the SMTP host, port, encryption or login variables in `.env` for authenticated delivery.
2. Set a host-authorized `MAIL_FROM_ADDRESS` and a valid `ENQUIRY_TO`. Enable `ONZIL_USE_LOCAL_MAIL=true` in a controlled test environment. The site checks the flag, both addresses and availability of the PHP function. It cannot verify the relay from those settings alone.
3. Verify acceptance and receipt in an authorized test inbox before enabling direct delivery for customers. Set `ONZIL_USE_LOCAL_MAIL=false` to restore draft mode.

Direct submissions use browser and server validation, a pending-button lock, a CSRF token and a single-use submission token. Tokens expire after 30 minutes. Failed handoffs preserve the entered fields for retry. Success means the mail service accepted the message for delivery. Inbox receipt requires separate verification. The site stores no enquiry database. Token replay protection does not provide rate limiting.

## Content and analytics

Edit [business content](app/config/business.php) and [service pages](app/config/service-pages.php). Retain confirmed Kisii area coverage. Optional homepage sections stay hidden until entries have `approved=true` and the required fields.

| Setting | Required content |
| --- | --- |
| `projects` | Title, location and valid local image |
| `figures` | Label and value |
| `guides` | Title and existing internal route |

GA4 is off by default. Where enabled, the tag loads after consent. Visitors can change their choice in the footer. Events cover page views, contact actions, video plays and enquiry activity. Event parameters exclude form details and draft contents. Keep `GA4_TEST_MODE=false` outside isolated loopback tests. See [analytics setup](docs/analytics-setup.md) and [Privacy](http://localhost/onzil/privacy).

## Configuration rules
The .env reader supports KEY=value and single/double quoted values, blank lines and full-line comments.
No variable interpolation, multiline values, inline comments or escape expansion.
Use quotes around passwords containing spaces or starting/ending with quotation marks.
Existing process environment variables override .env values.
APP_URL is an origin only (scheme + hostname, optional port); APP_BASE_PATH is /onzil locally
and empty when production serves the application at the domain root.
APP_ENV=local sends noindex headers and blocks crawling in robots.txt.
Set APP_ENV=production only on the intended public domain.
Production fixes the canonical origin to https://www.onzil.co.ke and requires an
empty APP_BASE_PATH. APP_TRUSTED_PROXY_IPS stays blank unless the actual TLS proxy
addresses have been verified; forwarded protocol headers are otherwise ignored.

## Verification

The original December V2 checks covered 18 pages and 2,757 assertions across the PHP, client, SEO and CGI suites below. Delivery tests use a mock. Separate browser checks covered widths from 320 to 1440 pixels. Seven principal pages were also opened in Chrome through XAMPP.

Run from the project root in PowerShell with Python and Node.js available.

```powershell
$env:Path = "D:\Xampp\php;" + $env:Path
Get-ChildItem app,public,tests,tools -Recurse -Filter *.php | ForEach-Object { php -l $_.FullName }
Get-ChildItem tests -Filter *.php | ForEach-Object { php $_.FullName }
node tests/enquiry-client.cjs
python tests/seo.py
python tests/requests.py
```

For browser checks, start Apache and run `node tests/browser.cjs` with Playwright and Edge available on Windows. CGI checks alone cannot verify Apache rewrites.

## Deployment and previous releases

Use `public/` as the preferred production document root. Review [deployment guidance](docs/deployment.md), [content editing](docs/content-editing.md) and the [local business reference](docs/local-seo-reference.md). The [November production acceptance record](docs/seo-production-acceptance.md) covers the previous hosted release.

<details>
<summary>November 2026 SEO phases and verification records</summary>

These notes describe earlier versions. Their page counts, deployment status and pending work reflect the dates of those checks.

SEO enhancement phase 1 (22 November 2026) adds `/tipper-truck-hire`, Isuzu FVZ/FVR90 enquiry selection and confirmed Kisii area coverage. See [the phase 1 verification record](docs/seo-phase-1-verification.md) and [the SEO enhancement roadmap](docs/seo-enhancement-plan.md). Changes are local and await review; nothing has been deployed by this update.

SEO phase 2 updates the homepage title, description, heading and service copy and integrates five supplied images. See [the phase 2 verification record](docs/seo-phase-2-verification.md) for the actual changes, image choices and tests. Production remains unchanged.

SEO phase 3 adds eight service landing pages alongside the existing truck hire page. All nine services now have a dedicated URL, with the existing hubs and service fragments retained. See [the phase 3 verification record](docs/seo-phase-3-verification.md).

SEO phase 4 adds approved-domain URL handling, query-preserving redirects, page/service search data, responsive image sizes and tested Apache caching/compression. See [the phase 4 verification record](docs/seo-phase-4-verification.md) for the 3,313 passing checks, local performance measurements and deployment limits. These changes remain local and await review.

SEO phase 5 aligns hub/About/Contact wording and descriptions with confirmed Kisii-area coverage, adds footer coverage links and consistent phone labels, and connects the same public contacts to search data. See [the phase 5 verification record](docs/seo-phase-5-verification.md) for 3,380 passing checks and [the local business reference](docs/local-seo-reference.md) for confirmed versus pending facts. No external listing or deployment was changed.

SEO phase 6 adds nine medium-size images and corrects browser image sizing. Local comparisons show 53.2% fewer selected image bytes on the desktop Materials page and 25.8% fewer for the high-density mobile homepage hero. See [the phase 6 verification record](docs/seo-phase-6-verification.md) for 3,380 regression checks, 92 image observations per pass and photography limits. Changes remain local; FVR90/project-specific photos are still unconfirmed.

SEO phase 7 adds /delivery-and-site-preparation with materials/access planning, questions to confirm before booking, model-prefilled enquiries and an editable WhatsApp draft. It links from the relevant pages and shared footer. See [the phase 7 verification record](docs/seo-phase-7-verification.md) for 3,599 passing checks across seventeen routes. Nothing was deployed.

SEO phase 8 prepares GA4 with the owner-confirmed G-WG8M5PNJ7W, opt-in consent and sanitized page/contact-click events. It remains disabled by default and on staging. See [the phase 8 verification record](docs/seo-phase-8-verification.md) for 3,655 checks, including intercepted execution of Google's real library, and [the activation guide](docs/analytics-setup.md). No test measurement requests or deployment occurred; live receipt, Ads attribution/conversions and Search Console verification remain pending.

SEO phase 9 prepared the Truehost cPanel staging package, which passed archive validation and 4,184 local checks. The owner subsequently uploaded directly to production, corrected its configuration and applied the verified analytics cookie patch. See [the original release record](docs/seo-phase-9-verification.md) and [hosted acceptance](docs/seo-production-acceptance.md). Basic Google-account receipt is confirmed; working email and named-event account checks remain pending.

</details>
