# ONZIL LIMITED - New Build Implementation Plan

Revision: 13
Updated: 26 October 2026
Source of truth: the latest standalone-build prompt supplied by the user.
Target project: D:\Xampp\htdocs\onzil
Stack: PHP, semantic HTML, custom CSS and vanilla JavaScript.
Status: Cloudflare design-review preview deployed at https://www.onzil.workers.dev (version 2d5eb493-b1ec-45d8-af10-a2e3acabd294). Steps 1-5 and 7 implemented; automated checks passed. All 89 Cloudflare preview contract checks and 57 live HTTP checks passed for the new www target, including canonical URLs. Client design approval and browser visual checks remain pending. Step 6 email delivery, spam protection and acceptance deduplication remain deferred; enquiries are not accepted or emailed.

## Revised execution order - 24 October 2026

User direction: proceed to Step 7 and defer Step 6 until after client approval of the look and feel.

1. Steps 1-5: implemented.
2. Step 7: performance, accessibility and SEO implementation, including Home and navigation icons.
3. Step 8: visual/content/accessibility review, followed by client design approval.
4. Step 6: final implementation work after that approval: authenticated email, spam controls and acceptance deduplication.
5. Complete Step 8 backend checks, then Step 9 production launch verification and Step 10 final handover.

The form continues to return a truthful failure for valid requests while email delivery is unimplemented. Call and WhatsApp remain available. No production launch or live email test is part of Step 7.

## Scope and confirmed details

This is a completely new, standalone build. Do not inspect, import, adapt or preserve application code or content from an earlier website. Only approved assets, such as the logo, may be copied from an explicitly identified asset source.

The website collects enquiries. ONZIL reviews each request and sends its quotation separately by phone, WhatsApp or email. The website never generates or displays quotation figures, prices, price ranges, rates, estimates or calculators. There must be no price fields in the business config or structured data.

| Detail | Value / status |
| --- | --- |
| Company | ONZIL LIMITED |
| Tagline | Reliable Materials. Reliable Transport. Reliable Service. |
| WhatsApp | +254716519223; click-to-chat destination 254716519223 |
| Calls | Use +254716519223 as the working assumption, based on the supplied contact number |
| Public email | wakandetechnologies@gmail.com |
| Enquiry recipient | wakandetechnologies@gmail.com, working assumption from the supplied email |
| Language | English only at launch; no language toggle |
| Logo | Awaiting an identified source asset; no old code/content may be imported |
| Other business details | Unsupplied; omit corresponding public blocks |

The supplied email identifies the recipient, not SMTP authentication. Actual delivery needs configured authenticated mail transport. Do not put mail passwords in the business config, source control or public files.

## Phase 1 - New-build requirements and readiness

Completed checks on 24 October 2026:
- D:\Xampp\htdocs\onzil exists and was empty before this readiness check.
- A temporary write/read/delete probe passed in the target project. It is the active writable workspace; the previous workspace-access blocker is resolved.
- No AGENTS.md instructions were found in the project or checked ancestor directories.
- XAMPP PHP 8.2.12 runs, with OpenSSL, cURL, mbstring, filter, JSON and sessions available.
- Composer 2.8.8 and Git 2.49.0 are available.
- Apache configuration validation returned Syntax OK.
- Apache document root is D:/Xampp/htdocs, port 80 is configured, mod_rewrite is enabled and the htdocs directory permits .htaccess overrides.
- Apache was not running, and no listeners were found on ports 80, 443 or 8080 during the check.
- No application code, content or assets from an earlier website were inspected or imported.

