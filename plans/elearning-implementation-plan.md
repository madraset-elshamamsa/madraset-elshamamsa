# E-Learning Platform Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Finish the same-domain e-learning MVP as a polished learning product with reliable course navigation, lesson reading, progress tracking, and a clear path to quizzes and richer content.

**Architecture:** Keep the platform under `madraset-elshamamsa.com/elearning/` so it shares the existing PHP/MySQL application, session cookie, common layout, and deployment flow. Use cacheable PHP-rendered pages for public LMS structure, then hydrate user-specific state through authenticated JSON endpoints under `madraset-elshamamsa.com/api/endpoints/elearning/`. Keep lesson content addressable through database metadata and local/CDN-backed HTML fragments.

**Tech Stack:** PHP, MySQL, PDO, existing `SessionManager`, existing CSRF helper, vanilla JavaScript, MDB UI Kit, Font Awesome, CSS, Vite shared asset pipeline, Docker Compose for local runtime.

---

## Source Context

Read these files before implementation:

- `AGENTS.md`
- `docs/Platform/devex-ai-environment.md`
- `docs/content/elearning-platform.md`
- `docs/content/elearning-platform/P0-Core LMS Architecture.md`
- `docs/content/elearning-platform/P0-Authentication - User Accounts.md`
- `docs/content/elearning-platform/P0-Lesson Reader UI.md`
- `docs/content/elearning-platform/P0-User Progress Tracking.md`
- `docs/content/elearning-platform/P0-Dashboard and Profile UI.md`
- `docs/content/elearning-platform/progress.md`
- `db_migrations/003_elearning_schema.sql`
- `madraset-elshamamsa.com/elearning/`
- `madraset-elshamamsa.com/api/endpoints/elearning/`

Current implementation status:

- `db_migrations/003_elearning_schema.sql` defines core LMS tables and seeds `taqs` and `al7an`.
- `madraset-elshamamsa.com/elearning/index.php` renders the LMS dashboard shell and school cards.
- `madraset-elshamamsa.com/elearning/_templates/school.php` renders a school page and course cards.
- `madraset-elshamamsa.com/elearning/_templates/course.php` renders the course lesson list.
- `madraset-elshamamsa.com/elearning/Lessons/reader.php` renders the lesson reader, sidebar, and completion CTA.
- `madraset-elshamamsa.com/api/endpoints/elearning/get_progress.php`, `mark_progress.php`, and `get_dashboard_stats.php` exist.

Known gaps to fix first:

- Reader JavaScript calls `/api/index.php/elearning/mark_progress`, but the router only exposes `mark`.
- Several pages infer login state from the presence of a CSRF meta tag. Because `head-includes.php` always emits a meta element, this is not a reliable auth signal for cacheable LMS pages.
- `elearning/_templates/course.php` uses `$lesson['media_url']` without selecting `media_url`.
- `get_dashboard_stats.php` returns `lesson_url` from `el_lessons.url`, but the dashboard needs a working reader URL.
- Seed data does not include the `coptic` school, although `elearning/coptic/index.php` exists.
- Reader CSS and JavaScript are embedded in `reader.php`, making the page hard to maintain.
- `login.php` accepts LMS redirects in links but does not honor the `redirect` query parameter after successful login.
- The MVP lacks a repeatable seed/content fixture that makes dashboard, school, course, reader, and progress flows testable.

## File Ownership Map

Primary files to modify:

- `madraset-elshamamsa.com/api/endpoints/elearning/router.php` - e-learning API route aliases.
- `madraset-elshamamsa.com/api/endpoints/elearning/get_progress.php` - course and school progress JSON.
- `madraset-elshamamsa.com/api/endpoints/elearning/get_dashboard_stats.php` - dashboard hydration JSON.
- `madraset-elshamamsa.com/api/endpoints/elearning/mark_progress.php` - authenticated progress writes.
- `madraset-elshamamsa.com/api/index.php` - route parsing compatibility checks only if needed.
- `madraset-elshamamsa.com/elearning/index.php` - dashboard markup and script extraction.
- `madraset-elshamamsa.com/elearning/_templates/school.php` - school page markup and script extraction.
- `madraset-elshamamsa.com/elearning/_templates/course.php` - course lesson list query and markup.
- `madraset-elshamamsa.com/elearning/Lessons/reader.php` - reader markup, script extraction, and CSS extraction.
- `madraset-elshamamsa.com/elearning/css/elearning.css` - shared LMS visual system.
- `madraset-elshamamsa.com/login.php` - safe redirect support after LMS login.

Files to create:

- `madraset-elshamamsa.com/api/endpoints/elearning/get_session.php` - authenticated LMS session bootstrap and CSRF token response.
- `madraset-elshamamsa.com/elearning/js/elearning-api.js` - shared fetch helpers.
- `madraset-elshamamsa.com/elearning/js/elearning-dashboard.js` - dashboard hydration.
- `madraset-elshamamsa.com/elearning/js/elearning-school.js` - school page progress hydration.
- `madraset-elshamamsa.com/elearning/js/elearning-course.js` - course lesson status hydration.
- `madraset-elshamamsa.com/elearning/js/elearning-reader.js` - reader sidebar, progress, and completion behavior.
- `madraset-elshamamsa.com/elearning/css/elearning-reader.css` - reader-specific layout.
- `db_migrations/004_elearning_seed_content.sql` - additive seed data for reliable MVP testing.
- `cdn/content/elearning/taqs/introduction-to-taqs.html` - first testable lesson content fragment.

Files to avoid changing:

- `node_modules/`
- Existing binary/audio/PDF assets unless the user gives a separate approval.
- Existing applied production SQL migrations. Add a new migration for additive seed and indexes.

## Implementation Principles

- Keep `/elearning` public pages cacheable. Do not server-render personalized progress into cacheable HTML.
- Use API hydration for logged-in user state.
- Protect all POST routes with `SessionManager::validateSession()` and CSRF validation.
- Keep SQL changes review-first. Do not auto-execute SQL from an agent session.
- Keep visual polish focused on the LMS views only.
- Prefer plain PHP and vanilla JS modules before introducing a new framework.
- Keep the content model stable enough that Astro extraction remains possible after the MVP proves itself.

---

### Task 1: Stabilize API Routes And Obvious Runtime Bugs

**Files:**

- Modify: `madraset-elshamamsa.com/api/endpoints/elearning/router.php`
- Modify: `madraset-elshamamsa.com/elearning/Lessons/reader.php`
- Modify: `madraset-elshamamsa.com/elearning/_templates/course.php`
- Modify: `madraset-elshamamsa.com/api/endpoints/elearning/get_dashboard_stats.php`

- [ ] **Step 1: Add route aliases for progress writes**

Replace the router switch in `madraset-elshamamsa.com/api/endpoints/elearning/router.php` with this compatible switch:

```php
switch ($elearning_endpoint) {
    case 'progress':
        require __DIR__ . '/get_progress.php';
        break;

    case 'mark':
    case 'mark_progress':
        require __DIR__ . '/mark_progress.php';
        break;

    case 'dashboard':
        require __DIR__ . '/get_dashboard_stats.php';
        break;

    case 'session':
        require __DIR__ . '/get_session.php';
        break;

    default:
        http_response_code(404);
        echo json_encode(['error' => 'Unknown elearning endpoint: ' . $elearning_endpoint]);
        break;
}
```

- [ ] **Step 2: Normalize frontend progress write URLs**

In `madraset-elshamamsa.com/elearning/Lessons/reader.php`, replace both occurrences of:

```javascript
fetch('/api/index.php/elearning/mark_progress', {
```

with:

```javascript
fetch('/api/index.php/elearning/mark', {
```

Expected search result after the edit:

```powershell
Select-String -Path madraset-elshamamsa.com/elearning/Lessons/reader.php -Pattern "mark_progress"
```

Expected: no matches.

- [ ] **Step 3: Select `media_url` in the course lesson list**

In `madraset-elshamamsa.com/elearning/_templates/course.php`, change the lesson query from:

```php
'SELECT id, name, url, section_id, sort_order
 FROM el_lessons
 WHERE course_id = :cid
 ORDER BY sort_order ASC, id ASC'
```

