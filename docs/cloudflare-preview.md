# Cloudflare preview deployment

Status on 26 October 2026: deployed successfully from the Windows PowerShell session. Version: 2d5eb493-b1ec-45d8-af10-a2e3acabd294. Release: release-20261026-035041. Seven pages and nine service-prefilled forms are live for client design review.

Target: https://www.onzil.workers.dev
The original onzil-preview deployment remains available. Future deployments now target the www Worker. Existing onzil-staging is not targeted or changed.

## Deploy from the Windows project

Run in your own PowerShell window:

```powershell
cd D:\Xampp\htdocs\onzil
.\tools\cloudflare\deploy.ps1
```

The script renders the current PHP templates, runs 89 preview checks, verifies the new Worker name/account and invokes the existing Wrangler installation with the saved private login. It stops on failed checks. No credentials are embedded in the script or release. If Wrangler reports expired authorization, use Wrangler login with the same XDG_CONFIG_HOME before retrying; do not paste secrets into chat.

## Scope and verification

Seven pages and nine service-prefilled forms are exported to a fresh storage/cloudflare/release-* directory. PHP source remains authoritative. A small Worker serves the exported pages and validates form submissions. Cloudflare is not running PHP.

Email delivery, spam protection and accepted-submission deduplication remain deferred until client design approval. Valid enquiry attempts return 503 with a useful error and retained entries; invalid fields return 422. No email is sent, no success is claimed and no enquiry storage/session is created by this adapter. Call/WhatsApp links remain available. Robots and response headers exclude this preview from indexing.

The origin-variable collision with bootstrap.php was fixed. All 89 preview checks passed, including canonical URLs, CSP hashes, service prefilling, private-path blocking, safe failed-form rendering and target name. Wrangler dry-run succeeded with 24 asset files. All 57 live Cloudflare HTTP checks passed against https://www.onzil.workers.dev on 26 October 2026, including the new canonical URLs: seven page routes, CSS/JS, nine service prefills, protected and absent paths, noindex/robots, valid-but-undelivered JSON/HTML responses, preserved entries and WhatsApp draft, invalid phone rejection, and existing staging availability. Automated visual browser verification remains outstanding.

Rerun live HTTP checks using PowerShell 7: pwsh -File tools\cloudflare\verify-live.ps1. Client review should cover mobile/desktop appearance and navigation; automated visual browser checks remain outstanding.

Never publish .env, storage, saved login files, logs or PHP source as public static assets. The generated release contains only Worker code, public settings, asset files and Wrangler configuration. Any future production backend must be implemented and tested separately before accepting enquiries.


Service photography update (26 October 2026): replaced the nine icon cards with licensed real photographs from Wikimedia Commons and Pexels. Sources and licence details are in docs/photo-sources.md and the public Photo credits disclosure. These are illustrative service images, not verified ONZIL projects; Gallery remains disabled. Images are locally served WebP with dimensions and lazy loading. All 89 Cloudflare contract checks passed after the update.