Chosen local and deployment arrangement:
- Local browser URL: http://localhost/onzil/.
- Step 2 will implement project-local Apache routing to the public entrypoint, support the /onzil base path and block direct access to app/, storage/, dependencies, secrets and documentation. Route behaviour and protection are not yet implemented or verified.
- Start Apache for the Step 2 HTTP checks once those protections exist. Verify the home page, a nested clean route, assets, an unknown-route 404 and denied access to private files.
- Production target: PHP-capable shared hosting, with the document root pointing to public/ wherever supported. If the chosen host requires another layout, verify equivalent private-file protection before launch.
- Final domain, host and deployment destination remain unspecified. No production deployment or changes to an older website are authorised by this readiness step.
- Use deployment settings for the base path and canonical origin; use the one business config for all business contacts and enquiry destinations.

Confirmed requirements:
- All nine services and three categories listed below.
- Eight-page architecture, with Gallery conditional on verified ONZIL photos.
- Exactly four customer-facing enquiry fields.
- Every service quote button prefills an editable message.
- Server validation, truthful acceptance, spam controls and duplicate protection.
- One editable business config; missing details omitted consistently.
- Supplied WhatsApp: +254716519223. Supplied public email: wakandetechnologies@gmail.com.
- The same number for calls and the same email for enquiry delivery remain documented working assumptions.

Outstanding inputs:
- Approved logo file and its explicitly identified source. No logo source was established in this step; use a finished text brand until supplied.
- SMTP provider, authenticated sender and credentials for working delivery.
- Production host/domain and deployment destination.
- Optional address, yard/map location, business hours and confirmed service counties/towns.
- Optional confirmed equipment sale/hire/operator arrangements and specifications.
- Optional verified ONZIL photos with captions, supplied social links and genuine approved feedback.
- Payment details only if verified and approved.

Completion checkpoint:
- Step 1 is complete for local development. The project is writable and the basic runtime/configuration checks passed.
- Optional business content and the logo do not block the build; absent blocks stay hidden and no unsupported facts are introduced.
- Mail configuration does not block development with a fake transport, but real authenticated delivery and a controlled authorised delivery test are launch requirements.
- Step 2 will create the foundation and verify routing/private-file protection. The website and enquiry endpoint have not yet been implemented.

## Phase 2 - Create the PHP foundation and single editable config

Create the clean project in the verified writable workspace D:\Xampp\htdocs\onzil.

| Location | Responsibility |
| --- | --- |
| public/ | Front controller, public routing rules and public assets |
| public/assets/images/ | Approved logo and appropriate construction imagery |
| public/assets/styles/ | Shared CSS tokens, components and page styling |
| public/assets/scripts/ | Small accessible interaction modules |
| app/config/business.php | ONE documented business config |
| app/pages/ | Fresh page templates |
| app/partials/ | Shared header, footer, service cards and contact controls |
| app/services/ | Validation, submission state and mail transport |
| storage/ | Private, expiring rate-limit/submission state and safe diagnostics |
| tests/ | Focused enquiry-flow and browser checks |
| docs/ | Setup, editing, deployment and verification guidance |

Use server-rendered PHP for simple shared-host deployment, clean URLs and a small server-side enquiry endpoint. Keep secrets, dependencies and private storage outside the public document root. Under XAMPP, serve the public directory through an appropriate document-root mapping or a correctly configured subdirectory setup. Verify private-file access is blocked and asset/route URLs work in the chosen setup.

User-approved configuration adjustment: keep editable basics in the root .env file: ONZIL_PHONE, ONZIL_WHATSAPP, ONZIL_EMAIL and ENQUIRY_TO. The single app/config/business.php reads these values and holds address/yard, map link/embed, hours, service areas, social links, services/descriptions, photos/captions/alt text, equipment arrangements, confirmed specifications and optional approved payment information. Contacts are not duplicated in PHP templates. No price fields.

Use the private .env file or host-provided environment variables for mail credentials and deployment settings. Host-provided values take precedence. Commit only .env.example with blank mail credentials; ignore .env. Keep interface copy organised for future approved translations, while rendering English only.

All page content, buttons, footer entries and schema must derive visibility from the same config. Missing contact/location/hours/social/payment details produce no empty sections or placeholders. Service-card images may fall back to a finished brand-colour icon card.

