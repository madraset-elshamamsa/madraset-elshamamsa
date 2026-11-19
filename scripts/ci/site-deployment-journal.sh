#!/usr/bin/env bash
# Record each possibly partial SFTP release until the successful marker advances.
set -euo pipefail
: "${SFTP_HOST:?}" "${SFTP_PORT:?}" "${SFTP_REMOTE_DIR:?}" "${SFTP_USERNAME:?}" "${SFTP_PASSWORD:?}"
journal="${SFTP_REMOTE_DIR%/}/.deploy-pending"
[[ "$SFTP_HOST" =~ ^[A-Za-z0-9.-]+$ && "$SFTP_PORT" =~ ^[0-9]+$ && "$journal" =~ ^/[A-Za-z0-9._/-]+$ ]]

sftp() {
  LFTP_PASSWORD="$SFTP_PASSWORD" lftp --user "$SFTP_USERNAME" --env-password --port "$SFTP_PORT" \
    --execute "set cmd:fail-exit yes; set sftp:auto-confirm yes; $1; bye" "sftp://${SFTP_HOST}"
}

case "$1" in
  read)
    if ! entries="$(sftp "cls -1 \"$journal/\"" 2>/dev/null)"; then
      sftp "mkdir -p \"$journal\"" > /dev/null
      entries="$(sftp "cls -1 \"$journal/\"")"
    fi
    while IFS= read -r sha; do
      [[ -z "$sha" ]] && continue
      sha="${sha#"$journal/"}"
      [[ "$sha" =~ ^[a-f0-9]{40}$ ]] || { echo 'Invalid SFTP deployment journal entry' >&2; exit 1; }
      printf '%s\n' "$sha"
    done <<< "$entries" > "$2"
    ;;
  record)
    sha="$2"
    [[ "$sha" =~ ^[a-f0-9]{40}$ ]]
    if grep -Fxq "$sha" "$3"; then exit 0; fi
    temp="$(mktemp)"
    trap 'rm -f "$temp"' EXIT
    printf '%s\n' "$sha" > "$temp"
    sftp "put \"$temp\" -o \"$journal/$sha\"" > /dev/null
    recorded="$(sftp "cat -b \"$journal/$sha\"")"
    [[ "$recorded" == "$sha" ]]
    printf '%s\n' "$sha" >> "$3"
    ;;
  clear)
    commands=''
    while IFS= read -r sha; do
      [[ "$sha" =~ ^[a-f0-9]{40}$ ]]
      commands+="rm -f \"$journal/$sha\"; "
    done < "$2"
    sftp "${commands%'; '}"
    ;;
  *) echo 'Usage: site-deployment-journal.sh read <file> | record <sha> <file> | clear <file>' >&2; exit 1 ;;
esac