to:

```php
'SELECT id, name, url, section_id, sort_order, media_url, estimated_minutes
 FROM el_lessons
 WHERE course_id = :cid AND to_publish = 1
 ORDER BY sort_order ASC, id ASC'
```

- [ ] **Step 4: Return a working reader URL from dashboard stats**

In `madraset-elshamamsa.com/api/endpoints/elearning/get_dashboard_stats.php`, after fetching `$resumeLesson`, normalize the URL:

```php
if ($resumeLesson) {
    $resumeLesson['lesson_url'] = '/elearning/Lessons/reader.php?id=' . (int) $resumeLesson['lesson_id'];
}
```

- [ ] **Step 5: Run focused route searches**

Run:

```powershell
Get-ChildItem -Recurse -File madraset-elshamamsa.com/elearning, madraset-elshamamsa.com/api/endpoints/elearning |
  Where-Object { $_.Extension -in '.php', '.js' } |
  Select-String -Pattern "mark_progress|/elearning/mark'"
```

Expected:

- Router may include `mark_progress` as backward-compatible alias.
- Reader uses `/api/index.php/elearning/mark`.

- [ ] **Step 6: Commit**

```bash
git add madraset-elshamamsa.com/api/endpoints/elearning/router.php madraset-elshamamsa.com/elearning/Lessons/reader.php madraset-elshamamsa.com/elearning/_templates/course.php madraset-elshamamsa.com/api/endpoints/elearning/get_dashboard_stats.php
git commit -m "fix: stabilize elearning routes and lesson data"
```

---

### Task 2: Add Auth Bootstrap And CSRF For LMS API Writes

**Files:**

- Create: `madraset-elshamamsa.com/api/endpoints/elearning/get_session.php`
- Modify: `madraset-elshamamsa.com/api/endpoints/elearning/router.php`
- Modify: `madraset-elshamamsa.com/api/endpoints/elearning/mark_progress.php`
- Create: `madraset-elshamamsa.com/elearning/js/elearning-api.js`

- [ ] **Step 1: Create `get_session.php`**

Create `madraset-elshamamsa.com/api/endpoints/elearning/get_session.php`:

```php
<?php
/**
 * GET /api/index.php/elearning/session
 *
 * Returns the authenticated LMS session state and a CSRF token for LMS writes.
 */

include_once $_SERVER['DOCUMENT_ROOT'] . '/api/config.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/php/security_helpers/SessionManager.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/php/security_helpers/csrf.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    echo json_encode(['error' => 'Method Not Allowed']);
    exit;
}

$session = SessionManager::validateSession();
if (!$session || !isset($session['user_id'])) {
    http_response_code(401);
    echo json_encode(['authenticated' => false]);
    exit;
}

$token = CSRF::generateToken('elearning-progress');

echo json_encode([
    'authenticated' => true,
    'user_id' => (int) $session['user_id'],
    'csrf_token' => $token,
]);
```

- [ ] **Step 2: Validate CSRF in `mark_progress.php`**

In `madraset-elshamamsa.com/api/endpoints/elearning/mark_progress.php`, add the CSRF helper require:

```php
require_once $_SERVER['DOCUMENT_ROOT'] . '/php/security_helpers/csrf.php';
```

Immediately after the session check, add:

```php
if (!csrf_validate('elearning-progress', false)) {
    http_response_code(403);
    echo json_encode(['error' => 'CSRF validation failed']);
    exit;
}
```

Important: use `false` for the second argument so one token can support both the automatic `in_progress` write and the explicit `completed` write during the same reader visit.

- [ ] **Step 3: Create shared API helper**

Create `madraset-elshamamsa.com/elearning/js/elearning-api.js`:

```javascript
(function (window) {
  "use strict";

  const state = {
    sessionLoaded: false,
    authenticated: false,
    csrfToken: "",
  };

  function requestJson(url, options) {
    return fetch(
      url,
      Object.assign(
        {
          credentials: "include",
          headers: { Accept: "application/json" },
        },
        options || {},
      ),
    ).then(function (response) {
      if (!response.ok) {
        const error = new Error("HTTP " + response.status);
        error.status = response.status;
        throw error;
      }
      return response.json();
    });
  }

  function loadSession() {
    if (state.sessionLoaded) {
      return Promise.resolve(state);
    }

    return requestJson("/api/index.php/elearning/session")
      .then(function (data) {
        state.sessionLoaded = true;
        state.authenticated = !!data.authenticated;
        state.csrfToken = data.csrf_token || "";
        return state;
      })
      .catch(function (error) {
        state.sessionLoaded = true;
        state.authenticated = false;
        state.csrfToken = "";
        if (error.status !== 401) {
          console.error("E-learning session bootstrap failed:", error);
        }
        return state;
      });
  }

  function getJson(url) {
    return requestJson(url);
  }

  function postJson(url, payload) {
    return requestJson(url, {
      method: "POST",
      headers: {
        Accept: "application/json",
        "Content-Type": "application/json",
        "X-CSRF-Token": state.csrfToken,
      },
      body: JSON.stringify(payload || {}),
    });
  }

  window.ElearningApi = {
    state: state,
    loadSession: loadSession,
    getJson: getJson,
    postJson: postJson,
  };
})(window);
```

- [ ] **Step 4: Load the helper on LMS pages**

Add this script tag before page-specific e-learning scripts on dashboard, school, course, and reader pages:

```html
<script src="/elearning/js/elearning-api.js?v=1"></script>
```

Files:

- `madraset-elshamamsa.com/elearning/index.php`
- `madraset-elshamamsa.com/elearning/_templates/school.php`
- `madraset-elshamamsa.com/elearning/_templates/course.php`
- `madraset-elshamamsa.com/elearning/Lessons/reader.php`

- [ ] **Step 5: Verify unauthenticated write protection**

With the site running locally or in a staging environment, run an unauthenticated POST:

```bash
curl -i -X POST "http://localhost:8080/api/index.php/elearning/mark" \
  -H "Content-Type: application/json" \
  --data "{\"lesson_id\":1,\"status\":\"completed\"}"
```

Expected: `401 Unauthorized`.

- [ ] **Step 6: Verify authenticated write requires CSRF**

Using an authenticated browser session, send the same POST without `X-CSRF-Token`.

Expected: `403 CSRF validation failed`.

- [ ] **Step 7: Commit**

```bash
git add madraset-elshamamsa.com/api/endpoints/elearning/get_session.php madraset-elshamamsa.com/api/endpoints/elearning/router.php madraset-elshamamsa.com/api/endpoints/elearning/mark_progress.php madraset-elshamamsa.com/elearning/js/elearning-api.js madraset-elshamamsa.com/elearning/index.php madraset-elshamamsa.com/elearning/_templates/school.php madraset-elshamamsa.com/elearning/_templates/course.php madraset-elshamamsa.com/elearning/Lessons/reader.php
git commit -m "feat: add elearning session bootstrap"
```

---

### Task 3: Add Additive Seed Data And A Testable Lesson Fixture

**Files:**

- Create: `db_migrations/004_elearning_seed_content.sql`
- Create: `cdn/content/elearning/taqs/introduction-to-taqs.html`

- [ ] **Step 1: Create a small lesson content fixture**

Create `cdn/content/elearning/taqs/introduction-to-taqs.html`:

```html
<h2>Introduction</h2>
<p>
  This lesson is a stable fixture for validating the e-learning reader, progress
  tracking, and course navigation flow.
</p>

<h2>Learning Goals</h2>
<ul>
  <li>Understand the course structure.</li>
  <li>Confirm that the reader can load HTML lesson content.</li>
  <li>
    Confirm that progress can move from not started to in progress to completed.
  </li>
</ul>

<blockquote>
  This fixture should be replaced by real curriculum content after the MVP flow
  is verified.
</blockquote>
```

- [ ] **Step 2: Create additive seed migration**

Create `db_migrations/004_elearning_seed_content.sql`:

