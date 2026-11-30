# ALIFY — theme setup & editing guide

## Requirement
- WordPress 6.4+ and PHP 8.0+
- **ACF Pro** (only required plugin). The theme defines ACF groups locally; no additional field-group import is needed.

## Setup
1. Upload/clone this `alify` directory to `wp-content/themes/alify`.
2. Activate ACF Pro, then activate ALIFY.
3. Activate ALIFY. On first activation (or the next admin visit), it creates Home, collection, About, Contact, Our Process, Blog, Privacy Policy, and Terms & Conditions Pages once; the two legal Pages start as drafts for review. Home is selected as the static front page only if no front page is already configured, and Blog becomes the posts page only if none is already selected. Existing Pages with matching slugs are reused and never overwritten.
4. Review the generated Pages and their ACF fields under **Pages**. The Service Detail and Single Project draft preview templates render the same ACF-driven layouts as the live Service and Work entries. The duplicate legacy Service/Work field panels have been removed; Work retains only its required primary-category field for permalink routing. Existing Service/Work entries are migrated once from legacy values into the imported schema where the new fields are still empty; existing new-schema data is never overwritten. The front end uses square-corner styling and static responsive grids; work, industry, and testimonial sections do not use horizontal-scroll sliders.
5. Assign a nested menu to **Primary navigation** to populate the Services and Industries dropdowns. Optional footer menus can be assigned to **Footer — Explore**, **Footer — Discover**, and **Footer — Legal**; useful published-page links are provided automatically when those menu locations are empty.
6. Optionally add a custom logo at **Appearance → Customize → Site Identity**; the supplied ALIFY logos are used by default.

The theme disables Gutenberg/block editor and removes the normal page/post content editor. Create page content using ACF Pro fields rather than a builder. The page editor is intentionally not replaced by another plugin. The home page is composed in this order: video hero, client logos, services, About snapshot, featured work, process, industries, differentiators, case study, testimonials, pricing, latest posts, FAQ, and the shared video CTA. Home-specific fields (hero media, logos, stats, process, and copy) are in the Home page ACF group; featured content is drawn from the matching Work, Case Study, Testimonial, Pricing, FAQ, Industry, and Post entries. On the first administrator visit after ACF Pro is active, ALIFY also adds published demo entries to every custom content type (Services, Work, Industries, Case Studies, Testimonials, FAQs, and Pricing). Seeding is idempotent, skips matching slugs, and does not overwrite existing posts; entries created by the seed are marked as demo content, while matching existing posts are preserved. Replace sample copy, fictional client names, testimonials, and case-study results before launch. Add verified client logos and metrics in the Home page fields. Imported ACF groups from the supplied JSON are stored in `acf-json/` and cover the homepage, About, Blog, portfolio, projects, services, case studies, industries, contact, FAQ, quote/call, pricing, process, testimonials, legal, SEO, and 404 content. The ALIFY Options screen is registered for global theme fields. On the next admin visit the starter-page setup creates missing Book a Call, Get a Quote, Let’s Get Started, Portfolio, Industry Detail, Legal, Thank You, and draft content-preview pages for 404, Service Detail, Single Blog Post, Single Case Study, and Single Project; it also assigns matching templates to existing Services, Pricing, Process, Testimonials, and other related pages. In theme markup, Bootstrap classes are limited to `container`, `container-fluid`, `row`, and `col`; responsive layouts and visual styling use ALIFY-owned CSS classes.

## Shared header and footer
The shared header uses the site logo, nested Services and Industries dropdowns, an About ALIFY drawer, and a “Let’s get started” Contact link. On small screens the navigation opens as a push-style off-canvas menu. The global footer includes a CTA with an optional video uploaded in the Home page ACF group (MP4/WebM); an animated branded gradient is the fallback when no video is set. Footer Explore, Discover, and Legal menus have default links, and floating top/bottom controls appear across the site. Legal links are listed automatically after those draft Pages are published.

## Collection pages and clean URL map
The theme creates these WordPress Pages on first activation (or on the next admin visit); existing Pages with the same slugs are reused. The matching `page-{slug}.php` templates load automatically, and each Page owns its root URL. The setup is idempotent and does not overwrite existing Page content. Do not create child Pages beneath these collection pages.

