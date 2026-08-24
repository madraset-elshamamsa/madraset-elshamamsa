# Madrasa Study Companion — Product and Architecture Roadmap

> Last updated: 2026-08-23 | Status: Approved architecture

## Summary

Build a learner-first Arabic Study Companion for Preparatory Taqs. Each approved lesson becomes a servant-reviewed study pack containing grounded explanations, objectives, key terms, flashcards, a quiz, review recommendations, and lesson-scoped Ask Zico follow-ups.

Gamification remains a separate project and the PHP/MySQL LMS remains authoritative for completion, quizzes, streaks, badges, and course progress. The two systems integrate through optional versioned contracts.

The pilot covers one coherent module of 6–8 approved lessons, beginning with `taqs-e3dady-midnight-praise-rite`.

## Product and Architecture

- Create a separate public Apache-2.0 repository: `madraset-study-companion`.
- Use a monorepo containing:
  - `apps/web`: Arabic-first Next.js application on Cloudflare Workers.
  - `apps/orchestrator`: private TypeScript Worker that owns Workflows, Container routing, and infrastructure health probes.
  - `services/ai`: private, scale-to-zero FastAPI container.
  - `packages/contracts`: OpenAPI and JSON Schema contracts.
  - `infra`: Wrangler and OpenTofu/Terraform-compatible HCL configuration.
  - `docs`: architecture, security, operations, evals, and deployment guides.
- Use tenant-keyed Neon Postgres for lessons, pack versions, review decisions, attempts, workflows, and eval outcomes.
- Use Cloudflare Workflows as the production durable-job system for generation, retries, approval waits, and publication. Do not add Redis to v1 without a measured caching, coordination, or latency requirement; document Upstash Redis as the near-free alternative.
- Use R2 for immutable generated artifacts and evaluation evidence behind an S3-compatible `ObjectStore` boundary. Use MinIO locally and keep AWS S3 deployable through configuration rather than a production dependency.
- Keep Ask Zico as the only grounded live-answer service.
- Deploy Next.js to Cloudflare Workers through OpenNext. Vercel remains a documented frontend alternative, not a second production target; reconsider it only if an unsupported Next.js requirement outweighs the added vendor and paid-plan cost.
- Run OpenTofu in CI while keeping the HCL compatible with Terraform. Pin providers and tool versions, store no state or secrets in git, and require a reviewed plan artifact before apply.
- Host everything possible within the existing $5 Workers account. Use the included Workers, Workflows, and Containers allocations, Neon’s free tier, and free observability tiers. Instrument with OpenTelemetry from the start, use Cloudflare-native logs for the baseline, and enable Langfuse/Grafana exporters through configuration. Target $0 incremental infrastructure and cap pack-generation models at $5/month.
- If Cloudflare Containers cannot meet cold-start or compatibility requirements, move the unchanged FastAPI container to Railway as the documented fallback.

## Architecture and Deployment Diagrams

### System Context

```mermaid
flowchart LR
    learner["Learner"] --> site["Madraset PHP LMS"]
    learner --> web["Study Companion<br/>Next.js"]
    servant["Servant reviewer"] --> web

    content["Content repository<br/>approved lessons"] -->|"lesson.approved.v1"| orchestrator["Companion orchestrator"]
    site <-->|"launch tickets and optional<br/>progress events"| orchestrator
    web --> orchestrator
    web -->|"lesson-scoped questions"| zico["Ask Zico Worker"]

    orchestrator --> workflow["Generation and review Workflow"]
    workflow --> ai["FastAPI AI service"]
    workflow --> postgres["Neon Postgres"]
    workflow --> objects["R2 object storage"]
    ai --> postgres

    web -.-> telemetry["Cloudflare logs and OpenTelemetry"]
    orchestrator -.-> telemetry
    workflow -.-> telemetry
    ai -.-> telemetry
```

The companion enriches lessons; it does not replace the content repository, Ask Zico retrieval, or the LMS learning record.

### Deployment Topology

```mermaid
flowchart TB
    subgraph github["GitHub"]
        repo["Public companion monorepo"]
        actions["CI and guarded staging deploy"]
        repo --> actions
    end

    subgraph cloudflare["Existing Cloudflare account"]
        next["Next.js OpenNext Worker"]
        orch["Private orchestrator Worker"]
        wf["Cloudflare Workflow"]
        container["FastAPI Container<br/>lite, scale to zero"]
        r2["R2 artifacts bucket"]
        logs["Workers and Container logs"]

        next -->|"authenticated internal request"| orch
        orch --> wf
        wf --> container
        wf --> r2
        next -.-> logs
        orch -.-> logs
        wf -.-> logs
        container -.-> logs
    end

    neon["Neon Postgres"]
    askzico["Existing Ask Zico Worker"]
    otel["Optional OTLP exporters<br/>Grafana and Langfuse"]

    container --> neon
    next --> askzico
    logs -.-> otel
    actions -->|"OpenNext and Wrangler"| cloudflare
    actions -->|"Alembic"| neon
    actions -->|"OpenTofu plan/apply"| r2
```

