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

manifest_file="${site_root%/}/site-cdn-assets.json"
assets=()

if [[ -f "$manifest_file" ]]; then
  script_dir="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
  manifest_rows="$(node "$script_dir/read-site-cdn-assets.mjs" "$manifest_file")"
  mapfile -t assets <<< "$manifest_rows"
else
  # Retained releases created before the manifest existed still need the two
  # original Ask Zico assets during rollback.
  assets=(
    $'chatbot/ai-beta.css\tstatic-js-css/chatbot/ai-beta.css\ttext/css; charset=utf-8\tpublic, max-age=14400'
    $'chatbot/ai-beta.js\tstatic-js-css/chatbot/ai-beta.js\ttext/javascript; charset=utf-8\tpublic, max-age=14400'
  )
fi

for asset in "${assets[@]}"; do
  IFS=$'\t' read -r source_path r2_key content_type cache_control <<< "$asset"
  source_file="${site_root%/}/${source_path}"
  [[ -f "$source_file" ]] || { echo "Missing page asset: $source_file" >&2; exit 1; }
  aws s3 cp "$source_file" "s3://${R2_BUCKET}/${r2_key}" \
    --endpoint-url "$R2_ENDPOINT" \
    --cache-control "$cache_control" \
    --content-type "$content_type" \
    --only-show-errors \
    "${dry_run[@]}"
done
