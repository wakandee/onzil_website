# Uploading ONZIL to dev.onzil.co.ke

Prepared: 22 November 2026. Destination confirmed by the owner: Truehost cPanel,
with dev.onzil.co.ke for review before any later production move.

The PHP ZIP is already configured for https://dev.onzil.co.ke/. Its generated
.env and .env.example contain public staging settings only: staging mode,
no indexing, Analytics off, approved contacts, and blank mail/recipient fields.
The local private .env, credentials, sessions, logs and test/provider files are
excluded. This is a staging package; working email delivery is still pending.

## 1. Create a separate dev domain/folder

In cPanel, open Domains and create dev.onzil.co.ke. Clear the option to share the
live domain's document root. Keep the current onzil.co.ke files and configuration
separate. If dev already has content, save its backup before replacing anything.

Use a new empty release folder. Preferred: extract the package into an account
folder such as onzil-dev, then point dev.onzil.co.ke at that folder's public
subfolder (onzil-dev/public). The app, storage and .env then sit outside the
public document root.

If the hosting plan only permits a document root beneath public_html, use a
separate folder assigned to dev. The package also supports pointing the domain at
the extracted release root. Keep its root .htaccess intact and complete the
protected-file checks below before adding any private credentials there.

The actual account path is shown in cPanel Domains. Use that path rather than
guessing a cPanel username or selecting the live public_html folder.

## 2. Upload and extract

1. Download the new ONZIL_Dev_Staging.zip supplied with this release.
2. In cPanel File Manager, enable Settings → Show Hidden Files so .htaccess and
   .env are visible.
3. Upload the ZIP to a private account folder, then extract into the new empty
   release folder for dev. The archive contains app, public, storage and dotfiles
   at its root; it does not include an extra wrapper folder.
4. Check that app/bootstrap.php and public/index.php are present, along with
   .env, .htaccess, app/.htaccess, public/.htaccess, public/assets/.htaccess
   and storage/.htaccess.
5. Set the dev document root to the selected public subfolder or fallback root.
   Confirm it does not share the live document root.
6. Use PHP 8.2 or newer compatible with this application for the dev domain.
   Select only the dev domain when changing its PHP version.
7. Ensure the dev DNS record points to the hosting account and HTTPS has a valid
   certificate. Use the host's SSL/TLS Status/AutoSSL controls as available.
   Enable HTTPS redirection after the certificate works.
8. Allow the PHP account to write to storage using the host's normal ownership
   and permissions. No database, Composer or Node installation is required.
9. Keep the uploaded ZIP outside the public document root or remove that uploaded
   archive after extraction. Retain your downloaded copy privately for rollback.

The generated configuration is:

    APP_ENV=staging
    APP_URL=https://dev.onzil.co.ke
    APP_BASE_PATH=
    GA4_MEASUREMENT_ID=G-WG8M5PNJ7W
    GA4_ENABLED=false
    GA4_TEST_MODE=false

No edits to these values are needed for this dev domain. Do not copy the local
development .env or production private configuration into this staging release.

## 3. Countercheck the website

- Open Home, both service hubs, all nine service pages, the planning guide,
  About, FAQs, Contact and Privacy: seventeen page routes.
- Check desktop and phone layouts, navigation, images and the mobile contact bar.
- Confirm the public number is 0727 312507. Inspect Call/WhatsApp destinations;
  a test does not require making a call or sending a message.
- Check every service enquiry and the FVZ/FVR90 model buttons. The selected
  service/model must appear in the editable message.
- Check missing-field/invalid input feedback. Valid form submissions still show
  an unavailable-delivery error because the mail backend is not implemented.
  Filling SMTP settings alone will not enable delivery.
- Visit /robots.txt: staging must say Disallow: /. Each HTML response must have
  X-Robots-Tag: noindex, nofollow and a dev-domain canonical.
- Verify /.env, /.env.example, /app/bootstrap.php and /storage/ are inaccessible.
  If private files are exposed, stop the release and correct the document root
  or host rules before adding credentials.
- Check that Analytics does not load on dev. Consent behavior was tested locally;
  the live release will need its own enablement and receipt checks.

When the files are uploaded, share the dev URL. The local tool
tools/release/verify-staging.py can run GET/HEAD-only checks from this workspace:

    python tools/release/verify-staging.py

It checks seventeen pages, canonicals/noindex, nine service and two model
prefills, protected paths, robots/sitemap and asset hashes against the release.
It follows no redirects, sends no enquiries and makes no calls/messages.
Actual hosted verification is pending your upload.

## 4. Later move to the live domain

Keep dev running while review issues are resolved. Complete and test email
acceptance/spam protection before claiming a working enquiry-form launch.
Google Ads conversions and Search Console ownership remain separate pending work.

Before an approved production release:

1. Save a restorable backup of the current live files and private configuration
   outside the public document root. Record the live domain's document root and
   PHP/HTTPS settings so they can be restored.
2. Use the reviewed runtime code. Preserve the production private .env; do not
   move the dev .env unchanged to the live site.
3. Set APP_ENV=production, APP_URL=https://www.onzil.co.ke and APP_BASE_PATH empty.
   Set GA4_ENABLED=true only with reviewed consent/privacy text, and retain
   GA4_TEST_MODE=false and the actual G-WG8M5PNJ7W ID.
4. Preserve cPanel-managed PHP/HTTPS rules when applying application .htaccess
   rules. Verify the actual HTTPS/proxy/host setup rather than guessing proxy IPs.
5. Recheck canonical HTTPS/www behavior, preserved enquiry queries, all seventeen
   pages, private-file protection, robots/sitemap, caching, mail acceptance and
   Analytics consent/Realtime receipt.
6. If checks fail, restore the previous release/document root and its private
   settings. Keep the new release for diagnosis; no rollback has been exercised
   on the real hosting account yet.

## Hosting references

- [Truehost: upload a website with cPanel](https://truehost.co.ke/upload-website-cpanel/)
- [cPanel: create a separate domain/document root](https://support.cpanel.net/hc/en-us/articles/360053267473-How-can-I-add-a-new-domain-to-an-existing-cPanel-account)
- [cPanel File Manager](https://docs.cpanel.net/cpanel/files/file-manager/110/)
- [cPanel: selecting a domain's PHP version](https://support.cpanel.net/hc/en-us/articles/35803694337687-How-to-change-the-PHP-version-of-one-domain-or-multiple-domains-in-cPanel)
