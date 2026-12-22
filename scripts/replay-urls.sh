#!/usr/bin/env bash
set -euo pipefail   # exit on error, treat unset vars as errors, catch pipe failures

# Replays aguet.dev's public URL inventory (#28 decision 6) against a base URL,
# e.g. `scripts/replay-urls.sh https://aguet.test` on a restored snapshot, or
# `scripts/replay-urls.sh https://aguet.dev` after a deploy.
# Each line: path, then the expected "status Location" as one glob, the
# Location relative to the base (`-` for none). Redirects are not followed. Every
# URL is replayed; exits 1 if any differs.
#
# The old social image, still in shared links, answers a 301 to Kami's Conversion.
# Pass the site's own APP_URL, scheme included: Kami redirects to it.

BASE="${1:-}"
if [[ -z "$BASE" ]]; then
    echo "Error: pass the base URL, e.g. https://aguet.dev" >&2
    exit 1
fi
BASE="${BASE%/}"

INVENTORY='
/                                                               200 -
/en                                                             200 -
/en/                                                            301 /en
/EN                                                             301 /en
/EN/                                                            301 /en
/sitemap.xml                                                    200 -
/robots.txt                                                     200 -
/up                                                             200 -
/une-page-absente                                               404 -
/storage/media/01m5pgcpaafgk30py2pce8c412/aguet-dev-1200.webp   301 /media/*
'

FAILED=0
while read -r path expected; do
    [[ -z "$path" ]] && continue

    read -r status location < <(curl -sS --max-time 15 -o /dev/null --max-redirs 0 -w '%{http_code} %{redirect_url}\n' "$BASE$path")
    location="${location#"$BASE"}"
    got="$status ${location:--}"

    # Unquoted on the right: a glob.
    # shellcheck disable=SC2053
    if [[ "$got" == $expected ]]; then
        echo "ok    $got $path"
    else
        echo "FAIL  $path: expected $expected, got $got"
        FAILED=1
    fi
done <<< "$INVENTORY"

exit "$FAILED"
