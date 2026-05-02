# P0: Core LMS Architecture - Implementation Plan

This document outlines the detailed technical design and implementation steps for building the Core LMS Architecture (Phase 1 MVP) within the existing tech stack (PHP/MySQL + Vanilla JS/CSS without sub-domains).

## 1. Architecture Overview

- **Frontend**: Standard PHP pages serving HTML/CSS/JS, mirroring the current website's article structure. A new `/elearning` directory will be created to house the platform.
- **Backend (API)**: PHP endpoints for fetching course structures and user progress.
- **Database**: MySQL tables to store relational data for schools, courses, lessons, and user progress.
- **Content Storage**: Content can either link to existing website articles (e.g., via their ID or URL) or use new static files (HTML fragments hosted on a CDN) specifically written for the LMS. We will use a common structure to easily transfer and share content between the LMS and existing article tables for the same topic (Taqs / Al7an / Coptic).

---

## 2. Database Schema Design (MySQL)

We need a structured hierarchy: **Schools &rarr; Courses &rarr; Lessons**, and a way to track **User Progress**.

### Table: `el_schools`

Represents the major branches of learning (e.g., Taqs, Al7an, Coptic).

- `id` (INT, PK, Auto Increment)
- `name` (VARCHAR) - e.g., "Taqs"
- `description` (TEXT)
- `url` (VARCHAR) - Custom slug/URL for the school
- `image_url` (VARCHAR) - Thumbnail for the school card
- `sort_order` (INT) - To manually arrange the display order

### Table: `el_courses`

Represents a specific subject/curricular level within a school.

- `id` (INT, PK, Auto Increment)
- `school_id` (INT, FK to `el_schools.id`)
- `name` (VARCHAR) - e.g., "Taqs - Year 1"
- `description` (TEXT)
- `url` (VARCHAR) - Custom slug/URL for the course
- `image_url` (VARCHAR) - Thumbnail for the course
- `level` (VARCHAR) - e.g., "Beginner", "Intermediate"
- `instructor_id` (INT, FK to `el_instructors.id`)
- `sections` (JSON) - Used to divide a long course into multiple sections
- `sort_order` (INT)

_(Note: N-N relationship with topics will be handled via a pivot table like `el_course_topics` mapping to an `el_topics` table, allowing searching for courses by topic)._

### Table: `el_lessons`

Represents individual lessons inside a course.

- `id` (INT, PK, Auto Increment)
- `course_id` (INT, FK to `el_courses.id`)
- `section_id` (VARCHAR) - Maps to the section defined in the course
- `name` (VARCHAR) - e.g., "دورة البخور"
- `url` (VARCHAR) - Custom slug/URL for the lesson
- `image_url` (VARCHAR) - Thumbnail for the lesson
- `content_path` (VARCHAR) - Path to CDN static file or ID of existing article
- `pdf_path` (VARCHAR) - Path to the attached PDF, if any
- `tags` (VARCHAR) - Keywords for searching
- `views_count` (INT) - Social counter for views
- `likes_count` (INT) - Social counter for likes
- `to_publish` (BOOLEAN) - Status of publication
- `publish_date` (TIMESTAMP) - When the lesson goes live
- `sort_order` (INT)
- `estimated_minutes` (INT) - Approximate time to complete the lesson

_(Note: Similar to courses, topics will be mapped via a pivot table `el_lesson_topics` mapping to `el_topics`)._

### Additional Supporting Tables (Mentions)

- **`el_topics`**: Master list of topics (e.g., "History", "Rituals").
- **`el_course_topics` / `el_lesson_topics`**: Pivot tables linking courses/lessons to multiple topics.
- **`el_instructors`**: Details of teachers/5odam contributing to courses.

### Table: `el_user_progress`

Tracks which lessons varying users have completed.

- `user_id` (INT, FK to `users.id`)
- `lesson_id` (INT, FK to `el_lessons.id`)
- `status` (ENUM: 'in_progress', 'completed')
- `completed_at` (TIMESTAMP, nullable)
- `updated_at` (TIMESTAMP, on update CURRENT_TIMESTAMP)
- _Primary Key_: `(user_id, lesson_id)`

---

## 3. Directory & File Structure

The e-learning module will be housed directly on the main domain to utilize existing sessions and CORS policies.

```text
madraset-elshamamsa.com/
├── elearning/
│   ├── index.php                 # LMS Entry Point (Dashboard / Schools List)
│   ├── css/elearning.css         # LMS specific styling
│   ├── js/elearning.js           # LMS specific scripts (e.g., mark as done)
│   │
│   ├── Taqs/
│   │   ├── index.php             # Lists courses for the Taqs school
│   │   ├── Courses/
│   │   │   └── index.php         # Renders the specific Course page via URL param or routing
│   │   └── Lessons/
│   │       └── index.php         # Renders the specific Lesson reader UI via URL param or routing
│   └── Al7an/
│       └── ...
│
├── api/endpoints/elearning/      # API endpoints for LMS
│   ├── get_progress.php
│   ├── mark_progress.php
│   └── get_dashboard_stats.php
```

---

## 4. Implementation Steps

### Step 1: Database Setup

1. Create a database migration script (e.g., `database/migrations/003_elearning_schema.sql`) containing the creation statements for `el_schools`, `el_courses`, `el_lessons`, and `el_user_progress`.
2. Apply the migration to the database.
3. Insert some seed data for schools and courses to test the UI.

### Step 2: Backend API & Data Fetching

1. Write PHP functions/classes to retrieve the hierarchy (Schools with their Courses, Courses with their Lessons).
2. Create `api/endpoints/elearning/mark_progress.php` to accept a `POST` request with the `lesson_id` and `status` and upsert a record in the `el_user_progress` table for the logged-in user.

### Step 3: Content Directory Setup

_(Note: Content fragment files will likely be hosted on a CDN and linked via DB, while existing site articles can be directly linked by ID. We do not need a strict local content folder in the repo)._

### Step 4: Frontend Development (The UI)

1. **Dashboard (`elearning/index.php`)**: Create a visually appealing landing page for the LMS listing the available Schools. Show overall progress if the user is logged in.
2. **Course Listing (`elearning/{School}/Courses/index.php`)**: Display the syllabus/lessons for a selected course. Use visual indicators (e.g., checkmarks) to show which lessons the user has completed.
3. **Lesson Reader (`elearning/{School}/Lessons/index.php`)**:
   - Build a distraction-free reading layout.
   - Include a sidebar for rapid navigation between lessons in the same course.
   - Implement a "Mark as Complete" button at the bottom of the content that fires an AJAX request to `mark_completed.php`.

### Step 5: Integration & Verification

1. Test the full flow: Login -> Dashboard -> School -> Course -> Lesson.
2. Click "Mark as Complete" and verify the database is updated.
3. Refresh the Course page and ensure the lesson shows as completed.
4. Test responsiveness (Mobile vs. Desktop) for the Lesson Reader UI.
