-- L5 Numbers crossword registration, reviewed 2026-11-03. NEVER AUTO-EXECUTE.
-- Medium risk: inserts at most one INACTIVE quiz. No lesson/content/attempt changes.
-- Preconditions: human-reviewed preflight, verified backup, decimal storage and exact bindings.
-- Stop if any quiz already belongs to this lesson; never replace an existing assessment.
-- The title/pass threshold/version/hash must match the private definition exactly.
-- Human must first recompute the canonical definition hash offline. SQL cannot read
-- or authenticate the private JSON. Confirm uq_quiz_content_key and coordinate all
-- quiz writers: NOT EXISTS alone does not serialize a competing different key.
INSERT INTO el_quizzes
    (lesson_id,title,pass_percentage,content_key,content_version,content_hash,is_published)
SELECT l.id,'اختبار كلمات متقاطعة · الأرقام — الصيغ والعدد المركب',60,
       'coptic-e3dady-numbers-crossword-v1',1,
       '99a3a5b622e6fb5d711ea1bc07bbaf7fb7f123c2e57e28d4b468e97185037141',0
FROM el_lessons l
JOIN el_courses c ON c.id=l.course_id
JOIN el_schools s ON s.id=c.school_id
WHERE l.id=1061 AND BINARY l.url=BINARY 'coptic-e3dady-numbers'
  AND BINARY c.url=BINARY 'coptic-e3dady' AND BINARY s.url=BINARY 'coptic'
  AND l.to_publish=1 AND (l.publish_date IS NULL OR l.publish_date<=NOW())
  AND BINARY l.content_path=BINARY 'elearning/coptic-e3dady/coptic-e3dady-numbers.html'
  AND NOT EXISTS (SELECT 1 FROM el_quizzes existing WHERE existing.lesson_id=l.id)
  AND NOT EXISTS (SELECT 1 FROM el_quizzes existing WHERE existing.content_key='coptic-e3dady-numbers-crossword-v1')
  AND EXISTS (
      SELECT 1 FROM information_schema.COLUMNS
      WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='el_quiz_attempts'
        AND COLUMN_NAME='score_percentage' AND DATA_TYPE='decimal'
        AND NUMERIC_SCALE>=1 AND NUMERIC_PRECISION-NUMERIC_SCALE>=3
        AND IS_NULLABLE='NO'
  );
-- Check immediately: exactly one new row on first application; zero on rerun or a failed guard.
SELECT ROW_COUNT() AS inserted_quizzes;
SELECT id,lesson_id,title,pass_percentage,content_key,content_version,content_hash,is_published
FROM el_quizzes WHERE content_key='coptic-e3dady-numbers-crossword-v1';
-- Keep is_published=0. Install/verify the private registry using this actual quiz ID,
-- deploy/review the graded quiz runtime, and test persistence before a separate publication proposal.
-- Rollback: leave the row unpublished and retain it and all evidence. No DELETE statement is authorized.
