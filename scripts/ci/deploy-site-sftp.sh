#!/usr/bin/env bash
# Upload a prepared site delta and remove only explicitly listed tracked files.
set -euo pipefail
: "${SFTP_HOST:?}" "${SFTP_PORT:?}" "${SFTP_REMOTE_DIR:?}" "${SFTP_USERNAME:?}" "${SFTP_PASSWORD:?}"
source_dir="$1"
deletions_file="$2"
script_dir="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
[[ "$SFTP_HOST" =~ ^[A-Za-z0-9.-]+$ ]]
[[ "$SFTP_PORT" =~ ^[0-9]+$ ]]
[[ "${SFTP_REMOTE_DIR%/}" =~ ^/[A-Za-z0-9._/-]+$ ]]

deploy_commands="$(MSYS2_ENV_CONV_EXCL=SFTP_REMOTE_DIR node "$script_dir/render-lftp-deploy-script.mjs" "$source_dir" "$deletions_file" "${3:-}")"
LFTP_PASSWORD="$SFTP_PASSWORD" lftp \
  --user "$SFTP_USERNAME" \
  --env-password \
  --port "$SFTP_PORT" \
  --execute "$deploy_commands" \
  "sftp://${SFTP_HOST}"
