#!/usr/bin/env bash
set -euo pipefail
task_root=$(mktemp -d /tmp/journey-package-test.XXXXXX)
task_source="$task_root/source"
task_release="$task_root/release"
mkdir -p "$task_source/build" "$task_source/elearning/assets/journeys"
printf '{}\n' > "$task_source/build/manifest.json"
cp -R madraset-elshamamsa.com/elearning/assets/journeys/coptic-primary-1-2 "$task_source/elearning/assets/journeys/"
mkdir -p "$task_source/elearning/assets/avatars"
cp madraset-elshamamsa.com/elearning/assets/avatars/egyptian-children-v1.webp "$task_source/elearning/assets/avatars/"
printf 'excluded\n' > "$task_source/elearning/assets/avatars/unrelated.webp"
printf 'excluded\n' > "$task_source/unrelated.webp"
printf 'excluded\n' > "$task_source/unrelated.png"
bash scripts/ci/prepare-site-release.sh "$task_source" "$task_release"
test -f "$task_release/elearning/assets/journeys/coptic-primary-1-2/world-day-v2.webp"
test -f "$task_release/elearning/assets/journeys/coptic-primary-1-2/landmark-numbers.webp"
test -f "$task_release/elearning/assets/avatars/egyptian-children-v1.webp"
test ! -f "$task_release/elearning/assets/avatars/unrelated.webp"
test "$(find "$task_release" -type f -name '*.webp' | wc -l)" -eq 11
test -f "$task_release/elearning/assets/journeys/coptic-primary-1-2/world-day-stations-v1.webp"
test ! -f "$task_release/unrelated.webp"
test ! -f "$task_release/unrelated.png"
test -f "$task_release/build/manifest.json"
echo 'Pilot WebP packaging passed; unrelated media remains excluded.'
