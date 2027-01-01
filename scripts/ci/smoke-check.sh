#!/usr/bin/env bash
# Check public endpoints without relying on AwardSpace accepting runner traffic.
set -euo pipefail
: "${PUBLIC_SITE_URL:?}" "${ASSET_BASE_URL:?}"
script_dir="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
manifest_file="$1"
site_root="${2:?site release directory is required}"
selection="${3:-all}"
[[ -f "$manifest_file" ]]
asset_list="$(mktemp)"
page_asset_dir="$(mktemp -d)"
trap 'rm -f "$asset_list"; rm -rf "$page_asset_dir"' EXIT
curl_options=(--silent --show-error --location --retry 5 --retry-delay 10 --retry-all-errors)
browser_user_agent='Mozilla/5.0 (compatible; MadrasetElShamamsa-CD/1.0; +https://madraset-elshamamsa.com)'

pwa_response_headers() {
  awk 'tolower($0) ~ /^(content-type|content-encoding|cache-control|cf-cache-status|cf-ray|age|etag|last-modified):/ {
    sub(/\r$/, ""); print
  }' "$page_asset_dir/pwa-headers" >&2
}

check_pwa_release() {
  local mode="$1" paths relative status curl_status mime cache_control expected_hash received_hash
  paths="$(node "$script_dir/pwa-release.mjs" "$site_root" "$mode")"
  while IFS= read -r relative; do
    [[ -n "$relative" ]] || continue
    echo "Checking public PWA file: $relative"
    : > "$page_asset_dir/pwa-raw-headers"
    : > "$page_asset_dir/pwa-body"
    curl_status=0
    status="$(curl --silent --show-error --compressed --retry 3 --retry-delay 2 --max-time 30 \
      --user-agent "$browser_user_agent" --dump-header "$page_asset_dir/pwa-raw-headers" \
      --output "$page_asset_dir/pwa-body" --write-out '%{http_code}' "${PUBLIC_SITE_URL%/}/$relative")" || curl_status=$?
    # Retries and proxy negotiation can add earlier HTTP header blocks.
    awk '/^HTTP\// { count = 0 } { sub(/\r$/, ""); headers[++count] = $0 }
      END { for (i = 1; i <= count; i++) print headers[i] }' \
      "$page_asset_dir/pwa-raw-headers" > "$page_asset_dir/pwa-headers"
    if (( curl_status != 0 )); then
      echo "Public PWA request failed: $relative (HTTP ${status:-unknown})" >&2
      pwa_response_headers
      return 1
    fi
    if [[ "$status" != 200 ]] || ! cmp --silent "$site_root/$relative" "$page_asset_dir/pwa-body"; then
      expected_hash="$(sha256sum < "$site_root/$relative")"
      received_hash="$(sha256sum < "$page_asset_dir/pwa-body")"
      echo "Public PWA response does not match the release: $relative (HTTP $status)" >&2
      echo "Expected SHA-256 ${expected_hash%% *}" >&2
      echo "Received SHA-256 ${received_hash%% *}" >&2
      pwa_response_headers
      return 1
    fi
    mime="$(awk 'tolower($0) ~ /^content-type:/ {sub(/^[^:]+:[[:space:]]*/, ""); sub(/\r$/, ""); print tolower($0)}' "$page_asset_dir/pwa-headers")"
    cache_control="$(awk 'tolower($0) ~ /^cache-control:/ {print tolower($0)}' "$page_asset_dir/pwa-headers")"
    case "$relative" in
      *.js) [[ "$mime" =~ ^(text|application)/(java|ecma)script([[:space:]\;]|$) ]] ;;
      *.css) [[ "$mime" =~ ^text/css([[:space:]\;]|$) ]] ;;
      *.html) [[ "$mime" =~ ^text/html([[:space:]\;]|$) ]] ;;
      *.png) [[ "$mime" == 'image/png' ]] ;;
      *.webp) [[ "$mime" == 'image/webp' ]] ;;
      *.woff2) [[ "$mime" =~ ^(font/woff2|application/(font-woff|octet-stream))([[:space:]\;]|$) ]] ;;
    esac || {
      echo "Unexpected PWA MIME type for $relative: ${mime:-missing}" >&2
      pwa_response_headers
      return 1
    }
    if [[ "$relative" == 'pwa/offline.html' && ! "$cache_control" =~ (^|[,:[:space:]])no-transform([,[:space:]]|$) ]]; then
      echo 'Offline shell response is missing Cache-Control: no-transform.' >&2
      pwa_response_headers
      return 1
    fi
    if [[ "$relative" == 'OneSignalSDKWorker.js' ]]; then
      if [[ "$cache_control" != *no-cache* || "$cache_control" == *immutable* ||
            "$cache_control" =~ (^|[^[:alpha:]])s?-?maxage=[1-9] || "$cache_control" =~ max-age=[1-9] ]]; then
        echo "Unexpected worker Cache-Control: $cache_control" >&2
        pwa_response_headers
        return 1
      fi
    fi
  done <<< "$paths"
}

if [[ "$selection" == 'dependencies' ]]; then
  check_pwa_release dependencies
  exit
fi
[[ "$selection" == all ]]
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

check_awardspace_url() {
  local label="$1"
  local url="$2"
  local status
  local headers="$page_asset_dir/page-headers"
  echo "Checking production ${label}: $url"
  if ! status="$(curl "${curl_options[@]}" --user-agent "$browser_user_agent" --dump-header "$headers" --output /dev/null --write-out '%{http_code}' "$url")"; then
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
      # Shows whether Cloudflare (cf-cache-status HIT, age, location in cf-ray) or the host sent the error.
      tr -d '\r' < "$headers" | grep -iE '^(HTTP/|server:|cache-control:|cf-cache-status:|cf-ray:|age:|date:|location:)' >&2 || true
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
check_pwa_release all
