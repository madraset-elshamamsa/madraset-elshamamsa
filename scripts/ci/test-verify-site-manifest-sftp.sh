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
cat "$MOCK_REMOTE_MANIFEST"
EOF
chmod +x "$test_root/bin/lftp"

local_manifest="$test_root/local-manifest.json"
remote_manifest="$test_root/remote-manifest.json"
printf '%s\n' '{"frontend/app.js":{"file":"app-123.js"}}' > "$local_manifest"
cp "$local_manifest" "$remote_manifest"

export PATH="$test_root/bin:$PATH"
export CAPTURE_ARGS="$test_root/args"
export CAPTURE_PASSWORD="$test_root/password"
export MOCK_REMOTE_MANIFEST="$remote_manifest"
export SFTP_HOST='p24-preview.awardspace.net'
export SFTP_PORT='221'
export SFTP_REMOTE_DIR='/madraset-elshamamsa.com/'
export SFTP_USERNAME='2169291'
export SFTP_PASSWORD='secret with spaces $ and punctuation!'

bash "$repo_root/scripts/ci/verify-site-manifest-sftp.sh" "$local_manifest"
test "$(<"$CAPTURE_PASSWORD")" = "$SFTP_PASSWORD"
mapfile -d '' -t args < "$CAPTURE_ARGS"
commands="$(printf '%s\n' "${args[@]}")"
grep -F '/madraset-elshamamsa.com/build/manifest.json' <<<"$commands" > /dev/null
if grep -F "$SFTP_PASSWORD" <<<"$commands" > /dev/null; then
  echo 'Password leaked into lftp arguments.' >&2
  exit 1
fi

printf '%s\n' '{"frontend/app.js":{"file":"different.js"}}' > "$remote_manifest"
if bash "$repo_root/scripts/ci/verify-site-manifest-sftp.sh" "$local_manifest" > /dev/null 2>&1; then
  echo 'A mismatched remote manifest must fail deployment verification.' >&2
  exit 1
fi

echo 'SFTP manifest verification tests passed.'
