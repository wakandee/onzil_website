# ONZIL deployment - Phase 9
Current update (22 November 2026): the owner uploaded directly and corrected the
initial dev settings. 393 hosted HTTP checks passed. The owner uploaded the
analytics cookie correction; 25 targeted HTTP and 33 hosted browser checks passed. Follow
seo-production-acceptance.md; earlier staging instructions remain historical.

Prepared: 25 October 2026
Status: preview release prepared; no remote upload or deployment has occurred.

This package contains the current PHP website. Step 6 is deliberately deferred:
the enquiry form validates and preserves entries but cannot send email. Call and
WhatsApp actions work. Client design approval and pending browser/live HTTP checks
are still required. Do not describe this as a completed production launch.

## Hosting requirements
- PHP 8.2 or newer compatible with this code; mbstring, JSON, filter and sessions.
- Apache with mod_rewrite and .htaccess overrides enabled, or equivalent host rules.
- A writable private storage directory for session files. No database or Node build.
- A confirmed domain/subdomain, valid HTTPS certificate and deployment access.
- This PHP application cannot be deployed unchanged to a static-only host.

## Install on a preview domain
1. Choose a new, empty release directory. Back up any existing destination before
   making changes; do not overwrite another website or reuse its files.
2. Upload and extract ONZIL_Preview_Release.zip into that directory, preserving all
   dotfiles. Delete the uploaded ZIP after extraction. Do not upload local .env,
   session files, source checkpoints or test directories.
3. Preferred: set the preview domain's document root to the release's public/
   directory. app/, storage/ and .env then sit outside the public document root.
   For cPanel hosting that cannot point at public/, the extracted release root
   can be used only after its .htaccess restrictions pass the access probes below.
4. Copy .env.example to .env inside the release root. Keep APP_ENV=staging.
   Set APP_URL to the actual HTTPS origin, without a path or trailing slash.
   Set APP_BASE_PATH empty for a domain root, or to the actual subdirectory path.
   Confirm ONZIL_PHONE, ONZIL_WHATSAPP, ONZIL_EMAIL and ENQUIRY_TO.
   SMTP settings remain blank while Step 6 is deferred. The sample APP_URL is
   localhost as a safe non-production default; replace it before checking the site.
5. Ensure the PHP user can write to storage/. Use the least permissive ownership
   and permissions supported by the host; do not grant world-write permissions.
6. Enable HTTPS and the host's HTTPS redirect after the certificate is issued.
   If a private client preview is needed, configure hosting-level password
   protection. Staging noindex/robots rules prevent indexing, not public access.
7. Run the checks below on the actual HTTPS destination. Supply the client with
   the preview URL only after those checks pass.

## Checks at the destination
- Home, Services, Transport, About, FAQs, Contact and Privacy load successfully;
  assets load and unknown URLs/empty Gallery return 404.
- Each of the nine service quote links opens an editable prefilled message.
- Call and WhatsApp link destinations are correct; do not place real test calls
  or send messages just to test URLs.
- Use synthetic form details. Valid submissions still report a delivery error;
  invalid input has useful errors and failure retains entered values. No enquiry
  success may be claimed until Step 6 is implemented and tested.
- Direct requests to /.env, /.env.example, /app/bootstrap.php, /storage/ and
  /storage/sessions/ return 403 or 404, never file contents.
- Check both root mapping and /public/ paths if the host exposes the release root.
- Verify actual HTTPS, CSP, noindex, contact no-store, private session-cookie flags,
  clean redirects, cache/compression support, sitemap origin and robots rules.
- Finish the responsive/browser checklist in the supplied verification report.

## Public launch after design approval
Implement Step 6 and complete accepted-email, spam/rate-limit and accepted-token
retry/deduplication tests first. Confirm the final domain, HTTPS and content.
Only then set APP_ENV=production, verify canonical/sitemap URLs and public robots
rules, and run the authorised real-delivery test. Keep secrets in the private
.env or host environment, never in public files or a shared archive.

## Rollback
Before uploading, retain the destination's previous release and private .env
separately. If checks fail, point the domain back to that release (or restore its
backup) and preserve the new release for diagnosis. Do not delete a working site
or its configuration. A fresh preview subdomain can instead be taken offline.
No rollback or remote mutation has been performed by preparing this package.

## Current verification
678 local automated assertions passed on 25 October 2026: foundation/content,
server/client enquiry validation, rendered SEO and PHP CGI request/link checks.
Apache configuration validation passed. These do not establish browser layout,
live hosting access rules, HTTPS, compression, email delivery or client approval.