Deliverable: runnable new application skeleton, clean routes, shared templates and documented config.
Check: one business-config edit propagates throughout the site; no private configuration is publicly downloadable.

### Step 2 completion record - 24 October 2026
- Created the clean PHP application, shared templates, page routes, assets folders, private storage, tests and documentation.
- Added .env and .env.example with supplied contacts and blank SMTP settings. Mail transport is not implemented in this step.
- Seven page routes render. Gallery is excluded when no verified photos exist and returns 404.
- Basic semantic page content and styles make the foundation reviewable. Full visual design/content remain Steps 3-4.
- Service links retain a stable service identifier; Contact can open WhatsApp with that service. Editable message prefilling and the four-field form remain Step 5.
- Business config is the single source consumed by templates; contact values originate in .env.
- Root/subdirectory URL helpers, local noindex behaviour, robots.txt and sitemap.xml are implemented.
- PHP syntax passed for all 19 PHP files; 27 focused foundation checks passed.
- Browser and Apache access-log checks confirmed seven routes and CSS return 200, unknown routes and empty Gallery return 404, and nine private-file/directory probes return 403.
- Verified service-specific WhatsApp text and Gallery absence from sitemap/navigation.
- Terminal HTTP test execution was blocked by socket restrictions; browser checks covered the route/access cases. tests/http.ps1 is provided for PowerShell 7 outside that restriction and is not recorded as passing.
- The production document-root arrangement, full responsive/accessibility audit and enquiry backend still require their later-phase checks.
- docs/step-2-verification.md records the scope and results. No production deployment, email sending or old-site import occurred.

## Phase 3 - Build the design and contact navigation

- Define charcoal/deep navy, warm off-white and orange/amber colour tokens.
- Use clean bold sans-serif typography, generous spacing, visible borders, readable form controls and large tap targets with WCAG AA contrast.
- Build the hamburger menu, service cards, restrained hover/scroll effects and lightly raised surfaces.
- Keep the main message stable. Optional supporting-phrase animation must reserve space and respect prefers-reduced-motion.
- Build mobile, tablet and complete desktop layouts with no horizontal overflow.
- On mobile, show Call | WhatsApp | Get a Quote in a compact bottom bar, replacing the floating WhatsApp control.
- On desktop, show the floating WhatsApp control and hide the mobile bar.
- Respect safe areas and add bottom spacing so controls do not obstruct content, forms, footer or privacy controls.
- Call links use tel:+254716519223. WhatsApp uses the supplied number and a readable general greeting or Hello ONZIL, I would like a quote for [service].
- All Request a Quote actions open the enquiry form or WhatsApp. No pricing screen or estimator.

Deliverable: responsive visual foundation and working contact navigation.
Check: keyboard access, visible focus, contrast, reduced motion and mutually exclusive contact controls pass.

### Step 3 completion record - 24 October 2026
- Added consistent navy, warm off-white and amber tokens; stable hero typography, raised service cards with construction icon fallbacks, and a responsive footer.
- Added a progressively enhanced hamburger menu with expanded-state announcement, Escape/focus return, outside-click closure and breakpoint handling. Navigation remains available without JavaScript.
- Added mobile Call / WhatsApp / Get a Quote controls with safe-area spacing; desktop uses a floating WhatsApp button in a reserved side gutter.
- Contact actions read .env through the business config. Service-specific contact links retain the selected service.
- Added visible keyboard focus, reduced-motion CSS, readable control borders and large tap targets.
- PHP syntax and 27 existing foundation checks passed.
- Browser checks: Home at 320, 390, 768, 1024 and 1440px; the other six pages at 390 and 1024px; no horizontal overflow.
- Confirmed mobile/desktop controls are mutually exclusive, mobile footer clearance, menu expansion and Escape focus return, and no captured browser errors.
- Checked five core text/background contrast pairs: 5.88:1 to 11.13:1.
- Reduced-motion rules inspected in CSS; OS-level motion-preference emulation and real-device testing remain for the full accessibility review.
- No unverified photos, prices, claims, mail sending or production deployment added. Full content and enquiry form remain later phases.

