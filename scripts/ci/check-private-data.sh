#!/usr/bin/env bash
# Fails when tracked files include graded-quiz answer keys or other data that
# must stay in the private elearning-private repository. This repository is public.
set -euo pipefail

status=0

# 1. File names reserved for private answer keys.
if names="$(git ls-files | grep -E '(^|/)([^/]*-private-definition\.json|[^/]*quiz-templates\.json|[^/]*answer_keys[^/]*\.sql)$')"; then
    printf 'Private answer-key files must live in elearning-private, not here:\n%s\n' "$names" >&2
    status=1
fi

# 2. SQL that inserts graded questions or answers.
if sql="$(git ls-files -z -- '*.sql' | xargs -0 -r grep -liE 'INSERT[[:space:]]+(IGNORE[[:space:]]+)?INTO[[:space:]]+(`?[A-Za-z0-9_]+`?\.)?`?(el_quiz_answers|el_quiz_questions|el_quiz_answer_keys)`?([^A-Za-z0-9_]|$)' --)"; then
    printf 'SQL that inserts graded questions or answers must live in elearning-private:\n%s\n' "$sql" >&2
    status=1
fi

# 3. SQL that carries a graded definition with its answers.
if defs="$(git ls-files -z -- '*.sql' | xargs -0 -r grep -lE '"answer"[[:space:]]*:' --)"; then
    printf 'SQL with graded quiz answers must live in elearning-private:\n%s\n' "$defs" >&2
    status=1
fi

# 4. Database dumps and local secret files.
if dumps="$(git ls-files | grep -E '(^|/)(\.env|\.dev\.vars|secrets\.php|[^/]*\.sql\.gz|[0-9]+_shamamsa(\.anonymized)?\.sql)$')"; then
    printf 'Secrets or database dumps must never be committed:\n%s\n' "$dumps" >&2
    status=1
fi

if [ "$status" -eq 0 ]; then
    echo 'No private quiz data, secrets or dumps found.'
fi
exit "$status"
