# Switching the uploaded ONZIL copy to production

Updated: 22 November 2026. The owner selected a direct production upload and
reported extracting the prepared ZIP on the live host. A read-only check found
the staging settings active: dev-domain canonical, noindex response header and
Disallow: / in robots.txt. The owner subsequently applied the settings below:
393 hosted HTTP checks passed. The owner also uploaded the one-file analytics
cookie correction; 25 targeted HTTP and 33 hosted browser checks passed. See
seo-production-acceptance.md for evidence and remaining account/mail checks.

## Apply the production settings

In cPanel File Manager, enable Show Hidden Files and edit the .env beside app/
and public/. Update only these existing entries, preserving other host settings:

    APP_ENV=production
    APP_URL=https://www.onzil.co.ke
    APP_BASE_PATH=
    GA4_MEASUREMENT_ID=G-WG8M5PNJ7W
    GA4_ENABLED=true
    GA4_TEST_MODE=false

Save .env. The application reads it on the next request; no build is needed.
Editing .env.example alone does not change runtime settings. The code is already
uploaded, so these settings do not require another archive extraction.

The staging ZIP contained generated public settings with blank mail fields.
Preserve or restore any original private host values from the host backup.
The enquiry backend is still unimplemented: changing SMTP values alone does
not activate delivery. Phone and WhatsApp remain the available contact channels.

## Verify after saving

- Successful page canonicals use https://www.onzil.co.ke/ and have no noindex
  header. Unknown/error URLs remain excluded from indexing.
- robots.txt allows crawling and points to the production sitemap. The sitemap
  contains all seventeen approved www page URLs.
- Telephone/service/model links and page assets match the tested release.
- Analytics offers consent and uses G-WG8M5PNJ7W only after permission.
  Basic live receipt is confirmed by the owner's Realtime card showing two
  active users; individual event names still require account-level inspection.
- Private .env/app/storage paths stay inaccessible; preserve a restorable backup.

The prior dev upload guide and staging ZIP are historical staging artifacts.
Do not use their generated dev configuration as production settings.
