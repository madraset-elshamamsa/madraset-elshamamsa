# eLearning architecture

> Last updated: 2026-11-01 | Status: Consolidated source-based architecture; target environments not inspected

eLearning uses the existing PHP application and website accounts on the same domain. It has its own catalog, learning services, learner experience and staff follow-up. Teaching sources and publication tooling belong to the content repo; the proposed CMS is a separate authoring evolution.

## Components and ownership

| Component | Owner | Responsibility / source |
| --- | --- | --- |
| Catalog and learning home | Website | [CourseCatalog](../../../madraset-elshamamsa.com/php/elearning/CourseCatalog.php), [LessonCatalog](../../../madraset-elshamamsa.com/php/elearning/LessonCatalog.php), [journey guidance](../elearning-learning-journey.md) |
| Lesson reader and UI | Website | [Reader](../../../madraset-elshamamsa.com/elearning/Lessons/reader.php), explicit completion, practice integration |
| Quiz definitions, attempts and history | Website | [QuizService](../../../madraset-elshamamsa.com/php/elearning/QuizService.php), saved evidence, server-side grading |
| Authorization, rosters and reports | Website | [StaffAuthorization](../../../madraset-elshamamsa.com/php/elearning/StaffAuthorization.php), class-year scope, private follow-up |
| Reviewed teaching sources and canonical interactive presentations | Content repo | [Interactive lesson ownership](../../../../madraset-elshamamsa-content/INTERACTIVE-LESSONS.md) |
| Extraction, review, rendering and publication sets | Content repo | [Pipeline contract](../elearning-content-pipeline.md); reviewed artifacts before any release |
| Content delivery | Existing CDN and website integration | Trusted HTML fragments and versioned media; lesson identity remains application-owned |
| CMS | Website, with content workflow dependencies | [Design and gated implementation](../content-management-design.md); not an assumed production dependency |
| Search and Ask Zico | Distinct discovery paths | Catalog search is implemented in PHP; broader indexing and assistant ingestion have separate release gates |

## Learning runtime

```mermaid
flowchart TD
    Learner["Learner browser"] --> Home["PHP catalog and learning journey"]
    Learner --> Reader["PHP lesson reader"]
    Home --> Services["Catalog, progress and journey services"]
    Reader --> Fragment["Trusted lesson fragment and media"]
    Fragment --> CDN["Content CDN"]
    Reader --> Quiz["Authenticated quiz API"]
    Quiz --> Grading["Server-side grading and saved evidence"]
    Services --> DB["Website database"]
    Grading --> DB
    Staff["Teacher or coordinator"] --> Auth["Session and fresh staff authorization"]
    Auth --> Reports["Class-year rosters and reports"]
    Reports --> DB
```

The [API router](../../../madraset-elshamamsa.com/api/endpoints/elearning/router.php) mounts catalog, journey, progress, quiz/history, saved-lesson and staff endpoints. Route presence establishes source implementation, not schema readiness or deployed behavior.

## Publishing boundary

```mermaid
flowchart TD
    Source["Curriculum sources"] --> Review["Extraction and human review"]
    Review --> MDX["Approved MDX and separately reviewed interactive HTML"]
    MDX --> Build["Validation, rendering and publication manifests"]
    Build --> Public["Reviewed public fragments and media"]
    Public -->|"Separate release approval"| CDN["Content CDN"]
    Build --> Private["Private graded-quiz handoff"]
    Private -->|"Human database review and acceptance"| DB["Website database"]
    CMS["CMS workflow evolution"] -.->|"Gated future integration"| Review
```

Private quiz answer keys and grading handoffs do not belong in public fragments, CDN assets, search indexes or handbook imports. Publication inventories and database operations retain their original approvals; this diagram is not an operational instruction.

## Identity and learning records

A learner account owns attempts and completion. A class year has its own roster and teacher assignments. Linking a roster entry associates an account with a reporting context; it does not move or reset that account's attempts. A saved home stage is a learner preference, distinct from staff enrollment and the stage currently being browsed.

Practice/browser progress, official completion, quiz scores, active learning days and trophies have different meanings. See [how it works](how-it-works.md) before combining them in reporting or UI.

## Security and lifecycle constraints

Authenticated writes use the validated session and CSRF contract. Staff permissions are re-evaluated against database authorization and class-year assignments. Current quiz submission validates that the request's account ID matches the session; it does not let the caller select another learner. Database availability, transaction/engine compatibility and schema prerequisites remain acceptance work for features labeled local.

See the [quiz and follow-up design](../../content/elearning-platform/P1-Lesson%20Quizzes%20and%20Class%20Follow-up.md), [Phase 3 contracts](../elearning-phase3-rosters-and-reports.md), and [implementation status](implementation-status.md).
