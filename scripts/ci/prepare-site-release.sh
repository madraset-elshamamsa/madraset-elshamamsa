#!/usr/bin/env bash
# Copy the files to be deployed to Awardspace to the release directory
set -euo pipefail
source_dir="$1"
release_dir="$2"
script_dir="$(dirname "${BASH_SOURCE[0]}")"
mkdir -p "$release_dir/build"
rsync -a --exclude-from "$script_dir/site-release-playground-excludes.txt" --exclude '.git/' --exclude '.github/' --exclude 'build/' --exclude 'node_modules/' --include '/elearning/assets/journeys/coptic-primary-1-2/*.webp' --exclude '**/*.jpg' --exclude '**/*.jpeg' --include '/pwa/startup/iphone-*-v*.png' --exclude '**/*.png' --exclude '**/*.gif' --include '/elearning/assets/avatars/egyptian-children-v1.webp' --include '/elearning/assets/priesthood-intro/mystery.webp' --include '/elearning/assets/priesthood-intro/ordination.webp' --include '/elearning/assets/priesthood-intro/patriarchs.webp' --include '/elearning/assets/priesthood-intro/tabernacle.webp' --exclude '**/*.webp' --exclude '**/*.svg' --exclude '**/*.mp4' --exclude '**/*.mp3' --exclude '**/*.pdf' --exclude '**/*.zip' --exclude '**/*.docx' --exclude '**/*.xlsx' --exclude '**/*.pptx' --exclude '**/*.rar' --exclude '__OLD__/' "$source_dir/" "$release_dir/"
cp "$source_dir/build/manifest.json" "$release_dir/build/manifest.json"
if [[ -d "$source_dir/pwa/install" ]]; then
  mkdir -p "$release_dir/pwa/install"
  cp "$source_dir"/pwa/install/{home,learn}-{narrow,wide}-v1.png "$release_dir/pwa/install/"
fi
if [[ -d "$source_dir/pwa/icons" ]]; then
  mkdir -p "$release_dir/pwa/icons"
  cp "$source_dir"/pwa/icons/icon-maskable-{192,512}.png "$release_dir/pwa/icons/"
fi
if [[ -f "$source_dir/scripts/build-pwa.mjs" ]]; then
  pwa_build="$source_dir/build/.pwa"
  cp "$pwa_build/OneSignalSDKWorker.js" "$release_dir/OneSignalSDKWorker.js"
  cp "$pwa_build/pwa-release.json" "$release_dir/build/pwa-release.json"
  cp "$source_dir/favicon-32x32.png" "$source_dir/apple-touch-icon.webp" "$release_dir/"
  mkdir -p "$release_dir/pwa/versioned"
  cp "$pwa_build"/pwa/versioned/*.js "$release_dir/pwa/versioned/"
fi
