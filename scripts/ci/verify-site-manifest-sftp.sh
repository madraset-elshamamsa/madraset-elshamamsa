#!/usr/bin/env bash
# Verify that AwardSpace received the exact manifest from the release artifact.
set -euo pipefail
: "${SFTP_HOST:?}" "${SFTP_PORT:?}" "${SFTP_REMOTE_DIR:?}" "${SFTP_USERNAME:?}" "${SFTP_PASSWORD:?}"

local_manifest="$1"
remote_manifest="${SFTP_REMOTE_DIR%/}/build/manifest.json"
[[ -f "$local_manifest" ]]
[[ "$SFTP_HOST" =~ ^[A-Za-z0-9.-]+$ ]]
[[ "$SFTP_PORT" =~ ^[0-9]+$ ]]
[[ "$remote_manifest" =~ ^/[A-Za-z0-9._/-]+$ ]]

downloaded_manifest="$(mktemp)"
trap 'rm -f "$downloaded_manifest"' EXIT
LFTP_PASSWORD="$SFTP_PASSWORD" lftp \
  --user "$SFTP_USERNAME" \
  --env-password \
  --port "$SFTP_PORT" \
  --execute "set sftp:auto-confirm yes; cat \"${remote_manifest}\"; bye" \
  "sftp://${SFTP_HOST}" > "$downloaded_manifest"

if ! cmp --silent "$local_manifest" "$downloaded_manifest"; then
  echo 'AwardSpace manifest does not match the release manifest.' >&2
  exit 1
fi
echo 'Verified AwardSpace manifest over SFTP.'
