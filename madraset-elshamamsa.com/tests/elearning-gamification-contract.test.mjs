import assert from 'node:assert/strict';
import { readFile } from 'node:fs/promises';
import path from 'node:path';
import test from 'node:test';
import { fileURLToPath } from 'node:url';

const siteRoot = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '..');
const repoRoot = path.resolve(siteRoot, '..');

test('migration 009 defines the private gamification state without destructive SQL', async () => {
    const sql = await readFile(
        path.join(repoRoot, 'db_migrations', '009_elearning_gamification.sql'),
        'utf8'
    );

    for (const table of [
        'el_gamification_preferences',
        'el_learning_days',
        'el_weekly_progress',
        'el_badge_definitions',
        'el_user_badges',
    ]) {
        assert.match(sql, new RegExp(`CREATE TABLE IF NOT EXISTS ${table}\\b`));
    }

    for (const code of [
        'first_lesson',
        'five_lessons',
        'weekly_goal',
        'four_week_streak',
        'first_quiz_pass',
        'perfect_quiz',
        'first_course',
    ]) {
        assert.match(sql, new RegExp(`'${code}'`));
    }

    assert.doesNotMatch(sql, /(?:^|\n)\s*(?:DROP|TRUNCATE|DELETE)\b/im);
    assert.doesNotMatch(sql, /Ø|Ù|Ã|�|\\u[0-9a-f]{4}/i);
});

