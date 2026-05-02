# P0: Dashboard & Profile UI - Implementation Plan

## 1. Overview

The Dashboard (`elearning/index.php`) serves as the primary landing page and central hub for the E-Learning platform. For logged-in users, it functions as a personalized profile providing a snapshot of their learning journey.

Key objectives:

- Provide a clear "Resume Learning" call-to-action.
- Display a visually engaging catalog of available Schools (Taqs, Al7an, etc.) and Courses.
- Track macro-level progress (e.g., "Taqs: 20% Completed").
- Adhere to the SSG caching strategy by utilizing skeleton loaders and AJAX data hydration.

---

## 2. Layout Elements & Structure

### A. Hero Section (Personalized Welcome)

- **Logged Out:** A generic welcome message ("Welcome to the Madraset El-Shamamsa E-Learning Platform") and a CTA to "Log in or Register to save your progress."
- **Logged In:**
  - A personalized greeting ("Welcome back, [First Name] 👋")
  - **Micro-progress summary**: e.g., "You’ve completed 12 lessons • 2 courses in progress" (highly rewarding psychologically).
  - _(Optional Phase 2)_: A daily Streak indicator (e.g., "🔥 3 days in a row").

### B. "Continue Learning" Widget

_(Only visible to logged-in users who have an active, unfinished lesson)_

- **Smart Resume Logic:** Prevents resuming already finished lessons by explicitly filtering out completed statuses.
  `SELECT * FROM el_user_progress WHERE user_id = ? AND status != 'completed' ORDER BY updated_at DESC LIMIT 1`.
- Shows a "Resume: [Lesson Name]" button.
- Displays a thumbnail image of the course they left off on.

### C. Schools / Course Catalog (The Grid)

- A responsive card grid displaying all available `el_schools` and their child `el_courses`.
- **Card Anatomy:**
  - Thumbnail Image.
  - School/Course Title.
  - Short description.
  - **Progress Bar:** If logged in, a percentage bar indicating completion (calculated by `completed_lessons / total_lessons * 100`).
  - Button: "Explore" or "Start Course".

### D. Completed Courses (Profile Section)

- An isolated tab or section below the main catalog listing courses where the user has reached 100% completion.
- _(Future Phase 2/3)_: This is where "Download Certificate" buttons will eventually live.

---

## 3. Hydration & Caching Strategy (SSG + CSR)

To align with the site's SSR-to-SSG strategy, the Dashboard's HTML should be entirely cacheable on the CDN. We cannot rely on PHP to render personalized progress bars directly into the HTML payload.

**The Workflow:**

1. The user requests `/elearning/`. The CDN serves the raw HTML structure.
2. The UI renders "Skeleton Loaders" (shimmering grey boxes) where the progress bars and the "Continue Learning" widget should be.
3. JavaScript executes:
   - Checks if a valid session cookie exists.
   - Triggers `GET /api/endpoints/elearning/get_dashboard_stats.php`.
4. Upon receiving the JSON response:
   - The skeleton loaders fade out.
   - The actual HTML/CSS for the progress bars and the "Resume" button is injected into the DOM.

---

## 4. Required Backend API Additions

We will need a specific endpoint to aggregate dashboard data efficiently:

### `GET /api/endpoints/elearning/get_dashboard_stats.php`

- **Logic:**
  1. Validates the session.
  2. Fetches the user's latest interacted lesson to populate the "Continue Learning" widget.
  3. Fetches the completion counts grouped by `school_id` and `course_id`.
- **Output JSON Example:**
  ```json
  {
    "user_first_name": "Mina",
    "resume_lesson": {
      "school_name": "Taqs",
      "course_name": "Beginner Taqs",
      "lesson_name": "دورة البخور",
      "lesson_url": "/elearning/Taqs/Beginner-Taqs/Dawret-ElBokhor/index.php"
    },
    "progress": {
      "school_id_1": 45, // 45% complete
      "course_id_3": 100 // 100% complete
    }
  }
  ```

---

## 5. Implementation Steps

1. **Frontend HTML/CSS Scaffold:** Build the static UI grid for the Schools/Courses using the existing design system. Include placeholder CSS skeleton screens for the dynamic widgets.
2. **API Development:** Create `get_dashboard_stats.php` to run the aggregation queries efficiently.
3. **Javascript Hydration:** Write the AJAX logic on page mount to replace skeletons with actual user data.
4. **Main Site Integration:** Add a "My E-Learning Profile" button or link into the existing `/myAccount.php` page that redirects to the new Dashboard.
