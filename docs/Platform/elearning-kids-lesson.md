# eLearning kids lesson journey (Taqs KG)

> Last updated: 2026-12-05 | Status: Teacher preview (reader 1127 only)

## Summary

Course 113 (طقس حضانة) lessons can run as a playful kids journey: pastel tiled
stage, tap-to-open doors, flip cards, tap-to-play video, a drag-and-drop
matching game and an ungraded **مراجعة الدرس** practice review with instant
feedback and stars. Design reference: the Canva "trivia night" theme chosen by
Emad on 2026-12-05, recoloured to the school navy and gold.

The canonical lesson fragment is unchanged and stays available under
**نص الدرس كاملًا**. Every sentence, question and answer is quoted from the
L1-KG book (`manhag/L1-KG_v2.pdf`) and the live lesson.

## Preview

`/elearning/Lessons/reader.php?id=1127&preview=kids`

Only allowlisted lessons load the journey: lesson id, course 113 and the exact
canonical `content_path` must all match the `$kidsLessonMaterials` entry in
`reader.php`. Other learners keep the normal reader.

## Files

| File | Role |
| --- | --- |
| `elearning/kids-lessons/<slug>.json` | Reviewed lesson material: steps, review questions, book page |
| `elearning/kids-lessons/activity.php` | Renders the stage and embeds the JSON |
| `elearning/js/elearning-kids-lesson.js` | Runtime: steps, drag and drop, practice review |
| `elearning/css/elearning-kids-lesson.css` | Scoped styles, light and `[data-mdb-theme=dark]` |
| `elearning/kids-lessons/fonts/` | Baloo Bhaijaan 2 (Arabic subset, weight 800) with its OFL licence |

## Behaviour

- Sounds use `ElearningExerciseFeedback` (respects the learner's sound
  setting); confetti uses `ElearningQuizCelebration` (respects reduced motion).
- Drag and drop uses pointer events; tap-then-tap and keyboard activation call
  the same placement action.
- **مراجعة الدرس** is a practice exercise, not a graded quiz: answers are
  revealed immediately and nothing is recorded. The graded lesson quiz, when
  published, keeps its existing flow.
- Practice state lives in memory and never marks LMS completion.

## Adding a lesson

1. Write `<slug>.json` from the book page only; tag the page in `source`.
2. Add the lesson to `$kidsLessonMaterials` in `reader.php`.
3. Teacher reviews the preview URL on a phone, in light and dark themes.
4. After approval, remove the `preview=kids` requirement for that lesson.
