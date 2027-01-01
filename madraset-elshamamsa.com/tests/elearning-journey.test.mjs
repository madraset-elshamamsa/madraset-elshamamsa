import assert from 'node:assert/strict';
import { readFile, stat } from 'node:fs/promises';
import path from 'node:path';
import test from 'node:test';
import { fileURLToPath } from 'node:url';

const siteRoot = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '..');

const source = (relativePath) => readFile(path.join(siteRoot, relativePath), 'utf8');

test('journey registry configures the Coptic primary pilot without database changes', async () => {
    const registry = await source('elearning/journeys/course-journeys.php');

    assert.match(registry, /'coptic-primary-1-2'/);
    assert.match(registry, /'enabled'\s*=>\s*true/);
    assert.match(registry, /'day'\s*=>\s*'\/elearning\/assets\/journeys\/coptic-primary-1-2\/world-day-v2\.webp'/);
    assert.match(registry, /'night'\s*=>\s*'\/elearning\/assets\/journeys\/coptic-primary-1-2\/world-night-v2\.webp'/);
    assert.match(registry, /'coptic-primary-1-2-letters'/);
    assert.match(registry, /'coptic-primary-1-2-conversation-words'/);
    assert.match(registry, /landmark-generic\.webp/);
    assert.match(registry, /'soundscape'/);
    assert.doesNotMatch(registry, /\b(?:SELECT|INSERT|UPDATE|DELETE|DROP|ALTER)\b/i);
    assert.doesNotMatch(registry, /Ø|Ù|Ã|�|\\u[0-9a-f]{4}/i);
});

test('pilot registry maps the complete four-unit curriculum to distinct landmarks and positions', async () => {
    const registry = await source('elearning/journeys/course-journeys.php');

    for (const unit of ['ليه أتعلم قبطي؟', 'الحروف', 'كلمات للمحادثة', 'الأرقام']) {
        assert.ok(registry.includes(unit), `missing curriculum unit: ${unit}`);
    }
    assert.match(registry, /landmark-why-coptic\.webp/);
    assert.match(registry, /landmark-numbers\.webp/);
    assert.match(registry, /curriculum/);
    assert.match(registry, /matchNames/);
    assert.doesNotMatch(registry, /\$index\s*%\s*max\(1,\s*count\(\$route\)\)/);
});

test('pilot artwork is present, optimized, and uses WebP containers', async () => {
    const assets = [
        'world-day.webp',
        'world-night.webp',
        'world-day-v2.webp',
        'world-night-v2.webp',
        'landmark-why-coptic.webp',
        'landmark-numbers.webp',
        'landmark-letters.webp',
        'landmark-conversation.webp',
        'landmark-generic.webp',
    ];

    for (const asset of assets) {
        const relativePath = `elearning/assets/journeys/coptic-primary-1-2/${asset}`;
        const info = await stat(path.join(siteRoot, relativePath));
        const bytes = await readFile(path.join(siteRoot, relativePath));
        assert.ok(info.size > 1024, `${asset} should not be an empty placeholder`);
        assert.equal(bytes.subarray(0, 4).toString('ascii'), 'RIFF');
        assert.equal(bytes.subarray(8, 12).toString('ascii'), 'WEBP');
    }
});

test('configured course template progressively enhances the existing lesson list', async () => {
    const template = await source('elearning/_templates/course.php');

    assert.match(template, /require_once __DIR__ \. '\/\.\.\/journeys\/course-journeys\.php'/);
    assert.match(template, /image_url, summary/);
    assert.match(template, /id="el-journey"/);
    assert.match(template, /id="el-journey-map"/);
    assert.match(template, /id="el-journey-start"/);
    assert.match(template, /ابدأ الرحلة/);
    assert.match(template, /id="el-journey-sound"/);
    assert.match(template, /id="el-journey-volume"/);
    assert.match(template, /aria-controls="el-journey-sound-panel"/);
    assert.match(template, /id="el-journey-list-toggle"/);
    assert.match(template, /id="el-journey-list"/);
    assert.match(template, /window\.ElearningJourney\s*=/);
    assert.match(template, /elearning-journey\.css\?v=\d+/);
    assert.match(template, /elearning-journey\.js\?v=\d+/);
    assert.match(template, /'worldGeometry' => \$journeyConfig\['worldGeometry'\]/);
    assert.match(template, /elearning_lesson_href\(\$lesson\)/);
    assert.doesNotMatch(template, /Ø|Ù|Ã|�|\\u[0-9a-f]{4}/i);
});

test('template uses published rows only and switches overflowing courses to an ordered extended path', async () => {
    const template = await source('elearning/_templates/course.php');

    assert.match(template, /WHERE course_id = :cid AND to_publish = 1/);
    assert.match(template, /elearning_journey_match_unit/);
    assert.match(template, /is-long/);
    assert.doesNotMatch(template, /\$index\s*%\s*max\(1,\s*count\(\$route\)\)/);
});

test('journey styles cover responsive RTL, themes, touch, focus, and reduced motion', async () => {
    const styles = await source('elearning/css/elearning-journey.css');

    assert.match(styles, /\.el-journey/);
    assert.match(styles, /inset-inline/);
    assert.match(styles, /--el-journey-world-day/);
    assert.match(styles, /--el-journey-world-night/);
    assert.match(styles, /@media \(min-width:\s*768px\)/);
    assert.match(styles, /--el-journey-landmark-size:\s*clamp\(5rem,\s*10svh,\s*8\.5rem\)/);
    assert.match(styles, /@media \(pointer:\s*coarse\)/);
    assert.match(styles, /min-(?:width|height):\s*44px/);
    assert.match(styles, /:focus-visible/);
    assert.match(styles, /@media \(prefers-reduced-motion:\s*reduce\)/);
    assert.doesNotMatch(styles, /transition:\s*width/);
    assert.doesNotMatch(styles, /margin-(?:left|right)|padding-(?:left|right)/);
});

test('journey script reuses progress data and provides persistent gesture-safe audio', async () => {
    const script = await source('elearning/js/elearning-journey.js');

    assert.match(script, /ElearningApi\.loadSession/);
    assert.match(script, /\/api\/index\.php\/elearning\/progress\?course_id=/);
    assert.match(script, /completed_lessons/);
    assert.match(script, /in_progress_lessons/);
    assert.match(script, /recommendedId/);
    assert.match(script, /completedCount/);
    assert.match(script, /elJourneyAudio:v1/);
    assert.match(script, /AudioContext|webkitAudioContext/);
    assert.match(script, /createOscillator/);
    assert.match(script, /createBiquadFilter/);
    assert.match(script, /localStorage/);
    assert.match(script, /visibilitychange/);
    assert.match(script, /pagehide/);
    assert.match(script, /aria-current/);
    assert.match(script, /dataset\.journeyLabel/);
    assert.match(script, /status\.textContent/);
    assert.match(script, /aria-pressed/);
    assert.match(script, /soundPanel\.hidden\s*=\s*false/);
    assert.match(script, /stored\.volume\s*!==\s*undefined/);
    assert.match(script, /event\.key\s*!==\s*'Escape'/);
    assert.doesNotMatch(script, /dblclick/);
    assert.doesNotMatch(script, /\.disabled\s*=\s*true[^\n]*lesson|preventDefault\(\)[^\n]*lesson/i);
});