| WordPress Page | Page URL | ACF collection shown | Single entry URL | Taxonomy URL base |
| --- | --- | --- | --- | --- |
| Services | `/services/` | Service CPT | `/services/{service}/` | — |
| Work | `/work/` | Work CPT | `/work/{primary-category}/{work}/` | `/work-category/{term}/`, `/work-tag/{term}/` |
| Industries | `/industries/` | Industry CPT | `/industries/{primary-type}/{industry}/` | `/industry-type/{term}/` |
| Case Studies | `/case-studies/` | Case Study CPT | `/case-studies/{primary-category}/{case-study}/` | `/case-study-category/{term}/` |
| Testimonials | `/testimonials/` | Testimonial CPT | **No single URL** | — |
| FAQs | `/faqs/` | FAQ CPT | **No single URL** | — |
| Pricing | `/pricing/` | Pricing CPT | **No single URL** | — |
| About | `/about/` | ACF-managed ALIFY story | — | — |
| Contact | `/contact/` | ACF details + native inquiry form | — | — |
| Our Process | `/process/` | ACF-managed project steps | — | — |
| Blog | `/blog/` | WordPress posts index | WordPress post permalink settings | — |
| Privacy Policy | `/privacy-policy/` | Legal Page, created as a draft | — | — |
| Terms & Conditions | `/terms-conditions/` | Legal Page, created as a draft | — | — |

All four public single CPTs have `has_archive` disabled so the static Page owns the collection root. Work, Industry, and Case Study entries include their ACF Pro **Primary category/type — URL segment** in the permalink; choosing it also associates that term with the entry. Taxonomies keep their own distinct archive roots. Testimonials, FAQs, and Pricing have rewrite rules, public single queries, and archive routes disabled; their entries appear only on their corresponding collection page. After deploying or changing these routes, save **Settings → Permalinks** once if WordPress has stale rewrite rules.

## Homepage fields
The **ALIFY — Home page** group is registered in `inc/acf-fields.php` and only appears on the page selected as the static front page.
- **Hero:** eyebrow, heading, intro, CTA label/URL, optional visual
- **Services:** section title/intro and repeatable service cards (number, title, description)
- **About:** kicker, heading, WYSIWYG text, optional image
- **Contact CTA:** heading, intro, email address (opens the visitor's email client)
- **Global footer CTA:** heading, copy, contact link, optional locally uploaded MP4/WebM video; a branded animated gradient is used until a video is selected.
- **Other pages:** eyebrow, intro, and body are managed through the ALIFY — Page content fields
- **Posts:** introduction and article body are managed through ALIFY — Article content; archive cards use the ACF intro/body as excerpts

Templates supply polished starter copy if a field is empty. The About page has editable image and repeatable About details; Contact has editable contact details and a native, nonce-protected inquiry form delivered through `wp_mail()`; Our Process has repeatable editable steps. Blog uses the WordPress posts index and article ACF fields. The Privacy Policy and Terms & Conditions Pages are intentionally created as drafts so the site owner can add accurate, jurisdiction-specific legal copy before publishing. To keep the design easy to evolve, homepage sections live in their own files under `template-parts/sections/`; page listings and single-entry layouts are separated under `template-parts/collections/` and `template-parts/singles/`. Styles are split by component in `assets/css/`.

## Brand assets, tokens, and code organization
- Brand logos are in `assets/images/logo/`: `dark-logo.png` is used on light surfaces and in the footer, `sticky-logo.png` replaces it after scrolling, and `light-logo.png` appears on the dark contact panel.
- The supplied PNG favicons are in `assets/favicons/` and are linked from `wp_head` automatically.
- Brand colors are CSS custom properties in `assets/css/base.css`: `--color-primary` (#7D39EB), `--color-accent` (#C6FF33), `--color-navy` (#0F3473), `--color-black` (#000000), and `--color-white` (#FFFFFF). Font family tokens (`--font-manrope`, `--font-montserrat`, `--font-poppins`) are defined there too.
- CSS is separated into `components/`, `sections/` (one file per homepage section), and `pages/`. JavaScript is split into `core/`, `sections/`, and page-specific files; scripts load only where needed.

## Local libraries, icons, and typography
Bootstrap CSS, GSAP core, the Phosphor Regular icon font, and Manrope / Montserrat / Poppins in WOFF and WOFF2 formats are in `assets/vendor/`. Phosphor is used for interface arrows, disclosure controls, quote/check marks, and action icons; the icon font and stylesheet are served locally. No CDN calls are made. Vendor versions and license pointers are documented in `assets/vendor/README.txt`; retain their license notices when redistributing.