## Phase 4 - Implement the pages and service content

| Page | Route | Required content |
| --- | --- | --- |
| Home | / | Exact hero copy, tagline, grouped services and specified section sequence |
| Materials and Services | /materials-and-services | Nine services and a short How quotations work note |
| Transport and Equipment | /transport-and-equipment | Tippers, excavation/loading, mixer/vibrator and formwork |
| Gallery | /gallery | Verified ONZIL photos and accessible lightbox; hidden when empty |
| About Us | /about-us | Supplied company information and stated mission/values |
| FAQs | /faqs | Ordering, enquiries, unknown quantities, delivery/access, equipment, scheduling and payment |
| Contact and Request a Quote | /contact | Four-field enquiry form and supplied contact details |
| Privacy Notice | /privacy | Actual use/storage of name, phone, email and message |

Exact service categories:

| Category | Services |
| --- | --- |
| Construction Materials | Sand and ballast; murram and foundation stones; machine-cut building stones; building bricks |
| Transport and Site Services | Material transportation and tipper truck services; excavation and loading services; general construction material supply and delivery |
| Equipment and Formwork | Concrete mixer and vibrator services; shuttering/formwork materials |

Each service has an image or icon-card fallback, concise description, appropriate applications and a Request a Quote button. Stable internal service identifiers may drive the links, but there is no service dropdown in the form. On arrival, the message reads I am interested in: [service name] and remains editable. Ordinary Contact visits start with an empty message. Prefilling must not overwrite an existing message or restored failed submission.

Home:
- Headline: Quality Construction Materials. Delivered to Your Site.
- Supporting copy: From sand and ballast to transport and equipment services, ONZIL LIMITED helps you keep your construction project moving.
- Prominent tagline and Request a Quote, Explore Our Services and WhatsApp actions.
- Then: grouped services; introduction; Why Choose ONZIL; four-step process; confirmed service areas; verified Gallery preview; FAQ preview; genuine approved testimonials if supplied; final call to action.
- Why Choose ONZIL: quality materials, reliable transport, clear communication, dependable service.
- Process: 1. Send us your details and a short description of what you need. 2. We review your requirements, availability, destination and site access. 3. We send you a quotation. 4. Arrange supply, delivery or service.

Required Materials and Services note:
"We don't list prices online. Costs depend on the material, quantity, delivery location, transport needs and site access. Send us your details and we will send you a quotation."

Transport and Equipment explains quantity, distance, destination, site access and duration as cost factors without figures. Show specifications and sale/hire/operator arrangements only when confirmed.

FAQ content must explain:
- Request a quotation through form, WhatsApp or phone; ONZIL reviews it and sends a quotation.
- How to order.
- Describe what is needed, approximate quantity if known, delivery location and timing in the message.
- If quantity is unknown, describe the project and ONZIL will guide the customer.
- Delivery areas/charges, site access, equipment arrangements and scheduling are confirmed when ONZIL responds.
- Payment arrangements are confirmed when we send your quotation.
- Availability, costs and timelines are confirmed in the quotation.

Integrity and conditional-content rules:
- No invented history, credentials, registration numbers, fleet/capacity claims, project/customer counts, partnerships, ratings or reviews.
- No unsupported superlatives, nationwide/free/same-day delivery promises, fixed availability or guaranteed response time.
- Representative construction imagery may illustrate services, but must not imply ownership of vehicles, yards or projects.
- Gallery contains verified ONZIL photos only. Without them, hide its route, navigation/footer link, preview and sitemap entry.
- Use a clean icon card when no suitable service image is available; never display broken or fake imagery.
- Testimonials require genuine approved feedback. Payment information requires verification and approval.
- Confirmed service areas include: Don't see your area? Contact us to confirm delivery.
- Lazy-load a Google Map only after location confirmation; otherwise use a supplied map link or nothing.
- Every page has quick links, supplied contacts/social links and the automatically generated current-year ONZIL copyright.
- No developer notes, test banners, lorem ipsum, coming-soon text, fill-in text or placeholder contacts on public pages.

