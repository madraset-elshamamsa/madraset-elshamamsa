#!/usr/bin/env bash
set -euo pipefail

repo_root="$(cd "$(dirname "${BASH_SOURCE[0]}")/../.." && pwd)"
test_root="$(mktemp -d)"
trap 'rm -rf "$test_root"' EXIT
mkdir -p "$test_root/bin" "$test_root/work"
mkdir -p "$test_root/site/chatbot"
manifest_file="$test_root/release-manifest.json"
cat > "$manifest_file" <<'JSON'
{
  "frontend/app.js": {"file":"app-123.js","css":["app-123.css"]},
  "_chunk.js": {"file":"chunk-123.js"}
}
JSON
printf "%s\n" "const ASSISTANT_ASSET_REVISION = '19';" > "$test_root/site/chatbot/ask-zico-page.php"
printf '%s\n' '/* Ask Zico asset revision: 19 */' > "$test_root/site/chatbot/ai-beta.css"
printf '%s\n' '// Ask Zico asset revision: 19' > "$test_root/site/chatbot/ai-beta.js"

cat > "$test_root/bin/curl" <<'EOF'
#!/usr/bin/env bash
set -euo pipefail
url="${@: -1}"
output=''
for ((index = 1; index <= $#; index += 1)); do
  if [[ "${!index}" == '--output' ]]; then
    next=$((index + 1))
    output="${!next}"
  fi
done
case "$url" in
  "$PUBLIC_SITE_URL")
    printf '%s' "${MOCK_HOME_STATUS:-200}"
    ;;
  "$PUBLIC_SITE_URL/build/manifest.json")
    printf '%s' "${MOCK_MANIFEST_STATUS:-200}"
    ;;
  "$ASSET_BASE_URL"/*)
    printf '%s\n' "$url" >> "$ASSET_LOG"
    if [[ "${MOCK_FAIL_ASSET-}" && "$url" == *"$MOCK_FAIL_ASSET"* ]]; then
      exit 22
    fi
    if [[ "$url" == *chatbot/ai-beta.* && "$output" ]]; then
      asset_path="${url#${ASSET_BASE_URL}/}"
      asset_path="${asset_path%%\?*}"
      if [[ "${MOCK_STALE_PAGE_ASSET-}" ]]; then
        printf '%s\n' 'stale asset' > "$output"
      else
        cp "$MOCK_SITE_ROOT/$asset_path" "$output"
      fi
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
export MOCK_SITE_ROOT="$test_root/site"
export MOCK_HOME_STATUS='403'
export MOCK_MANIFEST_STATUS='403'

(
  cd "$test_root/work"
  bash "$repo_root/scripts/ci/smoke-check.sh" "$manifest_file" "$test_root/site"
) 2> "$test_root/warnings.log"
grep -F 'homepage returned HTTP 403' "$test_root/warnings.log" > /dev/null
grep -F 'manifest returned HTTP 403' "$test_root/warnings.log" > /dev/null
grep -Fx "$ASSET_BASE_URL/app-123.js" "$ASSET_LOG" > /dev/null
grep -Fx "$ASSET_BASE_URL/app-123.css" "$ASSET_LOG" > /dev/null
grep -Fx "$ASSET_BASE_URL/chunk-123.js" "$ASSET_LOG" > /dev/null
grep -Fx "$ASSET_BASE_URL/chatbot/ai-beta.css?v=19" "$ASSET_LOG" > /dev/null
grep -Fx "$ASSET_BASE_URL/chatbot/ai-beta.js?v=19" "$ASSET_LOG" > /dev/null
test ! -e "$test_root/work/deployed-assets.txt"

export MOCK_HOME_STATUS='200'
export MOCK_MANIFEST_STATUS='200'
export MOCK_FAIL_ASSET='chunk-123.js'
if (
  cd "$test_root/work"
  bash "$repo_root/scripts/ci/smoke-check.sh" "$manifest_file" "$test_root/site"
) > /dev/null 2>&1; then
  echo 'A missing manifest-referenced asset must fail the smoke check.' >&2
  exit 1
fi

export MOCK_FAIL_ASSET='ai-beta.js'
if (
  cd "$test_root/work"
  bash "$repo_root/scripts/ci/smoke-check.sh" "$manifest_file" "$test_root/site"
) > /dev/null 2>&1; then
  echo 'A missing Ask Zico page asset must fail the smoke check.' >&2
  exit 1
fi

unset MOCK_FAIL_ASSET
export MOCK_STALE_PAGE_ASSET='1'
if (
  cd "$test_root/work"
  bash "$repo_root/scripts/ci/smoke-check.sh" "$manifest_file" "$test_root/site"
) > /dev/null 2>&1; then
  echo 'A stale Ask Zico page asset revision must fail the smoke check.' >&2
  exit 1
fi

unset MOCK_STALE_PAGE_ASSET
printf '%s\n' '<link href="ai-beta.css?v=18"><script src="ai-beta.js?v=18"></script>' > "$test_root/site/chatbot/ask-zico-page.php"
printf '%s\n' 'legacy css without a revision marker' > "$test_root/site/chatbot/ai-beta.css"
printf '%s\n' 'legacy js without a revision marker' > "$test_root/site/chatbot/ai-beta.js"
(
  cd "$test_root/work"
  bash "$repo_root/scripts/ci/smoke-check.sh" "$manifest_file" "$test_root/site"
) > /dev/null
grep -Fx "$ASSET_BASE_URL/chatbot/ai-beta.css?v=18" "$ASSET_LOG" > /dev/null
grep -Fx "$ASSET_BASE_URL/chatbot/ai-beta.js?v=18" "$ASSET_LOG" > /dev/null

echo 'Production smoke-check tests passed.'
