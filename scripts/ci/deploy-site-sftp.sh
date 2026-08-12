#!/usr/bin/env bash
# Sync site files to Awardspace SFTP server
set -euo pipefail
: "${SFTP_HOST:?}" "${SFTP_PORT:?}" "${SFTP_REMOTE_DIR:?}" "${SFTP_USERNAME:?}" "${SFTP_PASSWORD:?}"
printf 'machine %s login %s password %s\n' "$SFTP_HOST" "$SFTP_USERNAME" "$SFTP_PASSWORD" > ~/.netrc
chmod 600 ~/.netrc
trap 'rm -f ~/.netrc' EXIT
lftp -c "set sftp:auto-confirm yes; open sftp://${SFTP_HOST}:${SFTP_PORT}; mirror --reverse --verbose $1/ ${SFTP_REMOTE_DIR}; bye"