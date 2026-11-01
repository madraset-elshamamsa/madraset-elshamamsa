# E-Learning Platform Plan

> Historical planning baseline. For the current project reading order, start with
> [eLearning overview and goals](../Platform/elearning/overview.md),
> [implementation status](../Platform/elearning/implementation-status.md), and
> [consolidated roadmap](../Platform/elearning/roadmap.md). Original priorities and
> recommendations below are retained for context; newer scoped records may
> implement or supersede them. This note does not change delivery status.

## 1. Idea Evaluation

- **Added Value (High)**: Transitioning from static Word/PDF documents to an interactive web-based e-learning platform drastically improves UX and reachability. It adds structure, encourages continuous learning through progress tracking, simplifies maintenance, and removes recurring software costs (e.g., Office).
- **Complexity (Medium to High)**:
  - _MVP (Lift & Shift)_: Low/Medium. Content is authored like existing articles (static files). The main effort is designing a structured frontend for reading and basic progress tracking.
  - _Full Scope_: High. Features like speech recognition for Coptic, video production with hazzat, and advanced gamification require significant development and content creation effort.
- **Feasibility (High for MVP)**: The MVP is highly feasible — no new content pipeline needed. More complex multimedia and interactive features can be layered on incrementally.

---

## 2. Feature Backlog

Features are grouped by priority. Each feature maps to one or more PRs.

### P0 — MVP (Foundation)

| Feature                            | Impact | Feasibility | Notes                                                                                          |
| :--------------------------------- | :----- | :---------- | :--------------------------------------------------------------------------------------------- |
| **Core LMS Architecture**          | High   | High        | DB schema: Schools → Courses → Lessons. Static content files like articles.                    |
| **Authentication / User Accounts** | High   | High        | Required for progress tracking. Login/register flow.                                           |
| **Lesson Reader UI**               | High   | High        | Clean reading experience. Transcript/notes panel. Sidebar for navigation (hideable for focus). |
| **User Progress Tracking**         | High   | High        | Track completed lessons/courses per user. Store in DB.                                         |
| **Dashboard / Profile UI**         | High   | High        | Show progress, completed courses, and next lessons.                                            |

### P1 — Engagement

| Feature                           | Impact | Feasibility | Notes                                                                                                 |
| :-------------------------------- | :----- | :---------- | :---------------------------------------------------------------------------------------------------- |
| **Quizzes / Follow-up Questions** | High   | Medium      | Optional graded multimedia MCQ, three attempts, learner history, and yearly class follow-up. L2 Taqs pilot. |
| **Content Editor for 5odam**      | Medium | Medium      | Interface for educators to write/edit lessons. Deferred since content is authored as files initially. |

The [approved lesson quiz and class follow-up design](elearning-platform/P1-Lesson%20Quizzes%20and%20Class%20Follow-up.md)
defines the same-domain architecture, teacher roster/account linking, kid-friendly
experience, and phased delivery. Design approved on 2026-10-11; implementation and
publication require separate scoped approvals. Existing ungraded practice remains
separate from these quizzes and from lesson completion.

### P2 — Motivation & Structure

| Feature                         | Impact | Feasibility | Notes                                                                            |
| :------------------------------ | :----- | :---------- | :------------------------------------------------------------------------------- |
| **Learning Paths per Topic**    | Medium | Medium      | Ordered sequence of lessons per topic/track.                                     |
| **Gamification V1**             | Medium | Medium      | Lesson completion %, streaks, basic badges. Keep simple — no leaderboards yet.   |
| **Certificates of Achievement** | Medium | High        | Auto-generate a PDF/image certificate on path completion. Easy win.              |
| **Search**                      | Medium | High        | Search across lessons/courses. Basic UX expectation for content-heavy platforms. |
| **Notifications / Reminders**   | Medium | Medium      | Email or push reminders to return to incomplete lessons.                         |
| **Content Versioning**          | Medium | Medium      | Track edits to lessons. Avoids accidental content loss.                          |
| **History Management**          | Medium | High        | Archive old curriculums. Simple if DB is structured well from the start.         |

### P3 — Community & Prestige

| Feature                     | Impact | Feasibility | Notes                                                |
| :-------------------------- | :----- | :---------- | :--------------------------------------------------- |
| **Leaderboards & Rankings** | Medium | Medium      | Quiz-based rankings. Builds community competition.   |
| **Social Sharing**          | Low    | High        | Share progress/certificates. Increases engagement.   |
| **Feedback and Ratings**    | Low    | High        | Users rate lessons. Helps educators improve content. |

### P4 — Multimedia & Advanced

| Feature                                | Impact | Feasibility | Notes                                                                                      |
| :------------------------------------- | :----- | :---------- | :----------------------------------------------------------------------------------------- |
| **Video — Taqs**                       | High   | Low         | Video with Abona Yasho3 + infographics. Content production bottleneck.                     |
| **Video — Al7an**                      | High   | Low         | Recordings with hazzat, photo-in-photo, gaming effects. Requires El M3allem + editing.     |
| **Video — Coptic**                     | High   | Low         | Miss Janet animations and video explanations.                                              |
| **Audio Grading / Speech Recognition** | High   | Low         | Coptic/Al7an recording assessment. Very high technical complexity — may need custom model. |
| **Multi-Language (English Subtitles)** | Medium | Low         | High translation and subtitle-syncing effort.                                              |
| **Offline / PWA Support**              | Low    | Low         | Relevant for low-connectivity users. High complexity — backlog.                            |

---

## 3. Tech Stack & Architecture Evaluation

### Option A: Sub-domain + Next.js (e.g., `elearning.madraset-elshamamsa.com`)

- **Pros**: Complete separation of concerns. Next.js is powerful for complex web apps, offering great built-in routing, state management, and developer experience.
- **Cons**: Introduces **CORS (Cross-Origin Resource Sharing)** issues when communicating with the main site's backend/API. Session and authentication sharing across subdomains requires very specific, sometimes tricky cookie configurations. You also have to manage and deploy a completely separate codebase and maintain two tech stacks.

### Option B: Same Domain + Current Tech Stack (e.g., `madraset-elshamamsa.com/elearning`)

- **Pros**: **Zero CORS issues** because the e-learning section lives on the exact same origin. Seamless sharing of user sessions, authentication, and the existing design system. It offers the fastest route to MVP since you don't have to configure a new framework or deal with split DevOps pipelines.
- **Cons**: Tighter coupling with the existing site's codebase. As you reach Phase 3 or 4, building highly interactive frontend features (like complex quizzes or gamification dashboards) might require more manual JavaScript wiring compared to a dedicated React/Next.js environment.

### Final Recommendation: Stick to Option B (Current Stack + Same Domain)

I strongly agree with your intuition to **not move to a sub-domain and not change the tech stack unless absolutely necessary.**

Since Phase 1 is a text-based "lift and shift" where content is authored exactly like your current articles, introducing Next.js on a sub-domain is premature optimization. It will introduce unnecessary friction (CORS headaches, auth bridging, new deployment setups) with very little immediate benefit for the MVP.

You can build the course structure, the reading UI, and basic DB progress tracking perfectly well using your current stack on a `/elearning` route. Keeping it simple now ensures you actually ship Phase 1 quickly. If the platform grows massively years down the line and the current stack becomes a bottleneck (unlikely for text/video content + simple tracking), you can always decouple it then.