```sql
-- =============================================================
-- Migration 004: E-Learning MVP Seed Content
-- Adds a minimal published course and lesson set for testable MVP flow.
-- Review before running. Safe to re-run because IDs and URLs are stable.
-- =============================================================

INSERT IGNORE INTO el_schools (id, name, description, url, sort_order) VALUES
    (3, 'Coptic', 'Learn Coptic language foundations through structured lessons.', 'coptic', 3);

INSERT IGNORE INTO el_courses (
    id, school_id, instructor_id, name, description, url, image_url, level, sections, sort_order
) VALUES
    (
        101,
        1,
        NULL,
        'Taqs Foundations',
        'A starter course used to validate the e-learning platform flow.',
        'taqs-foundations',
        NULL,
        1,
        JSON_ARRAY('Foundation'),
        1
    );

INSERT IGNORE INTO el_lessons (
    id, course_id, section_id, name, url, image_url, summary, content_path,
    media_url, pdf_path, outline, `references`, tags, to_publish, publish_date,
    sort_order, estimated_minutes
) VALUES
    (
        1001,
        101,
        'Foundation',
        'Introduction to Taqs',
        'introduction-to-taqs',
        NULL,
        'A stable first lesson for validating the e-learning MVP.',
        'elearning/taqs/introduction-to-taqs.html',
        NULL,
        NULL,
        JSON_ARRAY(JSON_OBJECT('title', 'Introduction'), JSON_OBJECT('title', 'Learning Goals')),
        JSON_ARRAY(),
        'taqs,foundation,mvp',
        1,
        NOW(),
        1,
        5
    );
```

- [ ] **Step 3: Review SQL without executing**

Run:

```powershell
Get-Content -Raw db_migrations/004_elearning_seed_content.sql
```

Expected:

- Only `INSERT IGNORE` statements.
- No `DROP`, `TRUNCATE`, `DELETE`, or destructive `UPDATE`.
- Coptic seed exists because `madraset-elshamamsa.com/elearning/coptic/index.php` exists.

- [ ] **Step 4: Commit**

```bash
git add db_migrations/004_elearning_seed_content.sql cdn/content/elearning/taqs/introduction-to-taqs.html
git commit -m "feat: add elearning mvp seed content"
```

---

### Task 4: Extract Dashboard JavaScript

**Files:**

- Create: `madraset-elshamamsa.com/elearning/js/elearning-dashboard.js`
- Modify: `madraset-elshamamsa.com/elearning/index.php`

- [ ] **Step 1: Create dashboard hydration script**

Create `madraset-elshamamsa.com/elearning/js/elearning-dashboard.js`:

```javascript
document.addEventListener("DOMContentLoaded", function () {
  "use strict";

  const heroLoggedOut = document.getElementById("el-hero-logged-out");
  const heroLoggedIn = document.getElementById("el-hero-logged-in");
  const heroSkeleton = document.getElementById("el-hero-skeleton");
  const userName = document.getElementById("el-user-name");
  const heroSummary = document.getElementById("el-hero-summary");
  const resumeSection = document.getElementById("el-resume-section");

  function show(element, display) {
    if (element) element.style.display = display || "block";
  }

  function hide(element) {
    if (element) element.style.display = "none";
  }

  function clearSkeletons() {
    hide(heroSkeleton);
    document.querySelectorAll(".el-progress-wrap").forEach(function (wrap) {
      if (wrap.querySelector(".el-skeleton__bar")) {
        wrap.innerHTML = "";
      }
    });
  }

  function showLoggedOut() {
    clearSkeletons();
    hide(heroLoggedIn);
    show(heroLoggedOut);
  }

  function hydrateResume(lesson) {
    if (!lesson || !resumeSection) return;

    const school = document.getElementById("el-resume-school");
    const course = document.getElementById("el-resume-course");
    const lessonName = document.getElementById("el-resume-lesson");
    const button = document.getElementById("el-resume-btn");
    const image = document.getElementById("el-resume-img");

    if (school) school.textContent = lesson.school_name || "";
    if (course) course.textContent = lesson.course_name || "";
    if (lessonName) lessonName.textContent = lesson.lesson_name || "";
    if (button) button.setAttribute("href", lesson.lesson_url || "#");

    if (image && lesson.image_url) {
      image.src = lesson.image_url;
      image.alt = lesson.lesson_name || "";
      image.style.display = "";
    } else if (image) {
      image.style.display = "none";
    }

    show(resumeSection);
  }

  function hydrateSchoolProgress(progress) {
    Object.entries(progress || {}).forEach(function ([schoolId, pct]) {
      const wrap = document.getElementById("el-school-progress-" + schoolId);
      if (wrap) {
        wrap.innerHTML =
          '<div class="el-progress__bar" role="progressbar" aria-valuenow="' +
          pct +
          '" aria-valuemin="0" aria-valuemax="100" style="width: ' +
          pct +
          '%"></div>';
      }
    });
  }

  window.ElearningApi.loadSession().then(function (session) {
    if (!session.authenticated) {
      showLoggedOut();
      return;
    }

    return window.ElearningApi.getJson("/api/index.php/elearning/dashboard")
      .then(function (data) {
        clearSkeletons();
        hide(heroLoggedOut);
        show(heroLoggedIn);

        if (userName) userName.textContent = data.user_first_name || "";

        const completed = data.total_completed_lessons || 0;
        const inProgress = data.courses_in_progress || 0;
        let summaryText = "Completed " + completed + " lessons";
        if (inProgress > 0)
          summaryText += " - " + inProgress + " courses in progress";
        if (heroSummary) heroSummary.textContent = summaryText;

        hydrateResume(data.resume_lesson);
        hydrateSchoolProgress((data.progress || {}).schools || {});
      })
      .catch(function (error) {
        console.error("LMS dashboard hydration failed:", error);
        showLoggedOut();
      });
  });
});
```

- [ ] **Step 2: Replace inline dashboard script with external script tags**

In `madraset-elshamamsa.com/elearning/index.php`, remove the inline dashboard `<script>...</script>` block and add:

```html
<script src="/elearning/js/elearning-api.js?v=1"></script>
<script src="/elearning/js/elearning-dashboard.js?v=1"></script>
```

- [ ] **Step 3: Search for removed inline logic**

Run:

```powershell
Select-String -Path madraset-elshamamsa.com/elearning/index.php -Pattern "fetch\\('/api/index.php/elearning/dashboard"
```

Expected: no matches in `index.php`; the fetch should live in `elearning-dashboard.js`.

- [ ] **Step 4: Commit**

```bash
git add madraset-elshamamsa.com/elearning/index.php madraset-elshamamsa.com/elearning/js/elearning-dashboard.js
git commit -m "refactor: extract elearning dashboard hydration"
```

---

### Task 5: Extract School And Course JavaScript

**Files:**

- Create: `madraset-elshamamsa.com/elearning/js/elearning-school.js`
- Create: `madraset-elshamamsa.com/elearning/js/elearning-course.js`
- Modify: `madraset-elshamamsa.com/elearning/_templates/school.php`
- Modify: `madraset-elshamamsa.com/elearning/_templates/course.php`

- [ ] **Step 1: Expose page context as JSON**

In `school.php`, before script tags, add:

```php
<script>
window.ElearningPage = <?php echo json_encode([
    'type' => 'school',
    'schoolId' => $schoolId,
], JSON_UNESCAPED_SLASHES); ?>;
</script>
```

In `course.php`, before script tags, add:

```php
<script>
window.ElearningPage = <?php echo json_encode([
    'type' => 'course',
    'courseId' => $courseId,
], JSON_UNESCAPED_SLASHES); ?>;
</script>
```

- [ ] **Step 2: Create `elearning-school.js`**

Create `madraset-elshamamsa.com/elearning/js/elearning-school.js`:

