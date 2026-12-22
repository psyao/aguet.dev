#!/usr/bin/env bash
set -euo pipefail   # exit on error, treat unset vars as errors, catch pipe failures

PHP_BIN="${1:-/opt/php8.5/bin/php}"
COMPOSER_BIN="$(dirname "$PHP_BIN")/composer2.phar"
APP_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"

if [[ "$PHP_BIN" != /* ]]; then
    echo "Error: PHP_BIN must be an absolute path (got: $PHP_BIN)" >&2
    exit 1
fi

cd "$APP_DIR"

mkdir -p storage/framework/{cache/data,sessions,views}
mkdir -p bootstrap/cache

# Install dependencies BEFORE entering maintenance mode to keep downtime minimal.
$PHP_BIN "$COMPOSER_BIN" install --no-dev --no-interaction --no-progress --prefer-dist --optimize-autoloader

$PHP_BIN artisan down

# From here on, bring the site back up on exit — success OR failure — so a broken
# step never strands the site in maintenance mode.
trap '$PHP_BIN artisan up || true' EXIT

$PHP_BIN artisan storage:link --force

# Migrates, publishes Kami's assets, checks the content model against the database
# and makes a new Content version, which makes every page-cached page stale.
$PHP_BIN artisan kami:install --no-interaction

$PHP_BIN artisan kami:media:warm
$PHP_BIN artisan optimize   # config, routes, views and events, plus filament:optimize

# The EXIT trap runs `artisan up` here.