Wrangler owns deployable Worker, Workflow, Container, and binding configuration. OpenTofu owns stable infrastructure and must not manage the same resource as Wrangler.

### Approved Lesson to Published Study Pack

```mermaid
sequenceDiagram
    autonumber
    participant C as Content repository
    participant O as Orchestrator Worker
    participant W as Cloudflare Workflow
    participant A as FastAPI Container
    participant P as Postgres
    participant R as R2
    participant S as Servant reviewer

    C->>O: lesson.approved.v1 + source hash
    O->>O: Verify signature and idempotency key
    O->>W: Start lesson-source Workflow instance
    W->>A: Generate typed StudyPackV1 draft
    A->>P: Persist draft and generation metadata
    A-->>W: Draft ID and structured output
    W->>A: Run deterministic and model evals
    A->>P: Persist eval results
    A-->>W: Reviewable result or critical failure
    alt Critical grounding failure
        W->>P: Mark failed and require edit or regeneration
    else Eligible for review
        W->>P: Mark review_required
        W-->>S: Draft available in review inbox
        S->>O: Approve or reject version
        O->>W: Send signed review event
        alt Approved
            W->>R: Write immutable pack and eval artifacts
            W->>P: Atomically activate new pack version
        else Rejected
            W->>P: Mark rejected; keep previous pack active
        end
    end
```

### Learner Study and Optional LMS Synchronization

```mermaid
sequenceDiagram
    autonumber
    participant L as Learner browser
    participant M as PHP LMS
    participant W as Next.js companion
    participant P as Postgres/R2
    participant Z as Ask Zico

    opt Signed-in learner
        L->>M: Choose Study this lesson
        M->>W: Create one-time opaque launch ticket
        L->>W: Exchange ticket for HttpOnly session
    end
    L->>W: Open approved lesson pack
    W->>P: Read active pack and guest/account state
    P-->>W: Published StudyPackV1
    W-->>L: Explanation, flashcards, and quiz
    L->>W: Submit practice attempt
    W->>P: Save idempotent attempt
    opt LMS adapter enabled
        W->>M: quiz.completed.v1 or lesson.completed.v1
        M-->>W: Canonical progress and new_badges
    end
    opt Learner asks a follow-up
        L->>W: Lesson-scoped question
        W->>Z: Allowed lesson/reference scope
        Z-->>W: Grounded answer with citations
        W-->>L: Answer or independent chat-unavailable state
    end
```

## Core Workflows and Interfaces

### Content lifecycle

1. `madraset-elshamamsa-content` sends an HMAC-signed `lesson.approved.v1` event containing the stable lesson/course keys, source version/hash, approved artifact URL, source anchors, references, locale, event ID, and timestamp.
2. A Workflow verifies the signature and source hash and then invokes FastAPI to generate a typed `StudyPackV1`.
3. Deterministic and model-based evals run before a servant receives the draft.
4. One servant must approve the version. Critical grounding failures cannot be overridden.
5. Publication atomically activates the new pack; the previous approved version remains available for rollback.

Pack states are:

`draft → generating → evaluating → review_required → approved → published`

Exceptional states are `failed`, `rejected`, and `superseded`.

### Learner experience

- `GET /api/v1/lessons/{lesson_slug}/study-pack` returns only the active approved pack.
- A pack contains source-anchored explanation blocks, objectives, key terms, flashcards, and one single-choice assessment compatible with the existing LMS quiz model.
- Guests receive a pseudonymous HttpOnly session with 90-day expiry.
- Existing Madraset users authenticate through a one-time server-to-server launch-ticket exchange; no separate account system is created.
- Guest attempts merge idempotently when the learner signs in.
- Lesson-scoped chat forwards only the allowed lesson/reference scope to Ask Zico and stores no duplicate chat history.

### LMS and gamification integration

Treat integration as an optional adapter and a separate coordinated implementation:

- PHP/MySQL remains authoritative for completion, graded attempts, course percentages, weekly goals, streaks, and badges.
- Define versioned `lesson.completed.v1` and `quiz.completed.v1` events with unique idempotency keys.
- Return canonical LMS progress and `new_badges` in the adapter response; the companion never calculates its own badges or visible completion percentage.
- Queue failed LMS synchronization through an outbox and display “sync pending”; never claim an unsynchronized badge.
- Enable the adapter behind a feature flag after the gamification APIs are stable.
- Any required MySQL schema or quiz-publication changes receive a separate `SQL_APPROVED` plan.

## Quality, Security, and Observability

- Require schema validation, sanitization, unique identifiers, valid source anchors, answer-key consistency, supportedness/readability evals, and human approval.
- Every explanation block and correct quiz answer must reference an allowed source anchor.
- A changed source creates a new draft and never silently modifies the published pack.
- Keep names, emails, and raw LMS identifiers out of the companion and its traces. Store only an opaque LMS subject.
- Retain guest records for 90 days; authenticated diagnostic attempts for 12 months; honor LMS account deletion through a signed deletion event.
- Instrument the edge app, Workflows, FastAPI, database operations, model calls, and Ask Zico requests with shared correlation IDs.
- Use Langfuse for generation/eval traces and OpenTelemetry with Cloudflare/Grafana Cloud for system telemetry.
- Record lesson/source/pack versions, prompt/model versions, latency, tokens, estimated cost, eval results, review decisions, and failure category.
- Trigger alerts at 70% of included Cloudflare/Neon quotas and 80% of the model budget. Never upgrade a paid plan automatically.