```javascript
document.addEventListener("DOMContentLoaded", function () {
  "use strict";

  const page = window.ElearningPage || {};
  if (!page.schoolId) return;

  function clearSkeletons() {
    document.querySelectorAll(".el-progress-wrap").forEach(function (wrap) {
      if (wrap.querySelector(".el-skeleton__bar")) wrap.innerHTML = "";
    });
  }

  window.ElearningApi.loadSession().then(function (session) {
    if (!session.authenticated) {
      clearSkeletons();
      return;
    }

    return window.ElearningApi.getJson(
      "/api/index.php/elearning/progress?school_id=" + page.schoolId,
    )
      .then(function (data) {
        clearSkeletons();

        const pct = data.course_progress_percentage || 0;
        const completedCount = (data.completed_lessons || []).length;
        const totalCount = data.total_lessons || 0;

        const bar = document.getElementById("el-school-progress-bar");
        const text = document.getElementById("el-school-progress-text");
        const wrap = document.getElementById("el-school-progress-wrap");

        if (bar) bar.style.width = pct + "%";
        if (text)
          text.textContent =
            "Completed " +
            completedCount +
            " of " +
            totalCount +
            " lessons (" +
            pct +
            "%)";
        if (wrap) wrap.style.display = "block";

        Object.entries((data.progress || {}).courses || {}).forEach(function ([
          courseId,
          coursePct,
        ]) {
          const courseWrap = document.getElementById(
            "el-course-progress-" + courseId,
          );
          const label = document.getElementById(
            "el-course-progress-label-" + courseId,
          );
          if (courseWrap)
            courseWrap.innerHTML =
              '<div class="el-progress__bar" style="width:' +
              coursePct +
              '%"></div>';
          if (label) label.textContent = coursePct + "% complete";
        });
      })
      .catch(function (error) {
        console.error("School progress hydration failed:", error);
        clearSkeletons();
      });
  });
});
```

- [ ] **Step 3: Create `elearning-course.js`**

Create `madraset-elshamamsa.com/elearning/js/elearning-course.js`:

```javascript
document.addEventListener("DOMContentLoaded", function () {
  "use strict";

  const page = window.ElearningPage || {};
  if (!page.courseId) return;

  window.ElearningApi.loadSession().then(function (session) {
    if (!session.authenticated) return;

    return window.ElearningApi.getJson(
      "/api/index.php/elearning/progress?course_id=" + page.courseId,
    )
      .then(function (data) {
        const pct = data.course_progress_percentage || 0;
        const completedCount = (data.completed_lessons || []).length;
        const totalCount = data.total_lessons || 0;

        const bar = document.getElementById("el-course-progress-bar");
        const text = document.getElementById("el-course-progress-text");
        const wrap = document.getElementById("el-course-progress-wrap");

        if (bar) bar.style.width = pct + "%";
        if (text)
          text.textContent =
            "Completed " +
            completedCount +
            " of " +
            totalCount +
            " lessons (" +
            pct +
            "%)";
        if (wrap) wrap.style.display = "block";

        const completedSet = new Set(data.completed_lessons || []);
        const inProgressSet = new Set(data.in_progress_lessons || []);

        document.querySelectorAll(".el-lesson-item").forEach(function (item) {
          const lessonId = parseInt(item.dataset.lessonId, 10);
          const statusEl = document.getElementById(
            "el-lesson-status-" + lessonId,
          );
          if (!statusEl) return;

          if (completedSet.has(lessonId)) {
            statusEl.innerHTML =
              '<span class="badge rounded-circle bg-success text-white el-status-circle"><i class="fas fa-check"></i></span>';
            item.classList.add("el-lesson--completed");
          } else if (inProgressSet.has(lessonId)) {
            statusEl.innerHTML =
              '<span class="badge rounded-circle bg-warning text-dark el-status-circle"><i class="fas fa-circle-half-stroke"></i></span>';
          }
        });
      })
      .catch(function (error) {
        console.error("Course progress hydration failed:", error);
      });
  });
});
```

- [ ] **Step 4: Load extracted scripts**

Add to `school.php`:

```html
<script src="/elearning/js/elearning-api.js?v=1"></script>
<script src="/elearning/js/elearning-school.js?v=1"></script>
```

Add to `course.php`:

```html
<script src="/elearning/js/elearning-api.js?v=1"></script>
<script src="/elearning/js/elearning-course.js?v=1"></script>
```

Remove the old inline hydration scripts from both templates.

- [ ] **Step 5: Commit**

```bash
git add madraset-elshamamsa.com/elearning/_templates/school.php madraset-elshamamsa.com/elearning/_templates/course.php madraset-elshamamsa.com/elearning/js/elearning-school.js madraset-elshamamsa.com/elearning/js/elearning-course.js
git commit -m "refactor: extract elearning listing hydration"
```

---

### Task 6: Extract Reader CSS And JavaScript

**Files:**

- Create: `madraset-elshamamsa.com/elearning/css/elearning-reader.css`
- Create: `madraset-elshamamsa.com/elearning/js/elearning-reader.js`
- Modify: `madraset-elshamamsa.com/elearning/Lessons/reader.php`

- [ ] **Step 1: Move reader CSS**

Move the reader-specific `<style>...</style>` block from `reader.php` into `madraset-elshamamsa.com/elearning/css/elearning-reader.css`.

Keep the selector names unchanged in this task.

- [ ] **Step 2: Load reader stylesheet**

In `reader.php`, after `elearning.css`, add:

```html
<link rel="stylesheet" href="/elearning/css/elearning-reader.css?v=1" />
```

- [ ] **Step 3: Expose reader context**

In `reader.php`, before script tags, add:

```php
<script>
window.ElearningPage = <?php echo json_encode([
    'type' => 'reader',
    'lessonId' => $lessonId,
    'courseId' => $courseId,
    'nextUrl' => $nextLesson ? '/elearning/Lessons/reader.php?id=' . (int) $nextLesson['id'] : '',
    'loginUrl' => '/login.php?redirect=' . rawurlencode('/elearning/Lessons/reader.php?id=' . $lessonId),
], JSON_UNESCAPED_SLASHES); ?>;
</script>
```

- [ ] **Step 4: Create reader script**

Create `madraset-elshamamsa.com/elearning/js/elearning-reader.js` with the same behavior currently embedded in `reader.php`, but use `ElearningApi` for auth and writes:

