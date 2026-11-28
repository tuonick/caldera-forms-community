#!/usr/bin/env bash
# Remove development clutter from vendor/ (tests, CI files, CLI binaries...).
# Safe to re-run after every `composer install` / `composer update`.
# Usage (from anywhere): bash tools/bin/clean-vendor.sh  (cleans the plugin vendor/)
set -e
cd "$(dirname "$0")/../.."
[ -d vendor ] || { echo "vendor/ not found"; exit 1; }

# Directories
find vendor -type d \( -iname tests -o -iname test -o -name .github -o -name .circleci -o -name .idea -o -name .vscode -o -name bin \) \
  -not -path "vendor/composer/*" -prune -exec rm -rf {} +

# Files
find vendor -type f \( -name Makefile -o -name 'phpunit.xml*' -o -name .editorconfig -o -name .gitignore -o -name .gitattributes \
  -o -name '.phpcs.xml*' -o -name phpcs.xml* -o -name .travis.yml -o -name .scrutinizer.yml -o -name .styleci.yml \
  -o -name 'psalm*.xml*' -o -name 'phpstan*.neon*' -o -name .php_cs -o -name '.php-cs-fixer*' -o -name 'CONTRIBUTING*' \) \
  -not -path "vendor/composer/*" -delete

# Abandoned-package leftover
rm -f vendor/mossadal/math-parser/src/Tester.php

# Composer CLI proxy binaries (carbon, ...)
rm -rf vendor/bin
echo "vendor cleaned."
