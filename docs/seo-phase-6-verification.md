# Phase 6: image optimization and photography review

Date: 22 November 2026 (Africa/Nairobi)

Status: available-image improvements implemented locally and ready for review.
No commit, push, remote preview or production deployment was performed. Authentic
FVR90 and project-specific photography remain unconfirmed; no replacement photo
or business ownership claim was invented.

## Audit and changes

The supplied folder still contains the same six JPEGs reviewed in phase 2.
The owner's publication permission remains recorded in photo-sources.md.
There is no newly supplied, confirmed FVR90 photograph. The approved mix of supplied
and existing licensed images remains in place, including the brick/mixer close-ups.

The existing assets were already WebP with useful alt text, intrinsic dimensions,
responsive 400px alternatives and appropriate native loading. The remaining
opportunities were measurable: service images jumped from 400px directly to 800px,
and some sizes declarations overstated card widths, especially three-column
cards and the two-column truck layout at tablet widths.

- Added nine proportional 640px WebP service/model variants, without enlargement
  or scene changes. Originals, full-size images and older asset URLs remain intact.
- Extended responsive_image_srcset to offer validated 400/640/full-size candidates.
  The browser still chooses based on actual dimensions and screen density.
- Lazy card/truck photos now use sizes=auto with explicit fallback sizes matching
  their current layouts. Eager service lead photos have corrected fallback widths.
  No JavaScript is needed for image sizing. Home retains eager/high-priority loading;
  lazy images do not receive high priority.
- Added the existing 800px sand/ballast image as a homepage hero candidate. It is
  the same supplied photograph, so this fills the 640-to-960 gap without creating
  a duplicate bitmap.
- Removed the illustrative delivery photo's place name from its alt text, keeping
  the useful description of trucks at a construction site. Original photographer
  credits/source locations remain in the public credits and source record.
- Updated the repeatable image builder and expanded responsive-image-manifest.json
  to nineteen derivative records. Added measure-responsive.cjs for read-only local
  browser comparisons, using installed tools and loopback-only URLs.

All nine services, sixteen routes, phone 0727 312507, www canonicals, enquiries,
image captions and credits are preserved. The Gallery remains conditional and
hidden because verified project/fleet context has not been supplied. The FVZ
image is used only for FVZ/transport; FVR90 remains text-only.

## Actual measurements

Each scenario used a fresh Edge browser context. All page images were scrolled
into view and decoded through native loading. Figures below total selected image
file bytes for that page, rather than claiming initial network bytes or load time.

| Scenario | Before | After | Reduction |
| --- | ---: | ---: | ---: |
| Materials page, 1440px/DPR 1, nine images | 579,290 | 270,940 | 53.2% |
| Materials page, 390px/DPR 2, nine images | 579,290 | 307,650 | 46.9% |
| Transport page, 768px/DPR 2, four images | 235,624 | 122,994 | 47.8% |
| Truck page, 390px/DPR 2, FVZ image | 53,674 | 30,500 | 43.2% |
| Home, 390px/DPR 2, hero image | 137,868 | 102,332 | 25.8% |

The 390px/DPR 1 selections remain unchanged, including the 22,480-byte homepage
hero. Across all 92 before/after observations, none selected a larger file.
Every selected image provides at least the required display pixels for the
tested density, capped at the available original resolution.

The nine new variants total 307,650 bytes versus 579,290 for their full-size
sources. These are alternatives; visitors do not download every candidate.
The ten existing 400px variants retain their previous sizes. No source original
or full-size asset was rewritten.

Raw selections and comparisons: seo-phase-6-image-performance.json.
Original/output hashes, dimensions and sizes: responsive-image-manifest.json.
This is local measurement, not production speed or field Core Web Vitals.

## Verification

| Suite | Passing assertions |
| --- | ---: |
| PHP foundation | 33 |
| PHP content | 28 |
| PHP enquiry validation | 66 |
| Client enquiry/parity with DOM test doubles | 54 |
| Rendered SEO/accessibility | 350 |
| PHP CGI requests, links and enquiries | 1,417 |
| Technical SEO policy/graph/content-hash checks | 224 |
| Rebuilt Cloudflare preview/Worker contract | 221 |
| Edge browser checks against isolated Apache | 678 |
| Real isolated Apache HTTP/header/compression checks | 309 |
| **Regression total** | **3,380** |

Additional image verification:

- 92 selections before and 92 after: Home, the two hubs and all nine service pages
  at 390px/DPR 1, 390px/DPR 2, 768px/DPR 2 and 1440px/DPR 1. All images decoded
  and had non-empty descriptive alt text.
- Verified all nineteen derivative source/output hashes, byte counts, dimensions,
  preserved proportions, no enlargement and absence of EXIF/IPTC/XMP data.
- Checked available pixel resolution and no larger file selections in all 92
  after samples. All nineteen derivative hashes also match the static export.
- PHP syntax (40 files), image-tool JavaScript syntax and git diff --check passed.
- Inspected the new FVZ/brick variants and desktop Materials/mobile Truck page
  captures. The images remain clear in the existing layouts and model context.
  Screenshots are under output/playwright/phase6-materials-desktop.png and
  phase6-trucks-mobile.png, ignored by Git.

CSS/JS remains 32,103 bytes; largest rendered HTML is 27,538 bytes. The static
export retains sixteen pages, nine service-prefilled forms and two model forms.
No real enquiry, call or WhatsApp message was sent. Temporary local preview
listeners were stopped after review.

## Repeating the image checks

Use the existing optional sharp/Playwright packages and Edge; production PHP
needs none of these authoring dependencies. No package was installed.

1. Start tools/apache/prepare-seo-preview.ps1 -Serve in a separate terminal.
2. Before a proposed image change, run node tools/images/measure-responsive.cjs before.
   This saves the baseline under ignored output/playwright/.
3. After editing sources/configuration, run node tools/images/build-responsive.cjs.
4. Run node tools/images/measure-responsive.cjs after. This writes the current
   report under docs/ and includes comparisons when the baseline exists.
5. Inspect clarity, credits and page layouts, run the regression checks, then stop
   the owned preview. Do not deploy as part of measurement.

Image use follows [Google's image guidance](https://developers.google.com/search/docs/appearance/google-images).
The lazy auto sizes plus fallbacks follow the
[HTML image element reference](https://developer.mozilla.org/en-US/docs/Web/HTML/Reference/Elements/img).
Loading priority follows [web.dev LCP guidance](https://web.dev/articles/optimize-lcp/).
Existing HTML image sources are discoverable without JavaScript; no separate
image sitemap or unconfirmed ownership metadata was introduced.

## Photography still needed

| Intended use | Current evidence |
| --- | --- |
| FVZ model section | Supplied image visibly identifies FVZ; illustrative caption retained |
| FVR90 model section | No confirmed FVR90 image; retain text until an identified photo is available |
| ONZIL project/fleet Gallery | No confirmed project/vehicle context and approved factual captions supplied |
| General service illustrations | Existing approved/credited images retained |

For later authentic photography, retain a clear original, identify the actual
model/service or project, record publication permission and supply a factual
caption. Photograph model badges separately if needed for identification.
Do not infer payload, ownership, project location or service coverage from a
picture. The supplied event photograph remains unused.

Existing email delivery and reviewed deployment requirements remain unchanged.
Next increment: phase 7, useful customer resources and site preparation guidance.
