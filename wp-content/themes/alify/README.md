# ALIFY — backend/content shell

The custom visual front end has been cleared at the user's request. The active theme now emits only minimal, unstyled WordPress document output so the site can be rebuilt from a clean slate.

## Preserved
- All 25 local ACF JSON groups in `acf-json/` and the page template filenames/headers that those groups target.
- CPTs, taxonomies, permalink routing, ACF Options page, legacy-content migration, starter-page setup, and demo-content setup.
- WordPress admin theme support and the current content database; no site posts or ACF field data have been deleted.

## Front-end reset
- Front-page template is intentionally blank.
- Other page/single/archive templates only emit basic document content without the former branded layout.
- Visual assets, stylesheets, scripts, and component templates were removed.
- This is a temporary clean slate, not a finished public website.

Activate ACF Pro to manage the retained fields. A new design can now be built independently without changing the existing content model.
