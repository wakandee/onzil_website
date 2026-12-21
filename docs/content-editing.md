# Editing the content
Basic contacts stay in .env. Remaining business content is in app/config/business.php.

- services: keep stable ids; edit descriptions and applications (arrays of short strings).
- service_pages: detailed copy is loaded from app/config/service-pages.php through business.php. Keep the service ids and published paths stable. Each new detail page has a title, description, heading, introduction, sections, enquiry_details, FAQs and related service ids. The transport service keeps its existing custom /tipper-truck-hire page.
- faqs: question/answer pairs shared by Home preview and FAQs.
- service_areas, business_hours: arrays of non-empty display strings. Supply only confirmed details.
- address, yard_location: confirmed text. map_url: HTTP(S) map link, shown only with a supplied address or yard location. This build uses a map link; map_embed_url is reserved and does not load a third-party embed.
- social_links: label => HTTP(S) URL. Invalid links are omitted.
- specifications and equipment_arrangements: service id => array of confirmed statements.
- payment_information: ['approved' => true, 'details' => ['verified payment instruction']]. Omit until approved.
- testimonials: arrays with quote, name and approved=true. No ratings or fabricated feedback.
- photos: src, alt, caption, verified=true. The source must be an existing WebP, PNG or JPEG in public/assets/images/, referenced as /assets/images/filename.webp. Real image dimensions are read automatically.
- service images: image uses the same local path format and requires image_alt. Optional image_caption provides context. Missing/invalid files use the construction icon.
- trucks: keep model ids separate from the nine services. Optional image, image_alt and image_caption belong to the identified model only; never reuse an FVZ image as FVR90.
Gallery routes, preview and sitemap entries require at least one valid approved photo. Use only verified ONZIL images in photos.
Keep service imagery generic unless it is verified; never imply that a stock vehicle or site belongs to ONZIL.
Never add prices, rates, estimates, unverified location coverage or delivery guarantees.


## Step 7 images and metadata

Use approved, compressed WebP files in public/assets/images. In business.php,
set logo to a local /assets/images/name.webp path. Set hero_image with
hero_image_alt for the optional Home photo. Set hero_image_sources to an array of
matching local image paths at different widths; actual dimensions are read from
the files and invalid candidates are omitted. Use hero_image_caption for the
visible source/context note. Leave hero_image_sources empty for a single image.
Set share_image with share_image_alt
for a social preview (1200 x 630 pixels is a useful export size). Leave them blank
to keep the finished text/icon presentation. Never identify generic imagery as
ONZIL property. Gallery still requires verified ONZIL photographs and captions.
The server reads intrinsic dimensions; use unique filenames when replacing photos
to avoid the 30-day image cache. Aim for a hero under 200 KB and cards under 80 KB.

Basic contacts still come from .env. Public contacts, approved address, service
areas and social links feed the business schema automatically; mail credentials
and the private enquiry recipient do not. Page titles/descriptions are in the
routes function in app/helpers.php; detailed service titles/descriptions are in
app/config/service-pages.php. Primary/footer navigation is a compact subset of
the full route map; service pages are linked from Home, the existing hubs and
related services. Keep the original hub card ids so bookmarked fragments still work.
APP_URL is the origin without a path;
APP_BASE_PATH is /onzil locally or empty at a production domain root. Only set
APP_ENV=production when the final site is ready for search indexing.

## SEO phase 4 metadata and responsive images

app/services/Seo.php generates linked Organization, WebSite and WebPage data.
Each of the nine service pages also has Service and BreadcrumbList data, using
the same service names and visible breadcrumbs. The Organization type avoids
inventing a public address for LocalBusiness rich-result requirements. Only
confirmed business facts belong in the configuration; do not add offers, prices,
reviews, opening hours, map coordinates or addresses to satisfy a validator.
Error pages and failed enquiries omit this graph and remain excluded from indexing.

Production always uses https://www.onzil.co.ke at the domain root. Local/staging
keep their configured origin/base path and noindex. Host/TLS proxy settings belong
to deployment configuration, not page copy. Canonical URLs omit query parameters;
normalization redirects preserve the original enquiry/attribution query string.

