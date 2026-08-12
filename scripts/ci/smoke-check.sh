#!/usr/bin/env bash
# Quick smoke check to verify the website is up and the assets are being served correctly.
set -euo pipefail
: "${PUBLIC_SITE_URL:?}" "${ASSET_BASE_URL:?}"
curl --fail --silent --show-error --location --retry 5 --retry-delay 10 "$PUBLIC_SITE_URL"
curl --fail --silent --show-error --location --retry 5 --retry-delay 10 "$PUBLIC_SITE_URL/build/manifest.json" > deployed-manifest.json
asset="$(node --input-type=module -e "import{readFileSync as r}from'node:fs';let m=JSON.parse(r('deployed-manifest.json'));process.stdout.write(m['frontend/app.js']?.css?.[0]??m['frontend/app.js']?.file??'')")"
test -n "$asset"
curl --fail --silent --show-error --location --retry 5 --retry-delay 10 "${ASSET_BASE_URL%/}/${asset}"