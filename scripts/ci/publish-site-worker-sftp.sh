#!/usr/bin/env bash
set -euo pipefail
: "${SFTP_HOST:?}" "${SFTP_PORT:?}" "${SFTP_REMOTE_DIR:?}" "${SFTP_USERNAME:?}" "${SFTP_PASSWORD:?}"
worker="$1"
remote="${SFTP_REMOTE_DIR%/}/OneSignalSDKWorker.js"
[[ -f "$worker" && "$worker" =~ ^[A-Za-z0-9._/-]+$ ]]
[[ "$SFTP_HOST" =~ ^[A-Za-z0-9.-]+$ && "$SFTP_PORT" =~ ^[0-9]+$ && "$remote" =~ ^/[A-Za-z0-9._/-]+$ ]]

LFTP_PASSWORD="$SFTP_PASSWORD" lftp --user "$SFTP_USERNAME" --env-password --port "$SFTP_PORT" \
  --execute "set cmd:fail-exit yes; set sftp:auto-confirm yes; put \"${worker}\" -o \"${remote}\"; bye" \
  "sftp://${SFTP_HOST}"
