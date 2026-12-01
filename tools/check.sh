#!/bin/sh
# Checks the extension sources: PHP syntax, the php-cs-fixer rules of OpenCart and PHPStan against an OpenCart release.
#
#   OPENCART_DIR=/path/to/opencart-4.1.0.4 tools/check.sh
#
# OPENCART_DIR is the unpacked release zip from github.com/opencart/opencart/releases: it ships .php-cs-fixer.php,
# tools/php-cs-fixer.phar, tools/phpstan.phar and the PHPStan extension of OpenCart in tools/phpstan/.
set -eu

cd "$(dirname "$0")/.."

if [ -z "${OPENCART_DIR:-}" ] || [ ! -f "$OPENCART_DIR/tools/phpstan.phar" ]; then
  echo "Set OPENCART_DIR to an unpacked OpenCart 4.1 release (with tools/phpstan.phar)." >&2
  exit 1
fi

echo "== php -l"
LINT="$(find easyweek_booking -name '*.php' -exec php -l {} \; | grep -v -e '^No syntax errors detected' -e '^$' || true)"
if [ -n "$LINT" ]; then
  printf '%s\n' "$LINT"
  exit 1
fi
echo "no syntax errors"

echo "== php-cs-fixer with the rules of OpenCart (dry run)"
# The phar of the release refuses PHP versions newer than it knows; the rules do not depend on it.
PHP_CS_FIXER_IGNORE_ENV=1 php "$OPENCART_DIR/tools/php-cs-fixer.phar" fix --dry-run --diff --using-cache=no \
  --config="$OPENCART_DIR/.php-cs-fixer.php" --path-mode=override easyweek_booking

echo "== PHPStan"
php "$OPENCART_DIR/tools/phpstan.phar" analyse --no-progress --memory-limit=1G -c tools/phpstan.neon -a tools/phpstan-bootstrap.php

echo "== no long dashes in texts"
if grep -rn -e '—' -e '–' -e '―' README.md AGENTS.md catalog easyweek_booking; then
  exit 1
fi
echo "none"
