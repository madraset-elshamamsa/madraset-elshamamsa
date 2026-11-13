#!/usr/bin/env bash
# Copy the files to be deployed to Awardspace to the release directory
set -euo pipefail
source_dir="$1"
release_dir="$2"
script_dir="$(dirname "${BASH_SOURCE[0]}")"
mkdir -p "$release_dir/build"
rsync -a --exclude-from "$script_dir/site-release-playground-excludes.txt" --exclude '.git/' --exclude '.github/' --exclude 'build/' --exclude 'node_modules/' --include '/elearning/assets/journeys/coptic-primary-1-2/*.webp' --exclude '**/*.jpg' --exclude '**/*.jpeg' --include '/pwa/startup/iphone-*-v*.png' --exclude '**/*.png' --exclude '**/*.gif' --include '/elearning/assets/avatars/egyptian-children-v1.webp' --include '/elearning/assets/priesthood-intro/mystery.webp' --include '/elearning/assets/priesthood-intro/ordination.webp' --include '/elearning/assets/priesthood-intro/patriarchs.webp' --include '/elearning/assets/priesthood-intro/tabernacle.webp' --exclude '**/*.webp' --exclude '**/*.svg' --exclude '**/*.mp4' --exclude '**/*.mp3' --exclude '**/*.pdf' --exclude '**/*.zip' --exclude '**/*.docx' --exclude '**/*.xlsx' --exclude '**/*.pptx' --exclude '**/*.rar' --exclude '__OLD__/' "$source_dir/" "$release_dir/"
cp "$source_dir/build/manifest.json" "$release_dir/build/manifest.json"
