# ALIFY — theme setup & editing guide

## Requirement
- WordPress 6.4+ and PHP 8.0+
- **ACF Pro** (only required plugin). The theme defines ACF groups locally; no additional field-group import is needed.

## Setup
1. Upload/clone this `alify` directory to `wp-content/themes/alify`.
2. Activate ACF Pro, then activate ALIFY.
3. Create a Home page; choose **Settings → Reading → A static page → Home**. ACF home fields appear on the Home page edit screen.
4. Add and assign a navigation menu at **Appearance → Menus → Primary navigation**. Add a footer menu if needed.
5. Optionally add a brand logo at **Appearance → Customize → Site Identity**.

The theme disables Gutenberg/block editor and removes the normal page/post content editor. Create page content using ACF Pro fields rather than a builder. The page editor is intentionally not replaced by another plugin.

## Homepage fields
The **ALIFY — Home page** group is registered in `inc/acf-fields.php` and only appears on the page selected as the static front page.
- **Hero:** eyebrow, heading, intro, CTA label/URL, optional visual
- **Services:** section title/intro and repeatable service cards (number, title, description)
- **About:** kicker, heading, WYSIWYG text, optional image
- **Contact CTA:** heading, intro, email address (opens the visitor's email client)
- **Other pages:** eyebrow, intro, and body are managed through the ALIFY — Page content fields
- **Posts:** introduction and article body are managed through ALIFY — Article content; archive cards use the ACF intro/body as excerpts

Templates supply polished starter copy if a field is empty. To keep the design easy to evolve, sections live in their own files under `template-parts/sections/` and the related presentation rules in `assets/css/theme.css`.

## Local libraries and typography
Bootstrap CSS/JS, GSAP core, and Manrope / Montserrat / Poppins in WOFF and WOFF2 formats are in `assets/vendor/`. No CDN calls are made. Vendor versions and license pointers are documented in `assets/vendor/README.txt`; retain their license notices when redistributing.
