#!/usr/bin/env bash
set -euo pipefail

repo_root="$(cd "$(dirname "${BASH_SOURCE[0]}")/../.." && pwd)"
test_root="$(mktemp -d)"
trap 'rm -rf "$test_root"' EXIT
mkdir -p "$test_root/bin" "$test_root/work"
manifest_file="$test_root/release-manifest.json"
cat > "$manifest_file" <<'JSON'
{
  "frontend/app.js": {"file":"app-123.js","css":["app-123.css"]},
  "_chunk.js": {"file":"chunk-123.js"}
}
JSON

cat > "$test_root/bin/curl" <<'EOF'
#!/usr/bin/env bash
set -euo pipefail
url="${@: -1}"
case "$url" in
  "$PUBLIC_SITE_URL")
    printf '%s' "${MOCK_HOME_STATUS:-200}"
    ;;
  "$PUBLIC_SITE_URL/build/manifest.json")
    printf '%s' "${MOCK_MANIFEST_STATUS:-200}"
    ;;
  "$ASSET_BASE_URL"/*)
    printf '%s\n' "$url" >> "$ASSET_LOG"
    if [[ "${MOCK_FAIL_ASSET-}" && "$url" == *"$MOCK_FAIL_ASSET" ]]; then
      exit 22
    fi
    ;;
  *)
    echo "Unexpected URL: $url" >&2
    exit 2
    ;;
esac
EOF
chmod +x "$test_root/bin/curl"

export PATH="$test_root/bin:$PATH"
export PUBLIC_SITE_URL='https://madraset-elshamamsa.com'
export ASSET_BASE_URL='https://assets.madraset-elshamamsa.com/static-js-css'
export ASSET_LOG="$test_root/assets.log"
export MOCK_HOME_STATUS='403'
export MOCK_MANIFEST_STATUS='403'

(
  cd "$test_root/work"
  bash "$repo_root/scripts/ci/smoke-check.sh" "$manifest_file"
) 2> "$test_root/warnings.log"
grep -F 'homepage returned HTTP 403' "$test_root/warnings.log" > /dev/null
grep -F 'manifest returned HTTP 403' "$test_root/warnings.log" > /dev/null
grep -Fx "$ASSET_BASE_URL/app-123.js" "$ASSET_LOG" > /dev/null
grep -Fx "$ASSET_BASE_URL/app-123.css" "$ASSET_LOG" > /dev/null
grep -Fx "$ASSET_BASE_URL/chunk-123.js" "$ASSET_LOG" > /dev/null
test ! -e "$test_root/work/deployed-assets.txt"

export MOCK_HOME_STATUS='200'
export MOCK_MANIFEST_STATUS='200'
export MOCK_FAIL_ASSET='chunk-123.js'
if (
  cd "$test_root/work"
  bash "$repo_root/scripts/ci/smoke-check.sh" "$manifest_file"
) > /dev/null 2>&1; then
  echo 'A missing manifest-referenced asset must fail the smoke check.' >&2
  exit 1
fi

echo 'Production smoke-check tests passed.'