Deliverable: complete fresh page content and service-to-message prefilling.
Check: exact categories, wording and hidden-block behaviour match the new brief.

### Step 4 completion record - 24 October 2026
- Completed Home introduction, grouped service catalogue, Why Choose ONZIL, four-step process, FAQ preview and final CTA.
- Added applications for all nine services; Materials and Services uses the exact three categories.
- Expanded Transport and Equipment with cost factors and site-access guidance, without prices or assumed equipment arrangements.
- Completed About mission/values, nine FAQ topics, Contact guidance and a Privacy Notice reflecting current handling.
- Added config-driven optional areas, hours, location/map link, social links, approved testimonials and approved payment details. Unset blocks remain absent.
- Added confirmed per-service specifications/arrangements and valid local image handling; service cards fall back to construction icons.
- Gallery only enables for approved, existing image files with alt text/captions. Added native-dialog lightbox code with keyboard controls and focus restoration.
- PHP syntax, 27 foundation checks and 21 content checks passed. Conditional tests use synthetic in-memory config and remove temporary image fixtures.
- Browser checks passed for all seven pages at 390px and 1440px, with one h1 and no horizontal overflow. Verified FAQ interaction and service-specific WhatsApp destination. No captured console errors.
- No verified ONZIL photos are supplied, so live Gallery/lightbox interaction remains to be checked when those assets arrive.
- Service links preserve their identifiers; editable message prefilling and the four-field form remain Step 5. SMTP remains Step 6.
- Privacy copy must be updated with actual submission storage/retention when the backend is added.

## Phase 5 - Build the four-field enquiry form

Exactly these customer-facing fields:

| Field | Rule |
| --- | --- |
| Full name | Required |
| Phone number | Required; Kenyan number |
| Email address | Optional but encouraged; validate when entered |
| Message | Required; sensible length limit; editable service prefill |

Message helper text:
"Tell us what you need, the quantity if you know it, and where it should be delivered."

There are no service dropdowns, quantity/unit controls, date pickers, duration/scope fields, Help me estimate options, calculators or price displays. Hidden CSRF/submission tokens and an anti-spam honeypot are technical controls, not additional customer questions.

Accept 07..., 01... and +254... phone formats and normalise to +254 on the server. Apply compatible client checks and clear inline error messages. Preserve all customer-entered values after any failure, including their edited message and invalid input needing correction.

Disable the send button while pending, restore retry when appropriate, and keep an accessible server-rendered fallback. Offer Send on WhatsApp instead as an optional user action with name and message prefilled. Tell the customer to tap Send; opening WhatsApp is not a submitted enquiry.

Deliverable: accessible short enquiry form with safe editable prefilling.
Check: all service buttons prefill the correct message; user edits survive retries and validation failures.

### Step 5 completion record - 24 October 2026
- Implemented exactly four visible fields: full name, Kenyan phone, optional email and message.
- All nine service links prefill an editable message; POST values override service defaults.
- Client/server validation and limits: name 100, phone 32, email 254, message 2,000 characters.
- Phone processing normalises to +254 while failed submissions preserve original displayed values.
- Added inline accessible errors, pending-button prevention, 20-second timeout and retry recovery.
- Added HTML POST fallback and WhatsApp draft containing the entered name and message.
- Hidden CSRF/submission tokens use private PHP sessions with 30-minute validity. Session data excludes enquiry personal details.
- Verified Apache responses: validation 422; invalid/expired token 403; valid-but-undelivered request 503. No email or false success is produced at this stage.
- Updated Privacy Notice for validation requests and necessary session-cookie/token handling.
- Windows verification passed: PHP/JS syntax, 27 foundation checks, 21 content checks, 47 enquiry checks and 36 real Apache HTTP checks.
- Browser interaction, keyboard and viewport checks for the new form remain pending.
- Step 6 must implement authenticated delivery, acceptance deduplication, honeypot/rate limiting and true success handling.
- The execution environment changed before source packaging. Step 5 edits and tests were completed at D:\Xampp\htdocs\onzil; that workspace is currently unavailable from this session. The latest saved full source archive remains Step 4. Do not overwrite the newer Windows project with that archive. Package the actual Step 5 source when access returns.

