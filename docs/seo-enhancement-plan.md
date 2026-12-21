# ONZIL SEO and truck hire enhancement roadmap

Updated: 22 November 2026

This is the incremental enhancement plan for the existing repository, separate
from the original website build phases in ONZIL_Implementation_Plan.md.
Phase 9 hosted acceptance is the current checkpoint. The owner selected direct
upload to the Truehost production host and reported extracting the staging ZIP.
The owner corrected the initial dev configuration, and 393 hosted HTTP checks
passed across all seventeen pages and forty-three assets. The owner then uploaded
the cookie correction; it passed 25 targeted HTTP and 33 hosted browser checks.
See seo-production-acceptance.md.
The original package passed 4,184 local checks. Basic live GA4 receipt is confirmed
by the owner's screenshot showing two active users from Kenya. Named-event
account checks, Google Ads/campaign attribution and Search Console remain pending.
The site has seventeen routes.
All nine service pages and existing URLs remain available. Authentic FVR90/project photos are still
unconfirmed. External listings have not been changed; public address, hours and
Business Profile details still require confirmation.
Working email delivery remains a production acceptance gate.
The owner performed the direct upload. The assistant has not uploaded or changed
the hosting configuration; the owner applied production settings. The hosted
analytics patch is verified. Basic Google-account receipt is confirmed; mail
delivery and named-event receipt checks remain pending.

## Factual basis

- The supplied campaign names Isuzu FVZ and Isuzu FVR90 tipper truck hire.
- The project owner approved 0727 312507 and the canonical origin
  https://www.onzil.co.ke/ in the current request.
- The project owner confirmed **Kisii area** in this chat on 22 November 2026.
  No 65 km radius, additional town/county, office, yard, map or hours were confirmed.
- The public website currently displays info@onzil.co.ke; the public local/sample
  email now matches that observed value. Private enquiry recipients and mail
  credentials were not changed.
- Original repository stock photographs retain their existing credits. The owner
  supplied six images and confirmed they are originals on 22 November 2026. Five
  relevant images were integrated in phase 2 with neutral illustrative captions, including a
  visually identified FVZ. No supplied photo confirms an FVR90. Project/fleet
  ownership is not inferred from the images; the optional verified Gallery stays hidden.
  Phase 3 selected existing brick/mixer close-ups where more suitable, as approved
  by the owner. All supplied source files and derivatives remain available.
- All nine original service IDs and all existing routes must remain available.
- Prices, specifications, capacities, operator/fuel terms, credentials and
  guaranteed availability require confirmation before publication.

The pre-existing, untracked seo-business-information.md draft was left untouched.
The confirmations above supersede its pending phone/area notes for this work.

## Reviewable increments

| Phase | Work | Current status |
| --- | --- | --- |
| 1 | Truck hire landing page, FVZ/FVR90 descriptions, model enquiries, internal links and contact alignment | Implemented locally; verified; ready for review. See seo-phase-1-verification.md. |
| 2 | Homepage SEO title, description, primary heading and useful service copy using confirmed Kisii area coverage | Implemented locally and verified, including responsive supplied imagery. See seo-phase-2-verification.md. |
| 3 | Dedicated pages for all nine services with distinct useful content, related links and enquiries | Implemented locally and verified. Eight new pages plus the existing truck hire page; old hubs and fragments retained. See seo-phase-3-verification.md. |
| 4 | Audit sitemap, robots, canonicals, host/trailing-slash redirects, structured data and performance | Implemented locally; 3,313 checks passed. See seo-phase-4-verification.md. Actual production TLS, proxy and static-asset host rules remain release checks; the live site is unchanged. |
| 5 | Local SEO and consistent contacts using confirmed locations only | Website changes implemented locally; 3,380 checks passed. See seo-phase-5-verification.md and local-seo-reference.md. Public address, hours, map/profile and wider coverage remain unconfirmed; no external listing edited. |
| 6 | Image optimization and authentic business photography | Available-image improvements implemented locally: nine 640px variants, accurate browser sizing, source/credit review, 3,380 regression checks and 92 image observations per before/after pass. See seo-phase-6-verification.md. FVR90 and verified project photography remain outstanding. |
| 7 | Useful customer resources, starting with transport/site preparation questions | Implemented locally: /delivery-and-site-preparation, contextual/footer links, editable WhatsApp prompts and model enquiries. 3,599 checks passed; see seo-phase-7-verification.md. No unconfirmed specifications, prices or engineering advice presented as fact. |
| 8 | Measurement and campaign attribution | GA4 G-WG8M5PNJ7W is live with opt-in controls and verified cookie behavior. Owner screenshot confirms basic receipt: two active users from Kenya. Named-event account checks, paid attribution/Ads conversions and Search Console remain pending. See analytics-setup.md and seo-production-acceptance.md; no fake IDs or enquiry successes. |
| 9 | Deployment and acceptance checks | Owner uploaded directly, corrected production settings and applied the analytics cookie patch. Original hosted HTTP checks: 393 passed. Uploaded patch: 25 targeted HTTP and 33 hosted browser checks passed. Basic GA4 receipt is confirmed by owner evidence; mail delivery and named-event account checks remain pending. See seo-production-acceptance.md. |

## Deployment conditions

Keep local/staging excluded from indexing. For reviewed production deployment,
retain the host's private configuration and set APP_ENV=production,
APP_URL=https://www.onzil.co.ke and APP_BASE_PATH empty. Use +254727312507 for
the public phone and WhatsApp. Verify canonicals, sitemap, robots and host redirects
together on the actual host; do not copy the development .env over production.
Production code enforces the approved HTTPS/www canonical origin and an empty
base path. Leave APP_TRUSTED_PROXY_IPS blank unless the host's actual TLS proxy
addresses are confirmed. The PHP redirect policy covers known page routes,
robots and sitemap; verify HTTPS/host rules for static assets at the hosting edge.

The Cloudflare exporter remains a staging-only, noindex build with its own preview
origin; it is not the production deployment mechanism for onzil.co.ke.

Existing email submission deliberately returns a delivery failure in both PHP and
Cloudflare. Model prefilling does not implement email delivery. Resolve and verify
mail acceptance and abuse protection as a separate reviewed change before claiming
working enquiry delivery or tracking successful form submissions. Call and WhatsApp
links can be checked without placing calls or sending messages.
