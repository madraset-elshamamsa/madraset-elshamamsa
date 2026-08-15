#!/usr/bin/env bash
set -euo pipefail

repo_root="$(cd "$(dirname "${BASH_SOURCE[0]}")/../.." && pwd)"
test_root="$(mktemp -d)"
trap 'rm -rf "$test_root"' EXIT
mkdir -p "$test_root/bin"

cat > "$test_root/bin/lftp" <<'EOF'
#!/usr/bin/env bash
set -euo pipefail
printf '%s\0' "$@" > "$CAPTURE_ARGS"
printf '%s' "${LFTP_PASSWORD-}" > "$CAPTURE_PASSWORD"
if printf '%s\n' "$@" | grep -F 'cat ' > /dev/null; then
  printf '%s\n' "$MOCK_DEPLOYED_SHA"
fi
EOF
chmod +x "$test_root/bin/lftp"

sha='ae368f2fc0ed57c73421ac6713951291f2652f7b'
marker_file="$test_root/deployed-sha"
capture_args="$test_root/args"
capture_password="$test_root/password"

export PATH="$test_root/bin:$PATH"
export CAPTURE_ARGS="$capture_args"
export CAPTURE_PASSWORD="$capture_password"
export MOCK_DEPLOYED_SHA="$sha"
export SFTP_HOST='p24-preview.awardspace.net'
export SFTP_PORT='221'
export SFTP_REMOTE_DIR='/madraset-elshamamsa.com/'
export SFTP_USERNAME='2169291'
export SFTP_PASSWORD='secret with spaces $ and punctuation!'

bash "$repo_root/scripts/ci/read-site-deployment-marker.sh" "$marker_file"
test "$(<"$marker_file")" = "$sha"
test "$(<"$capture_password")" = "$SFTP_PASSWORD"

bash "$repo_root/scripts/ci/mark-site-deployed-sftp.sh" "$sha"
mapfile -d '' -t args < "$capture_args"
commands="$(printf '%s\n' "${args[@]}")"
grep -F '.deploy-sha.next' <<<"$commands" > /dev/null
grep -F 'mv ' <<<"$commands" > /dev/null
if grep -F "$SFTP_PASSWORD" <<<"$commands" > /dev/null; then
  echo 'Password leaked into lftp arguments.' >&2
  exit 1
fi

echo 'SFTP deployment marker tests passed.'
