# P0: Authentication & User Accounts - Implementation Plan

## 1. Overview

You are absolutely correct. **Because we chose to host the LMS on the exact same domain and tech stack as the main site, we do not need to build a new authentication system.**

The LMS will seamlessly piggyback on the existing session management (`php/security_helpers/SessionManager.php`) meaning users won't even realize they are navigating between the "Main Site" and the "E-Learning Platform". Log in once, access everything.

## 2. Technical Integration Points

While no _new_ auth logic needs to be written, we must wire the existing auth state into the new LMS pages and APIs.

### A. Backend API Protection

Any new LMS endpoints (like submitting a quiz or marking a lesson as completed) must validate the session before writing to the database.

**Snippet Example (`api/endpoints/elearning/mark_completed.php`):**

```php
<?php
include_once $_SERVER['DOCUMENT_ROOT'] . '/api/config.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/php/security_helpers/SessionManager.php';

$db = connect();
$session = SessionManager::validateSession();

if (!$session || !isset($session['user_id'])) {
    http_response_code(401);
    echo json_encode(["error" => "Unauthorized. Please log in to track progress."]);
    exit;
}

$userId = $session['user_id'];
// ... proceed to write to el_user_progress table ...
```

### B. Frontend UI State (PHP Pages)

The new LMS pages (`elearning/index.php`, `elearning/Courses/index.php`, etc.) need to gracefully handle unauthenticated users.

1. **Course/School Listing**:
   - **Logged Out**: Users can browse the available schools and course syllabuses normally. Instead of a progress bar, show a prompt: _"Log in to track your learning progress."_
   - **Logged In**: Show their contextual progress (e.g., "3/10 Lessons Completed" and a progress bar).

2. **Lesson Reader**:
   - **Logged Out**: Users can read the free lessons. However, the "Mark as Complete" button at the bottom should either be disabled, hidden, or replaced with a _"Log in or Register to save your progress"_ button that redirects to `login.php`.
   - **Logged In**: Show the "Mark as Complete" button, or an indicator if it's already completed.

### C. Redirection & UX

If an unauthenticated user attempts to perform an authenticated action (like clicking "Mark as Complete" if left active), we should intercept the click via JavaScript and redirect them to the existing `login.php` page.

To make the UX smoother, we can pass a `returnUrl` query parameter:

```javascript
window.location.href =
  "/login.php?redirect=/elearning/Taqs/Courses/Course1/Lessons/Lesson1";
```

_(Note: You will need a minor tweak in `login.php` to handle a redirect back to the LMS after a successful login)._

## 3. Summary of Tasks

1. **API Security**: Add `SessionManager::validateSession()` to all LMS `POST` endpoints.
2. **Frontend Logic**: Use the session context in the LMS PHP files to selectively render progress bars or login prompts.
3. **Login Redirect**: Ensure that users navigating to `login.php` from an LMS page are smoothly redirected back to where they left off after authenticating.