## Phase 6 - Implement enquiry acceptance and email delivery

**Deferred by user instruction:** complete this as the final implementation step after client design approval. It remains required before a launch-ready handover.


- Accept POST submissions, validate the four fields server-side, enforce limits and escape output.
- Add CSRF protection, a honeypot and basic rate limiting.
- Use a server-side submission token with concurrency protection. Reuse of an already accepted token must not trigger another email.
- Send name, normalised phone, optional email and message to wakandetechnologies@gmail.com through configured authenticated SMTP.
- Use a configured sender identity and a validated optional customer email as Reply-To.
- Store credentials in the environment and keep operational state private with expiry.
- Show success only after real server acceptance. For the default SMTP route, require successful SMTP acceptance before returning success; do not equate that with guaranteed final inbox delivery.
- Exact success text: Thank you. We have received your details and will send you a quotation after reviewing your request.
- Never state a response time or generate a quotation.
- On missing configuration, rejected input or transport failure, preserve entries and provide a helpful error with Call/WhatsApp alternatives.
- Use safe diagnostics without exposing secrets or unnecessarily retaining full enquiry contents.
- Describe the actual handling and storage in the Privacy Notice.
- Use fake mail transport for routine automated tests. Verify real delivery with a controlled authorised test before launch.

Deliverable: functioning enquiry submission workflow.
Check: true success, useful failure, preserved values, spam rejection and duplicate protection all work.

## Phase 7 - Performance, accessibility and SEO

- Minimal JavaScript; no heavy animation libraries, unnecessary embeds or unnecessary cookies.
- Correctly sized compressed WebP images with dimensions; prioritise the hero and lazy-load below-the-fold images.
- Keyboard navigation, visible focus, semantic headings, labelled fields, meaningful alt text, WCAG AA contrast and reduced motion.
- Gallery lightbox supports keyboard opening, accessible controls, Escape, focus management and return to the trigger.
- Unique page titles/descriptions, clean URLs, canonical URLs, Open Graph, sitemap.xml and robots.txt.
- LocalBusiness structured data uses verified details only, with no prices, priceRange, quotation offers, ratings or reviews.
- Use the eight specified search phrases naturally: construction materials supplier Kenya; sand and ballast supplier Kenya; building stones Kenya; machine-cut building stones; murram and foundation stones; tipper truck services; concrete mixer and vibrator services; formwork materials Kenya.
- Location phrases require confirmed service areas; hire phrases require confirmed hire arrangements. No repetitive location pages.
- Keep English copy professional, direct, friendly and factual, using familiar construction terminology without adding unsupported services.
- Aim for good loading, responsiveness and visual stability; test on actual phones and simulated slower connections.

Deliverable: fast, accessible pages and accurate search metadata.
Check: no horizontal overflow, layout-shifting animation, obstructive controls or incorrect schema.

### Step 7 implementation record - 24 October 2026

