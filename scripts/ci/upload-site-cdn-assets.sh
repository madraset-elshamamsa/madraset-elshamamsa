#!/usr/bin/env bash
# Upload mutable, non-Vite page assets that are served from the R2 CDN.
set -euo pipefail
: "${R2_ENDPOINT:?}" "${R2_BUCKET:?}" "${AWS_ACCESS_KEY_ID:?}" "${AWS_SECRET_ACCESS_KEY:?}"

site_root="${1:?site release directory is required}"
mode="${2:-apply}"
dry_run=()
if [[ "$mode" == '--dry-run' ]]; then
  dry_run+=(--dryrun)
elif [[ "$mode" != 'apply' ]]; then
  echo "Usage: $0 SITE_RELEASE_DIR [--dry-run]" >&2
  exit 2
fi

for asset in chatbot/ai-beta.css chatbot/ai-beta.js; do
  source_file="${site_root%/}/${asset}"
  [[ -f "$source_file" ]] || { echo "Missing page asset: $source_file" >&2; exit 1; }
  aws s3 cp "$source_file" "s3://${R2_BUCKET}/static-js-css/${asset}" \
    --endpoint-url "$R2_ENDPOINT" \
    --cache-control 'public, max-age=14400' \
    --content-type "$(case "$asset" in *.css) printf 'text/css; charset=utf-8' ;; *) printf 'text/javascript; charset=utf-8' ;; esac)" \
    --only-show-errors \
    "${dry_run[@]}"
done
