# P0: User Progress Tracking - Implementation Plan

## 1. Overview

User Progress Tracking is the backbone of the E-learning platform that differentiates it from a static blog. It records which lessons a user is currently reading and which ones they have finished, allowing the UI to display contextual progress bars, lock/unlock features, and grant gamified rewards later on.

The tracking operates at the **Lesson Level**. Course and School completions are calculated dynamically by aggregating lesson completions.

---

## 2. Database Schema (Recap & Refinement)

As defined in the Core Architecture, we use a single junction table to map users to lessons.

### Table: `el_user_progress`

- `user_id` (INT, FK to `users.id`)
- `lesson_id` (INT, FK to `el_lessons.id`)
- `status` (ENUM: `in_progress`, `completed`)
- `completed_at` (TIMESTAMP, nullable)
- `updated_at` (TIMESTAMP, on update CURRENT_TIMESTAMP)
- **Primary Key:** `(user_id, lesson_id)`

**Why `in_progress`?**
When a user scrolls 70% of the way through a lesson, we can silently log `in_progress` to the database. This allows them to resume reading on another device and provides analytics on drop-off rates (users who start but never click "Mark as Complete").

---

## 3. Backend API Endpoints

We need two primary endpoints to handle progress data securely via AJAX. Both will enforce `SessionManager::validateSession()`.

### A. Read Progress (`GET /api/endpoints/elearning/get_progress.php`)

Fetches the current user's progress for a specific course or school.

- **Input:** `course_id` (Optional), `school_id` (Optional)
- **Logic:**
  - Retrieves all `el_user_progress` records for the logged-in user matching the requested scope.
  - Aggregates percentages (e.g., "3 out of 10 lessons completed for Course X").
- **Output (JSON):**
  ```json
  {
    "course_progress_percentage": 30,
    "completed_lessons": [12, 14, 15],
    "in_progress_lessons": [16]
  }
  ```

### B. Write Progress (`POST /api/endpoints/elearning/mark_progress.php`)

Upserts a progress record when triggered by the frontend State Machine.

- **Input (JSON):** `{"lesson_id": 16, "status": "completed"}`
- **Logic:**
  - Uses `INSERT ... ON DUPLICATE KEY UPDATE` to either create a new record or update an existing `in_progress` record to `completed`.
  - Sets `completed_at = NOW()` if the status is `completed`.
- **Output:** Success message or Error.

---

## 4. Frontend Integration

Because the actual HTML pages are statically cached (SSG), progress will be overlaid on the UI using JavaScript after the page loads.

### Dynamic Rendering (`js/elearning.js`)

1. **On Page Load:**
   - Check if a user session exists.
   - If yes, fetch `/get_progress.php?course_id={current_course}` over AJAX.
   - **Update Sidebar:** Add the `✅` icon to IDs in `completed_lessons`. Add `🔵` / "Resume" state to `in_progress_lessons`.
   - **Update Header Progress Bar:** Set CSS width to `course_progress_percentage`.

2. **Triggering `in_progress`:**
   - Attach a scroll listener (throttled).
   - Once the user scrolls past 70% of the `.lesson-content` body, fire a `POST` to `/mark_progress.php` with `status: "in_progress"`.
   - Prevent this from firing multiple times per page load using a simple JS flag (`hasLoggedProgress = true`).

3. **Triggering `completed`:**
   - User clicks the bottom Footer CTA (`[Mark as Complete & Continue →]`).
   - Optimistically update the button UI to "Completed ✓".
   - Fire a `POST` to `/mark_progress.php` with `status: "completed"`.
   - Upon success, navigate to the next sequence URL.

---

## 5. Implementation Steps

1. **Database Update:** Run the SQL migration creating the `el_user_progress` table.
2. **API Creation:** Write the `get_progress.php` and `mark_progress.php` backend scripts. Ensure stringent SQL injection protections (PDO binding) and session checks.
3. **JS Library:** Create a reusable JavaScript progress module (`elearning-progress.js`) that handles the AJAX fetching, parsing, and DOM updates cleanly.
4. **Scroll Observer:** Implement the IntersectionObserver or scroll listener for the 70% `in_progress` trigger.
5. **Testing:**
   - Validate completing a lesson.
   - Simulate a reload and verify the checkmarks appear in the sidebar automatically via the `GET` AJAX call.
