#!/usr/bin/env bash
# Upload vite build results to R2 with caching headers for static assets
set -euo pipefail
: "${R2_ENDPOINT:?}" "${R2_BUCKET:?}" "${AWS_ACCESS_KEY_ID:?}" "${AWS_SECRET_ACCESS_KEY:?}"
aws s3 cp "$1" "s3://${R2_BUCKET}/static-js-css/" --recursive --exclude manifest.json --endpoint-url "$R2_ENDPOINT" --cache-control 'public, max-age=31536000, immutable' --only-show-errors