```javascript
(function () {
  "use strict";

  const page = window.ElearningPage || {};
  const lessonId = page.lessonId;
  const courseId = page.courseId;

  if (!lessonId || !courseId || !window.ElearningApi) return;

  const wrap = document.getElementById("el-reader-wrap");
  const toggleBtn = document.getElementById("el-sidebar-toggle");
  const toggleIcon = document.getElementById("el-sidebar-toggle-icon");
  const openBtn = document.getElementById("el-sidebar-open");
  const closeBtn = document.getElementById("el-sidebar-close");
  const overlay = document.getElementById("el-sidebar-overlay");
  const markBtn = document.getElementById("el-mark-complete-btn");
  const loginPrompt = document.getElementById("el-login-prompt");
  const content = document.getElementById("el-lesson-content");
  const statusLabel = document.getElementById("el-reader-status-label");

  let inProgressFired = false;

  function openSidebar() {
    if (!wrap) return;
    wrap.classList.add("sidebar-open");
    wrap.classList.remove("sidebar-hidden");
  }

  function closeSidebar() {
    if (wrap) wrap.classList.remove("sidebar-open");
  }

  function toggleDesktop() {
    if (!wrap || !toggleIcon) return;
    wrap.classList.toggle("sidebar-hidden");
    const hidden = wrap.classList.contains("sidebar-hidden");
    toggleIcon.className = "fas fa-chevron-" + (hidden ? "left" : "right");
  }

  function clearSkeletons() {
    const progress = document.getElementById("el-sidebar-progress-wrap");
    if (progress && progress.querySelector(".el-skeleton__bar"))
      progress.innerHTML = "";
  }

  function showLoginPrompt() {
    clearSkeletons();
    if (markBtn) markBtn.style.display = "none";
    if (loginPrompt) {
      loginPrompt.href = page.loginUrl || loginPrompt.href;
      loginPrompt.style.display = "inline-flex";
    }
  }

  function setCompletedUi() {
    if (statusLabel) {
      statusLabel.className = "badge bg-success";
      statusLabel.textContent = "Completed";
    }
    if (markBtn) {
      markBtn.disabled = true;
      markBtn.classList.remove("btn-success");
      markBtn.classList.add("btn-secondary");
      markBtn.innerHTML =
        '<i class="fas fa-check-circle ms-2"></i> Lesson completed';
    }
    const icon = document.getElementById("el-sidebar-icon-" + lessonId);
    if (icon)
      icon.innerHTML = '<i class="fas fa-check-circle text-success"></i>';
    const item = document.getElementById("el-sidebar-item-" + lessonId);
    if (item) item.classList.add("completed");
  }

  function hydrateProgress(data) {
    clearSkeletons();

    const completed = new Set(data.completed_lessons || []);
    const inProgress = new Set(data.in_progress_lessons || []);
    const total = data.total_lessons || 0;
    const completedCount = completed.size;
    const pct = total > 0 ? Math.round((completedCount / total) * 100) : 0;

    const progress = document.getElementById("el-sidebar-progress-wrap");
    if (progress)
      progress.innerHTML =
        '<div class="el-progress__bar" style="width:' + pct + '%"></div>';

    const text = document.getElementById("el-sidebar-progress-text");
    if (text)
      text.textContent =
        completedCount + " / " + total + " lessons (" + pct + "%)";

    document.querySelectorAll(".el-sidebar-lesson").forEach(function (item) {
      const id = parseInt(item.dataset.lessonId, 10);
      const icon = document.getElementById("el-sidebar-icon-" + id);
      if (!icon) return;

      if (completed.has(id)) {
        icon.innerHTML = '<i class="fas fa-check-circle text-success"></i>';
        item.classList.add("completed");
      } else if (inProgress.has(id)) {
        icon.innerHTML =
          '<i class="fas fa-circle-half-stroke text-warning"></i>';
      }
    });

    const activeItem = document.getElementById("el-sidebar-item-" + lessonId);
    const sidebar = document.getElementById("el-reader-sidebar");
    if (activeItem && sidebar) sidebar.scrollTop = activeItem.offsetTop - 100;

    if (completed.has(lessonId)) {
      setCompletedUi();
    } else if (inProgress.has(lessonId) && statusLabel) {
      statusLabel.className = "badge bg-warning text-dark";
      statusLabel.textContent = "In progress";
    }
  }

  function markProgress(status) {
    return window.ElearningApi.postJson("/api/index.php/elearning/mark", {
      lesson_id: lessonId,
      status: status,
    });
  }

  function checkScrollProgress() {
    if (inProgressFired || !content) return;

    const rect = content.getBoundingClientRect();
    const total = content.offsetHeight || 1;
    const scrolled = Math.max(0, -rect.top + window.innerHeight);

    if (scrolled / total >= 0.7) {
      inProgressFired = true;
      markProgress("in_progress").catch(function (error) {
        console.warn("IN_PROGRESS save failed:", error);
      });
    }
  }

  if (toggleBtn) toggleBtn.addEventListener("click", toggleDesktop);
  if (openBtn) openBtn.addEventListener("click", openSidebar);
  if (closeBtn) closeBtn.addEventListener("click", closeSidebar);
  if (overlay) overlay.addEventListener("click", closeSidebar);

  window.ElearningApi.loadSession().then(function (session) {
    if (!session.authenticated) {
      showLoginPrompt();
      return;
    }

    if (markBtn) markBtn.style.display = "inline-flex";
    if (loginPrompt) loginPrompt.style.display = "none";

    window.ElearningApi.getJson(
      "/api/index.php/elearning/progress?course_id=" + courseId,
    )
      .then(hydrateProgress)
      .catch(function (error) {
        console.error("Reader progress hydration failed:", error);
        clearSkeletons();
      });

    window.addEventListener("scroll", checkScrollProgress, { passive: true });
  });

  if (markBtn) {
    markBtn.addEventListener("click", function () {
      markBtn.disabled = true;
      markBtn.innerHTML =
        '<span class="spinner-border spinner-border-sm ms-2"></span> Saving...';

      markProgress("completed")
        .then(function () {
          setCompletedUi();
          if (page.nextUrl) {
            setTimeout(function () {
              window.location.href = page.nextUrl;
            }, 900);
          }
        })
        .catch(function (error) {
          console.error("Mark complete failed:", error);
          markBtn.disabled = false;
          markBtn.classList.add("btn-success");
          markBtn.classList.remove("btn-secondary");
          markBtn.innerHTML =
            '<i class="fas fa-check-circle ms-2"></i> Complete lesson and continue';
          alert(
            "Could not save progress. Check your connection and try again.",
          );
        });
    });
  }
})();
```

- [ ] **Step 5: Load reader scripts**

In `reader.php`, replace the old inline script with:

```html
<script src="/elearning/js/elearning-api.js?v=1"></script>
<script src="/elearning/js/elearning-reader.js?v=1"></script>
```

- [ ] **Step 6: Commit**

```bash
git add madraset-elshamamsa.com/elearning/Lessons/reader.php madraset-elshamamsa.com/elearning/css/elearning-reader.css madraset-elshamamsa.com/elearning/js/elearning-reader.js
git commit -m "refactor: extract elearning reader assets"
```

---

### Task 7: Improve Login Redirect For LMS Return Paths

**Files:**

- Modify: `madraset-elshamamsa.com/login.php`

- [ ] **Step 1: Add safe redirect helper in login script**

Inside the `<script>` block in `login.php`, before `function login(event)`, add:

```javascript
function getSafeRedirectUrl() {
  const params = new URLSearchParams(window.location.search);
  const redirect = params.get("redirect");

  if (redirect && redirect.startsWith("/") && !redirect.startsWith("//")) {
    return redirect;
  }

  if (
    document.referrer.includes("madraset-elshamamsa.com") &&
    !document.referrer.includes("login.php") &&
    !document.referrer.includes("signup.php") &&
    !document.referrer.includes("forgot-password.php") &&
    !document.referrer.includes("reset-password.php")
  ) {
    return document.referrer;
  }

  return "https://madraset-elshamamsa.com";
}
```

- [ ] **Step 2: Use helper after successful login**

Replace:

```javascript
if (
  document.referrer.includes("madraset-elshamamsa.com") &&
  !document.referrer.includes("login.php") &&
  !document.referrer.includes("signup.php") &&
  !document.referrer.includes("forgot-password.php") &&
  !document.referrer.includes("reset-password.php")
)
  location.replace(document.referrer);
else window.location.href = "https://madraset-elshamamsa.com";
```

with:

```javascript
location.replace(getSafeRedirectUrl());
```

- [ ] **Step 3: Manual redirect test**

Open:

```text
/login.php?redirect=/elearning/Lessons/reader.php?id=1001
```

Log in with a valid test user.

Expected: browser navigates to `/elearning/Lessons/reader.php?id=1001`.

- [ ] **Step 4: Open redirect test**

Open:

```text
/login.php?redirect=https://example.com
```

Log in with a valid test user.

Expected: browser navigates to `https://madraset-elshamamsa.com`, not the external URL.

- [ ] **Step 5: Commit**

```bash
git add madraset-elshamamsa.com/login.php
git commit -m "feat: support safe login return redirects"
```

---

### Task 8: Polish LMS Visual System

**Files:**

- Modify: `madraset-elshamamsa.com/elearning/css/elearning.css`
- Modify: `madraset-elshamamsa.com/elearning/css/elearning-reader.css`
- Modify: `madraset-elshamamsa.com/elearning/index.php`
- Modify: `madraset-elshamamsa.com/elearning/_templates/school.php`
- Modify: `madraset-elshamamsa.com/elearning/_templates/course.php`
- Modify: `madraset-elshamamsa.com/elearning/Lessons/reader.php`

- [ ] **Step 1: Replace the current one-note purple visual variables**

In `elearning.css`, replace the `:root` block with:

```css
:root {
  --el-ink: #1f2a32;
  --el-muted: #63717c;
  --el-surface: #ffffff;
  --el-surface-soft: #f6f7f4;
  --el-border: #dfe5df;
  --el-primary: #245b4f;
  --el-primary-strong: #164139;
  --el-accent: #c9952f;
  --el-accent-soft: #fff4d7;
  --el-info: #3d6f8f;
  --el-danger: #b85042;
  --el-radius: 0.5rem;
  --el-shadow: 0 10px 30px rgba(31, 42, 50, 0.08);
}
```

