# Editing the content
Basic contacts stay in .env. Remaining business content is in app/config/business.php.

- services: keep stable ids; edit descriptions and applications (arrays of short strings).
- faqs: question/answer pairs shared by Home preview and FAQs.
- service_areas, business_hours: arrays of non-empty display strings. Supply only confirmed details.
- address, yard_location: confirmed text. map_url: HTTP(S) map link, shown only with a supplied address or yard location. This build uses a map link; map_embed_url is reserved and does not load a third-party embed.
- social_links: label => HTTP(S) URL. Invalid links are omitted.
- specifications and equipment_arrangements: service id => array of confirmed statements.
- payment_information: ['approved' => true, 'details' => ['verified payment instruction']]. Omit until approved.
- testimonials: arrays with quote, name and approved=true. No ratings or fabricated feedback.
- photos: src, alt, caption, verified=true. The source must be an existing WebP, PNG or JPEG in public/assets/images/, referenced as /assets/images/filename.webp. Real image dimensions are read automatically.
- service images: image uses the same local path format and requires image_alt. Missing/invalid files use the construction icon.
Gallery routes, preview and sitemap entries require at least one valid approved photo. Use only verified ONZIL images in photos.
Keep service imagery generic unless it is verified; never imply that a stock vehicle or site belongs to ONZIL.
Never add prices, rates, estimates, unverified location coverage or delivery guarantees.


## Step 7 images and metadata

Use approved, compressed WebP files in public/assets/images. In business.php,
set logo to a local /assets/images/name.webp path. Set hero_image with
hero_image_alt for the optional Home photo, and share_image with share_image_alt
for a social preview (1200 x 630 pixels is a useful export size). Leave them blank
to keep the finished text/icon presentation. Never identify generic imagery as
ONZIL property. Gallery still requires verified ONZIL photographs and captions.
The server reads intrinsic dimensions; use unique filenames when replacing photos
to avoid the 30-day image cache. Aim for a hero under 200 KB and cards under 80 KB.

Basic contacts still come from .env. Public contacts, approved address, service
areas and social links feed the business schema automatically; mail credentials
and the private enquiry recipient do not. Page titles/descriptions are in the
routes function in app/helpers.php. APP_URL is the origin without a path;
APP_BASE_PATH is /onzil locally or empty at a production domain root. Only set
APP_ENV=production when the final site is ready for search indexing.
