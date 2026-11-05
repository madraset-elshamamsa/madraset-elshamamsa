#!/usr/bin/env bash
set -euo pipefail

: "${RELEASE_SHA:?}" "${SFTP_HOST:?}" "${SFTP_PORT:?}" "${SFTP_REMOTE_DIR:?}" "${SFTP_USERNAME:?}" "${SFTP_PASSWORD:?}"
[[ "$RELEASE_SHA" =~ ^[0-9a-f]{40}$ ]]
[[ "$SFTP_HOST" =~ ^[A-Za-z0-9.-]+$ && "$SFTP_PORT" =~ ^[0-9]+$ ]]
[[ "${SFTP_REMOTE_DIR%/}" == /madraset-elshamamsa.com ]]

# An older retained release has no automatic registry lookup. Leave the key in place.
runtime=madraset-elshamamsa.com/php/elearning/CrosswordQuiz.php
if ! git grep -q -F 'crossword-registry-v1.json' "$RELEASE_SHA" -- "$runtime"; then
    exit 0
fi

umask 077
scratch="$(mktemp -d)"
trap 'rm -rf -- "$scratch"' EXIT
git show "$RELEASE_SHA:$runtime" > "$scratch/CrosswordQuiz.php"
git show "$RELEASE_SHA:resources/elearning/coptic-crossword-1061-private-definition.json" > "$scratch/definition.json"
php -r '
    require $argv[1] . "/CrosswordQuiz.php";
    $quiz = json_decode(file_get_contents($argv[1] . "/definition.json"), true, 64, JSON_THROW_ON_ERROR);
    if ($quiz["lesson_id"] !== 1061 || $quiz["version"] !== 1 ||
        CrosswordQuiz::definitionHash($quiz) !== "99a3a5b622e6fb5d711ea1bc07bbaf7fb7f123c2e57e28d4b468e97185037141") {
        throw new RuntimeException("Unexpected Numbers quiz definition");
    }
    echo json_encode(["decimal_storage_ready" => true, "quizzes" => [6 => $quiz]], JSON_THROW_ON_ERROR);
' "$scratch" > "$scratch/registry.json"

remote='/.madraset-private/crossword-registry-v1.json'
pending="$remote.${scratch##*/}"
transfer() {
    LFTP_PASSWORD="$SFTP_PASSWORD" lftp --user "$SFTP_USERNAME" --env-password \
        --port "$SFTP_PORT" --execute "set sftp:auto-confirm yes; set cmd:fail-exit yes; $1; bye" "sftp://$SFTP_HOST"
}

if transfer "get $remote -o $scratch/readback.json"; then
    cmp -s "$scratch/registry.json" "$scratch/readback.json"
else
    transfer "mkdir -p /.madraset-private; chmod 700 /.madraset-private; put $scratch/registry.json -o $pending; chmod 600 $pending; mv $pending $remote; get $remote -o $scratch/readback.json"
    cmp -s "$scratch/registry.json" "$scratch/readback.json"
fi
echo 'Verified the private crossword registry over SFTP.'
