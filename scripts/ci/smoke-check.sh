#!/usr/bin/env bash
# Check public endpoints without relying on AwardSpace accepting runner traffic.
set -euo pipefail
: "${PUBLIC_SITE_URL:?}" "${ASSET_BASE_URL:?}"
script_dir="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
manifest_file="$1"
[[ -f "$manifest_file" ]]
asset_list="$(mktemp)"
trap 'rm -f "$asset_list"' EXIT
curl_options=(--silent --show-error --location --retry 5 --retry-delay 10 --retry-all-errors)
browser_user_agent='Mozilla/5.0 (compatible; MadrasetElShamamsa-CD/1.0; +https://madraset-elshamamsa.com)'

check_awardspace_url() {
  local label="$1"
  local url="$2"
  local status
  echo "Checking production ${label}: $url"
  if ! status="$(curl "${curl_options[@]}" --user-agent "$browser_user_agent" --output /dev/null --write-out '%{http_code}' "$url")"; then
    echo "Production ${label} request failed." >&2
    return 1
  fi
  case "$status" in
    2??) ;;
    403)
      echo "Warning: production ${label} returned HTTP 403 to the GitHub runner; SFTP verification remains authoritative." >&2
      ;;
    *)
      echo "Production ${label} returned HTTP ${status}." >&2
      return 1
      ;;
  esac
}

manifest_url="${PUBLIC_SITE_URL%/}/build/manifest.json"
check_awardspace_url 'homepage' "$PUBLIC_SITE_URL"
check_awardspace_url 'manifest' "$manifest_url"
node "$script_dir/list-vite-manifest-assets.mjs" "$manifest_file" > "$asset_list"

while IFS= read -r asset; do
  asset_url="${ASSET_BASE_URL%/}/${asset}"
  echo "Checking deployed asset: $asset_url"
  curl --fail "${curl_options[@]}" "$asset_url" > /dev/null
done < "$asset_list"
