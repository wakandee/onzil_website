# ONZIL LIMITED
Steps 2–5 PHP foundation, responsive pages and enquiry form. No framework, database or JavaScript dependency is required.

## Local use
1. Keep the project at D:\Xampp\htdocs\onzil.
2. Start Apache in XAMPP.
3. Open http://localhost/onzil/.
4. Root .env is already populated with the supplied contact details.
   If setting up another copy, copy .env.example to .env first.

## Editing basic information
Edit ONLY root .env for ONZIL_PHONE, ONZIL_WHATSAPP, ONZIL_EMAIL and ENQUIRY_TO.
Use +254 format for the two numbers. ENQUIRY_TO is private and may differ from the public email.
Changes are read on the next PHP request; no build is necessary.
The same phone for calls and public email for enquiry delivery are current assumptions.

app/config/business.php reads these values and contains the remaining business content.
Leave optional values empty until confirmed. Do not put prices or unverified claims in it.
Never add secrets to public/ or commit .env. .env.example has blank SMTP credentials.

## Configuration rules
The .env reader supports KEY=value and single/double quoted values, blank lines and full-line comments.
No variable interpolation, multiline values, inline comments or escape expansion.
Use quotes around passwords containing spaces or starting/ending with quotation marks.
Existing process environment variables override .env values.
APP_URL is an origin only (scheme + hostname, optional port); APP_BASE_PATH is /onzil locally
and empty when production serves the application at the domain root.
APP_ENV=local sends noindex headers and blocks crawling in robots.txt.
Set APP_ENV=production only on the intended public domain.

## Structure
- public/: entrypoint and assets; preferred production document root.
- app/: configuration, helpers, shared templates, pages and services.
- storage/: private operational state for the later enquiry backend.
- tests/: foundation, content, enquiry, request, SEO and browser checks.
- docs/: deployment and verification notes.

## Current scope
Seven clean page routes and conditional Gallery, basic styling, contact links and service identifiers.
Core design, responsive contact navigation and page content are complete. Editable form prefilling and validation are implemented. Mail submission belongs to Step 6.
The four-field form validates on client/server and preserves failures. Valid submissions currently return a truthful delivery error; no email is sent until Step 6. See docs/step-5-verification.md.
The Gallery and lightbox are conditional on supplied verified photos; live lightbox interaction must be checked when those photos are added. See docs/content-editing.md.
Do not describe this foundation as launch-ready.

## Checks
Run D:\Xampp\php\php.exe tests\foundation.php
Run pwsh -File tests\http.ps1 (PowerShell 7) while XAMPP Apache is running.
See docs/deployment.md before hosting.



## Verification status

Step 8: 678 automated assertions pass. See docs/step-8-verification.md for scope,
fixes and pending visual/HTTP checks. Run python tests/requests.py for offline PHP
CGI request checks, node tests/enquiry-client.cjs for client logic checks, and
node tests/browser.cjs for browser verification outside the restricted session.
The browser runner requires existing Playwright and Edge; it installs nothing.

Step 6 is the final implementation task after client design approval. Email
acceptance, rate limiting and server-side accepted-token deduplication remain
unimplemented. The site is not ready for a working-enquiry production launch.