- Added an explicit Home shortcut and consistent decorative SVG icons to every main navigation item and footer quick link. Text labels and current-page announcements remain available. The menu collapses below 1280px to leave room for the added links; contact controls retain their existing 1024px breakpoint.
- Added page-specific Open Graph metadata and LocalBusiness JSON-LD using configured details only. Missing contact/location/photo/social details stay absent; no prices, ratings or invented facts are emitted. The enquiry recipient and mail settings never enter schema.
- Canonical URLs exclude service query parameters; sitemap and robots derive from deployment settings and visible routes. Error pages have no canonical, social metadata or schema and receive noindex headers.
- JSON-LD is escaped safely and allowed by an exact CSP content hash. CSS/JS URLs include modification versions. Added optional Apache compression and public-asset expiry; contact responses remain no-store.
- Added conditional approved logo, hero and share-image support. Hero images load eagerly with high priority and intrinsic dimensions; existing service/gallery images use dimensions, alt text and lazy loading. No photo was supplied, so the finished icon/text design remains and Gallery stays hidden.
- Service quote links have distinct accessible names. Existing reduced-motion, keyboard menu and native dialog behaviours are retained.
- PHP and JavaScript syntax passed; Apache configuration returned Syntax OK. The 95 existing foundation/content/enquiry assertions and 111 new offline rendered-page checks passed (206 assertions total).
- CSS plus JavaScript total 23,414 bytes, approximately 7,012 bytes gzipped. Largest current rendered HTML: 20,899 bytes. These are file-size measurements, not browser speed or Core Web Vitals results.
- Browser launch and HTTP requests were blocked by this session's execution restrictions. Recheck navigation layouts, focus, lightbox behaviour, actual compression/cache headers and slow-network behaviour in Step 8. No claim of a completed browser audit or full WCAG conformance is made.
- docs/step-7-verification.md records checks and limits. Step 6 remains deferred; SMTP acceptance, rate limits and server deduplication are not implemented or certified.

## Phase 8 - Verify and report

| Test area | Acceptance check |
| --- | --- |
| Responsive layouts | Mobile/tablet/desktop work; no horizontal scrolling |
| Navigation | Clean URLs and all internal links resolve correctly |
| Form shape | Exactly four customer-facing fields with the specified required/optional rules |
| Service prefilling | Every service CTA supplies the correct editable message; user edits are preserved |
| No-price rule | No monetary figures, ranges, rates, estimates, calculators or quotation figures in pages, config or structured data; no price fields |
| Phone/email validation | Valid and invalid Kenyan formats; consistent +254 normalisation; optional email validation |
| Accepted enquiry | Server acceptance precedes exact success text; controlled delivery verified |
| Failed enquiry | All entries retained; useful errors and Call/WhatsApp alternatives |
| Duplicates/spam | Pending state, repeated/concurrent token use, honeypot and rate-limit behaviour |
| Contact links | Correct number and prefilled WhatsApp text; no false WhatsApp submission claim |
| Fixed controls | Mobile bar replaces floating button; no footer/form/privacy overlap |
| Accessibility | Keyboard, focus, labels, contrast, lightbox and reduced-motion checks |
| Images/SEO | Loading, dimensions, alt text, per-page metadata, sitemap and robots |
| Missing config | No empty blocks, placeholder text or stale footer/schema entries |
| Gallery | Verified photos only; absent Gallery hidden from routes, navigation and sitemap |
| Content integrity | No unverified claims, equipment assumptions or response-time promises |

The no-price audit should distinguish the required explanatory sentence "We don't list prices online" from an actual displayed price, and distinguish telephone numbers/copyright years from monetary figures.

Run PHP syntax checks and focused backend/browser tests. Document results and resolve launch-blocking defects.

### Step 8 verification record - 25 October 2026

**Partial completion:** the automated checks and identified code fixes are complete. Browser visual verification, Apache HTTP verification and client design approval are still pending. Step 6 remains deferred.