- [ ] **Step 2: Make page sections unframed and reserve cards for repeated items**

Remove `card` from large page section wrappers:

- `elearning/_templates/school.php`: change `<section class="container card mt-1 mb-4">` to `<section class="el-page-band mt-1 mb-4">`.
- `elearning/_templates/course.php`: change `<section class="container card mt-1 mb-4">` to `<section class="el-page-band mt-1 mb-4">`.

Add CSS:

```css
.el-page-band {
  background: var(--el-surface-soft);
  border-block: 1px solid var(--el-border);
  padding: 2rem 1rem;
}

.el-page-band > .container,
.el-page-band .row {
  max-width: 1140px;
  margin-inline: auto;
}
```

Wrap the inner school/course hero content in a `.container` if needed.

- [ ] **Step 3: Stabilize repeated card dimensions**

Add:

```css
.el-school-card,
.el-course-card {
  border: 1px solid var(--el-border);
  border-radius: var(--el-radius);
  box-shadow: none;
  overflow: hidden;
}

.el-school-card:hover,
.el-course-card:hover {
  transform: translateY(-2px);
  box-shadow: var(--el-shadow);
}

.el-school-card__img,
.el-course-card__img {
  aspect-ratio: 16 / 9;
  width: 100%;
  height: auto;
  object-fit: cover;
}

.el-status-circle {
  width: 2rem;
  height: 2rem;
  display: inline-flex;
  align-items: center;
  justify-content: center;
}
```

- [ ] **Step 4: Improve reader typography**

In `elearning-reader.css`, keep the existing layout, then adjust content text:

```css
.el-lesson-content {
  max-width: 78ch;
  font-size: 1.075rem;
  line-height: 1.9;
  color: var(--el-ink);
}

.el-reader-main > header,
.el-lesson-content,
.el-reader-cta {
  max-width: 960px;
  margin-inline: auto;
}
```

- [ ] **Step 5: Verify responsive layout manually**

Check these pages at desktop and mobile widths:

- `/elearning/`
- `/elearning/taqs/`
- `/elearning/Lessons/?course_id=101`
- `/elearning/Lessons/reader.php?id=1001`

Expected:

- No page section card nested inside another card.
- School and course cards keep stable dimensions.
- Reader sidebar works on desktop and mobile.
- Footer CTA does not cover lesson content at the end of the page.

- [ ] **Step 6: Commit**

```bash
git add madraset-elshamamsa.com/elearning/css/elearning.css madraset-elshamamsa.com/elearning/css/elearning-reader.css madraset-elshamamsa.com/elearning/index.php madraset-elshamamsa.com/elearning/_templates/school.php madraset-elshamamsa.com/elearning/_templates/course.php madraset-elshamamsa.com/elearning/Lessons/reader.php
git commit -m "style: polish elearning mvp interface"
```

---

### Task 9: Add Course Search And Catalog Filtering

**Files:**

- Modify: `madraset-elshamamsa.com/elearning/index.php`
- Modify: `madraset-elshamamsa.com/elearning/_templates/school.php`
- Modify: `madraset-elshamamsa.com/elearning/js/elearning-dashboard.js`
- Modify: `madraset-elshamamsa.com/elearning/js/elearning-school.js`
- Modify: `madraset-elshamamsa.com/elearning/css/elearning.css`

- [ ] **Step 1: Add search input to dashboard catalog**

Before the schools grid in `elearning/index.php`, add:

```html
<div class="container mb-3">
  <label class="visually-hidden" for="el-catalog-search">Search schools</label>
  <div class="input-group">
    <span class="input-group-text"><i class="fas fa-search"></i></span>
    <input
      id="el-catalog-search"
      class="form-control"
      type="search"
      placeholder="Search schools and courses"
      autocomplete="off"
    />
  </div>
</div>
```

- [ ] **Step 2: Add searchable text attributes to cards**

In `school-card.php`, add this attribute to the `<article>` element:

```php
data-search-text="<?php echo htmlspecialchars(strtolower(($school['name'] ?? '') . ' ' . ($school['description'] ?? ''))); ?>"
```

In `course-card.php`, add this attribute to the `<article>` element:

```php
data-search-text="<?php echo htmlspecialchars(strtolower(($course['name'] ?? '') . ' ' . ($course['description'] ?? ''))); ?>"
```

- [ ] **Step 3: Add client-side filter helper**

Append to `elearning-dashboard.js` and `elearning-school.js`:

```javascript
const searchInput = document.getElementById("el-catalog-search");
if (searchInput) {
  searchInput.addEventListener("input", function () {
    const query = searchInput.value.trim().toLowerCase();
    document.querySelectorAll("[data-search-text]").forEach(function (card) {
      const column = card.closest(".col") || card;
      const text = card.getAttribute("data-search-text") || "";
      column.style.display = text.includes(query) ? "" : "none";
    });
  });
}
```

- [ ] **Step 4: Add empty search state**

Add this below each searchable grid:

```html
<div
  id="el-empty-search"
  class="alert alert-light border text-center mt-3"
  style="display:none;"
>
  No matching items found.
</div>
```

Update the search helper to count visible items and toggle `#el-empty-search`.

- [ ] **Step 5: Manual test**

Search for:

- `taqs`
- `foundations`
- a string that should return no cards

Expected: cards filter without page reload and the empty state appears only when all cards are hidden.

- [ ] **Step 6: Commit**

```bash
git add madraset-elshamamsa.com/elearning/index.php madraset-elshamamsa.com/elearning/_templates/school.php madraset-elshamamsa.com/elearning/Dashboard/school-card.php madraset-elshamamsa.com/elearning/Dashboard/course-card.php madraset-elshamamsa.com/elearning/js/elearning-dashboard.js madraset-elshamamsa.com/elearning/js/elearning-school.js madraset-elshamamsa.com/elearning/css/elearning.css
git commit -m "feat: add elearning catalog filtering"
```

---

### Task 10: Add Quiz V1 Data Model And API

**Files:**

- Create: `db_migrations/005_elearning_quiz_schema.sql`
- Create: `madraset-elshamamsa.com/api/endpoints/elearning/get_quiz.php`
- Create: `madraset-elshamamsa.com/api/endpoints/elearning/submit_quiz.php`
- Modify: `madraset-elshamamsa.com/api/endpoints/elearning/router.php`

- [ ] **Step 1: Create quiz schema migration**

Create `db_migrations/005_elearning_quiz_schema.sql`:

```sql
-- =============================================================
-- Migration 005: E-Learning Quiz V1
-- Adds MCQ quizzes tied to lessons.
-- Review before running.
-- =============================================================

CREATE TABLE IF NOT EXISTS el_quizzes (
    id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    lesson_id INT NOT NULL,
    title VARCHAR(255) NOT NULL,
    pass_percentage INT NOT NULL DEFAULT 70,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_quiz_lesson FOREIGN KEY (lesson_id) REFERENCES el_lessons(id) ON DELETE CASCADE,
    INDEX idx_quiz_lesson (lesson_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS el_quiz_questions (
    id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    quiz_id INT NOT NULL,
    prompt TEXT NOT NULL,
    sort_order INT NOT NULL DEFAULT 0,
    CONSTRAINT fk_quiz_question_quiz FOREIGN KEY (quiz_id) REFERENCES el_quizzes(id) ON DELETE CASCADE,
    INDEX idx_quiz_question_quiz (quiz_id, sort_order)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS el_quiz_answers (
    id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    question_id INT NOT NULL,
    answer_text TEXT NOT NULL,
    is_correct TINYINT(1) NOT NULL DEFAULT 0,
    sort_order INT NOT NULL DEFAULT 0,
    CONSTRAINT fk_quiz_answer_question FOREIGN KEY (question_id) REFERENCES el_quiz_questions(id) ON DELETE CASCADE,
    INDEX idx_quiz_answer_question (question_id, sort_order)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS el_quiz_attempts (
    id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    quiz_id INT NOT NULL,
    score_percentage INT NOT NULL,
    passed TINYINT(1) NOT NULL DEFAULT 0,
    answers_json JSON NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_quiz_attempt_quiz FOREIGN KEY (quiz_id) REFERENCES el_quizzes(id) ON DELETE CASCADE,
    INDEX idx_quiz_attempt_user (user_id, quiz_id, created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

- [ ] **Step 2: Add quiz read endpoint**

Create `madraset-elshamamsa.com/api/endpoints/elearning/get_quiz.php`:

```php
<?php
include_once $_SERVER['DOCUMENT_ROOT'] . '/api/config.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    echo json_encode(['error' => 'Method Not Allowed']);
    exit;
}

