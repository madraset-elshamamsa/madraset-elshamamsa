#!/usr/bin/env bash
# Read the commit recorded by the last successful AwardSpace deployment.
set -euo pipefail
: "${SFTP_HOST:?}" "${SFTP_PORT:?}" "${SFTP_REMOTE_DIR:?}" "${SFTP_USERNAME:?}" "${SFTP_PASSWORD:?}"

output_file="$1"
remote_marker="${SFTP_REMOTE_DIR%/}/.deploy-sha"
[[ "$SFTP_HOST" =~ ^[A-Za-z0-9.-]+$ ]]
[[ "$SFTP_PORT" =~ ^[0-9]+$ ]]
[[ "$remote_marker" =~ ^/[A-Za-z0-9._/-]+$ ]]

error_file="$(mktemp)"
trap 'rm -f "$error_file"' EXIT
if marker="$({
  LFTP_PASSWORD="$SFTP_PASSWORD" lftp \
    --user "$SFTP_USERNAME" \
    --env-password \
    --port "$SFTP_PORT" \
    --execute "set sftp:auto-confirm yes; cat \"${remote_marker}\"; bye" \
    "sftp://${SFTP_HOST}"
} 2>"$error_file")"; then
  printf '%s\n' "$(tr -d '\r\n' <<<"$marker")" > "$output_file"
else
  echo 'No readable deployment marker found; this run will use a full safe upload.' >&2
  sed 's/^/lftp: /' "$error_file" >&2
  : > "$output_file"
fi
