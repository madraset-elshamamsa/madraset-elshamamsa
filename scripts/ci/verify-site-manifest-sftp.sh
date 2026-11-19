#!/usr/bin/env bash
# Verify that AwardSpace received the exact manifest from the release artifact.
set -euo pipefail
: "${SFTP_HOST:?}" "${SFTP_PORT:?}" "${SFTP_REMOTE_DIR:?}" "${SFTP_USERNAME:?}" "${SFTP_PASSWORD:?}"

local_manifest="$1"
release_dir="${2:-}"
selection="${3:-dependencies}"
script_dir="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
[[ "$SFTP_HOST" =~ ^[A-Za-z0-9.-]+$ ]]
[[ "$SFTP_PORT" =~ ^[0-9]+$ ]]
[[ "${SFTP_REMOTE_DIR%/}" =~ ^/[A-Za-z0-9._/-]+$ ]]

downloaded_manifest="$(mktemp)"
trap 'rm -f "$downloaded_manifest"' EXIT
verify_bytes() {
  local expected="$1" relative="$2" remote="${SFTP_REMOTE_DIR%/}/$2"
  [[ -f "$expected" ]]
  LFTP_PASSWORD="$SFTP_PASSWORD" lftp \
  --user "$SFTP_USERNAME" \
  --env-password \
  --port "$SFTP_PORT" \
  --execute "set cmd:fail-exit yes; set sftp:auto-confirm yes; cat -b \"${remote}\"; bye" \
  "sftp://${SFTP_HOST}" > "$downloaded_manifest"
  if ! cmp --silent "$expected" "$downloaded_manifest"; then
    echo "AwardSpace bytes do not match the release: $relative" >&2
    return 1
  fi
}

if [[ "$selection" == 'dependencies' ]]; then
  verify_bytes "$local_manifest" 'build/manifest.json'
  echo 'Verified AwardSpace manifest over SFTP.'
fi
if [[ -n "$release_dir" ]]; then
  if [[ "$selection" == 'dependencies' ]]; then verify_bytes "$release_dir/.htaccess" '.htaccess'; fi
  paths="$(node "$script_dir/pwa-release.mjs" "$release_dir" "$selection")"
  while IFS= read -r relative; do
    [[ -n "$relative" ]] || continue
    verify_bytes "$release_dir/$relative" "$relative"
    echo "Verified AwardSpace PWA file over SFTP: $relative"
  done <<< "$paths"
fi
