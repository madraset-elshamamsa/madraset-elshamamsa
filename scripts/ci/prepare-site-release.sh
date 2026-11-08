#!/usr/bin/env bash
# Copy the files to be deployed to Awardspace to the release directory
set -euo pipefail
source_dir="$1"
release_dir="$2"
mkdir -p "$release_dir/build"
local_playground_filters=(
  --exclude '/elearning/Lessons/crossword-preview.php'
  --exclude '/elearning/Lessons/crossword-quiz-preview.php'
  --exclude '/elearning/Lessons/workbook-preview.php'
  --exclude '/elearning/css/elearning-crossword.css'
  --exclude '/elearning/css/elearning-crossword-quiz.css'
  --exclude '/elearning/css/elearning-workbook.css'
  --exclude '/elearning/js/elearning-crossword.js'
  --exclude '/elearning/js/elearning-crossword-quiz.js'
  --exclude '/elearning/js/elearning-workbook.js'
  --exclude '/elearning/pattern-library/crossword-examples.php'
  --exclude '/elearning/pattern-library/crossword-quiz-examples.php'
  --exclude '/elearning/pattern-library/workbook-examples.php'
)
rsync -a "${local_playground_filters[@]}" --exclude '.git/' --exclude '.github/' --exclude 'build/' --exclude 'node_modules/' --include '/elearning/assets/journeys/coptic-primary-1-2/*.webp' --exclude '**/*.jpg' --exclude '**/*.jpeg' --exclude '**/*.png' --exclude '**/*.gif' --include '/elearning/assets/avatars/egyptian-children-v1.webp' --exclude '**/*.webp' --exclude '**/*.svg' --exclude '**/*.mp4' --exclude '**/*.mp3' --exclude '**/*.pdf' --exclude '**/*.zip' --exclude '**/*.docx' --exclude '**/*.xlsx' --exclude '**/*.pptx' --exclude '**/*.rar' --exclude '__OLD__/' "$source_dir/" "$release_dir/"
cp "$source_dir/build/manifest.json" "$release_dir/build/manifest.json"