$lessonId = isset($_GET['lesson_id']) ? (int) $_GET['lesson_id'] : 0;
if ($lessonId <= 0) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid lesson_id']);
    exit;
}

$db = connect();
$quizStmt = $db->prepare('SELECT id, title, pass_percentage FROM el_quizzes WHERE lesson_id = :lesson_id LIMIT 1');
$quizStmt->execute([':lesson_id' => $lessonId]);
$quiz = $quizStmt->fetch(PDO::FETCH_ASSOC);

if (!$quiz) {
    echo json_encode(['quiz' => null]);
    exit;
}

$questionStmt = $db->prepare(
    'SELECT id, prompt
     FROM el_quiz_questions
     WHERE quiz_id = :quiz_id
     ORDER BY sort_order ASC, id ASC'
);
$questionStmt->execute([':quiz_id' => $quiz['id']]);
$questions = $questionStmt->fetchAll(PDO::FETCH_ASSOC);

$answerStmt = $db->prepare(
    'SELECT id, question_id, answer_text
     FROM el_quiz_answers
     WHERE question_id IN (' . implode(',', array_fill(0, count($questions), '?')) . ')
     ORDER BY sort_order ASC, id ASC'
);

if ($questions) {
    $answerStmt->execute(array_column($questions, 'id'));
    $answers = $answerStmt->fetchAll(PDO::FETCH_ASSOC);
} else {
    $answers = [];
}

$answersByQuestion = [];
foreach ($answers as $answer) {
    $answersByQuestion[(int) $answer['question_id']][] = [
        'id' => (int) $answer['id'],
        'answer_text' => $answer['answer_text'],
    ];
}

foreach ($questions as &$question) {
    $question['id'] = (int) $question['id'];
    $question['answers'] = $answersByQuestion[$question['id']] ?? [];
}

echo json_encode([
    'quiz' => [
        'id' => (int) $quiz['id'],
        'title' => $quiz['title'],
        'pass_percentage' => (int) $quiz['pass_percentage'],
        'questions' => $questions,
    ],
]);
```

- [ ] **Step 3: Add quiz submit endpoint**

Create `madraset-elshamamsa.com/api/endpoints/elearning/submit_quiz.php`:

```php
<?php
include_once $_SERVER['DOCUMENT_ROOT'] . '/api/config.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/php/security_helpers/SessionManager.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/php/security_helpers/csrf.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method Not Allowed']);
    exit;
}

