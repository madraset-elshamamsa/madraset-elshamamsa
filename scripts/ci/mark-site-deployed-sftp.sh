#!/usr/bin/env bash
# Atomically record a commit only after its production smoke checks succeed.
set -euo pipefail
: "${SFTP_HOST:?}" "${SFTP_PORT:?}" "${SFTP_REMOTE_DIR:?}" "${SFTP_USERNAME:?}" "${SFTP_PASSWORD:?}"

commit_sha="$1"
remote_marker="${SFTP_REMOTE_DIR%/}/.deploy-sha"
[[ "$commit_sha" =~ ^[0-9a-fA-F]{40}$ ]]
[[ "$SFTP_HOST" =~ ^[A-Za-z0-9.-]+$ ]]
[[ "$SFTP_PORT" =~ ^[0-9]+$ ]]
[[ "$remote_marker" =~ ^/[A-Za-z0-9._/-]+$ ]]

marker_file="$(mktemp)"
trap 'rm -f "$marker_file"' EXIT
printf '%s\n' "$commit_sha" > "$marker_file"

written_marker="$(
  LFTP_PASSWORD="$SFTP_PASSWORD" lftp \
    --user "$SFTP_USERNAME" \
    --env-password \
    --port "$SFTP_PORT" \
    --execute "set sftp:auto-confirm yes; put -e \"${marker_file}\" -o \"${remote_marker}\"; cat \"${remote_marker}\"; bye" \
    "sftp://${SFTP_HOST}"
)"

if [[ "$(tr -d '\r\n' <<<"$written_marker")" != "$commit_sha" ]]; then
  echo 'AwardSpace deployment marker verification failed.' >&2
  exit 1
fi
