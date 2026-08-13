#!/usr/bin/env bash
# Sync site files to Awardspace SFTP server
set -euo pipefail
: "${SFTP_HOST:?}" "${SFTP_PORT:?}" "${SFTP_REMOTE_DIR:?}" "${SFTP_USERNAME:?}" "${SFTP_PASSWORD:?}"
LFTP_PASSWORD="$SFTP_PASSWORD" lftp \
  --user "$SFTP_USERNAME" \
  --env-password \
  --port "$SFTP_PORT" \
  --execute "set sftp:auto-confirm yes; mirror --reverse --verbose $1/ ${SFTP_REMOTE_DIR}; bye" \
  "sftp://${SFTP_HOST}"
