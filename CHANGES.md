# Changes from Caldera Forms 1.9.7

This file is a summary. The repository history holds the exact changes: the first commit is the untouched upstream 1.9.7 code.

## 2.0.0 (Caldera Forms Community)

### Compatibility
- Own slug and text domain: `caldera-forms-community` (installed in `wp-content/plugins/caldera-forms-community/`). Translation files renamed to `languages/caldera-forms-community-*.po|mo`, and a `Domain Path: /languages` header added so that WordPress actually loads these bundled translations (before, they were not found). Forms, entries, settings, shortcodes, hooks and admin pages are unchanged.
- Requires PHP 8.4+ and WordPress 6.2+. The plugin refuses to load on older versions and shows an admin notice.
- Fixed PHP 8.1 – 8.4 deprecations and warnings across the plugin. Code comments mark these fixes with `PHP84-FIX`. They include:
  - `null` passed to string functions (`preg_replace`, `str_replace`) in `classes/sanitize.php` and `classes/magic/doer.php`;
  - undefined array keys or variables (`classes/entry/entries.php`, `classes/field/util.php`, `fields/radio/field.php`, `classes/core.php`);
  - `array_sum()` on non-numeric strings in conditional logic (`classes/core.php`);
  - removed functions such as `money_format()`.
- Bundled Composer packages:
  - upgraded where possible (`nesbot/carbon`, `symfony/*`, `pimple/pimple`…);
  - abandoned packages patched (see `tools/patches/`);
  - development files removed from `vendor/`;
  - `monolog` and `wonolog` removed (CF Pro remote logging is inert).

### Fixes
- Background jobs (`cf2/Jobs`): a cron worker that does not stay locked when a job throws (`Queue`, `Cron`).
- Input sanitising, escaping and prepared SQL queries hardened in many admin and front-end files (WordPress Coding Standards and Plugin Check).
- Plugin Check cleanup: `%i` placeholders in the `[cf_entries]` queries (now requires WordPress 6.2+), the shortcode's CSS/JS moved to `assets/css/cf-entries-shortcode.css` and `assets/js/cf-entries-shortcode.js`, direct-access guards on PHP templates, justified `phpcs:ignore` on public legacy constants, readme contributors and license header.
- `[cf_entries]`: several shortcodes on the same page each send their own form ID and form-bound nonce to the "View" modal (read from the table container).

### Added
- `[cf_entries form_id="…"]` shortcode (`classes/shortcode/entries.php`), written for this fork. It shows a lightweight, front-end table of a form's entries: only a few chosen fields, without the technical columns of the admin entries list (submission date, entry ID…). A "View" button opens a modal with the entry's values, loaded via AJAX. The modal request is bound to the displayed form by its nonce, so it cannot read entries of other forms.
  - The table columns currently use fixed field slugs: `first_name`, `last_name`, `dpart`, `arme`, `discipline`.
  - It was first used as a standalone site plugin, "Caldera Entries Shortcode (table + modal)". If that plugin is still active, it keeps precedence and an admin notice asks to remove it.

### Branding
- Renamed **Caldera Forms Community**. Upstream URLs and the GitHub updater header are removed, and `Update URI: false` is added.
