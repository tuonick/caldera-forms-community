# Vendor patches (PHP 8.4 compatibility)

Several bundled Composer packages are abandoned and trigger PHP 8.1-8.4 deprecations. They were patched
directly in `vendor/`. Each patch is a unified diff, paths relative to the plugin root (`a/vendor/...`).

| Patch | Package | Why |
|---|---|---|
| `caldera-containers-php8.patch` | calderawp/caldera-containers 0.2.0 | `#[\ReturnTypeWillChange]` on `jsonSerialize` and `offset*` (internal interfaces return types) |
| `caldera-forms-query-php8.patch` | calderawp/caldera-forms-query 0.3.2 | implicitly nullable parameters (`Type $x = null` -> `?Type $x = null`) |
| `nilportugues-sql-query-builder-php8.patch` | nilportugues/sql-query-builder 1.8.0 | implicitly nullable parameters |
| `mossadal-math-parser-php8.patch` | mossadal/math-parser v1.3.16 | `${var}` string interpolation -> `{$var}` (deprecated 8.2) |

Everything else (sendgrid lib in `classes/email/sendgrid`, plugin classes) is patched in the plugin sources, not in vendor.

## Reapply after `composer install` / `composer update`

From the plugin root:

    for p in tools/patches/*.patch; do patch -p1 < "$p"; done
    bash tools/bin/clean-vendor.sh

Check without applying: `patch -p1 --dry-run < tools/patches/xxx.patch`. If a patch is already applied, patch reports
"Reversed (or previously applied) patch detected": answer no / use `-N`. If a package was upgraded and hunks fail,
the upstream may already be fixed; re-check with `php -l` and the load checker.

## clean-vendor script

`bin/clean-vendor.sh` removes dev clutter from `vendor/`: `tests/`, `Tests/`, `.github/`, `.circleci`, `bin/` folders and `vendor/bin`
(carbon CLI), `Makefile`, `phpunit.xml*`, `.editorconfig`, `.gitignore`, `.phpcs.xml`, `vendor/mossadal/math-parser/src/Tester.php`...
Re-run it after each composer install. Patches were generated against a vendor tree cleaned with the same script.

## Composer notes

* `inpsyde/wonolog`, `monolog/monolog`, `composer/installers` and `psr/log` (only needed by them) were removed.
  CF Pro remote logging (Monolog handler) is therefore inert; code guards with `function_exists` / `class_exists`.
* `calderawp/caldera-containers` 0.2.0 declares `php ^5.6|^7.0`; composer needs `--ignore-platform-req=php`
  to resolve it, although it works on PHP 8.4 once patched.

> `tools/` is excluded from release archives (`.gitattributes` export-ignore): Plugin Check forbids shipping scripts. Do not upload it to a site. Run the commands above from the plugin root.