Current pricing supports the near-zero pilot design: the existing Workers paid plan includes Workers usage, Workflows allowances, and Container compute; Neon and the selected telemetry products provide usable free tiers. [Cloudflare pricing](https://developers.cloudflare.com/workers/platform/pricing/), [Workflows pricing](https://developers.cloudflare.com/workflows/reference/pricing/), [Containers pricing](https://developers.cloudflare.com/containers/pricing/), [Neon pricing](https://neon.com/pricing), [Langfuse](https://langfuse.com/), [Grafana Cloud](https://grafana.com/docs/grafana/latest/introduction/grafana-cloud/).

## Delivery Phases

Implement the roadmap through independent, reviewable phase plans. Each phase must produce working, verified software and establish the real interfaces used by the next plan.

1. **Foundation and risk spike** — create the public repository, local development stack, contracts package, Postgres migration baseline, CI, IaC, and an end-to-end `Next.js → Workflow → FastAPI Container → Postgres/R2` proof. See [Phase 01](plan-elearning-companion-phase-01-foundation.md).
2. **Guest vertical slice** — deliver one manually approved fixture pack, pseudonymous guest session, study flow, flashcards, quiz, Arabic/RTL accessibility, and end-to-end telemetry.
3. **Generation and review** — add signed content ingestion, structured generation, deterministic/model evals, servant review, versioned publication, and rollback.
4. **Ask Zico integration** — add lesson-scoped grounded follow-up chat with independent failure behavior.
5. **Authenticated LMS handoff** — add the existing-site launch link, one-time identity exchange, and guest-attempt merge.
6. **Optional gamification adapter** — emit canonical completion/quiz events after the separate PHP gamification APIs stabilize and receive their own approvals.
7. **Curriculum pilot and canary** — onboard 6–8 Preparatory Taqs lessons, canary the experience, monitor quality/cost, and make the expansion decision.

Do not write one monolithic execution plan for all phases. Write the next phase plan only after the preceding phase has landed so it can name actual files, interfaces, commands, and observed constraints.

Expected existing-repository changes are limited to the lesson reader launch point, protected PHP integration endpoints/router, and an integration document. No files are deleted. Production curriculum remains in the content repository and is not copied into the public companion repository.

## Test and Acceptance Plan

- Unit-test pack states, source hashing, idempotency, guest merging, approval rules, quiz scoring, outbox behavior, and tenant isolation.
- Contract-test content events, FastAPI calls, Ask Zico requests, launch tickets, and optional LMS events.
- Apply and roll back Postgres migrations on ephemeral CI databases.
- End-to-end test guest study, account handoff, servant review, source replacement, publication rollback, Ask Zico failure, model failure, and LMS synchronization failure.
- Verify Arabic RTL, keyboard navigation, screen-reader announcements, reduced motion, mobile layouts, and WCAG 2.2 AA.
- Run deterministic evals on every PR and budgeted provider evals manually or on schedule.
- Build and preview using the real OpenNext Workers runtime and the production FastAPI container image.

Pilot acceptance requires:

- 6–8 approved Preparatory Taqs packs are published.
- All published packs pass deterministic checks, contain no critical eval failure, and have a servant approval.
- Guest progress survives refresh and merges without duplicate attempts.
- Source updates leave the previous pack active until replacement approval.
- Pack study remains usable during Ask Zico or generation-provider outages.
- No duplicate LMS completion, quiz attempt, badge, or outbox event is possible.
- Published pack loading meets a warm-cache P95 target of 1.5 seconds from Cairo.
- End-to-end traces connect ingestion, generation, evaluation, review, and publication.
- Pilot infrastructure remains within existing/free allowances, with model generation not exceeding the $5 monthly cap.

## Assumptions and Approval Gates

- The companion and gamification remain separate, coordinated plans.
- Madraset is the only v1 organization, but all companion-owned data is tenant-keyed.
- The existing LMS remains the canonical learning record.
- Live chat always uses Ask Zico; retrieval is not rebuilt.
- Cloudflare Workers is the production Next.js target; Vercel is a documented fallback, not a parallel deployment.
- OpenTofu is the CI IaC runner; Terraform-compatible HCL is maintained for portability and recognizable operational practice.
- Cloudflare Workflows is the v1 durable-job system. Redis is added only after a measured product or operational need.
- R2 is the production object store through an S3-compatible boundary; AWS S3 is supported by configuration but not provisioned for the pilot.
- No billing, external-school onboarding, certificates, parent dashboards, leaderboards, XP, or weekly personalized curriculum planning in v1.
- Implementation begins only after `ARCHITECTURE_APPROVED`.
- Any current-repository MySQL or quiz-schema work requires a separate plan and `SQL_APPROVED`.