## Destination details still needed
- Domain or preview subdomain.
- Hosting provider/account and cPanel, VPS or other PHP hosting arrangement.
- Available deployment access and intended destination directory/document root.
- Whether an existing site occupies that destination (to preserve its backup).

## SEO phase 4 release update — 22 November 2026

The earlier sections record the original preview package. Current local code has
sixteen routes and nine dedicated service pages; use a newly reviewed release
rather than an older archive. See seo-phase-4-verification.md for 3,313 current
checks, including actual isolated Apache and browser verification. No upload,
production change, certificate change or global XAMPP configuration change
was performed.

For the approved production domain, retain the host's private configuration and
set APP_ENV=production, APP_URL=https://www.onzil.co.ke and APP_BASE_PATH empty.
Code fixes the production canonical origin to the approved HTTPS/www domain and
rejects a production subdirectory base. Preserve private recipients/credentials;
never replace the destination .env with the development copy.

APP_TRUSTED_PROXY_IPS defaults to empty. Set it only to verified literal addresses
of the actual TLS-terminating proxy. Do not trust arbitrary forwarding headers.
Check the certificate and HTTP/bare/www behavior at the host before enabling
production mode, to avoid redirect loops behind a proxy.

Known dynamic GET/HEAD routes have query-preserving 308 normalization. Verify
combined host/path redirects with service, truck and campaign parameters on the
actual destination. POST bodies remain in place. Static assets bypass PHP;
configure or verify their HTTPS/www policy at the hosting edge. Unknown URLs
must stay 404. Preserve the old service hubs/fragments.

Require mod_headers/mod_deflate (or equivalent hosting behavior) for the tested
cache/compression behavior. Verify gzip HTML/CSS/JS, public 30-day assets,
conditional 304, no-store Contact, revalidating production HTML, one-hour
robots/sitemap, correct security-policy hashes and blocked private files.
Recheck all sixteen canonical URLs and nine Service/BreadcrumbList graphs.
Keep preview deployments noindex and verify rollback before any reviewed release.

The local 8130–8132 Apache configuration under storage/apache-seo is a test fixture,
not production configuration and must not be shipped. Existing email delivery
remains unavailable; the original email-acceptance requirements above still apply.

## SEO phase 7 route update — 22 November 2026

Current local code now has seventeen page routes, including the new
/delivery-and-site-preparation resource. Use the latest reviewed package and
repeat its guide, section, service/model enquiry, sitemap and security-policy
checks at the destination. See seo-phase-7-verification.md for the current 3,599
passing local assertions. No destination change or remote upload was performed.

## SEO phase 8 Analytics update — 22 November 2026

The confirmed GA4 stream is G-WG8M5PNJ7W. Local integration passed 3,655 checks;
Google measurement requests were intercepted, so receipt in the actual account
is unverified. See seo-phase-8-verification.md and analytics-setup.md.

GA4_ENABLED defaults false. Activate only as part of the reviewed production
release, using the actual ID and GA4_TEST_MODE=false; preserve all private host
settings. Recheck consent, privacy copy, CSP, one page view, contact click intent,
withdrawal and Realtime receipt on the real HTTPS host. Google Ads/campaign
attribution and Search Console verification are separate pending work.

The private Apache fixture now also uses loopback 8133 for intercepted analytics
tests. It and the downloaded provider test snapshot must not be deployed.

## cPanel release preparation and subsequent direct upload — 22 November 2026

The package was prepared for dev.onzil.co.ke on Truehost cPanel. The owner
subsequently chose direct production upload and reported extracting it live.
Follow cpanel-production-switch.md to correct the active staging settings;
another extraction is not needed. The original cpanel-staging-upload.md records
the earlier staging workflow; older preview archives above are historical.
The new ZIP includes a generated public staging .env, not the private local file.
It excludes private mail fields, sessions, logs, test files and credentials.

See seo-phase-9-verification.md for 4,184 passing local checks, including the
frozen archive tested in preferred public-root and release-root fallback layouts.
The owner corrected staging settings after upload; 393 hosted HTTP checks passed.
The cookie patch is uploaded and verified. The owner's Analytics screenshot
confirms basic receipt (two active users); named-event account checks remain pending.
Email delivery remains unimplemented; entering SMTP settings alone does not
enable it. Preserve the host's other private configuration values.
