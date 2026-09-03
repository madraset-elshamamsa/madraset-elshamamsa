#!/usr/bin/env bash
# Check public endpoints without relying on AwardSpace accepting runner traffic.
set -euo pipefail
: "${PUBLIC_SITE_URL:?}" "${ASSET_BASE_URL:?}"
script_dir="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
manifest_file="$1"
site_root="${2:?site release directory is required}"
[[ -f "$manifest_file" ]]
revision_source="${site_root%/}/chatbot/ask-zico-page.php"
[[ -f "$revision_source" ]]
asset_revision="$(sed -n "s/^const ASSISTANT_ASSET_REVISION = '\([0-9][0-9]*\)';$/\1/p" "$revision_source" | head -n 1)"
if [[ -z "$asset_revision" ]]; then
  asset_revision="$(sed -n 's/.*ai-beta\.css?v=\([0-9][0-9]*\).*/\1/p' "$revision_source" | head -n 1)"
fi
if [[ ! "$asset_revision" =~ ^[0-9]+$ ]]; then
  echo 'Unable to read the Ask Zico asset revision from the release.' >&2
  exit 1
fi
asset_list="$(mktemp)"
page_asset_dir="$(mktemp -d)"
trap 'rm -f "$asset_list"; rm -rf "$page_asset_dir"' EXIT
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

check_page_asset_matches_release() {
  local asset="$1"
  local url="${ASSET_BASE_URL%/}/${asset}?v=${asset_revision}"
  local expected="${site_root%/}/${asset}"
  local downloaded="${page_asset_dir}/$(basename "$asset")"
  [[ -f "$expected" ]]
  echo "Checking deployed page asset: $url"
  if ! curl --fail "${curl_options[@]}" --output "$downloaded" "$url"; then
    echo "Production page asset request failed: ${asset}." >&2
    return 1
  fi
  if ! cmp --silent "$expected" "$downloaded"; then
    echo "Production page asset does not match the selected release: ${asset}." >&2
    return 1
  fi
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

check_page_asset_matches_release 'chatbot/ai-beta.css'
check_page_asset_matches_release 'chatbot/ai-beta.js'
