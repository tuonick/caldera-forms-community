# Caldera Forms Community

A community fork of [Caldera Forms](https://github.com/CalderaWP/Caldera-Forms) 1.9.x, the drag-and-drop responsive form builder for WordPress. It is maintained so existing Caldera Forms sites keep working on **PHP 8.4+** and current WordPress (6.0 or later, **tested up to WordPress 7.1.5**).

> **Not affiliated with, nor endorsed by, CalderaWP LLC or the current owners of the Caldera Forms brand.**
> The original plugin is no longer developed. "Caldera Forms" is used here only to describe what this fork is based on.

## Status

- Drop-in replacement for the original plugin. It uses the same database tables, forms, entries, shortcodes (`[caldera_form]`, `[caldera_form_modal]`…) and text domain (`caldera-forms`).
- It requires **PHP 8.4** and **WordPress 6.0** or later.
- `Update URI: false` is set in the plugin header, so WordPress never overwrites this fork with a plugin of the same slug from WordPress.org.
- Caldera Forms Pro (the hosted service) and its remote logging are not maintained here.

## Installation

1. Back up the site (files and database).
2. Download a release archive, or `git archive` this repository. Release archives leave out `tools/` and the git files, as set in `.gitattributes`.
3. Replace the contents of `wp-content/plugins/caldera-forms/` with the archive contents. Keep the folder name `caldera-forms`, so the active plugin and the add-ons still find it.

**Do not upload `tools/` to a site.** It holds maintenance scripts only.

## What changed

See [CHANGES.md](CHANGES.md). The first commit of this repository is the untouched upstream Caldera Forms 1.9.7, so `git diff <first-commit> HEAD` shows every change.

## Maintenance

The bundled Composer packages are abandoned upstream and patched in `vendor/`. To reapply the patches after `composer install`, see [tools/patches/README.md](tools/patches/README.md).

## License

GPL-2.0-or-later, the same as the original. See [LICENSE](LICENSE).

- Original code: Copyright CalderaWP LLC and the Caldera Forms contributors.
- Changes in this fork: Copyright their respective contributors, under the same license.
- Bundled libraries keep their own licenses (MIT, GPL-2.0, LGPL-3.0). All of them are compatible with GPL-2.0-or-later distribution.
