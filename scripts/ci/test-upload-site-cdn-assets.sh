#!/usr/bin/env bash
set -euo pipefail

repo_root="$(cd "$(dirname "${BASH_SOURCE[0]}")/../.." && pwd)"
test_root="$(mktemp -d)"
trap 'rm -rf "$test_root"' EXIT
mkdir -p "$test_root/bin" "$test_root/site/chatbot"
printf '%s\n' 'css' > "$test_root/site/chatbot/ai-beta.css"
printf '%s\n' 'js' > "$test_root/site/chatbot/ai-beta.js"

cat > "$test_root/bin/aws" <<'EOF'
#!/usr/bin/env bash
set -euo pipefail
printf '%s\n' "$*" >> "$AWS_LOG"
EOF
chmod +x "$test_root/bin/aws"

export PATH="$test_root/bin:$PATH"
export AWS_LOG="$test_root/aws.log"
export R2_ENDPOINT='https://r2.example.test'
export R2_BUCKET='production-assets'
export AWS_ACCESS_KEY_ID='test-access-key'
export AWS_SECRET_ACCESS_KEY='test-secret-key'

bash "$repo_root/scripts/ci/upload-site-cdn-assets.sh" "$test_root/site" --dry-run

grep -Fq "s3://production-assets/static-js-css/chatbot/ai-beta.css" "$AWS_LOG"
grep -Fq "s3://production-assets/static-js-css/chatbot/ai-beta.js" "$AWS_LOG"
test "$(grep -c -- '--dryrun' "$AWS_LOG")" -eq 2
test "$(grep -c -- 'max-age=14400' "$AWS_LOG")" -eq 2

echo 'Site CDN asset upload tests passed.'
