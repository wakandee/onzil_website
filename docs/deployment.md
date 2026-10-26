# ONZIL deployment - Phase 9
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