CSS and JavaScript cache versions derive from file contents. A changed file gets
a new version; changing only its timestamp does not. Image URLs remain stable,
so use a new filename when replacing a published image.

For service/model images, matching filenames ending in -400.webp and -640.webp
are offered as alternatives when they exist and their dimensions can be read. The
configured original remains the larger candidate. Hero alternatives are listed
explicitly in hero_image_sources. Regenerate small derivatives after changing
sources: node tools/images/build-responsive.cjs. This optional authoring helper
uses PHP and an existing sharp installation; the deployed PHP site needs neither
Node nor sharp. It writes only responsive image files and the manifest. Review
the resulting crop/clarity and retain the original credits and permission record.

## SEO phase 5 local information

service_areas currently contains only the owner-confirmed Kisii area. This is
coverage, not a base address, county boundary or delivery radius. The shared
service-areas block appears on Home, About and Contact; footer links point to
/contact#service-areas. Keep that section id stable. Add areas only after owner
confirmation, and align relevant page copy/descriptions when coverage changes.

Public call labels use display_phone while tel links retain international format.
Changing a confirmed public number in private configuration updates labels and
Organization ContactPoint data. The ContactPoint contains public telephone,
email, Contact URL and configured coverage only; private recipients/credentials
are excluded. Rebuild any static staging export after contact/content changes.

See local-seo-reference.md before preparing external business information.
Address, hours, storefront status and profile links remain unconfirmed; retain
the current empty values rather than inferring them from Kisii coverage.

## SEO phase 6 image sizing and photography

Lazy service cards and truck photos use auto sizes with explicit layout fallbacks.
Keep auto only on images with loading=lazy. When changing column counts, padding
or breakpoints, review the fallback sizes in service-list.php and truck-hire.php,
plus the eager lead-image sizes in service-detail.php. Retain intrinsic dimensions
and descriptive alt text. Home's hero remains eager/high priority.

The existing 800px sand/ballast photo is also a Home hero candidate. All hero
candidates must depict the same image and proportions. Do not mix an unrelated
truck/site image into hero_image_sources.

Use tools/images/measure-responsive.cjs before and after changes against the
isolated local preview to compare native selections across screen densities.
Review clarity as well as byte counts. See seo-phase-6-verification.md for actual
measurements and the remaining authentic-photo needs. New FVR90/project imagery
requires confirmed identity/context, permission and factual captions before use.

## SEO phase 7 customer resource

app/pages/planning-guide.php serves /delivery-and-site-preparation. Its title and
description are in routes() in app/helpers.php. Keep these section IDs stable:
materials-list, delivery-access, truck-and-equipment, confirm-arrangements and
prepare-enquiry. Existing page links include fragments pointing to them.

Model buttons reuse the configured truck IDs with the existing Contact prefill
parameters. The WhatsApp draft contains editable prompts, not customer facts.
Keep its number derived from public configuration and retain the review-before-
sending explanation. The nine service links reuse service-summary.php.

Resource pages are omitted from the compact navigation but linked through
relevant content and the footer. Adding another resource requires route, internal
link, sitemap, PHP/Cloudflare export and browser checks. Keep guidance practical:
describe enquiry details and questions for confirmation, without inventing
capacities, prices, credentials or site/design assessments.

## SEO phase 8 analytics and privacy

Analytics configuration is separate from business content. The actual
G-WG8M5PNJ7W stream is optional, disabled by default and requires visitor opt-in.
See analytics-setup.md for activation and testing. Do not put API secrets or
customer information into the public tracker settings.

When editing contact links, retain the approved tel/WhatsApp destinations.
Model-specific WhatsApp buttons carry public service/truck enum attributes.
Tracking never reads form values, link text or WhatsApp query contents. Preserve
the event allowlist and query-free page data; new events/campaign attribution
need their own privacy review and meaningful tests. A click is not a completed
call/message, and failed enquiries must not emit a success event.

Keep the Privacy Notice consistent with actual enabled features. The choice UI
and notice are conditional; disabled staging exports still describe their actual
non-tracking behavior. Changing the scope of consent should use a new choice
storage version so an earlier choice is not silently reused for new purposes.