$session = SessionManager::validateSession();
if (!$session || !isset($session['user_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

if (!csrf_validate('elearning-progress', false)) {
    http_response_code(403);
    echo json_encode(['error' => 'CSRF validation failed']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
$quizId = isset($input['quiz_id']) ? (int) $input['quiz_id'] : 0;
$answers = isset($input['answers']) && is_array($input['answers']) ? $input['answers'] : [];

if ($quizId <= 0 || empty($answers)) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid quiz_id or answers']);
    exit;
}

$db = connect();

$quizStmt = $db->prepare('SELECT id, pass_percentage FROM el_quizzes WHERE id = :id LIMIT 1');
$quizStmt->execute([':id' => $quizId]);
$quiz = $quizStmt->fetch(PDO::FETCH_ASSOC);

if (!$quiz) {
    http_response_code(404);
    echo json_encode(['error' => 'Quiz not found']);
    exit;
}

$correctStmt = $db->prepare(
    'SELECT q.id AS question_id, a.id AS answer_id
     FROM el_quiz_questions q
     JOIN el_quiz_answers a ON a.question_id = q.id AND a.is_correct = 1
     WHERE q.quiz_id = :quiz_id'
);
$correctStmt->execute([':quiz_id' => $quizId]);
$correctRows = $correctStmt->fetchAll(PDO::FETCH_ASSOC);

$correctByQuestion = [];
foreach ($correctRows as $row) {
    $correctByQuestion[(int) $row['question_id']] = (int) $row['answer_id'];
}

$total = count($correctByQuestion);
$correct = 0;

foreach ($correctByQuestion as $questionId => $answerId) {
    $submitted = isset($answers[(string) $questionId]) ? (int) $answers[(string) $questionId] : 0;
    if ($submitted === $answerId) {
        $correct++;
    }
}

$score = $total > 0 ? (int) round(($correct / $total) * 100) : 0;
$passed = $score >= (int) $quiz['pass_percentage'];

$attemptStmt = $db->prepare(
    'INSERT INTO el_quiz_attempts (user_id, quiz_id, score_percentage, passed, answers_json)
     VALUES (:user_id, :quiz_id, :score, :passed, :answers_json)'
);
$attemptStmt->execute([
    ':user_id' => (int) $session['user_id'],
    ':quiz_id' => $quizId,
    ':score' => $score,
    ':passed' => $passed ? 1 : 0,
    ':answers_json' => json_encode($answers),
]);

echo json_encode([
    'success' => true,
    'score_percentage' => $score,
    'passed' => $passed,
]);
```

- [ ] **Step 4: Register quiz routes**

Add to `router.php`:

```php
case 'quiz':
    require __DIR__ . '/get_quiz.php';
    break;

case 'submit_quiz':
    require __DIR__ . '/submit_quiz.php';
    break;
```

- [x] **Step 5: Review SQL without executing**

Run:

```powershell
Select-String -Path db_migrations/005_elearning_quiz_schema.sql -Pattern "DROP|TRUNCATE|DELETE" -CaseSensitive:$false
```

Expected: no matches.

- [ ] **Step 6: Commit**

```bash
git add db_migrations/005_elearning_quiz_schema.sql madraset-elshamamsa.com/api/endpoints/elearning/get_quiz.php madraset-elshamamsa.com/api/endpoints/elearning/submit_quiz.php madraset-elshamamsa.com/api/endpoints/elearning/router.php
git commit -m "feat: add elearning quiz api"
```

---

### Task 11: Add Quiz UI To Lesson Reader

**Files:**

- Modify: `madraset-elshamamsa.com/elearning/Lessons/reader.php`
- Modify: `madraset-elshamamsa.com/elearning/js/elearning-reader.js`
- Modify: `madraset-elshamamsa.com/elearning/css/elearning-reader.css`

- [x] **Step 1: Add quiz mount point below lesson content**

In `reader.php`, after the references section and before `</article>`, add:

```html
<section id="el-quiz-panel" class="el-quiz-panel" style="display:none;">
  <h2 class="h5">Lesson questions</h2>
  <div id="el-quiz-content"></div>
</section>
```

- [x] **Step 2: Add quiz rendering to reader JS**

In `elearning-reader.js`, after authenticated session load succeeds, call:

```javascript
loadQuiz();
```

Add these functions:

```javascript
function loadQuiz() {
  window.ElearningApi.getJson(
    "/api/index.php/elearning/quiz?lesson_id=" + lessonId,
  )
    .then(function (data) {
      if (!data.quiz) return;
      renderQuiz(data.quiz);
    })
    .catch(function (error) {
      console.warn("Quiz load failed:", error);
    });
}

function renderQuiz(quiz) {
  const panel = document.getElementById("el-quiz-panel");
  const content = document.getElementById("el-quiz-content");
  if (!panel || !content) return;

  const html = [
    '<form id="el-quiz-form" data-quiz-id="' + quiz.id + '">',
    quiz.questions
      .map(function (question, index) {
        return [
          '<fieldset class="el-quiz-question">',
          "<legend>" +
            (index + 1) +
            ". " +
            escapeHtml(question.prompt) +
            "</legend>",
          question.answers
            .map(function (answer) {
              return (
                '<label class="el-quiz-answer"><input type="radio" name="q_' +
                question.id +
                '" value="' +
                answer.id +
                '" required> ' +
                escapeHtml(answer.answer_text) +
                "</label>"
              );
            })
            .join(""),
          "</fieldset>",
        ].join("");
      })
      .join(""),
    '<button class="btn btn-primary" type="submit">Submit answers</button>',
    '<div id="el-quiz-result" class="mt-3"></div>',
    "</form>",
  ].join("");

  content.innerHTML = html;
  panel.style.display = "block";

  document
    .getElementById("el-quiz-form")
    .addEventListener("submit", submitQuiz);
}

function submitQuiz(event) {
  event.preventDefault();

  const form = event.currentTarget;
  const quizId = parseInt(form.dataset.quizId, 10);
  const answers = {};

  form
    .querySelectorAll('input[type="radio"]:checked')
    .forEach(function (input) {
      answers[input.name.replace("q_", "")] = parseInt(input.value, 10);
    });

  window.ElearningApi.postJson("/api/index.php/elearning/submit_quiz", {
    quiz_id: quizId,
    answers: answers,
  })
    .then(function (result) {
      const resultEl = document.getElementById("el-quiz-result");
      if (resultEl) {
        resultEl.className =
          "alert " + (result.passed ? "alert-success" : "alert-warning");
        resultEl.textContent =
          "Score: " +
          result.score_percentage +
          "%. " +
          (result.passed ? "Passed" : "Try again after reviewing the lesson");
      }
    })
    .catch(function (error) {
      console.error("Quiz submit failed:", error);
      const resultEl = document.getElementById("el-quiz-result");
      if (resultEl) {
        resultEl.className = "alert alert-danger";
        resultEl.textContent = "Could not submit answers. Try again.";
      }
    });
}

function escapeHtml(value) {
  return String(value)
    .replace(/&/g, "&amp;")
    .replace(/</g, "&lt;")
    .replace(/>/g, "&gt;")
    .replace(/"/g, "&quot;")
    .replace(/'/g, "&#039;");
}
```

- [x] **Step 3: Add quiz styles**

In `elearning-reader.css`, add:

```css
.el-quiz-panel {
  border-top: 1px solid var(--el-border);
  margin-top: 2rem;
  padding-top: 1.5rem;
}

.el-quiz-question {
  border: 1px solid var(--el-border);
  border-radius: var(--el-radius);
  padding: 1rem;
  margin-bottom: 1rem;
}

.el-quiz-question legend {
  float: none;
  width: auto;
  font-size: 1rem;
  font-weight: 700;
  color: var(--el-ink);
}

.el-quiz-answer {
  display: block;
  padding: 0.6rem 0;
  cursor: pointer;
}
```

- [ ] **Step 4: Manual quiz test**

After reviewing and running quiz migration on a local/staging database with seed quiz rows:

- Open `/elearning/Lessons/reader.php?id=1001`.
- Answer all questions.
- Submit.

Expected:

- Result panel shows score.
- A row is inserted in `el_quiz_attempts`.
- No correct answer IDs are exposed by `get_quiz.php`.

- [ ] **Step 5: Commit**

```bash
git add madraset-elshamamsa.com/elearning/Lessons/reader.php madraset-elshamamsa.com/elearning/js/elearning-reader.js madraset-elshamamsa.com/elearning/css/elearning-reader.css
git commit -m "feat: add lesson quiz ui"
```

---

### Task 12: Add Verification Script Notes And Manual QA Checklist

**Files:**

- Create: `plans/elearning-qa-checklist.md`

- [x] **Step 1: Create QA checklist**

Create `plans/elearning-qa-checklist.md`:

```markdown
# E-Learning QA Checklist

## Environment

- [x] Database migrations reviewed.
- [x] SQL run only on local or staging database first.
- [ ] `docker compose up` starts the app stack.
- [ ] `cd madraset-elshamamsa.com && npm run build` succeeds.

## Guest Flow

- [x] `/elearning/` loads.
- [x] Guest sees login prompt, not personalized progress.
- [x] `/elearning/taqs/` loads.
- [x] `/elearning/Lessons/?course_id=101` loads.
- [ ] `/elearning/Lessons/reader.php?id=1001` loads.
  > EAS: Needs some enhancements (e.g. add background to lesson content, remove the horizontal shift, remove contents or make it by links)
- [x] Guest sees login CTA instead of mark-complete button.
- [x] Guest POST to `/api/index.php/elearning/mark` returns 401.

## Logged-In Flow

- [ ] User logs in.
- [ ] Login redirect returns to requested e-learning URL.
- [ ] Dashboard greeting hydrates.
- [ ] Course progress hydrates.
- [ ] Reader sidebar progress hydrates.
- [ ] Scrolling past 70% writes `in_progress`.
- [ ] Clicking complete writes `completed`.
- [ ] Completed lesson remains completed after refresh.
- [ ] Continue Learning widget links to `/elearning/Lessons/reader.php?id=...`.

## Responsive UI

- [ ] Dashboard cards do not overflow at 360px width.
- [ ] Course lesson list is readable at 360px width.
- [ ] Reader mobile drawer opens and closes.
- [ ] Sticky CTA does not hide final content.
- [ ] Desktop sidebar can collapse and reopen.

## Quiz V1

- [ ] Quiz panel appears only when a quiz exists.
- [ ] Guest cannot submit quiz.
- [ ] Logged-in user can submit quiz with CSRF token.
- [ ] Result score displays.
- [ ] Correct answer IDs are not returned by the read endpoint.
```

- [ ] **Step 2: Commit**

```bash
git add plans/elearning-qa-checklist.md
git commit -m "docs: add elearning qa checklist"
```

---

## Verification Commands

Use these commands during implementation:

```powershell
git status --short
```

Expected: understand unrelated existing changes before editing.

```powershell
Get-ChildItem -Recurse -File madraset-elshamamsa.com/elearning, madraset-elshamamsa.com/api/endpoints/elearning |
  Where-Object { $_.Extension -in '.php', '.js', '.css' } |
  Select-String -Pattern "mark_progress|el-hero-skeleton|el-reader-wrap|ElearningApi"
```

Expected: route and script references match the current task.

```powershell
cd madraset-elshamamsa.com
npm run build
```

Expected: Vite build completes without errors.

```powershell
docker compose up
```

Expected: local app stack starts. Use the browser to verify LMS pages.

PHP CLI was not available during plan creation in this workspace. If PHP is installed or available inside Docker, run:

```bash
find madraset-elshamamsa.com/elearning madraset-elshamamsa.com/api/endpoints/elearning -name "*.php" -print0 | xargs -0 -n1 php -l
```

Expected: every file reports no syntax errors.

## Rollout Plan

- [ ] Complete Tasks 1-9 for the MVP foundation.
- [ ] Review SQL migrations `004` and `005` before running them anywhere.
- [ ] Run migrations on local database.
- [ ] Run `docker compose up` and complete `plans/elearning-qa-checklist.md`.
- [ ] Run `cd madraset-elshamamsa.com && npm run build`.
- [ ] Deploy to staging or a low-risk environment.
- [ ] Complete guest and logged-in flows on staging.
- [ ] Run SQL on production only after backup confirmation.
- [ ] Deploy code after production schema is ready.
- [ ] Watch API errors for `/api/index.php/elearning/*` after release.

## Definition Of Done

- Dashboard, school, course, and reader pages work for guests.
- Logged-in users see personalized progress and can resume learning.
- Progress writes are authenticated and CSRF-protected.
- Lesson completion persists after refresh.
- The first seeded course and lesson make the full MVP flow testable.
- Reader JS and CSS are outside `reader.php`.
- Login redirect returns LMS users to the lesson they intended to open.
- Course/search UI works on mobile and desktop.
- Quiz V1 is available behind reviewed migrations and authenticated endpoints.
- Build verification passes.
- Manual QA checklist is complete.