- Ran 27 foundation, 21 content, 47 server enquiry, 111 rendered-page SEO/accessibility, 418 PHP CGI request/link, and 54 JavaScript interaction/client-server parity assertions: 678 passed.
- PHP and JavaScript syntax checks passed; Apache configuration returned Syntax OK.
- Checked all seven visible routes, internal links and assets, all nine service-prefilled messages, four-field forms, general and service-specific WhatsApp links, Kenyan call links, missing Gallery/unknown-page responses, unique IDs and label/description references.
- Exercised HTML/JSON failures, preserved and escaped values, invalid/expired tokens, retry tokens, pending-click prevention, network/invalid-response recovery, WhatsApp draft encoding and history restoration. JavaScript interaction tests use DOM test doubles, not a browser.
- Checked PHP-generated status and headers using php-cgi, including exact JSON-LD CSP hashes, no-store, session cookie flags, noindex, 404/405/308 and HEAD. This does not validate Apache rewrites, private-file denial, compression or cache expiry.
- Fixed a client/server mismatch for pasted phone numbers containing nonbreaking/Unicode spaces and for whitespace-only required fields. Original displayed values stay intact on failure.
- Aligned conventional email syntax between client and server, including dot placement, domain labels and local/domain length checks. Corrected the Contact 405 Allow header to include POST, and clarified the phone helper text.
- Existing optional-content tests pass. Rendered pages contain no currency figures, test banners, placeholder copy or unsupported delivery promises. A customer's own budget remains valid free text.
- Current CSS+JavaScript: 23,946 bytes; approximately 7,186 bytes gzipped. Largest supplied page HTML: 20,899 bytes. Network speed and Core Web Vitals are not measured.
- Browser launch still fails under this session's restrictions; HTTP sockets are blocked. Added tests/browser.cjs for existing local Playwright/Edge use without installing dependencies. It is syntax-checked but has not passed browser execution. Its form POST is intercepted, so it cannot send a real enquiry.
- See docs/step-8-verification.md for the pending visual/HTTP checklist. Gallery keyboard checks await approved photos or isolated test fixtures. No client approval has been received.

## Phase 9 - Deploy the new website

- Package the fresh code and approved assets with documented production configuration.
- Configure PHP hosting, public document root, clean routes, HTTPS and final domain URLs.
- Configure authenticated mail delivery; keep credentials and operational files private.
- Keep staging excluded from indexing, then configure production robots/sitemap correctly.
- Verify deployed branding/assets, all enquiry journeys, contact links and missing-config behaviour.
- Prepare a rollback copy of the new release. Do not modify or replace an older website without an explicit deployment destination.
- Resolve failed critical checks before launch.

Deliverable: launch-ready new site with verified enquiry delivery.
Check: actual production acceptance is tested; no development banners or misleading success states appear.

## Phase 10 - Handover

Provide:
1. Stack rationale, local startup and shared-host deployment instructions.
2. How to edit ONE business config for contacts, services, photos, equipment/specifications and enquiry destination.
3. Secure mail configuration, operational diagnostics and basic maintenance.
4. Verification report and actual enquiry-storage explanation.
5. The remaining-input checklist: phone/WhatsApp and email/recipient already supplied; address/map, hours, service areas, equipment arrangements, specifications, verified photos/captions, social links and approved payment details still needed only where applicable.
6. Asset licensing/attribution and a record of any approved assets copied from an earlier project.

## Prompt coverage

| Prompt sections | Phases |
| --- | --- |
| Core quotation rule and 1. New project setup | 1-2, 5-6, 8 |
| 2. Services | 4-5 |
| 3. Content integrity and 4. Single config | 1-2, 4, 7-8 |
| 5. Design and brand | 3, 7-8 |
| 6. Pages | 4 |
| 7. Enquiry form/backend | 5-6 |
| 8. Kenya-specific features | 3-5, 7 |
| 9. Performance/accessibility and 10. SEO | 7-8 |
| 11. Tone | 4, 7-8 |
| 12. Verification | 8-9 |
| 13. Deliverable and handover | 9-10 |

This revision supersedes all earlier build and form requirements. No earlier application code or page content is part of the implementation.


Service photography update (26 October 2026): replaced the nine icon cards with licensed real photographs from Wikimedia Commons and Pexels. Sources and licence details are in docs/photo-sources.md and the public Photo credits disclosure. These are illustrative service images, not verified ONZIL projects; Gallery remains disabled. Images are locally served WebP with dimensions and lazy loading. All 89 Cloudflare contract checks passed after the update.
