# Phase 9: cPanel staging release preparation

Date: 22 November 2026 (Africa/Nairobi)

Current status: the owner uploaded this staging ZIP directly to production and
corrected the initial dev settings. 393 hosted HTTP checks passed. A one-file
analytics cookie correction was uploaded by the owner and passed 25 targeted
HTTP and 33 hosted browser checks without local application-script substitution.
See seo-production-acceptance.md for the current findings and remaining mail/GA4
acceptance. The assistant has not uploaded or changed hosting, committed or
pushed. The package and checks below describe the original staging preparation.

## Concrete release

Release ID: onzil-dev-20261122-163831.
ZIP: storage/releases/onzil-dev-20261122-163831/ONZIL_Dev_Staging.zip.
Size: 2,482,796 bytes. Contents: ninety runtime/configuration files.
The adjacent manifest and .sha256 identify the exact immutable ZIP.
ZIP SHA-256: 0a101226a3ee55a8121ac09e4125a1a3bf5b4ac6a2ef39a760451ed77f57ec42.

The package contains PHP app/public files, existing assets/credits, required
access-control files, an empty private storage skeleton and generated public
staging settings. It excludes the local private .env, mail recipients/credentials,
sessions, logs, source checkpoints, tests/tools/docs, Git metadata, Wrangler
authentication and the downloaded Google provider test snapshot.

The generated .env/.env.example target https://dev.onzil.co.ke with APP_ENV=staging,
empty base path, noindex/robots exclusion and GA4 disabled. Public contacts, the
actual Measurement ID and Kisii area are retained. Mail/recipient fields are
blank. The private development configuration was not modified.

This bundle includes the uncommitted local SEO increments. It is not represented
as a clean Git revision; the manifest records the base commit and individual
content hashes for review.

## Release work and fixes

- Added tools/release/build.py for strict runtime-only packaging, explicit staging
  settings, per-file hashes, archive checksum validation and a frozen test copy.
- Added a read-only staging checker. It uses GET/HEAD only, follows no redirects,
  checks protected paths by HEAD without reading configuration contents and
  validates published assets against the ZIP.
- Added a cPanel upload/review/production rollback guide at cpanel-staging-upload.md.
- Removed the private enquiry recipient from the public .env.example template.
  The generated release independently blanks every private mail field.
- Aligned the older nested asset Expires rules with the 30-day cache policy.
  Loaded mod_expires in the isolated fixture and confirmed 30-day CSS/JS/image
  expiry in both cPanel layouts.
- Extended the Apache helper to accept a frozen SiteRoot and added the
  release-root fallback layout. The test configuration explicitly ignores
  ancestor workspace access rules, so an archive extracted under private storage
  can be exercised as an independent release.

No business facts, services, photos, prices or capacities were changed. Nine
services, seventeen pages, FVZ/FVR90 prefills, approved contacts, www production
canonicals and opt-in Analytics behavior remain.

## Verification

The ZIP was verified, extracted into a new private frozen folder, then served by
isolated Apache/PHP. This tests the artifact to be uploaded rather than only the
editable working tree. It does not establish the real hosting configuration.

| Suite | Passing assertions |
| --- | ---: |
| PHP foundation | 33 |
| PHP content | 28 |
| PHP enquiry validation | 66 |
| Client enquiry/parity | 54 |
| Rendered SEO/accessibility | 371 |
| PHP CGI requests/links/enquiries | 1,544 |
| Technical SEO policy/graph/content hashes | 232 |
| Analytics configuration/privacy | 21 |
| Full browser regression against frozen package | 723 |
| Analytics browser/real-library interception against frozen package | 35 |
| Expanded Apache checks: subdirectory, public root and release root | 475 |
| Staging checker against packaged public-root layout | 301 |
| Staging checker against packaged release-root fallback | 301 |
| **Total** | **4,184** |

All ninety archived entries also passed path/allowlist, file-size, configuration
and SHA-256 verification. Six additional header probes confirmed 30-day expiry
for CSS, JavaScript and WebP in both root layouts. Syntax/configuration and
git diff --check passed.

The offline tests use matching working-tree code; the HTTP/browser tests and
staging checker run against the frozen extracted runtime. No Google measurement
request, email, call or WhatsApp message was sent. Local listeners 8130–8134
were stopped after verification. Global XAMPP configuration/services were not
modified. Cloudflare is not the selected production upload target and was not
redeployed.

## Remaining acceptance gates

The live website was inspected read-only and still emits the older bare-domain
canonical. Its DNS points to the existing hosting server, not the saved Worker
preview. The production files remain unchanged.

Pending owner upload, verify actual dev DNS/certificate, PHP, folder layout,
rewrites/private-file protection, seventeen routes, canonical/noindex, caching,
prefills and layouts at https://dev.onzil.co.ke/.

Email delivery/backend, spam controls and accepted-submission handling are still
unimplemented. The package retains truthful failed submissions; it is suitable
for staging design/content review, not a claim of a working-enquiry launch.
Complete that work or explicitly revise the launch scope before production.

Production also needs a restorable host backup, concrete review/approval, live
HTTPS/www/proxy checks and GA4 enablement/receipt verification. Ads/campaign
attribution, Search Console ownership and unconfirmed FVR90/project photography
remain as previously recorded. No production readiness or completed hosted
acceptance is claimed by this local package.
