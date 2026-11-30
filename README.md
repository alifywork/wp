# ALIFY WordPress theme

An original, mobile-first WordPress theme for ALIFY. Built as a lightweight bespoke theme, not as a page-builder project.

## Stack
- WordPress theme templates with separated PHP modules and section partials
- ACF Pro local field groups for homepage, collection pages, and custom content types
- Local Bootstrap 5.3.9, GSAP 3.15.1, Phosphor Icons, and Manrope / Montserrat / Poppins WOFF + WOFF2 files
- Brand logos and favicons provided locally in `assets/images/logo/` and `assets/favicons/`
- Modular CSS by component, page, and homepage section; JavaScript split into core, section, and page modules
- No external CDN requests and no build step

## Install
1. Copy `wp-content/themes/alify` into a WordPress installation's `wp-content/themes/` directory.
2. Install and activate **ACF Pro** (the only required plugin).
3. Activate **ALIFY** under Appearance → Themes.
4. Activate ALIFY. It automatically creates the Home, collection, About, Contact, Our Process, Blog, Privacy Policy, and Terms & Conditions Pages; the legal Pages start as drafts for review. Home becomes the static homepage if no front page is already configured, and Blog is assigned as the posts page only if none is set. Existing matching Pages are reused without overwriting their content.
5. Review the generated Pages and ACF fields. Save **Settings → Permalinks** once after deployment.
6. Assign a nested menu to Primary navigation for the Services and Industries dropdowns; optional categorized footer menus are available. Add a custom logo if desired. Review and write accurate content for the Privacy Policy and Terms & Conditions draft Pages before publishing them.

The theme disables the block editor and removes the standard page/post content editor, as page content is managed through ACF Pro fields. ACF field groups are registered in `inc/acf-fields.php`; the homepage layout and sections are each in their own template part.

## Structure
- `inc/` theme setup, assets, helper functions, ACF definitions
- `template-parts/sections/` independent homepage sections
- `assets/css/`, `assets/js/`, `assets/images/` custom styles, behavior, illustrations
- `assets/vendor/` local framework, animation library, fonts, and licenses

## Notes
This checkout contains the theme source, not a WordPress installation. The theme therefore cannot be activated or visually previewed here until installed in WordPress with ACF Pro enabled. See `wp-content/themes/alify/README.md` for the full ACF field guide.
