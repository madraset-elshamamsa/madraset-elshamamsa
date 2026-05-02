# P0: Lesson Reader UI - Implementation Plan

## 1. Overview

The Lesson Reader is the core view where users will spend the majority of their time on the E-learning platform. It needs to provide a **clean, distraction-free reading experience** while remaining highly functional.

Key objectives for this UI:

- Clear navigation within the current course (Syllabus Sidebar).
- Distraction-free mode (hideable sidebar).
- Space for eventual transcripts/notes.
- A clear call-to-action (CTA) to log progress ("Mark as Complete").
- **SSR to SSG Caching:** The core lesson content must be cacheable statically. Dynamic user state (progress, completion) will be loaded client-side via AJAX _after_ initial page load.

---

## 2. Layout Structure

The layout will adopt a classic, modern LMS design pattern using CSS Grid/Flexbox.

### A. Top Navigation Bar

- **Main Website Nav:** For consistency, we will reuse the exact same top navigation bar as the main site.
- **LMS Entry Point:** We will add a new navigation link for the E-Learning platform under the "المدرسة" menu item in the existing global top nav.
- **Secondary Breadcrumb Bar:** Below the main global nav, a localized bar will show the reading context: `School Name > Course Name > Lesson Name`.

### B. Right Sidebar (Course Navigation)

- **RTL Layout:** Since the platform is in Arabic (RTL), this course navigation sidebar will be positioned on the **right side** of the screen.
- **Course Title:** Displayed prominently at the top of the sidebar.
- **Progress Indicator:** A small visual progress bar mapping to the user's completion of the overall course (e.g., "4/10 Lessons").
- **Lesson List:**
  - An accordion or grouped list of lessons (grouped by `section` if defined in the DB).
  - **State Persistence:** Use `localStorage` to remember which accordion sections the user left expanded.
  - **Hover Enhancements:** Add a subtle hover preview effect to list items (with future capability for a tooltip summary).
  - **Refined Status States:**
    - ✅ **Completed**: Clickable.
    - 🔵 **Current**: Highlighted/Bold. Sidebar will _auto-scroll_ to this active lesson on page load.
    - ⚪ **Available**: Clickable.
    - 🔒 **Locked**: Disabled (for future linear-progression features).
- **Sidebar Toggle:** A toggle button that slides the right sidebar out of view to widen the main reading area.

### C. Main Content Area

- **Header:** large typography for the Lesson Title, plus an estimated reading time ("⏳ 5 mins").
- **Body:** The actual content pulled from the CDN/filesystem (or linked article). Styled cleanly with good line-height, constrained width (for readability), and standard typography matching the main site.
- **Transcript/Notes Panel (Optional/Tabbed):** A toggleable section or tab near the top/bottom allowing users to switch between the main lesson view and secondary notes/attachments (useful later in Phase 4 for video transcripts).
- **Footer CTA:** A highly visible sticky or bottom-anchored container:
  - Button: `[← Previous Lesson]`
  - Button: `[Mark as Complete & Continue →]`
  - _Advanced Behaviors:_
    - **Micro-feedback:** Upon clicking, the button transforms to "Completed ✓" before triggering the redirect.
    - **Progression Enforcing (Optional):** Disable the "Next" button navigation until the current lesson is completed.

---

## 3. UI States & Behaviors

### 1. Completion State Machine

Because the HTML is statically cached, progress must be tightly managed strictly via client-side states:

- `NOT_STARTED`: Default state when the user lands on a fresh lesson.
- `IN_PROGRESS`: Triggered automatically when the user scrolls past a certain threshold (e.g., 70% of the lesson body).
- `COMPLETED`: Triggered explicitly by clicking the main CTA. Fires the AJAX save request.

### 2. Logged-in vs. Logged-out States

- **Logged In:** The state machine operates normally. The "Mark as Complete" button is active.
- **Logged Out:** The CTA button says "Log in to save progress" and redirects to `/login.php?redirect={current_url}`. Background state transitions (`IN_PROGRESS` tracking) are disabled.

### 3. Distraction-Free Toggle

- Triggered by a button in the breadcrumb bar or edge of the sidebar.
- **Action:** Uses basic Vanilla JS to toggle a `.sidebar-hidden` class on the main wrapper.
- CSS transitions will smoothly collapse the sidebar width to `0px` and expand the main content area.

### 3. Responsive Design (Mobile)

- On mobile devices (`< 768px`), the Right Sidebar is immediately hidden.
- For clean UI consistency, a top-right icon (`☰`) menu trigger is used instead of a floating action button.
- The sidebar acts as a **full-height drawer** (sliding in from the right edge and taking up the full viewport height) rather than pushing the content aside or floating awkwardly.

---

## 4. Implementation Steps

1. **Scaffold the HTML Skeleton (`elearning/{School}/Lessons/index.php`)**:
   - Write the semantic HTML (`<nav>`, `<aside>`, `<main>`).
   - Use MDB (the site's primary CSS framework) for rapid grid setup.

2. **Style the Reader (`css/elearning.css`)**:
   - Implement the sidebar collapse CSS transitions.
   - Define typo-graphic styles for the `.lesson-content` ensuring readability (e.g., `max-width: 800px`, `line-height: 1.8`).

3. **Wire up backend dynamic data (PHP)**:
   - Query the DB to build the Sidebar list (fetching all lessons for the current `course_id`).
   - Query the DB for the user's completions to append the correct checkmark icons.
   - Fetch and inject the HTML content fragment for the current lesson.

4. **Add JavaScript Interactivity (`js/elearning.js`)**:
   - Event listener for tracking the Sidebar toggle.
   - **Scroll Observer**: Implement a throttled scroll listener or IntersectionObserver. Once the user passes 70% of `.lesson-content`, fire the `IN_PROGRESS` AJAX save (see User Progress Tracking plan).
   - **AJAX click handler for the "Mark as Complete" button:**
     - Optimistically update button UI to `Completed ✓`.
     - On success: check off the lesson in the sidebar, navigate to the next lesson URL.