test('e-learning endpoints expose the compatible gamification contract', async () => {
    const endpointDir = path.join(siteRoot, 'api', 'endpoints', 'elearning');
    const [router, mark, quiz, dashboard, goal, repository, quizRepository] = await Promise.all([
        readFile(path.join(endpointDir, 'router.php'), 'utf8'),
        readFile(path.join(endpointDir, 'mark_progress.php'), 'utf8'),
        readFile(path.join(endpointDir, 'submit_quiz.php'), 'utf8'),
        readFile(path.join(endpointDir, 'get_dashboard_stats.php'), 'utf8'),
        readFile(path.join(endpointDir, 'set_gamification_goal.php'), 'utf8'),
        readFile(path.join(siteRoot, 'php', 'elearning', 'PdoGamificationRepository.php'), 'utf8'),
        readFile(path.join(siteRoot, 'php', 'elearning', 'PdoQuizRepository.php'), 'utf8'),
    ]);

    assert.match(router, /case 'gamification_goal':/);
    assert.match(mark, /recordLessonCompletion/);
    assert.match(mark, /SELECT status, completed_at FROM el_user_progress/);
    assert.match(mark, /new DateTimeImmutable\(\s*\$canonicalProgress\['completed_at'\]/s);
    assert.match(mark, /\$completionTime,\s*\$now/s);
    assert.doesNotMatch(mark, /\$wasCompleted/);
    assert.match(mark, /to_publish = 1/);
    assert.match(mark, /'new_badges'/);
    assert.match(quiz, /recordQuizResult/);
    assert.match(quiz, /'new_badges'/);
    assert.match(quizRepository, /JOIN el_lessons l ON l\.id = q\.lesson_id/);
    assert.match(quizRepository, /l\.to_publish = 1/);
    assert.match(dashboard, /getSummary/);
    assert.match(dashboard, /'gamification'/);
    assert.match(goal, /csrf_validate\('elearning-progress'/);
    assert.match(goal, /scheduleWeeklyTarget/);
    assert.match(goal, /target_days/);
    assert.match(repository, /INSERT IGNORE INTO el_learning_days/);
    assert.match(repository, /function reconcileWeeklyProgress/);
    assert.match(repository, /pending_effective_on/);
    assert.match(repository, /CASE\s+WHEN :pending_effective_on IS NOT NULL/s);
    assert.doesNotMatch(repository, /learning_week\.(?:user_id|week_start|created_at)/);
    assert.match(repository, /targeted_week\.user_id/);
    assert.match(
        repository,
        /ON DUPLICATE KEY UPDATE\s+active_days = VALUES\(active_days\)/s
    );
    assert.match(
        repository,
        /VALUES\(active_days\) >= el_weekly_progress\.target_days/
    );
    assert.doesNotMatch(repository, /target_days\s*=\s*VALUES\(target_days\)/);
    assert.match(repository, /MOD\(DAYOFWEEK\(activity_date\), 7\)/);
    assert.match(repository, /JOIN el_lessons published_lesson/);
    assert.match(repository, /published_lesson\.to_publish = 1/);
    assert.match(repository, /COUNT\(DISTINCT CASE WHEN p\.passed = 1 THEN p\.quiz_id END\)/);

    for (const source of [mark, quiz, dashboard, goal, repository, quizRepository]) {
        assert.doesNotMatch(source, /Ø|Ù|Ã|�|\\u[0-9a-f]{4}/i);
    }
});

test('lesson completion preserves a timestamp and reconciles legacy null timestamps', async () => {
    const [mark, repository] = await Promise.all([
        readFile(
            path.join(siteRoot, 'api', 'endpoints', 'elearning', 'mark_progress.php'),
            'utf8'
        ),
        readFile(
            path.join(siteRoot, 'php', 'elearning', 'PdoGamificationRepository.php'),
            'utf8'
        ),
    ]);

    const completedAtAssignment = mark.indexOf('completed_at = CASE');
    const statusAssignment = mark.indexOf('status = IF', completedAtAssignment);

    assert.notEqual(
        completedAtAssignment,
        -1,
        'the upsert must resolve completed_at explicitly'
    );
    assert.ok(
        statusAssignment > completedAtAssignment,
        'completed_at must be resolved before status is mutated'
    );
    assert.match(
        mark,
        /WHEN status = "completed"\s+THEN COALESCE\(completed_at, updated_at\)/s
    );
    assert.match(
        repository,
        /COALESCE\(p\.completed_at, p\.updated_at\)/
    );
    assert.doesNotMatch(repository, /p\.completed_at IS NOT NULL/);
});

test('dashboard and reader expose an accessible RTL gamification experience', async () => {
    const [dashboardPage, dashboardPartial, dashboardScript, readerPage, readerScript, styles] = await Promise.all([
        readFile(path.join(siteRoot, 'elearning', 'index.php'), 'utf8'),
        readFile(path.join(siteRoot, 'elearning', 'Dashboard', 'gamification-panel.php'), 'utf8'),
        readFile(path.join(siteRoot, 'elearning', 'js', 'elearning-dashboard.js'), 'utf8'),
        readFile(path.join(siteRoot, 'elearning', 'Lessons', 'reader.php'), 'utf8'),
        readFile(path.join(siteRoot, 'elearning', 'js', 'elearning-reader.js'), 'utf8'),
        readFile(path.join(siteRoot, 'elearning', 'css', 'elearning.css'), 'utf8'),
    ]);
    const dashboardMarkup = dashboardPage + dashboardPartial;

    assert.match(dashboardMarkup, /id="el-gamification-section"/);
    assert.match(dashboardMarkup, /id="el-weekly-goal-form"/);
    assert.match(dashboardMarkup, /id="el-badge-list"/);
    assert.match(dashboardMarkup, /aria-live="polite"/);
    assert.match(dashboardScript, /hydrateGamification/);
    assert.match(dashboardScript, /\/api\/index\.php\/elearning\/gamification_goal/);
    assert.match(dashboardScript, /setAttribute\('aria-valuenow'/);
    assert.match(dashboardScript, /Math\.min\(active, target\)/);
    assert.match(readerPage, /id="el-achievement-toast"/);
    assert.match(readerScript, /showBadgeCelebration/);
    assert.match(readerScript, /result\.new_badges/);
    assert.match(styles, /@media \(prefers-reduced-motion: reduce\)/);
    assert.match(styles, /\.el-gamification/);
    assert.match(styles, /left: 50%/);
    assert.doesNotMatch(styles, /inset-inline-start:\s*50%/);
    assert.match(dashboardMarkup, /elearning-dashboard\.js\?v=\d+/);
    assert.match(readerPage, /elearning-reader\.js\?v=\d+/);

    for (const source of [dashboardMarkup, dashboardScript, readerPage, readerScript, styles]) {
        assert.doesNotMatch(source, /Ø|Ù|Ã|�/i);
    }
});
