#!/usr/bin/env bash
set -euo pipefail

repo_root="$(cd "$(dirname "${BASH_SOURCE[0]}")/../.." && pwd)"
test_root="$(mktemp -d)"
trap 'rm -rf "$test_root"' EXIT

mkdir -p "$test_root/bin" "$test_root/home"

cat > "$test_root/bin/lftp" <<'EOF'
#!/usr/bin/env bash
set -euo pipefail
printf '%s\0' "$@" > "$CAPTURE_ARGS"
printf '%s' "${LFTP_PASSWORD-}" > "$CAPTURE_PASSWORD"
EOF
chmod +x "$test_root/bin/lftp"

password='space comma, colon: at@ dollar$ quote" backslash\ end'
capture_args="$test_root/args"
capture_password="$test_root/password"
deletions_file="$test_root/deletions.json"
printf '%s\n' '["removed.php", "folder/old name.php"]' > "$deletions_file"

HOME="$test_root/home" \
PATH="$test_root/bin:$PATH" \
CAPTURE_ARGS="$capture_args" \
CAPTURE_PASSWORD="$capture_password" \
SFTP_HOST='p24-preview.awardspace.net' \
SFTP_PORT='221' \
SFTP_REMOTE_DIR='/madraset-elshamamsa.com/' \
SFTP_USERNAME='2169291' \
SFTP_PASSWORD="$password" \
bash "$repo_root/scripts/ci/deploy-site-sftp.sh" "$test_root/site" "$deletions_file"

if [[ "$(<"$capture_password")" != "$password" ]]; then
  echo 'Expected the complete password in LFTP_PASSWORD.' >&2
  exit 1
fi
test ! -e "$test_root/home/.netrc"

mapfile -d '' -t args < "$capture_args"
printf '%s\n' "${args[@]}" | grep -Fx -- '--env-password' > /dev/null
printf '%s\n' "${args[@]}" | grep -Fx -- '--user' > /dev/null
printf '%s\n' "${args[@]}" | grep -Fx -- '2169291' > /dev/null
printf '%s\n' "${args[@]}" | grep -Fx -- '--port' > /dev/null
printf '%s\n' "${args[@]}" | grep -Fx -- '221' > /dev/null
printf '%s\n' "${args[@]}" | grep -Fx -- 'sftp://p24-preview.awardspace.net' > /dev/null

if printf '%s\n' "${args[@]}" | grep -F -- "$password" > /dev/null; then
  echo 'Password leaked into lftp arguments.' >&2
  exit 1
fi

printf '%s\n' "${args[@]}" | grep -F -- 'mirror --reverse --verbose' > /dev/null
commands="$(printf '%s\n' "${args[@]}")"
grep -F -- 'rm -f "/madraset-elshamamsa.com/removed.php"' <<<"$commands" > /dev/null
grep -F -- 'rm -f "/madraset-elshamamsa.com/folder/old name.php"' <<<"$commands" > /dev/null
if grep -F -- '--delete' <<<"$commands" > /dev/null; then
  echo 'Broad remote deletion must never be enabled.' >&2
  exit 1
fi

echo 'SFTP deployment authentication test passed.'
