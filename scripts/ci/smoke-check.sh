#!/usr/bin/env bash
# Verify the deployed manifest and every referenced immutable asset.
set -euo pipefail
: "${PUBLIC_SITE_URL:?}" "${ASSET_BASE_URL:?}"
script_dir="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
curl_options=(--silent --show-error --location --retry 5 --retry-delay 10 --retry-all-errors)
browser_user_agent='Mozilla/5.0 (compatible; MadrasetElShamamsa-CD/1.0; +https://madraset-elshamamsa.com)'

echo "Checking production homepage: $PUBLIC_SITE_URL"
homepage_status="$(curl "${curl_options[@]}" --user-agent "$browser_user_agent" --output /dev/null --write-out '%{http_code}' "$PUBLIC_SITE_URL")"
case "$homepage_status" in
  2??) ;;
  403)
    echo 'Warning: production homepage returned HTTP 403 to the GitHub runner; continuing with strict manifest and asset checks.' >&2
    ;;
  *)
    echo "Production homepage returned HTTP $homepage_status." >&2
    exit 1
    ;;
esac

manifest_url="${PUBLIC_SITE_URL%/}/build/manifest.json"
echo "Checking deployed manifest: $manifest_url"
curl --fail "${curl_options[@]}" "$manifest_url" > deployed-manifest.json
node "$script_dir/list-vite-manifest-assets.mjs" deployed-manifest.json > deployed-assets.txt

while IFS= read -r asset; do
  asset_url="${ASSET_BASE_URL%/}/${asset}"
  echo "Checking deployed asset: $asset_url"
  curl --fail "${curl_options[@]}" "$asset_url" > /dev/null
done < deployed-assets.txt
