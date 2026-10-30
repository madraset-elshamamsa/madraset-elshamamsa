# Content management design

> Last updated: 2026-10-30 | Status: Phase 3 private UI, v2 amendment and approved recording policy implemented locally; source acceptance pending

## Summary

Design a consistent authoring and publishing workflow for the website's libraries,
lessons, website search, and Ask Zico. The approved direction is a focused native
PHP content module, versioned structured content in the existing MySQL environment,
website accounts and generated delivery representations. The Phase 2 backend is
implemented behind a disabled-by-default feature gate. The user manually installed
its seven-table schema on production on 2026-10-26. An explicitly authorized isolated
local MySQL run passed 22 assertions on 2026-10-27. Isolated authenticated HTTP,
revocation-race and schema-complete recovery checks are recorded below. Hosted
real-account acceptance and the hosted disable/re-enable exercise have now passed.
Public integration and retrieval replacement remain future gates. See the
[Phase 2 closeout](#phase-2-closeout--2026-10-29) for current evidence and limits.

Continue with the [phased production plan](#phased-production-plan). Its approved
contracts and recorded user exceptions govern implementation; earlier alternatives
and local proof behavior remain historical evidence, not competing instructions.

On 2026-10-25 the user gave `ARCHITECTURE_APPROVED` with an explicit exception:
**never make dependent lesson bodies unavailable as a consequence of shared-hymn
withdrawal without the user's explicit approval.** Architecture or general phase
approval does not satisfy that action-specific approval. No such production action
has been taken.

The user confirmed the shared design brief after Q19 on 2026-10-25. This confirms
the requirements and evaluation direction, not a CMS product, database migration,
service cancellation or implementation plan.

The user approved creating this document and adding agreed terminology to the root
glossary with `PLAN_APPROVED` on 2026-10-25. This approval covers documentation
only. It does not authorize architecture implementation, SQL, uploads, migration,
service cancellation, or changes in sibling repositories.

## Existing responsibilities and gaps

Read-only inspection found:

- The sibling content repository describes MD/MDX as its intended content source.
  It builds static output and postprocesses HTML fragments.
- Its inspected R2 publishing workflow has a manual dispatch trigger; its push
  trigger is commented out. This does not establish actual production automation.
- Interactive lessons keep reviewed MDX and separately reviewed manual HTML. The
  website's activity copies are preview mirrors. There is no automatic semantic
  merge between teaching content and those custom presentations.
- Website Algolia exporters read published database records and write JSON. The
  inspected hymn exporter includes only the first ten text rows per language and
  uses the page URL as its object identifier. It does not upload to Algolia itself.
- RAG ingestion guidance describes MDX extraction, chunks, lexical shards, KV
  hydration, and Vectorize preparation, with separate reviewed operational steps.
- Different systems use different identifiers. A universal immutable content
  identity has not been verified.
- Quiz answer keys have a private publication boundary. A unified workflow must
  preserve this boundary and avoid exposing private material in search or previews.

These are repository observations, not a live production audit. Existing pipeline
documents remain authoritative for current operations; this discussion does not
supersede them.

Additional PHP inspection established:

- Current login uses `BasicInfo.UserID` and database-backed opaque sessions via
  `SessionManager`. This is not a verified OAuth/OIDC provider. Same-origin
  editorial endpoints could reuse the session-validation pattern; an external CMS
  needs an explicit authentication integration.
- Existing active staff roles are eLearning-specific teacher/coordinator grants,
  not editorial roles. `staff_common.php` demonstrates server-derived actor identity,
  permission checks and CSRF protection.
- Taqs and sermon database article bodies partly describe composition: picture and
  description-fragment paths plus outlines. The body is not always wholly stored
  inside a JSON field; rendering also fetches CDN HTML fragments.
- Al7an stores aligned Coptic, pronunciation, Arabic and optional other-language
  arrays. A future content model must preserve passage alignment, not flatten the
  resource into unstructured prose. Existing `La7nID` references and article IDs
  need explicit preservation/mapping; URLs should not be assumed immutable IDs.

These findings favor evaluating reusable editor components plus site-specific
integration, alongside complete CMS products. They do not select a custom CMS.

## Confirmed requirements

The user accepted the following in interview rounds Q1-Q20:

1. Nontechnical editors maintain text, media, metadata, and approved structured
   blocks. Developers maintain templates, layouts, blocks, and the design system.
   Editing should include an accurate website preview.
2. Content follows draft, preview, approval, and publication, with recorded
   revisions and rollback. Any trusted-editor shortcut for minor corrections is
   still undecided.
3. Both Git-authoritative content and CMS-authoritative structured content remain
   eligible. Editor experience, portability, complexity, and cost decide. Require
   complete export and recoverability; Markdown export alone may not capture every
   block, relationship, or revision.
4. Favor managed services and existing hosting. Consider a VPS only when specific
   benefits justify its administration and recovery responsibilities.
5. Publication is one tracked process. Validate before exposing a page; website
   search and assistant updates may follow within a few minutes. Delivery failures
   must be visible and retryable. Withdrawn content must stop appearing in retrieval.
6. Existing and custom CMS options are eligible. An existing CMS is the initial
   evaluation direction, not a selected product.
7. Compare database full-text search, Arabic fuzzy matching, database vectors,
   retained Algolia/Cloudflare retrieval, and direct PHP calls to Gemini.
8. Currently one person edits content. Future editor growth must not incur
   per-seat CMS charges. A shared account was suggested as a possible workaround,
   not selected as the identity model. Individual attribution and reviewer
   separation favor distinct accounts without per-seat fees.
9. Use a simple role-based access matrix for editing and approval. Its exact
   capabilities, scope boundaries and sole-maintainer override remain undecided.
10. Articles and library material, including Al7an, form the core website.
    eLearning is a newer experience with different authoring needs. Splitting
    editing experiences or moving eLearning into a separate repository is eligible,
    not an approved structural change. No pilot category has been selected.
11. Current eLearning material originates from prepared Word books and PDFs.
    The digital eLearning experience should become authoritative, with the ability
    to generate print/PDF or book representations where feasible. Existing books
    remain source evidence during transition. Exact print fidelity, export format
    and migration mechanics are undecided. eLearning should support a richer,
    evolving interactive experience.
12. Start with aligning and synchronizing existing core articles/library content;
    new articles are infrequent. Extend to eLearning-specific authoring afterward.
    A consistent website UI and identity are important. Significant redesign is
    eligible for evaluation, not approved for implementation by this discussion.
13. Prefer existing website credentials for editors. GitHub login is acceptable
    only if necessary, because prospective editors are mostly nontechnical.
    Git-backed storage remains eligible independently of editor login.
14. Reconcile differences between existing Markdown, database content and HTML
    before migration. Produce a report and approve canonical material in batches;
    do not automatically prefer the database or newest file.
15. Shared hymn/library material has a single authoritative source used by both
    core pages and lessons. The user explicitly wants updates to reach both.
    Approving and publishing a shared correction automatically updates all its
    consumers; no lesson-specific approval or revision pinning is required for
    that shared material. Draft edits stay private. Lesson-specific explanations
    remain separately authored.
16. Website search and Ask Zico rely on website content mapped to JSONL and
    metadata. Parsing other documents/PDFs is out of scope. Approved published
    website content is the shared retrieval boundary; original books remain
    provenance for authoring rather than an independent retrieval corpus.
17. Index complete public article, hymn and lesson teaching text, including
    supported language passages, then rank and return useful excerpts. Long items
    may be split into sections retaining canonical identity, revision and links.
    Full indexing does not establish search quality: ranking and retrieval need
    evaluation against the current Ask Zico behavior and representative queries.
18. A separate email login is acceptable for the initial evaluation of an existing
    CMS, provided editing and approval requirements are met. Website credentials
    remain the target. This is not acceptance of GitHub-only editor onboarding.
19. Preserve existing public URLs and references, including favorites, learned
    hymns, lesson progress and internal links. Introduce durable content identity
    with mappings to existing IDs and URLs; moved pages retain working redirects.
    Visual design and navigation may change while preserving these connections.
20. The user prefers a focused website-native PHP content module if feasible.
    WordPress is acceptable if it proves materially simpler and meets the same
    flexibility, cost and reliability requirements. Neither path is approved for
    implementation yet. The target must avoid required paid CMS/editor features,
    allow extension of the content model and design, and avoid brittle or
    inefficient editing/publication workflows. This does not mean zero hosting,
    AI, storage or development/maintenance cost.

## Cost constraints

User-reported current spending:

| Item | Reported cost |
| --- | --- |
| AwardSpace website and database hosting | USD 60/year |
| Cloudflare Workers | USD 5/month |
| Combined known baseline | USD 120/year, approximately USD 10/month |

AwardSpace hosts the PHP application and MySQL data beyond articles, including
the existing account and eLearning features. Its USD 60/year is a shared
application/database cost, not a content-only subscription. Adding an external
CMS or search database does not remove that cost while the application remains
there. A full hosting replacement must account for all PHP pages, application
data, authentication, operational needs and compatibility, not just content.

The [AwardSpace shared-hosting page](https://www.awardspace.com/web-hosting/shared-hosting/)
advertises MySQL and PostgreSQL. Actual availability on the user's existing plan,
server versions, extension permissions (including pgvector/pg_trgm), quotas and
connection access have not been verified. PostgreSQL availability alone does not
establish vector-search support or justify moving existing MySQL application data.

This is a comparison baseline, not a newly agreed hard spending cap. Separate AI,
storage, search, domain, tax, and other charges have not been established. Free or
comparable pricing is preferred; expensive solutions are out of scope for now.
Reducing the Workers charge is desirable if the replacement makes economic and
operational sense. It is not authorization to remove Cloudflare services.

Evaluate renewal prices, editor seats, approval permissions, revision retention,
private data support, previews, build quotas, backups, exports, and maintenance.
Do not compare a whole-stack replacement with only one current service's fee.
Per-seat CMS pricing is disqualifying for the target design. Infrastructure usage
costs may still grow with activity; unlimited editors does not mean unlimited free
storage, builds, authentication, or API calls.

## Candidate architecture, not yet selected

An authoritative content model supplies website rendering and query/search
representations through a tracked publication process. Each editable field has
one authoritative owner. HTML, database query fields, lexical text, and embeddings
may be generated representations rather than independently editable originals.

```mermaid
flowchart TD
    E[Editor: draft and preview] --> A[Reviewer approval]
    A --> P[Prepare and validate revision]
    P --> W[Activate website revision]
    W --> S[Update search and assistant retrieval]
    S --> T[Track status and retry failures]
```

Exact activation, rollback, withdrawal, and failure semantics remain to be designed.
A delayed index needs a way to exclude withdrawn or unauthorized material even
before physical index cleanup completes.

### Proposed sweet spot for confirmation

Use an existing structured-content CMS where practical, with developer-maintained
semantic blocks and a site-specific publishing integration. Store ordinary prose
readably and preserve aligned hymn passages, media, references and component data
as structured content. Choose exactly one authoritative editing location for each
field; do not permit independent edits to generated exports.

Git-authoritative files and a CMS-owned database remain implementation alternatives.
The former makes Git history native but must prove nontechnical review and access
control. The latter must prove complete structured backup and readable Markdown
export with version evidence. Neither location alone solves publication tracking.

The publication boundary emits website representations, JSONL/metadata and optional
database/search representations from the same approved revision. Track consumers
of shared resources so approved corrections reach library pages and lessons.
Preserve existing URLs and legacy identifier mappings.

Start by reconciling existing core material and proving article plus aligned-hymn
editing/rendering. Extend to digital-first lessons and feasible print/PDF generation.
Keep the current retrieval system as a benchmark while comparing full-text, fuzzy,
vector and hybrid alternatives. Product selection and retrieval replacement remain
explicit evidence-dependent decisions, not consequences of approving the brief.

### Authoring options under evaluation

| Candidate | Potential fit | Unresolved issue |
| --- | --- | --- |
| Git-backed CMS, such as Decap | Readable source and Git history; configurable editorial workflow | Authentication, reviewer enforcement, MDX/block compatibility, RTL and previews |
| Pages CMS hosted version | Free editing layer over GitHub files; no content database | Approval/RBAC, complex blocks, preview fidelity and service limits need validation |
| Keystatic using GitHub mode | MDX content components; Git-backed authoring without choosing Cloud seat pricing | Hosting, authentication, approval enforcement and editor experience |
| Managed structured CMS | Structured content and extensible authoring tools | Must support the required workflow without per-seat fees; Sanity's seat-priced Growth plan is excluded |
| WordPress as an authoring backend | PHP ecosystem, roles and controlled block templates | Maintenance, structured export and fit with existing website delivery |
| Custom CMS | Exact domain and website integration | Cost of revisions, permissions, media, previews, review and maintenance |

No candidate is approved or proven compatible. Existing MDX and interactive HTML
must not be assumed to round-trip through a CMS without adaptation.

Different editorial interfaces may serve core library content and eLearning.
This is permission to evaluate a split, not a decision to duplicate shared
teaching material or maintain independent copies of hymn text. Canonical reuse and
automatic propagation of published shared corrections are agreed. Edition alignment
and exact content boundaries remain interview questions.

### Preferred rollout and editorial access

First reconcile the existing core corpus and establish a consistent rendering
contract, then extend the approach to digital-first curriculum authoring. Existing
Word/PDF editions remain traceable evidence; the long-term goal is generation from
digital teaching source rather than independent editing of book and web copies.
Exact replication of current Word layouts is not an agreed requirement.

The user accepted a simple RBAC direction. The following matrix is a proposal;
capability details and the sole-maintainer override still need confirmation:

| Role | Proposed capabilities |
| --- | --- |
| Editor | Create/edit drafts, preview, submit for review |
| Reviewer/publisher | Review, approve, publish, withdraw, restore revisions |
| Administrator | Manage access/configuration; explicit publication override |

Website-account login and no per-seat fees are CMS selection constraints. Do not
assume a Git-backed CMS automatically supports website sessions, or that hiding a
publish button enforces approval. An integration layer, supported identity bridge,
or different CMS may be needed. A shared account is not the preferred proposal.

### Retrieval and AI options

- Full-text search may serve website search and retrieve passages for answers.
  Search clean text derived from content rather than presentation markup.
- Arabic normalization, typo tolerance, morphology, and synonyms are distinct
  requirements. A text index alone is not evidence of acceptable Arabic search.
- Database vectors are an alternative retrieval store. Retrieval followed by
  model generation remains RAG regardless of where vectors are stored. Lexical
  retrieval can also support RAG without vectors.
- PHP can call Gemini over HTTP. Replacing the Worker would move responsibility
  for authentication, rate limits, timeouts, streaming, and monitoring elsewhere.
- Embeddings and search representations still require update/version tracking
  even when stored in the same database as content.
- JSONL and metadata are generated retrieval outputs, not independently edited
  content sources. Retain their website-source identity and revision evidence.
- Document/PDF ingestion is excluded from this search and assistant redesign.
- Index full published teaching text; title/summary-only indexing is insufficient.
  Ranking, passage selection and language-specific normalization are separate
  quality concerns from corpus completeness.

## Product research snapshot

Official documentation checked on 2026-10-25; recheck before selection:

- [Keystatic Cloud](https://keystatic.com/docs/cloud): free up to three users per
  team; Pro starts at USD 10/month, with additional user pricing described there.
  Cloud simplifies GitHub authentication; it is not a complete hosting or approval
  workflow commitment. [Content components](https://keystatic.com/docs/content-components)
  support structured blocks in MDX and Markdoc.
  Cloud seat pricing fails the agreed growth requirement; this does not by itself
  exclude Keystatic's separate GitHub storage mode.
- [Decap editorial workflows](https://decapcms.org/docs/editorial-workflows/) and
  [GitHub backend](https://decapcms.org/docs/github-backend/): candidate Git-based
  workflow. [Custom widgets](https://decapcms.org/docs/custom-widgets/) can extend
  editing. Authentication, deployment and access controls need a concrete design.
- [Pages CMS](https://pagescms.org/) states that its hosted version is free and
  open source. Its [introduction](https://pagescms.org/docs/) says it edits GitHub
  files and does not replace the generator or deployment workflow. Required RBAC,
  approvals and complex-content fidelity have not been verified.
  Its [collaborator model](https://pagescms.org/docs/configuration/collaborators/)
  supports invited email-based editors without GitHub accounts. That is a separate
  login experience, not verified single sign-on with website credentials. Its
  [authentication documentation](https://pagescms.org/docs/development/authentication/)
  also distinguishes GitHub user and app-based attribution.
- [Sanity pricing](https://www.sanity.io/pricing): free plan lists Administrator
  and Viewer roles, public datasets and short draft history; Growth lists
  USD 15/seat/month. Separate editor/reviewer permissions and private material
  therefore need particular scrutiny before considering the free plan sufficient.
  Its seat-priced Growth plan does not meet the agreed no-per-seat requirement.
- [WordPress templates](https://developer.wordpress.org/block-editor/reference-guides/block-api/block-templates/)
  and [roles](https://wordpress.org/documentation/article/roles-and-capabilities/)
  provide relevant building blocks, not a verified complete solution for this site.
  Core [pending-review behavior](https://wordpress.org/documentation/article/page-post-settings-sidebar/)
  differs for already-published posts, which matters because editing existing
  content is the priority. [PublishPress Revisions](https://wordpress.org/plugins/revisionary/)
  offers a free published-change review queue; custom-field integrations can
  require Pro. Aligned hymn fields must pass an actual workflow check before
  considering this combination sufficient.
- [MySQL full-text restrictions](https://dev.mysql.com/doc/refman/8.0/en/fulltext-restrictions.html)
  and [tuning](https://dev.mysql.com/doc/refman/8.0/en/fulltext-fine-tuning.html),
  [PostgreSQL trigram search](https://www.postgresql.org/docs/current/pgtrgm.html),
  [pgvector](https://github.com/pgvector/pgvector), and
  [MariaDB Vector](https://mariadb.org/projects/mariadb-vector/) describe candidate
  retrieval capabilities. Production engine/version and extension access remain
  unverified. No database migration or SQL proposal is included here.
- [Gemini API](https://ai.google.dev/api) supports direct HTTP calls. Hosting
  egress, timeouts and workload suitability still need verification.

## Retrieval scale and replacement evidence

Local historical ingestion reports describe 1,120 matched MDX sources and 1,310
chunks across reported libraries. A separate combined JSONL snapshot has 832
records and about 9 MB; these are different snapshots, not additive counts or a
verified current production inventory.

Ask Zico already includes Arabic normalization/aliases, domain routing, Vectorize
retrieval, KV hydration, conditional lexical/metadata fallback, reciprocal-rank
fusion and domain-specific eligibility/ranking. A general edit-distance fuzzy
engine was not verified. Existing bindings also include quotas/telemetry storage,
rate limiting and model-provider integration. Moving to PHP must account for
these responsibilities rather than compare vector-query cost alone.

The corpus appears modest enough to evaluate database retrieval, but host limits
and quality remain unproven. The proposed evaluation approach is to establish the
canonical corpus and an agreed query benchmark, then compare replacements with
the existing system before cancelling services. No replacement or benchmark
implementation is approved by this documentation.

## Focused CMS feasibility review

This is a documentation/source review, not a successful prototype or production
compatibility test. The content below narrows the next evaluation; it does not
select a product or authorize installing one.

### Representative existing content

| Item | Verified requirements and discrepancies |
| --- | --- |
| Sermon/article `ElTariqElDa5ely`, website sermon ID 47 | About 40 KB of Markdown; six H2 sections, twelve H3 subsections, nested lists, emphasis, separators, verse links and HTML-based callouts/color. MD and Algolia author/category metadata differ; the fields may have different meanings. Algolia's `Details` is empty despite the substantial article body. |
| Hymn `OsanaAnagil`, website `La7nID` 40 | Arabic, Coptic and pronunciation alignment plus reflection, Scripture reference and usage metadata. The matched MDX lacks a Coptic-text section present in the Algolia record. MDX therefore cannot simply be designated complete source without reconciliation. |

The sermon pair matches title/description and its website wrapper. The hymn MDX
explicitly matches slug/source URL. These observations concern local snapshots;
selected production database rows were not read. The shorter hymn has one aligned
row per language. A separate longer hymn is still needed to exercise arbitrary
passage count and the existing exporter's first-ten-row omission.

The article evaluation must edit an existing published paragraph/list/callout,
reorder a section, preserve verse references, preview the website rendering and
update its outline/search text. Metadata needs separate speaker/editorial-author
and library/topic concepts if reconciliation confirms those distinctions.

The hymn evaluation must add, edit, move and remove a passage as one aligned unit;
preserve all languages, references and media; and retain encoding provenance while
displaying approved Unicode. It must not independently shift parallel arrays.

Both evaluations must prove that a draft correction leaves the published version
unchanged, approval activates the reviewed revision, rollback restores its full
content, and a complete structured export preserves the same meaning. The website
preview must use the intended renderer rather than merely resemble it in a CMS.

### Candidate dispositions

| Candidate | Current disposition | Main integration responsibility |
| --- | --- | --- |
| WordPress as an authoring backend | Comparison/fallback after the user's conditional preference for a focused custom module | Restricted semantic blocks, published-change approval, complete export, MDB rendering and eventual website-session integration |
| Website-native PHP editorial module | Preferred feasibility direction if a bounded proof meets the user's gates | Build draft/revision/RBAC/publishing features; reuse an established editor rather than write a text editor from scratch |
| Decap open-source editor | Stronger Git-first alternative if a custom identity/approval gateway is acceptable | Website/email identity, server-enforced publication rights, structured hymn widgets and exact previews |
| Pages CMS hosted | Retain as inexpensive editing candidate, not proven end-to-end solution | Separate email login works; required role-separated approval and website preview remain unverified |
| Keystatic GitHub mode | Lower priority under current login constraints | GitHub onboarding or identity adaptation, hosting and enforceable editorial workflow |
| Seat-priced managed plans | Excluded from target | Decap Turbo, Keystatic Cloud growth and Sanity Growth do not meet no-per-seat growth requirement |

WordPress would be the authoring workbench only. The existing PHP application,
accounts, learner data, public URLs and MDB presentation can remain in place. Its
software has no per-editor license charge, but capacity, backups, updates and
integration work still cost resources. Additional recurring hosting cost is
unverified; do not promise zero incremental total cost.

WordPress block attributes can hold structured objects/arrays. A custom aligned
passage block in revisioned post content is a candidate way to keep all languages
under the same approval boundary. This is a hypothesis to test, not proof that
every custom field or plugin is revision-safe. WordPress supports opt-in post-meta
revisions too; that alone does not prove published-change moderation covers them.
Free PublishPress Revisions advertises support for core WordPress, while several
custom-field integrations are Pro. A prototype must not silently depend on a paid
plugin or allow draft field changes to alter live content.

If WordPress cannot meet the hymn workflow cleanly, compare a focused custom PHP
module with a Git-backed gateway before accepting permanent plugin workarounds.
A Drupal-based backend has native workflow capabilities, but is a reserve option:
its current runtime/deployment requirements need verification on this shared host,
and the added platform is not yet justified for this small editorial team.

### Hosting and cost findings

The [AwardSpace Database Manager guide](https://www.awardspace.com/kb/database-manager/)
states that remote MySQL/PostgreSQL connections are restricted and MySQL triggers
are unavailable on shared hosting. This is a published provider constraint, not
a live check of the user's account. It favors an authenticated PHP integration
for external publishers and explicit application publication events; do not plan
for direct writes from an external CMS or trigger-based sync.

Its [PHP memory guidance](https://www.awardspace.com/kb/maximum-php-memory-size-limit-that-awardspace/)
permits premium-plan configuration but does not establish the user's actual limits.
PostgreSQL extensions, PHP version, available database capacity, scheduled jobs,
outbound HTTPS and execution time remain factual feasibility gates.

Current cost model: retain the user-reported USD 60/year application/database host
and USD 5/month Workers baseline during evaluation. Compare incremental CMS and
integration costs separately. Retrieval savings are not realized until a proven
replacement covers existing quality and operational behavior.

Sources checked on 2026-10-25:

- [Decap Turbo plans](https://decapcms.org/turbo/): free plan is one seat; Pro uses
  included seats plus additional seat pricing. This excludes Turbo, not free Decap.
- [Decap Git Gateway](https://decapcms.org/docs/git-gateway-backend/) and
  [backend extension points](https://decapcms.org/docs/backends-overview/).
- [Pages CMS collaborators](https://pagescms.org/docs/configuration/collaborators/)
  and [settings](https://pagescms.org/docs/configuration/settings/). Configuration
  visibility and per-collection operations are not evidence of reviewer roles.
- [Keystatic GitHub mode](https://keystatic.com/docs/github-mode).
- [WordPress block attributes](https://developer.wordpress.org/block-editor/reference-guides/block-api/block-attributes/),
  [registered meta revisions](https://developer.wordpress.org/reference/functions/register_meta/),
  [published-post status](https://wordpress.org/documentation/article/page-post-settings-sidebar/)
  and [PublishPress Revisions](https://wordpress.org/plugins/revisionary/).
- [Drupal workflows](https://www.drupal.org/docs/8/core/modules/workflows/overview)
  and [PHP requirements](https://www.drupal.org/docs/getting-started/system-requirements/php-requirements).

### Next technology decision

The user's Q20 response prefers a website-native PHP module if achievable without
excessive complexity. Evaluate that bounded module first rather than committing to
WordPress on assumption. Keep WordPress as the existing-CMS comparison/fallback.
The following local proof is proposed and awaits `PLAN_APPROVED`; it is not
implementation or architecture approval.

## Proposed local custom-module feasibility proof

### Goal and boundary

Determine whether a small PHP editorial module, using an existing open-source
text editor, can meet flexibility, cost and reliability requirements for an
article and an aligned hymn. This is a local engineering proof, not a deployable
CMS, content migration, full-site redesign or search-engine replacement.

Use Tiptap's MIT-licensed core/StarterKit for prose, MDB for the interface, plain
JavaScript adapters and PHP for canonical validation, rendering and workflow.
Treat editor JSON as an adapter representation; define a versioned semantic
content schema with explicit supported blocks and no arbitrary CSS/JavaScript.
Support headings, paragraphs, lists, emphasis, links and semantic callouts in the
prose sample. Represent aligned hymn passages as units containing their language
fields, so moving a passage moves all its languages together.

The [Tiptap overview](https://tiptap.dev/docs/editor/getting-started/overview)
distinguishes its MIT open-source editor from paid extensions. The proof may use
only verified open-source packages. It must not use paid version-history,
collaboration, tracked-changes, conversion or cloud services. Backend revisions
and review states are application responsibilities, separate from undo/redo.

### Files and dependencies

Create local proof files only under `analysis/cms-feasibility/`, an already ignored
directory outside website release inputs. Do not edit the site's package files,
existing dependencies, runtime code, database, Docker configuration or sibling
repositories. No files are deleted. Preserve existing repository tests.

| Proposed file | Responsibility |
| --- | --- |
| `analysis/cms-feasibility/README.md` | Run instructions, limitations, dependency/license list, measurements and go/no-go result |
| `analysis/cms-feasibility/package.json` | Isolated build scripts; open-source Tiptap core/StarterKit, MDB and esbuild dependencies |
| `analysis/cms-feasibility/package-lock.json` | Pinned, mutually compatible resolved package versions |
| `analysis/cms-feasibility/scripts/build.mjs` | Bundle editor assets and copy licensed MDB assets into the local public directory |
| `analysis/cms-feasibility/public/index.php` | Local MDB editor, aligned-passage form, preview and review/history screens |
| `analysis/cms-feasibility/public/api.php` | Loopback demo endpoints with server-owned actor identity, CSRF and method/size checks |
| `analysis/cms-feasibility/public/router.php` | Serve the public directory and route local requests without exposing private fixtures/state |
| `analysis/cms-feasibility/src/editor.js` | Tiptap/semantic-schema adapter, aligned-row editing and API actions |
| `analysis/cms-feasibility/src/ContentSchema.php` | Versioned schema validation and supported-node/attribute allowlist |
| `analysis/cms-feasibility/src/ContentWorkflow.php` | Draft, submit, approve, publish, rollback, withdrawal, permissions and expected-revision checks |
| `analysis/cms-feasibility/src/ContentRenderer.php` | Deterministic escaped MDB-oriented rendering shared by preview and published local output |
| `analysis/cms-feasibility/src/ContentExporter.php` | Readable Markdown, complete structured snapshots, full JSONL/metadata and dependency-aware local outputs |
| `analysis/cms-feasibility/src/JsonRevisionStore.php` | Private local persistence behind a repository interface; lock/atomic snapshot update of revisions and publication events |
| `analysis/cms-feasibility/fixtures/article.json` | Annotated representative article excerpt and source provenance; not approved migrated content |
| `analysis/cms-feasibility/fixtures/hymn.json` | Annotated aligned-language fixture plus more-than-ten-passage regression case |
| `analysis/cms-feasibility/fixtures/lesson-reference.json` | A minimal consumer referencing the hymn's durable identity |
| `analysis/cms-feasibility/checks/workflow.php` | Temporary permissions, stale-save, approval, rollback, withdrawal and retry checks |
| `analysis/cms-feasibility/checks/roundtrip.mjs` | Temporary export/adapter round-trip and content-preservation checks |
| `analysis/cms-feasibility/checks/browser.spec.mjs` | Temporary browser checks for multilingual editing, preview and reviewer workflow |

Generated files remain under `analysis/cms-feasibility/public/assets/`,
`analysis/cms-feasibility/runtime/` and `analysis/cms-feasibility/results/`.
No proof files, dependencies or verification cases are committed or uploaded.
The tracked design discussion records the outcome and any revised recommendation.

### Implementation sequence and acceptance checks

- [x] Resolve and pin only required open-source packages, recording their licenses.
  Verify the proof directory is ignored. Review fixtures against source excerpts
  and record which features they exercise; do not reinterpret differing metadata
  or silently normalize unapproved Coptic source text.
- [x] Implement semantic schema validation and adapters. Unsupported nodes/fields
  fail visibly instead of being silently discarded. Preserve UTF-8 Arabic/Coptic,
  combining marks, links, source evidence and all language members on round-trip.
  Renderer behavior must use escaped content and approved links/semantic marks.
- [x] Implement local persistence and workflow with fixed local demo identities
  for editor/reviewer/admin. Actor identity and permissions are server-owned, not
  trusted from the request body. Draft edits do not change published snapshots;
  approval applies to an exact revision; later edits invalidate that approval;
  stale saves fail with a conflict rather than overwrite another revision.
- [x] Add publication events stored atomically with revision activation in the
  local store. Generate deterministic outputs by identity/revision. Simulate a
  failed export, retry it idempotently, and show pending/failed/delivered status.
  A published hymn correction updates both its library output and lesson consumer.
  Withdrawal must block local retrieval even while an old export is present.
- [x] Implement the MDB editor and a preview using the same PHP renderer as local
  publication. Edit/reorder nested article sections and an entire aligned hymn
  passage. Preserve internal references and numeric/URL legacy mappings. Include
  a warning if a shared correction affects a consuming lesson.
- [x] Export Markdown for readable prose plus a complete structured snapshot for
  fields Markdown cannot express. Export all public passages to JSONL/metadata,
  including passages beyond ten. Verify semantic equivalence against the approved
  local revision rather than matching only a few strings.
- [x] Run PHP syntax/workflow checks and isolated JS build/round-trip checks.
  Exercise the browser workflow with distinct demo identities. Record input/save,
  preview and export timings for the roughly 40 KB article shape and expanded hymn;
  retain environment details and investigate visible stalls or synchronous work
  that grows with unrelated content. Do not claim production capacity from these
  local measurements.
- [x] Summarize required production work and compare with the WordPress adapter
  and published-revision workflow. Continue with the custom direction only if
  its necessary work stays bounded and no required feature introduces paid lock-in.
  Otherwise report the failed gate and revisit the existing-CMS candidate.

### Runtime and proof limitations

Docker is installed locally, but its engine was not running during planning; a
host PHP CLI was not found. After plan approval, start Docker Desktop if needed
and use an isolated PHP container based on the repository's pinned PHP image.
Bind the proof server to loopback only and mount only the proof directory. Do not
start/reconfigure the existing application stack or its MySQL volumes. If the
runtime cannot start, preserve the proof and report which PHP checks are pending.

The local file repository is test scaffolding, not a proposed production database.
MySQL transactions, publication-event storage, real account integration, revocation,
production concurrency, backups and real service delivery require a later approved
implementation. No SQL is proposed or executed in this proof. Local demo identities
do not prove integration with the production website's session/RBAC system.

No Algolia, Gemini, Cloudflare, R2 or production endpoint is called. Publication
and failures are exercised against local outputs. The proof can disprove brittle
design choices; it cannot guarantee unlimited future flexibility or zero
maintenance. Record any schema/renderer changes needed to add one new block type.

## Remaining implementation evidence

- Actual AwardSpace PHP/database capabilities, transaction support, available
  capacity, outbound HTTPS, job scheduling and execution limits.
- Pilot-specific source reconciliation, Coptic encoding evidence, complete media,
  taxonomy and speaker/editorial-author meaning.
- Production session/role integration, revocation and real database concurrency.
- Existing Algolia upload ownership and Ask Zico deployment/ingestion ownership;
  direct browser search and assistant retrieval need explicit withdrawal handling.
- Delivery/recovery behavior and cache dependencies under staging conditions.
- Current usage and full service costs; Arabic/Coptic/transliteration quality
  benchmarks before selecting replacement retrieval infrastructure.
- PostgreSQL extensions/version/access only if the later optimization phase needs
  PostgreSQL. They do not block the initial MySQL/PHP pilot.
- Print fidelity, edition alignment and richer eLearning authoring in their later
  phase. They do not block core content consolidation.

## Local proof outcome (2026-10-25)

The user approved the isolated custom-module proof with `PLAN_APPROVED`. It is
implemented under ignored `analysis/cms-feasibility/`; production website code,
databases, dependencies, content repositories and external services were not
changed. No proof code or temporary verification tests were committed/uploaded.

Subsequent architecture approval explicitly excludes automatic disabling of lesson
bodies after a shared-hymn withdrawal. The proof's automatic consumer-suppression
check records historical implementation behavior, not an accepted production rule.

**Recommendation:** continue with a bounded website-native PHP editorial pilot
for core articles and aligned hymns. The proof supports feasibility, not readiness
for production or a measured claim that full custom implementation is cheaper
than WordPress. WordPress remains the fallback if real integration exceeds the
bounded scope. The WordPress comparison is documentation-based, not a running
side-by-side benchmark.

### Verified evidence

| Area | Result |
| --- | --- |
| Backend workflow | 37 assertions pass: draft isolation, exact-revision approval, permissions, self-approval restriction/admin override, stale saves, rollback, withdrawal, schema/link checks, escaping and attributed state |
| Preservation | Adapter checks pass for nested prose/links, unsupported-node/mark rejection and whole-passage movement; structured snapshot equality and 14-passage/combining-mark export checks pass |
| Browser | Two scenarios pass against the real PHP handlers: article correction and aligned-hymn correction through review/publication/retry, shared lesson update, server-side CSRF/role/conflict checks and 390px layout |
| Delivery | Failed delivery after partial file writes preserves the previous manifest; retries are idempotent; unrelated hymn/lesson HTML is not regenerated for an article correction |
| Dependencies | Pinned open-source Tiptap core/StarterKit 3.32.0, MDB Free 8.2.0, esbuild 0.28.2 and Playwright 1.62.1; dependency audit reported zero vulnerabilities at installation/check time; no paid editor/CMS feature required |
| Scope | No live Algolia/Gemini/Cloudflare/R2 calls, SQL work or production account/RBAC changes |

The local PHP CLI was found under Laragon after Docker startup was unavailable.
The restricted execution environment denied loopback connections. Browser tests
therefore use an offline Playwright transport that invokes the actual PHP CGI
handlers and carries cookies/CSRF headers. The backend is not mocked, but the live
HTTP listener, network behavior and production Apache configuration are unverified.
An ambient PHP session-path discrepancy was resolved by putting both local
handlers' session storage in the proof's private runtime directory. A transient
Windows file-replacement failure was addressed with a bounded atomic-replacement
retry that preserves the previous snapshot on persistent failure.

For a 45,564-byte canonical article fixture, the local CLI run measured:

| Operation | p50 | p95 |
| --- | --- | --- |
| Schema validation (30 samples) | 0.623 ms | 0.849 ms |
| Shared renderer (30 samples) | 1.246 ms | 1.456 ms |
| Markdown export (30 samples) | 0.088 ms | 0.094 ms |
| Save with growing local revision history (10 samples) | 9.854 ms | 15.305 ms |
| Local delivery (10 samples) | 41.055 ms | 49.593 ms |

These are workstation/scaffolding timings on a tiny corpus, not AwardSpace or
concurrency capacity estimates. Browser timings additionally include CGI process
startup. Fixtures contain representative excerpts, repeated load-test prose and
synthetic Coptic Unicode; no legacy-text conversion or full content migration was
proven. The complete JSONL and backup snapshot are rebuilt locally, while changed
content/dependents regenerate HTML/Markdown. Incremental real-service indexing,
workers, monitoring and Arabic relevance remain future work.

### Production gates

- Existing website-session integration and real editorial role grants.
- Reviewed MySQL revision/audit/dependency storage and transactional publication
  events, plus concurrency, revocation, backup and restore verification. Separate
  SQL approval is required before proposing any SQL.
- Reviewed corpus reconciliation, actual legacy Coptic evidence, full media and
  taxonomy/author semantics, real website templates and editor usability.
- Authenticated background delivery, retries/backoff, incremental index updates,
  real retrieval evaluations and deployment/withdrawal handling.

The local JSON file repository and fixed demo identities are proof scaffolding.
Adding a new block currently requires schema, editing form, renderer/export and
preservation-check changes. This is deliberate developer extensibility rather
than an unlimited editor feature promise. A production plan must keep teaching
content separate from template CSS and preserve the existing application data.

The local-only `analysis/cms-feasibility/README.md` contains commands, limitations
and screenshot locations. This ignored artifact is not a durable contributor/CI
dependency; the evidence and constraints above are the tracked record.

## Phased production plan

### Scope and approval boundary

The user requested a phase-by-phase production plan after confirming the brief
and reviewing the local proof. This section is the reviewable plan. It does not
authorize production code, SQL, deployments, uploads or changes in sibling repos.

The active planning phase edits only this document and the agreed terminology in
`CONTEXT.md`. No files are created or deleted in this planning phase. Risks are
prematurely treating a proposal as accepted architecture, relying on the proof's
file repository/demo identities, and losing existing content or personal history
during migration. The safeguards below address those risks.

`ARCHITECTURE_APPROVED` has been received for the contracts below, subject to the
explicit shared-hymn withdrawal exception. Each implementation phase receives its
own exact file list and scoped
`PLAN_APPROVED`. SQL requires separate `SQL_APPROVED` before reviewing/proposing
changes and is never auto-executed. R2/CDN/path operations require separate
`MIGRATION_APPROVED`. Content reconciliation and public deployment require their
own explicit human decisions. Approval of one phase does not authorize the rest.

### Approved production contracts (Phase 1 review)

1. **Authoritative content:** versioned, validated structured content in the
   existing MySQL application environment. Prose uses a documented semantic tree;
   aligned passages, references and media have typed structures. Template CSS,
   arbitrary executable HTML and editor-provider-specific services do not own
   teaching content. Schema upgrades have explicit versioned adapters.
2. **Readable history:** complete revisions and actor/review/publication evidence
   are recoverable from application storage. Markdown and complete structured
   snapshots are generated exports with source identity/revision evidence. The
   content repo can receive generated exports for Git history; those paths become
   generated-only and cannot independently overwrite canonical content. Export
   synchronization failure is visible/retryable and does not change authorship.
3. **Identity:** stable content identity maps to existing library-specific IDs,
   URLs and anchors. Preserve `La7nID`, sermon/article relations, favorites, learned
   flags, learner progress and quiz attempts. URL changes require redirects; no
   automatic renumbering or broad database migration is included.
4. **Website accounts:** use current website sessions and CSRF protection with
   separate editorial permissions. Teacher/coordinator status alone does not
   grant content publishing. Only trusted administrative provisioning assigns
   editorial grants; no public role-selector or prototype identity endpoint exists.
5. **Roles:** an editor drafts and submits; a reviewer/publisher reviews and
   releases an exact revision. A person cannot ordinarily approve their own edit.
   The sole maintainer may hold administrator authority and use an explicit,
   attributed override. Saving after approval requires review of the new revision.
6. **Publication:** an approved immutable revision is activated with a durable
   delivery event in one transaction. The HTTP publication action performs no
   indexing, model calls, full-corpus export or remote uploads. Failed activation
   preserves the prior published revision; failed downstream delivery leaves the
   activated website revision available with visible retry status.
7. **Rendering:** initially render canonical pilot material through the existing
   PHP site shell and MDB components. Preview uses that same renderer and resolved
   dependency versions. Use revision/dependency-aware caching. Existing asset URLs
   remain usable; new text rendering does not require moving the whole application
   or uploading public text to R2 in the first pilot. For migrated items, disable
   legacy CDN-body hydration that could overwrite canonical server-rendered text.
8. **Shared content:** lessons resolve the current published hymn by stable
   identity; publication invalidates all affected representations/caches. A request
   uses a consistent set of resolved revisions. Private quizzes and historical
   grading definitions are not rewritten when shared display text changes.
   Automatic correction propagation does not authorize automatically disabling
   lesson bodies after withdrawal; the action-specific user approval below applies.
9. **Delivery:** a bounded runner processes recorded work outside editing requests.
   Give each destination its own completion state, idempotency key, retry/backoff
   and inspectable error. Recover expired work leases; do not claim success merely
   because a request was accepted. Proven host scheduling or an existing scheduler
   is required before public cutover. Manual retry remains a recovery tool.
10. **Retrieval:** generate full public text, JSONL and metadata from canonical
    revisions, not from scraping styled pages or parsing external PDFs. Include
    resource/dependency revisions and stable passage identities. Begin with the
    existing Algolia and Ask Zico services; replacement is a later benchmarked
    decision. Index upserts/removals are incremental and delete orphaned old chunks.
11. **Withdrawal:** owned page, search and assistant paths check authoritative
    publication/availability for migrated items so stale indices cannot display or
    answer from withdrawn material. When verification is unavailable, suppress
    migrated candidates rather than serve unverified stale content. Physical
    removal from external indices is tracked asynchronous work. Previously public
    external copies cannot be recalled instantly; drafts/private fields never enter
    those indices. The direct-browser Algolia path needs an explicit tested guard.
    **User exception:** never automatically make dependent lesson bodies unavailable.
    Before a shared-source withdrawal that would invalidate dependent lessons,
    present the affected lesson identities and proposed handling to the user.
    Without explicit user approval scoped to that impact, pause the conflicting
    withdrawal/cascade before activation and retain the currently approved state.
    A reviewer permission, background job, architecture approval or general phase
    approval cannot substitute for this decision. Do not silently omit required
    teaching text, delete progress or rewrite grading history. Alternative handling
    of the shared reference must be explicitly resolved before such a withdrawal.
12. **Migration ownership:** every item has one editing owner. Before cutover,
    legacy sources own it and the new copy is a staging candidate. At cutover,
    freeze independent legacy edits for that item and switch readers/generators
    through its mapping. Unmigrated items keep their existing workflow. Do not
    introduce bidirectional merging or automatic newest-file-wins rules.
13. **Recovery:** restoring a historical revision creates a new, attributed
    publication action and delivery work. Reverting code does not roll back the
    whole application database. A migrated item's emergency display may use its
    last verified approved representation; it must not silently reactivate an old
    independent editing source. Back up/restore content and unrelated application
    data without discarding new accounts or learner activity.
14. **Cost and operations:** retain the user-reported USD 60/year PHP/application
    database host and current USD 5/month Workers baseline during the pilot.
    Add no required per-editor license, paid editor capability or new managed
    subscription. Verify capacity and maintenance effort before promising unchanged
    total cost. The editor loads only on authoring routes. WordPress remains the
    fallback if bounded custom integration fails these gates.

```mermaid
flowchart TD
    E[Website account and editorial permissions] --> D[Draft revision and exact preview]
    D --> R[Submit and approve exact revision]
    R --> T[Transaction: activate revision and record delivery work]
    T --> W[PHP website and shared hymn consumers]
    T --> Q[Bounded background delivery]
    Q --> G[Markdown and complete structured exports]
    Q --> A[Algolia full-text records]
    Q --> Z[Ask Zico JSONL, metadata and indices]
    G --> S[Destination status and retry]
    A --> S
    Z --> S
```

### Roadmap and phase exits

| Phase | Deliverable | Exit gate | Recovery boundary |
| --- | --- | --- | --- |
| 0 — Local proof | Completed isolated article/hymn workflow | Recorded local checks and limitations above | No public integration exists |
| 1 — Contracts and readiness | Approved ownership/rendering/publication contracts with user withdrawal exception; prepare nonsecret hosting evidence and pilot reconciliation records | Architecture approval received; unknown hosting facts remain explicit implementation gates | Documentation only |
| 2 — Production foundation | Real account authorization, revision workflow and reviewed persistent-storage/publication-event implementation, dormant by default | Separate code plan; separate SQL review; maintainer-installed disposable schema; real transaction/concurrency checks | Disable dormant feature; preserve existing application data |
| 3 — Staged authoring and reader integration | Edit/preview an article and aligned hymn with real site templates, metadata and existing ID/URL mappings | Human source reconciliation and Coptic/media approval; role and compatibility checks; no public switch | Legacy remains editing/reading owner for public items |
| 4 — Automatic delivery and recovery | Incremental Git/export, Algolia and Ask Zico delivery with scheduled runner, availability guards and inspectable retries | Demonstrate every destination, failure/retry, withdrawal and full-text coverage in staging | Keep public pilot off; recover destination work independently |
| 5 — Controlled public pilot | Switch only the approved article/hymn and necessary shared reader consumer; freeze legacy writers for them | Explicit deployment/content approval, backup/restore evidence, end-to-end public verification | Per-item feature rollback to verified approved display; no whole-DB rollback |
| 6 — Library rollout and shared UI | Reconcile and migrate small batches; reusable library templates and consistent design identity | Each batch has source approval, completeness report, links/personal-state checks and healthy delivery | Pause the batch; keep prior migrated items and unmigrated items operational |
| 7 — Retrieval/cost optimization | Compare PHP/MySQL full-text, Arabic fuzzy options, optional database vectors and PHP-to-Gemini against current services | Representative quality/latency/cost evidence plus confirmed host capabilities | Keep current search/assistant available until replacement acceptance |
| 8 — Digital-first eLearning and print | Richer lesson authoring using shared resources, with feasible versioned print/PDF outputs | Separate curriculum/interaction/privacy design and export acceptance | Preserve existing lesson/progress/quiz contracts and source editions |

Later rows are milestone boundaries, not blanket authorization or complete code
plans. At phase entry, inspect the then-current checkout and issue the exact
file-level implementation plan. Do not preselect an SQL migration number while
other database work is in flight, or copy the local proof wholesale into production.

### eLearning lesson pattern library

The [lesson pattern library](elearning-pattern-library.md),
[reference register](elearning-pattern-references.md) and
[six pilot briefs](elearning-pattern-pilots.md) support Phase 6 shared UI and
Phase 8 digital-first eLearning. On 2026-10-26 the user approved this documentation
milestone with `PLAN_APPROVED`: an author-facing catalog, a future working gallery,
six initial pilot packages and guidance for children, teens, adults and teachers.
The catalog distinguishes whole-lesson templates, ungraded activity patterns and
quiz formats; those terms are recorded in the root glossary.

This work supplies design recipes and evaluation criteria for developer-maintained
templates/approved blocks. It does not create a competing editor, change content
ownership, add adult curriculum stages, enable the dormant module or authorize
new grading formats. Current approved MDX/inert-fragment and website-runtime
boundaries remain in force until separately approved implementation changes them.
Existing examples carry their own release states; catalog membership is not
evidence that a new pattern or public lesson is approved or deployed.

### Phase 1 work package

**Files edited now:**

- `docs/Platform/content-management-design.md`: contracts, phases, readiness and
  reconciliation acceptance criteria, approval boundaries and handoff.
- `CONTEXT.md`: agreed content-item/shared-hymn vocabulary only.

**Created/deleted files:** none. **Code, SQL, config, content and deployments:** none.

**Known readiness evidence:** website account identity uses `BasicInfo.UserID` and
`SessionManager`; CSRF and service-level authorization patterns exist; the PDO
wrapper exposes transaction methods; local PHP 8.3 and the pinned Docker PHP runtime
are documented. These facts do not prove production configuration or database
transaction semantics. `search.php` currently invokes Algolia directly in the
browser, so a server-side-only availability check would not cover that UI.

**Collect before Phase 2 depends on it:** host PHP version/extensions and limits,
actual MySQL/version/transaction support and available capacity, staging access,
backup/restore ownership, job scheduling frequency/runtime, outbound HTTPS,
per-service publish credentials/owners and current Algolia upload mechanism.
Use the hosting panel or an explicitly scoped diagnostic with nonsecret output;
do not expose credentials or create a public diagnostics endpoint. No PostgreSQL
upgrade or vector extension is required for this initial path.

**Pilot reconciliation candidates, subject to content approval:**

- Article `ElTariqElDa5ely`, existing sermon ID 47. Preserve body, nested sections,
  references, media and heading anchors. Resolve differing author/category fields
  with explicit meanings; the current empty Algolia body is not source evidence
  that the article lacks text.
- Hymn `OsanaAnagil`, existing `La7nID` 40. Review the original Arabic, pronunciation,
  Coptic encoding and usage/reflection metadata. Its current MDX lacks Coptic; it
  cannot be accepted as complete source by default. The proof's synthetic Coptic
  is never promotion input.
- Add a reviewed longer hymn to staging acceptance for more-than-ten passage
  coverage, and optional other-language variants. Selection of that additional
  production source is a content decision, not approval to migrate another item.

For each item record source locations/hashes, field-level differences, approved
wording/metadata, rejected alternatives, original encoding, media/reference list,
legacy IDs/URLs/anchors, consumers and approving person/date. Preserve originals.
No automatic normalization of meaningful Arabic/Coptic content is authorized.

**Phase 1 exit:** architecture contracts approved; the readiness checklist has
evidence or an explicit blocked implementation dependency; pilot candidates and
unresolved content differences are documented; Phase 2 gets a precise code plan.
Architecture approval does not mean the disputed teaching content is approved.

### Phase 2 approved implementation and readiness record

On 2026-10-26 the user supplied both `PLAN_APPROVED` and `SQL_APPROVED` for the
file-level foundation plan in this chat. This authorizes the backend implementation
and preparation/review of its SQL proposal. It does not authorize the agent to
execute SQL, provision accounts, publish reconciled content or deploy. The approved
shared-hymn withdrawal exception continues to apply independently of these grants.

Implementation was performed in the current checkout, preserving unrelated work.
No new chat, worktree, commit, upload or service subscription was created. No SQL,
including the proposal's read-only preflight, was executed by the agent. Before
moving the phase to another checkout, explicitly transfer or checkpoint the scoped
source and approved documents; untracked files and ignored local checks do not
appear in a clean worktree automatically.

#### Scope and file ownership

The foundation owns real website-account authorization, immutable document
revisions, review transitions and transactional publication/delivery records.
There is no editor UI, renderer switch, public source ownership change, indexing
runner, external API call or withdrawal operation in this phase.

Created under `madraset-elshamamsa.com/php/content/`:

| File | Responsibility |
| --- | --- |
| `ContentException.php` | Controlled domain errors |
| `ContentConfiguration.php` | Explicit disabled-by-default feature gate and request limit |
| `ContentSchema.php` | Semantic document v1 validation and portable integrity fingerprint |
| `ContentAuthorization.php` | Editorial roles, review separation and attributed administrator override |
| `ContentRepository.php` | Persistence contract |
| `PdoContentRepository.php` | MySQL readiness, locking, immutable payload persistence, audit and delivery records |
| `ContentWorkflow.php` | Versioned saves, submit/approve/publish and restore-as-draft |

Created under `madraset-elshamamsa.com/api/endpoints/content/`:

| File | Responsibility |
| --- | --- |
| `common.php` | Feature gate, site authentication, CSRF, request limits and private error responses |
| `router.php` | Explicit route allowlist |
| `items.php` | Authorized item/revision reads, history and delivery summaries; authoring CSRF token |
| `revisions.php` | Validated draft saves with expected item version |
| `transitions.php` | Exact-revision workflow actions |

The only existing application file edited is
`madraset-elshamamsa.com/api/index.php`, adding the content router mount. Existing
`SessionManager.php`, `csrf.php` and `php/security_helpers/db.php` are consumed
through their interfaces. Their pre-existing changes belong to other work and
were not modified by this implementation.

The remaining scoped files are the new
`db_migrations/content_foundation_proposal.sql`, an appended proposal record in
`db_migrations/README.md`, and this design document. No files were deleted. New
agent checks live only in ignored `analysis/cms-foundation/` and are not release
inputs, committed tests or contributor/CI prerequisites.

#### Runtime and request contract

The runtime requires PHP 8.1 or later with `pdo_mysql`, the existing UTF-8 PDO
connection, MySQL JSON support and InnoDB for all content tables plus `BasicInfo`
and `sessions`. The local PHP checked was 8.3.30 with `mysql`/`sqlite` PDO drivers;
this is not evidence of the AwardSpace runtime. Engine metadata handles Windows
MySQL's lowercase table-name reporting. A schema marker and engine checks establish
basic readiness, not a full definition comparison; manual postflight is required.

`CONTENT_FOUNDATION_ENABLED=1` is the only enabling value. With it unset, content
endpoints return private 404 responses before account or content-database access.
Do not enable on a public host as a substitute for the later deployment gate.
If the hosting plan cannot supply this environment setting, resolve that fact
before adding a different configuration mechanism.

Mounted routes use the website's actual path-info convention:

| Request | Behavior |
| --- | --- |
| `GET /api/index.php/content/items` | Up to 25 item summaries, editorial role and `csrfToken`; optional `after` item-ID cursor |
| `GET /api/index.php/content/items?itemId=article-47` | Head revision, item version, latest 25 history/audit entries and latest 30 destination rows |
| Same request with `revisionId` | Read that item's exact historical revision; another item's revision cannot resolve |
| `POST /api/index.php/content/revisions` | JSON object with `document` and `expectedVersion`; zero creates an item, current version creates another immutable draft |
| `POST /api/index.php/content/transitions` | JSON `action`, `itemId`, `revisionId`, `expectedVersion`; optional `overrideReason` only for approval |

POST requires `Content-Type: application/json` and `X-CSRF-Token` from the
authorized listing. The raw request limit is 1,100,000 bytes and document limit
1,000,000 encoded bytes. PHP/web-server request limits must accommodate those
values or be resolved explicitly in staging. The content CSRF scope is separate
from eLearning. The existing CSRF validator is reused, with a constant-time
mismatch precheck to avoid its legacy token-mismatch logging path. PHP session
locks are released before content transactions.

Every mutation rechecks the opaque website session, its expiry/revocation, current
account and active editorial grant within the transaction. It locks session/grant
before the content item, so a revocation and mutation serialize rather than rely
on a stale role cached in the browser. Revocation after an action has committed
cannot retroactively cancel that action. Missing grants confer no access, including
for existing teachers/coordinators.

| Role | Draft, submit, restore to draft | Approve | Publish |
| --- | --- | --- | --- |
| Editor | Yes | No | No |
| Publisher/reviewer | Yes | Another author's/submitting person's revision | Approved editing head |
| Administrator | Yes | Same separation; self-approval needs explicit recorded reason | Approved editing head |

Grants are global editorial grants in this initial module. Permission provisioning
is offline and separately reviewed, not a new account-management endpoint. No
grant is automatically seeded. Each manual grant/change must record the current
website account, actor/human bootstrap identity, reason, time and before/after
values in the permission audit. Lock the same grant row used by the application;
retain historical actor identifiers when accounts change.

Saving never changes an existing payload: it creates a new draft and advances the
editing head. Content identity, type, canonical URL and legacy mapping cannot be
changed through a draft save. Current supported mappings are the article/sermon
pilot (`wa3za`) and hymn pilot (`al7an`); other libraries require an explicit schema
extension. Unique mapping/path hashes prevent duplicate ownership within these
contracts. These checks do not reconcile a candidate with the legacy source;
human source approval and public-cutover eligibility still belong to later phases.

Submit and approve target the current head and expected item version. Approval
cannot silently carry forward to a later draft. Publishing requires that exact
head's approval and atomically updates the published pointer, inserts one immutable
publication event, creates pending work for `git`, `algolia` and `ask_zico`, and
appends attributed audit history. A retry for the already active editing head
returns `changed: false` without another event/audit/delivery row. An older
revision cannot replace a newer editing head through such a retry. Concurrent
changes return a conflict; database failures do not fall back to file persistence.

Restoring an historical revision creates an attributed **draft**, retaining its
source revision ID. It then requires submission, exact review and a new publication
action; it does not bypass approval or immediately alter the published pointer.
JSON object-key reordering by MySQL is accounted for in the document fingerprint;
list order, meaningful text and Arabic/Coptic bytes remain significant. Styling,
executable HTML, unknown structures and malformed optional arrays are rejected.
Optional hymn translations are attached to their aligned passage.

No withdrawal transition exists. Even an administrator cannot activate a
withdrawal/cascade through this module. A later shared-source withdrawal design
must obtain the user's specific approval before disabling affected lesson bodies.

#### SQL review: `content_foundation_proposal.sql`

The entire file received a separate read-only reviewer pass. Statement inventory:

| Statements | Classification and impact |
| --- | --- |
| 7 `CREATE TABLE` | High structural risk; additive `cm_schema`, `cm_editorial_accounts`, `cm_items`, `cm_revisions`, `cm_audit`, `cm_publication_events`, `cm_delivery_work` |
| 1 `INSERT` | Medium; exactly one version marker after all tables |
| 3 `SELECT`, 9 `SHOW CREATE TABLE` | Low; target/version and preflight/postflight inspection |

There is no `ALTER`, `DROP`, `DELETE`, `TRUNCATE`, permission grant, content seed or
existing-table data update in the proposal. Runtime DML is confined to the new
module, apart from the existing website session validation behavior. The proposal
is deliberately unnumbered until integration so it cannot take a migration number
belonging to concurrent work. Do not feed it to an automatic migration runner.

**Original review recommendation:** suitable for manual local testing and
conditional production installation review under the environment decision below.
The later production installation is recorded separately; successful DDL does not
establish workflow acceptance. Required before installation on any additional target:

- Confirm the chosen target/database, MySQL version/JSON support and actual
  account/session definitions; the local dump is not authoritative host evidence.
- Confirm a backup and restore owner/process for any non-disposable environment.
- Expect seven new tables and one marker, with zero grants/content/events/work.
- Compare every resulting definition with the proposal. DDL installation is not
  atomic; stop on the first error and inspect partial state before any retry.
- Confirm the account ID contract and transactional engines. Historical account
  references are intentionally not cascading foreign keys to the legacy user table.
- Provision only separately reviewed test-account grants, with attributed audit.

Application recovery is to disable the module and revert only its scoped code.
Keep the additive tables and audit/revision history; table/data removal needs a
separate review. Do not restore the whole application DB over later learner data.

#### Verification and remaining phase exit

Local evidence on 2026-10-26:

- **37 passing assertions** using the real schema/authorization/workflow classes
  with an in-memory repository: Unicode preservation, rejected content shapes,
  stale saves, exact approval, self-approval controls, restore, session/grant
  rejection, publication retry and rollback on an injected work-recording failure.
- **4 passing PDO metadata fixtures:** lowercase table names, nontransactional
  engine rejection, missing-table rejection and unknown-schema rejection. This
  uses a metadata fixture, not a database connection or SQL execution.
- **5 passing actual PHP CGI route checks:** disabled feature, unauthenticated
  request, method rejection, unknown route and extra path segments. These paths
  access no database. They are not authenticated HTTP/Apache acceptance.
- PHP syntax checks for new module/endpoints; website `npm run build` passed using
  existing installed dependencies. The build reported plugin timing warnings.
- Read-only reviewer found and verified fixes for metadata table-name casing and
  present-null optional arrays. No remaining static blocker was reported.

The ignored local check entry points are `checks.php`, `storage-contract.php` and
`http.php` under `analysis/cms-foundation/`. They are local evidence only. No
production content, MySQL data or external index was changed to run them.

**Historical exit checklist (subsequently verified in the October 29 closeout):** at this checkpoint the phase remained pending until the maintainer installed the reviewed schema
in the protected local working database and the following checks are demonstrated.
Database failure/concurrency checks run locally; actual hosting behavior receives
the limited production checks below after a separate installation/deployment decision:

1. Actual website login cookies and editorial provisioning work on the chosen
   host; account revocation, absent/revoked roles, CSRF failure, private cache headers
   and request limits behave over real HTTP. No draft or token enters shared cache.
2. Real MySQL saves/reads preserve reviewed UTF-8 data and detect mapping conflicts.
   Two sessions saving the same version yield one success and a conflict; draft
   edits leave the published payload intact.
3. Two publishers racing for one approved revision produce one event and exactly
   three work rows, with a safe retry response or conflict. Replaying an older
   revision cannot replace a newer head.
4. A deliberately forced database write failure inside local test publication
   rolls back the pointer, event, work and audit together. Demonstrate a successful
   action afterward; do not infer this from the in-memory repository result.
5. Role/session revocation races serialize correctly; self-approval requires the
   explicit administrator reason; restoring creates a draft requiring new approval.
6. Feature disable/re-enable preserves content history and existing website
   behavior. Backup/recovery ownership and evidence are recorded for both existing
   environments; local testing does not destroy the only backup copy.

At the original implementation checkpoint, no host console/account access or confirmed disposable schema had been supplied during
implementation. These are explicit acceptance dependencies, not reasons to mark
the phase complete. Scheduling, outbound HTTPS and destination credential/ownership
evidence remain required before Phase 4 automatic delivery. No scheduler or remote
consumer processes the pending rows yet.

#### Current environment decision and next manual steps

On 2026-10-26 the user chose to continue with the existing production database and
existing local database, without creating another database at present. This
supersedes the earlier recommendation for another hosted staging database. The
local database is also described as a weak backup: preserve its contents and take
a frozen export before using the running copy for tests. Neither the word
"disposable" nor this environment decision authorizes deleting existing data,
reimporting over it, changing existing account/session definitions or executing
SQL automatically. A database export is a backup file, not a new database/service.

The working split for this phase is:

| Existing environment | Permitted preparation and intended checks |
| --- | --- |
| Local database | Preserve a frozen copy first; manually install reviewed additive content tables, use dedicated test identities/resources, then perform bounded transaction, retry and injected-failure checks confined to the new module |
| Production database | First gather read-only schema/capability evidence and a fresh backup; later manually install the reviewed additive tables with the module disabled, then perform narrowly approved private access/readiness checks |

Do not run deliberate failure injection, load tests, racing publications or
destructive cleanup on production. Do not publish synthetic smoke-test material
there: publication creates durable pending destination work which a later runner
could export. Public source ownership, public content publication, index delivery
and shared-hymn withdrawal remain outside this installation step. A later production
draft check must have an approved identity/mapping and must not reserve a real
pilot item's mapping accidentally. If safe local testing cannot yet be established,
leave those acceptance items pending instead of replacing them with production
stress/failure tests.

**Step 1 — Nonsecret production preflight, manually in the hosting DB interface.**
Select the intended production database explicitly, then run each statement below
separately; do not import the entire content proposal yet. The explicit production
database qualifiers avoid resolving table names against `information_schema` if
phpMyAdmin changes its current context while handling the metadata query:

```sql
SELECT VERSION() AS database_version,
       @@version_comment AS database_flavour,
       DATABASE() AS selected_database,
       @@sql_mode AS sql_mode;
SHOW CREATE TABLE `2169291_shamamsa`.`BasicInfo`;
SHOW CREATE TABLE `2169291_shamamsa`.`sessions`;
SELECT TABLE_NAME, ENGINE
FROM information_schema.TABLES
WHERE TABLE_SCHEMA = '2169291_shamamsa'
  AND (TABLE_NAME IN ('BasicInfo', 'sessions')
       OR LEFT(TABLE_NAME, 3) = 'cm_');
```

These are two low-risk read-only `SELECT` statements and two low-risk `SHOW`
statements; no application rows or session values are selected. Share only the
version/engine information and table definitions, redacting the database name if
preferred. Do not send passwords, a full DB dump, account records or active cookies.
Obtain the active website PHP version and `pdo_mysql` availability from the hosting
panel or existing private diagnostics; do not add a public `phpinfo()` endpoint.
The `cm_` inventory detects an existing or partial installation so it is reviewed
before any `CREATE`, rather than hidden by `IF NOT EXISTS`.

**Observed production evidence, 2026-10-26:** the user supplied their logged-in
phpMyAdmin results page. It displayed error 1146 for `SHOW CREATE TABLE BasicInfo`,
resolved against `information_schema.BASICINFO`. This does not establish a missing
application table. Read-only Structure navigation confirmed the following without
the agent submitting SQL or opening account/session data rows:

- `BasicInfo` exists, uses InnoDB, and has a non-null signed `INT` primary key
  `UserID` with auto-increment. The UI shows existing `utf8mb3_unicode_ci` columns
  and a `json` notifications column. This phase does not alter those definitions.
- `sessions` uses InnoDB. Its primary `session_id` is `VARCHAR(64)` with
  `utf8mb4_unicode_ci`; `user_id` is non-null `INT`, `expires_at` is non-null
  `DATETIME`, and `revoked` is nullable `TINYINT(1)` defaulting to zero. Supporting
  user/expiry/session-lookup indexes are present.
- The complete database Structure view listed 77 tables and no `cm_` tables.
  This is observed UI inventory, not proof that no concurrent installation can
  occur afterward; repeat the collision check immediately before installation.
- Legacy `Al7an` and `Wa3zat` tables use MyISAM/`latin1_swedish_ci`. They are not
  part of the new module's transaction and no engine/encoding conversion is
  proposed. Preserve original text/encoding evidence during later reconciliation.
- A subsequent user-supplied result image confirms MySQL Community Server 8.0.32
  (GPL), with `sql_mode = NO_ENGINE_SUBSTITUTION`. The user reports website PHP
  8.4.27. Both versions meet the foundation's version requirements. Website
  `pdo_mysql` availability still needs direct confirmation; phpMyAdmin's separate
  PHP runtime is not proof of website extensions.
- The user reports both qualified `SHOW CREATE` statements succeeded. The current
  browser result independently shows successful `SHOW CREATE` for `sessions`;
  phpMyAdmin displays its DDL in truncated form. Required columns/indexes/engines
  were inspected in the Structure views above, but complete DDL was not captured
  for an independent full-definition comparison. Do not infer a missing table from
  the earlier failed batch or ask to repair an existing account/session table.

The reported SQL mode does not enable strict mode. Bounded application validation,
explicit column values, unique/foreign-key constraints and InnoDB transactions
remain necessary; local database acceptance should include this host SQL mode,
rather than relying on a stricter local default to reject malformed writes. No
server-wide or shared-connection SQL-mode change is part of the approved foundation.
Backup protection, local real-database acceptance, website extension availability
and the later installation/deployment decision remain pending.

The context error's cause was not established. The qualified statements above
resolved the reported table-query failure; use them individually for any later
inspection. No SQL was submitted or executed by the agent during browser inspection.

**Production installation observed, 2026-10-26:** after the local-only installation
instructions, the user reported running the proposal on production and supplied
the phpMyAdmin results. Read-only inspection confirmed the selected target was
`2169291_shamamsa`, on MySQL 8.0.32, and that:

- All seven `CREATE TABLE` statements returned successfully; no statement failure
  was visible in the supplied result batch.
- The marker `INSERT INTO cm_schema (id,version) VALUES (1,1)` reported one inserted
  row, and the database Structure view reports one row in `cm_schema`.
- Postflight `COUNT(*)` results are exactly zero for `cm_items` and
  `cm_editorial_accounts`.
- Structure lists all seven new tables as InnoDB/`utf8mb4_unicode_ci`; it reports
  zero rows in revisions, audit, publication events and delivery work as well.
- All seven postflight `SHOW CREATE` statements succeeded, although the result
  UI truncates their text. A complete independent definition/constraint comparison
  remains pending; successful creation is not a substitute for that comparison.

This records the actual production installation before local transaction
acceptance. Do not repeat the `CREATE`/marker script on this production database
or perform an automatic rollback. Retain the new tables and history. The local
installation, dedicated test identities, real transaction checks and authenticated
HTTP acceptance are not demonstrated by these production results.

The locally reviewed source artifact remains
`db_migrations/content_foundation_proposal.sql`, SHA-256
`B00008C6C3E38B7DE18F3E5B18E87AE646BFA25120BE9D2EFFB4804A1B8C5D91`.
This identifies the local reviewed file, not a hash of exported production DDL.
Preserve the executed proposal; its historical "not installed" header is superseded
by this dated installation record. Assign a durable migration identity at
integration without arranging for the already-installed statements to rerun.
The agent did not submit SQL, provision permissions, change the feature flag or
deploy application code. The flag is disabled by default in the source; the actual
production setting was not inspected. Table installation alone does not enable
the endpoints or switch public content ownership.

**Step 2 — Protect both current databases.** Record a fresh production export's
time, storage location, completeness and restore owner. Preserve a separate frozen
export of the current local copy before modifying its running database. Store
exports privately outside release inputs/version control; do not attach them to
chat. Do not assume the older local copy is a current production recovery point.
Confirm capacity for the seven additive tables and no new subscription requirement.

On 2026-10-26 the user replied "Done" to the request for fresh production and
frozen local exports. Record backup creation as user-confirmed, not independently
verified: export locations, completeness and successful restore have not been
inspected by the agent. No export was attached or imported. Proceed to the local
additive installation step; production installation and feature enablement remain
separate pending decisions.

**Step 3 — Review actual definitions and local setup.** Compare the preflight
with the proposal, confirm the exact local/production targets, and assign the final
migration number only after checking concurrent migrations. Prepare any necessary
test-account/editorial-grant proposal separately with concrete identities and audit
attribution. No grants or synthetic accounts are seeded by the foundation proposal.
After human review, the maintainer installs the additive schema locally; the agent
does not execute it. Local tests must not update/delete existing learner content,
progress, quizzes or accounts. Any local test teardown must be explicitly scoped
and reviewed; no wholesale database reset is part of this plan.

The immediate manual local step is to open
[`content_foundation_proposal.sql`](../../db_migrations/content_foundation_proposal.sql)
and first run only its three preflight statements against the selected **local**
database. Confirm the displayed database is local, both legacy tables exist and
use InnoDB, and none of the seven proposed `cm_` names already exists. Compare
existing local definitions with the production evidence; an old backup may differ.
If a prerequisite is missing or a name already exists, stop and review its
definition rather than importing over it or enabling an ignore-errors option.

When those checks match, the maintainer can run the seven additive `CREATE TABLE`
statements and marker `INSERT` locally, then the file's read-only postflight.
Do not change to the production browser connection for this step. Expected:
seven `cm_` tables, marker `(id=1,version=1)`, and no editorial grants or content.
Do not seed production grants, publish test material or start a destination runner.
Report the local database version and installation/postflight results before
preparing dedicated local identities and the real-transaction acceptance run.

#### Manual local acceptance tooling prepared, 2026-10-27

The user clarified that the existing local copy can mirror production and that a
production export is available when needed, and asked to continue. No new database
or hosted staging site is required. Export availability is not proof that the
local copy has the current schema or that transaction behavior has been tested;
the manual runner checks readiness against its explicitly configured local target.
The previously confirmed frozen backup must remain separate from that working copy.

Within the approved Phase 2 verification scope, the following local artifacts were
prepared under ignored `analysis/cms-foundation/`:

- `mysql-acceptance.php`: CLI-only real MySQL/workflow acceptance runner; no DDL,
  imports, automatic cleanup, external delivery or website-configuration fallback.
- `local-settings.example.php`: placeholder-only local configuration template.
  The maintainer supplies credentials privately in ignored `local-settings.php`;
  no actual settings file or credentials were created by the agent.
- `manual-mysql.md`: target prerequisites, one-command manual invocation, fixture
  impact, query risk inventory, recovery boundaries and evidence limitations.
- `mysql-guard-check.php` and `mysql-runner-check.php`: no-database verification
  of configuration guards, private-settings redaction, worker deadlines and the
  two-process readiness barrier.

This is local tooling, not committed/uploaded test deliverables or a contributor/CI
dependency. Transfer it explicitly if another chat/worktree needs to continue the
local acceptance. The production application files and installed SQL artifact were
not changed by this preparation.

The runner permits only literal `127.0.0.1`, an explicit database/port/username,
and a separate acknowledgement of local fixture writes. It does not load the
website's database config or environment credentials. A loopback guard cannot
identify a forwarded production connection; the maintainer must confirm the local
target is not a production tunnel/proxy. Help and guard checks make no connection.
The original execution boundary required a human's `--run-local` invocation; at
preparation the agent had not invoked it or the database worker mode. The later
directly authorized local execution is recorded in the next section.

On a manual run, the existing schema is inspected, then four **new** synthetic
accounts, sessions and editorial grants are inserted with fixture audit history.
Existing accounts/sessions are not reused, granted permission or overwritten;
auto-increment counters advance normally. Fixture resources use a random
`cms-check-...` namespace and reserved-by-query unused numeric mappings. Committed
fixture data is retained even on a later failure; there is no automatic teardown.
Never copy this test data to production or run destination delivery against it.

The real workflow checks cover canonical UTF-8/passage persistence, exact approval,
two-process publication idempotency, conflicting saves, retained published payloads,
restore-as-draft, local grant/session revocation and expiry, administrator override,
and denial of withdrawal. A test decorator lets the real publication write its
event/work, then causes a real MySQL duplicate-key error; the check inspects the
pointer, version, event, actual delivery rows and audit after rollback, followed by
a successful ordinary publication. Test identities and session values stay local;
worker session values travel through stdin, not command-line arguments or separate
plaintext input files. Fixture sessions are stored in the local test database.

Production's reported `NO_ENGINE_SUBSTITUTION` mode is applied only to dedicated
test connections, along with a bounded session lock-wait timeout. No global or
shared website SQL-mode setting is changed. Query review classifies metadata reads
as low risk, fixture inserts and narrowly scoped fixture updates as medium risk,
and the deliberately failing duplicate insert as a controlled transaction check.
There are no destructive statements or production permission proposals in this
tooling. Its fixture grants do not authorize any production editorial account.

Read-only review found and verified fixes for secret-bearing settings parse errors
and unbounded Windows pipe waits. Unexpected errors are redacted; worker output
is file-backed with a shared 30-second parent deadline and bounded termination.
The reviewer reported no remaining blocker to **human manual local use** under
the documented prerequisites.

Verified without a database connection on 2026-10-27:

- Six local configuration guards passed.
- Private-settings parse-error redaction, hanging-child deadline, and successful
  two-process barrier checks passed; PHP syntax and no-connection help passed.
- Existing 37 in-memory foundation assertions, four metadata fixtures and five
  no-database CGI route checks still passed.

**At preparation, real MySQL acceptance was pending.** Record only actual
PASS/FAIL execution evidence, not preparation or no-DB checks. The subsequent
authorized result is recorded below.
HTTP login/cookie/CSRF/cache behavior, revocation races and full independent
production-definition comparison remain separate work even after a CLI PASS.
Phase 2 is not complete and the production feature must not be enabled merely
because these local artifacts are ready. All shared-hymn withdrawal approval
requirements remain unchanged.

#### Authorized isolated MySQL execution, 2026-10-27

The user explicitly said "you can run it" and identified the local SQL dump
`2169291_shamamsa.sql`. This granted a narrow exception to the earlier manual-only
execution boundary for this local acceptance run and its necessary isolated setup.
It does not authorize production SQL, future migrations, real-user provisioning,
public publication or shared-hymn withdrawal. Earlier statements that the agent
had not executed SQL describe the preparation stage, before this direct permission.

The supplied path was an export file, not a running database. MySQL 8.0.39 was
installed locally but no server was initially running. A temporary loopback-only
instance was initialized using `--no-defaults`, an owned data directory and port
33861. No existing MySQL service/data directory or website DB config was used.
Before schema creation, the bootstrap verified `@@datadir` and `@@port` matched
the owned isolated instance. Loopback restrictions required scoped execution
outside the tool sandbox; the first workspace-based instance also encountered
Windows process/file-lock issues. The successful instance used the normal local
temporary folder. All server launches were hidden.

Only the dump's `BasicInfo` and `sessions` table definitions plus their three
key/auto-increment alterations were restored. No production account, session,
learner, article or other data rows were imported. The seven CMS definitions came
from the reviewed, manually applied proposal, with one version marker. The resulting
schema-only bootstrap received a read-only reviewer pass before execution. This
created a temporary local working schema, not another hosted database/subscription.

**Export fidelity observation:** four CMS CREATE blocks in the supplied dump
(`cm_delivery_work`, `cm_editorial_accounts`, `cm_items`,
`cm_publication_events`) end in `) ;`, without the applied proposal's explicit
engine/table options or CHECK clauses. The cause was not established. The reviewed
applied CMS schema was used rather than silently accepting these omissions. The
run therefore does not prove a complete restoration from this export or establish
that its CMS definitions are equivalent to production. Retain the applied migration
alongside backups and keep full production-definition/restore acceptance pending.

Actual run result, independently reviewed against the runner:

| Evidence | Result |
| --- | --- |
| Runner | `analysis/cms-foundation/mysql-acceptance.php --run-local` |
| Database | MySQL Community Server 8.0.39, isolated local instance |
| PHP | Local CLI 8.3.30; production's reported 8.4.27 was not executed here |
| Session SQL mode | `NO_ENGINE_SUBSTITUTION`, matching the reported production mode |
| Assertions | **22 PASS** |
| Fixture scope | Four new synthetic accounts/sessions/grants, three synthetic content items |
| Run identifier | `d0b60552be7d` |

The assertions establish canonical UTF-8/Coptic and aligned-passage persistence,
stale-save rejection, a bounded two-process publication attempt with one event and
three destination rows, one publication audit, a bounded conflicting-save attempt,
retained published payloads, restore-as-draft, and a real duplicate-key failure
after publication work writes. That failure rolled back the pointer/version,
event and actual delivery rows without adding audit; an ordinary publication then
succeeded. Sequential grant/session revocation and expiry, explicit administrator
self-approval handling and withdrawal rejection also passed. Each race is one
bounded concurrency attempt, not a load test or broad concurrency proof.

The result is saved in ignored
`analysis/cms-foundation/runtime/mysql-acceptance-results.log`. Bootstrap schema,
instance manifest and nonsecret process artifacts remain ignored. Synthetic test
data was retained in the stopped temporary instance; its location is recorded in
`runtime/instance.json`. The failed, empty workspace instance created during setup
was removed only after resolving its absolute path inside the ignored runtime
directory and confirming that no server or user schema used it. No user data was
deleted. The generated local-only settings file's write acknowledgement was reset
to false after the run.

The successful server was shut down gracefully. Its actual server/monitor processes
were confirmed stopped and port 33861 had no listener. The original dump's SHA-256
before and after remained
`89D93E37B095F4CA8EFCDE1E38923480EE0DB27AE37403A664092063C2D377A1`;
the reviewed CMS SQL hash also remained unchanged. Production was not contacted,
no personal data was copied, no destination delivered, and no production feature
flag or application code was changed by this run.

**Subsequent local HTTP acceptance, 2026-10-27.** With the user's continuation
approval, the existing isolated MySQL instance was restarted and paired with a
PHP 8.3.30 built-in server bound only to `127.0.0.1:33862`. Twenty application PHP
files were copied and hash-checked against their sources. No production secrets
file was copied. A generated, nonempty-password database account had only
SELECT/INSERT/UPDATE permissions on the owned `cms_acceptance` schema. The test
client pinned both DNS resolution and the actual connection to loopback, disabled
proxies/redirects and retained cookies only in memory. The production domain in
the local HTTP Host enabled the real cookie helper without modifying hosts files,
the browser profile or shared authentication code.

The final run `605eded066fb` passed **142 assertions across 41 HTTP requests**.
It exercised the unchanged modern-password login endpoint and newly issued opaque
session cookies, authenticated editorial contexts, missing/wrong/cross-session/
expired CSRF rejection, private no-store headers, JSON parsing and request size,
UTF-8 round trips, stale edits, role restrictions, submit/approve/publish,
idempotent publication with one event and three pending destinations, withdrawal
rejection, revoked credentials and feature disablement. Permission and session
revoke-first tests held actual database row locks, observed the request waiting
through a separate autocommit Performance Schema connection filtered to the
dedicated HTTP database user, then committed revocation and verified 403/401 and
an unchanged item version. These are bounded attempts for this ordering, not a
general concurrency or load proof. The initial Information Schema observer did
not detect the wait; that failed harness run is not counted as acceptance.

The first HTTP run exposed acceptance of `application/jsonp` by the content
endpoint's media-type prefix check. `api/endpoints/content/common.php` now compares
the exact normalized media type while allowing parameters such as `charset=utf-8`.
The final HTTP run rejects JSONP and accepts parameterized JSON. The fix is local
source only. A missing test-harness namespace import was also corrected.

An independent read-only review found no actionable blocker in the media-type
fix, local isolation or final race evidence. Reverification passed 37 in-memory
workflow assertions, four PDO metadata fixtures, five no-database CGI routes,
seven pinned-path guards, syntax checks for the twelve CMS PHP files and the
website asset build (with a plugin timing warning). All twenty source/copy hashes
matched. The source dump and applied SQL hashes above remained unchanged.

The HTTP result is retained in ignored
`analysis/cms-foundation/runtime/http-acceptance-results.log`. All new verification
tools, credentials, synthetic sessions and fixtures remain ignored local artifacts,
not release or CI inputs. Both owned MySQL monitor/server and PHP server processes
were confirmed stopped, ports 33861/33862 closed, the local HTTP flag reset to `0`
and the SQL runner's write acknowledgement left false. Synthetic test rows remain
in the stopped temporary instance. No production connection, deployment, grant,
feature change or external delivery occurred during these checks.

**Live production definition comparison, 2026-10-27.** The agent inspected
phpMyAdmin's built-in Structure / Show create display for `BasicInfo`, `sessions`
and all seven CMS tables. No custom SQL was submitted and no production data,
permissions or definitions were changed. The live CMS columns, types, nullability,
defaults, primary/unique keys, foreign keys and table options match the reviewed
proposal, allowing MySQL's canonical formatting and generated supporting indexes.
All seven tables use InnoDB and `utf8mb4_unicode_ci`; identifier/hash columns use
the declared ASCII binary collation. The account ID is a signed auto-increment INT
primary key, and the live account/session prerequisites match the local bootstrap.

All **five** expected live checks are present: editorial `active IN (0,1)`, item
`version>=0` and `legacy_id>0`, publication `generation>0`, and delivery
`attempts>=0`. The supplied export contains none of these checks anywhere,
including its later ALTER statements. It does preserve the six CMS foreign keys
through later ALTER statements. Its four check-bearing CREATE statements omit
explicit ENGINE/charset/collation options and end with `) ;`. The discrepancy is
therefore in the supplied export relative to current live definitions; the exact
exporter cause has not been established. No production repair is indicated by
this comparison. Preserve the original export and applied migration; do not treat
an import that merely succeeds as a faithful recovery demonstration.

The export contains 84 CREATE TABLE and 165 INSERT statements and a COMMIT marker;
these counts do not prove completeness or restore correctness. Its private data
has not been imported or printed by these checks. Full-data restoration into a
fresh isolated local schema, with a separately preserved live-schema companion
and explicit comparison, is a separate scoped recovery step. Never restore over
the production database, an existing working local database or the retained
acceptance fixture schema.

**Authorized recovery execution, 2026-10-27.** The user supplied `PLAN_APPROVED`
for restoring the original export and testing synthetic CMS recovery in fresh
local scratch schemas. This explicitly expanded the previous schema-only test
scope to importing private backup data locally. It did not authorize production
SQL, permissions, deployment, backup alteration or a connection from an application
to the restored private data.

The existing owned MySQL instance was restarted on loopback port 33861 with no
HTTP service. Each target was a newly named, previously nonexistent scratch schema;
the runner checked the actual data directory and port before writes. Native
clients consumed original SQL bytes without `--force`, database switching, DROP
or automatic repair. Independent static review covered 84 CREATE TABLE, 165 INSERT
and 152 ALTER TABLE statements, connection-local setup and transaction markers.
DDL and MyISAM restoration are not made atomic by START TRANSACTION. A failed
import would retain its partial scratch schema and stop without retry/cleanup.

The final run `83d44088a4` passed **153 execution/recovery assertions**:

| Check | Observed result |
| --- | --- |
| Supplied export import | 84 tables, 20,698 rows; each table count matched an independent quote-aware SQL VALUES inventory |
| Supplied export schema fidelity | **Failed:** all five CMS checks are absent; fifteen CREATEs across the full export omit explicit table options |
| Synthetic native export/restore | Nine fixture tables and eight content items recovered into a separate fresh scratch schema |
| Synthetic definitions | Matched normalized SHOW CREATE plus effective column metadata, including keys, foreign keys, five checks and table options |
| Synthetic data | Order-independent, length-delimited row digests matched for every fixture table; no private rows or per-row digests printed |
| Canonical recovery | All restored revisions passed payload integrity/schema validation; head/published pointers resolved and every publication retained three destination work rows |
| Preservation | Existing fixture schema/data and original dump/applied SQL hashes unchanged |

The first attempt completed both imports but stopped on strict SHOW CREATE text
comparison: native mysqldump made an inherited character set explicit. A read-only
diagnostic confirmed equal effective metadata. The corrected comparison normalizes
only the exact redundant default charset/collation pair and independently compares
column names/order/types/defaults/nullability/charset/collation/extras/comments/
generation expressions. AUTO_INCREMENT counters are excluded from structural
comparison. A deliberate new run used fresh names; the first scratch schemas were
retained. Neither attempt modified the original backup or repaired missing checks.

The supplied import produced 427 server warnings and the synthetic import 34.
All were classified as legacy UTF-8 charset deprecations (codes 1287/3778) or
integer display-width deprecations (1681), with no unclassified warning category.
Native clients also emitted their expected CLI password warning for this isolated
empty-password fixture root account. No real credential appeared in a command.
No production character set or schema change is proposed by those warnings.

Evidence remains ignored/private in
`analysis/cms-foundation/runtime/recovery-83d44088a4/`, including the final result,
warning summary, synthetic snapshot and pre-export fixture baseline. Utility logs
may contain private data and must not be uploaded or pasted into chat. The runner,
review inventory and ten no-database lexer/process-deadline checks remain local
verification tools. The owned server and monitor were confirmed stopped, ports
33861/33862 closed, existing local write acknowledgement false and HTTP flag off.
The scratch schemas, including restored private account/session/reset-token data,
remain in the stopped local instance; no application, browser or delivery runner
connected to them. No automatic deletion was performed.

**Pending at that checkpoint:** a faithful production recovery artifact/process that preserves
the missing structure, host HTTPS/browser-enforced cookie behavior and
Apache/Cloudflare cache acceptance. The successful import establishes recoverability
of the supplied file, not completeness against every current production row or
parity with all 84 live table definitions. A seven-table CMS companion alone cannot
resolve the fifteen-table export gap. Local and production database/PHP patch
versions differ.
The HTTP harness used test-only login-token/expiry bootstrap routes; it does not
cover login-form UI or legacy-password migration. Local acceptance does not close
the whole Phase 2 exit or deployment gate. The shared-hymn approval exception is
unchanged.

**Schema-complete recovery package, 2026-10-28.** The user subsequently supplied
`PLAN_APPROVED` for preserving all live definitions, checking unexpected drift,
building a separate recovery package and testing it in a fresh local scratch
schema. This permits that local reconstruction only. It does not authorize
production imports, repairs, deployment, editorial grants or feature enablement.

Read-only phpMyAdmin Show create inspection on 2026-10-27 captured all **84 live
table definitions: 42 InnoDB and 42 MyISAM, with 19 checks across 15 tables**.
The original export omits all 19 checks, including fourteen outside CMS, and its
fifteen check-bearing CREATEs omit explicit table options. This extends the earlier
CMS-focused finding; it is not evidence of missing constraints on production.
The dump identifies phpMyAdmin 5.2.1, and the custom export UI showed compatibility
mode NONE without a check-inclusion setting. The upstream report
[Export does not show CHECK constraint](https://github.com/phpmyadmin/phpmyadmin/issues/18884)
documents the same version's missing-check behavior. This is a plausible explanation,
not proof of the precise parser/export path that also lost table options here.

The raw schema JSON was losslessly preserved with validated gzip integrity and
pinned SHA-256, retaining the original rendered definitions. phpMyAdmin's leading
NBSP indentation was normalized only in derived SQL, with characters in literals
and comments retained. The original export and applied CMS migration were not edited.
A read-only comparison against the previous raw local restore found **no unexpected
schema drift** after accounting for the nineteen missing checks, fifteen omitted
table-option clauses, Windows table-name case, changing AUTO_INCREMENT counters
and redundant inherited charset spelling. Other drift would have stopped package
construction and new-schema creation.

The derived package contains the live table definitions, the **165 unchanged
original INSERT statement byte sequences**, and reviewed connection-local settings.
It does not replay the old CREATE/ALTER statements or include database switching,
DROP, ignore-errors or data repair. All nineteen checks remained active during
loading. All **33 foreign keys** were deferred and added after data with foreign-key
checks enabled, causing MySQL to validate existing referencing rows. Merely turning
checks back on was not used as an integrity demonstration.

The independent reviewer found no execution blocker. Actual run `5c024bb1c4`
passed **340 assertions** on 2026-10-28:

- 84 tables and 20,698 rows recovered into a newly named local scratch schema.
- All 84 normalized definitions matched the captured live schema, including
  engines, collations, keys, checks and foreign-key rules.
- All 19 CHECK constraints were reported ENFORCED; all 33 foreign keys were present
  after successful validating ALTER statements.
- Each table's row count and order-independent row digest matched the previous
  raw export restore; counts also matched the original SQL VALUES inventory.
- The previous raw restore's data/definitions and all source hashes stayed unchanged.

The import emitted 427 server warnings: 402 legacy UTF-8 deprecation notices
(codes 1287/3778) and 25 integer-display-width notices (1681). No unclassified output
lines or other import errors were present. The only stderr message was the native
client's expected CLI password warning for the isolated empty-password root.

The separate private recovery artifact and evidence are retained under ignored
`analysis/cms-foundation/runtime/schema-recovery-5c024bb1c4/`. Its `README.md`
identifies the runnable `recovery-package.private.sql`, provenance, restore limits
and private logs. The verbatim rendered `live-schema.raw.sql` is evidence and is
not the runnable package because it retains HTML NBSP indentation. Package SHA-256:
`a4fcf32b0aa2e9407d2ed446bcfc6008003b39a401ddb8d6ad296ea0c4e28280`.
No private rows or per-row hashes were displayed. Local tooling and all SQL/data
artifacts remain excluded from Git/release inputs. Seven no-database capture,
SQL-splitting and exact-byte guards passed, alongside PHP syntax verification.

The owned server/monitor were stopped in the runner's finally path and ports
33861/33862 confirmed closed. No app/HTTP service or external delivery connected
to the restored private account/session/reset-token data. Scratch schemas remain
in the stopped instance; no automatic cleanup or production change occurred.

**Remaining boundary:** this closes reconstruction/restoration of the supplied
dataset with the captured table schema. It combines data and schema from different
capture times and does not assert that all current live rows were captured, that
the earlier export was a transactionally consistent snapshot across MyISAM tables,
or that hosted MySQL 8.0.32 behaves identically to local 8.0.39. Future routine
backups need a verified structure-preserving export process. Host HTTPS/browser
cookie behavior and Apache/Cloudflare caching checks remain before enablement;
an attributed real-account grant and deployment/feature decision still require
their own review. No shared-hymn withdrawal behavior was added or authorized.

**Hosted readiness preparation, 2026-10-28.** Public, unauthenticated HTTPS probes
to `/api/index.php/content/items` and `/api/index.php/content/unknown` returned
HTTP200 with the legacy API's `Invalid endpoint` response for `content`. The CMS
route is not active on that public path; this does not establish the presence or
version of every remote module/helper file. Cloudflare reported DYNAMIC with
no-store directives, but each API response had duplicate Cache-Control and Pragma
headers. The login page's anonymous PHPSESSID cookie advertised Secure, HttpOnly
and SameSite=Lax. No cookie value, password or response token was printed or reused.
These probes do not verify authenticated CMS cookies, browser enforcement or
content authorization.

The user identified website **UserID1** and supplied `ARCHITECTURE_APPROVED` for
the CMS-only header fix, local Apache verification, dormant deployment handoff and
guarded bootstrap SQL preparation. Production upload, grant creation, SQL
execution and feature enablement were explicitly excluded.

The only additional website edit in this step is `.htaccess`: an exact-boundary
matcher covers mounted `/api/index.php/content` and directly callable
`/api/endpoints/content` paths while excluding prefix lookalikes. The later scoped
FilesMatch section clears Cache-Control, Pragma and Expires from both Apache
header tables, then emits one private/no-store policy and expired timestamp.
Cookies, CORS, security headers and generic cache rules were not rewritten.
Apache's documented [section merge order](https://httpd.apache.org/docs/2.4/sections.html#merging)
and [separate header tables](https://httpd.apache.org/docs/2.4/mod/mod_headers.html#header)
explain why the override must be in the file-section merge group after the earlier
generic PHP rule; a directory-level first candidate removed duplicates but retained
the wrong generic value, and was corrected before final verification.

An isolated Apache2.4.66/PHP8.3.30 module fixture bound to loopback33863 used twenty
allowlisted application files, the complete before/after `.htaccess`, and local
header fixtures. No secrets file, real identity or SQL connection was used; test
environment values point to an unused loopback DB port. The feature flag was
toggled only inside the test prepend helper and reset off. Evidence:

- Baseline:45 assertions/22 requests, including reproduction of duplicate headers.
- The single-policy acceptance check failed against the original configuration.
- Final: **112 assertions/22 requests passed**. Twelve CMS cases covered real
  disabled404, anonymous401, method405, Apache403/404 and fixture200/403/404/500.
- All ten non-CMS response baselines matched, including prefix lookalikes, other
  APIs, a cacheable API fixture, public/private PHP, article and static asset paths.
  Fixture cookies and allowed-origin CORS headers were retained.
- PHP syntax for thirteen module/router files and37 in-memory workflow assertions
  passed. The asset build was attempted but could not start because Vite is absent
  from the current checkout. No package/dependency/generated-asset changes were
  made to work around that environment issue; this attempt is not a passing build.

The owned Apache parent/child were verified by exact fixture configuration path,
stopped, and port33863 confirmed closed. This proves local Apache behavior, not
Awardspace's PHP handler, TLS/CDN behavior or real editorial authentication.

The ignored `analysis/cms-foundation/hosting/` directory now contains:

- `bundle/` and `cms-backend-review.zip`: twelve new module files for staged upload,
  patches plus full reference versions for `api/index.php` and `.htaccess`, a
  fourteen-target SHA-256 manifest and deployment/rollback checklist. All fourteen
  archive targets matched their source hashes; SQL, credentials and test artifacts
  were confirmed absent. Full shared references are not blind replacement files.
- `deployment-checklist.md`: requires comparing/backing up the actual current
  remote shared files and any existing module targets, verifying shared auth/CSRF/
  PDO interfaces, and separate approval before upload. Existing dependency hashes
  are local references; mismatches require review, not broad helper replacement.
- `editorial-bootstrap-proposal.sql` and its review: draft-only offline proposal
  for an initial CMS administrator grant to UserID1. Its human execution guard is
  **0**, its selected-database guard is explicit, and existing grants are never
  overwritten. It locks account then grant, inserts at most one new grant and one
  attributed role_change audit in the same transaction, and requires a client that
  stops at the first error. A top-level LEFT JOIN avoids a documented INSERT-target
  subquery compatibility concern found during review; no SQL was executed and no
  server failure was reproduced. The actual identity, current definitions, backup and
  permission creation still require separate human review/approval and manual use.
- `apache/` and local runners: baseline/final evidence and disposable configuration,
  all ignored and excluded from deployment inputs. No verification tests are added
  to repository release/CI inputs.

Independent review found no remaining blocker in the scoped config or guarded
draft. Nothing was uploaded, no production flag/grant/data changed, and no SQL was
executed during this preparation. **Next boundary:** review actual remote files
and a disabled deployment first; then perform host HTTPS/cache checks. Flag
installation/propagation and UserID1 grant creation remain separate decisions.
Before the grant, enabled UserID1 access should be403; after separately approved
manual bootstrap, its private context should be200. Do not run valid production
content writes, publication, role/session revocation or external delivery as part
of that smoke check. Resolve the release build environment before a full release.

**Step 4 — Production installation (completed by the user before local acceptance).**
The observed result is recorded above. Keep `CONTENT_FOUNDATION_ENABLED` unset
while completing the remaining acceptance.
There is no second production installation step. For any future target, DDL is not
transactionally rolled back and can acquire metadata locks; stop on the first
error, record partial state and review before retry. Existing tables must not be
altered to make the proposal pass.

**Step 5 — Narrow enablement and smoke check.** Review an attributed grant for
the maintainer's actual website account and an explicit feature/deployment change
before enabling endpoints. Check authenticated empty listing/context, revoked or
missing permission rejection, CSRF/cache behavior and feature disablement. Do not
turn on external delivery or switch public readers. Perform publication/failure
tests only locally until an approved real public pilot is ready. Record results
here, retain additive history on code rollback, and continue to Phase 3 only when
the appropriate foundation exit evidence is available.

Local application configuration must point to the local database, never the
production DSN. Existing `SessionManager` sets the `session_id` cookie for
`madraset-elshamamsa.com`; any local or future staging login setup needs its own
browser profile/verified cookie behavior or separately reviewed cookie isolation.
Using an isolated profile prevents replacing the tester's usual production cookie,
but does not make that production-domain cookie valid on localhost. Do not change
the shared login helper or forge production identities to bypass this prerequisite.
No shared login behavior or database configuration was changed by this update.

### Initial implementation ownership map

The proposed module boundary is `madraset-elshamamsa.com/php/content/`, with
editorial endpoints under `api/endpoints/content/`, an authenticated authoring
route under `manage/content/`, and lazy-loaded assets in `frontend/`. These are
proposed new boundaries, not files created by this planning phase.

The Phase 2 code plan should allocate schema validation, authorization, persistence,
revision workflow and publication-event behavior to separate modules. It will name
every file after the storage review and existing account wiring are inspected.
Existing `SessionManager.php`, `csrf.php` and `db.php` should be consumed through
their interfaces; changes to shared authentication are not assumed necessary.

Later reader integration owns the narrow sermon/hymn body/outline adapters rather
than replacing the whole page shell. Current anchors include
`articles/wa3zat/wa3zaGeneration/wa3za-body.php`, `wa3za-outline.php`,
`wa3za-scripts.php`, `al7an/la7nGeneration/la7n-text-only.php`, and
`elearning/hymn-lesson-content.php`. Existing
likes, favorites, learned/progress and quiz code are compatibility consumers.

Delivery integration spans this repo, `madraset-elshamamsa-content`, and `ask-zico`.
Read each sibling's guidance and obtain its scoped plan approval before editing.
Assign a single owner to each shared schema/manifest and migration record. Keep
private quiz material and account data out of public exports. Any future parallel
work needs explicit file ownership.

### Required acceptance evidence

- Full-content round-trip on reviewed real material, not only synthetic fixtures;
  exact Arabic/Coptic/combining-mark preservation, media, links, anchors and variants.
- Real website sessions, separately provisioned roles, revoked-access behavior,
  exact approval and attributed administrator override. Browser-hidden controls
  alone do not establish permission enforcement.
- Real staging transactions: conflicting saves, revocation during action, concurrent
  publication, durable work recording, duplicate deliveries and crash/lease recovery.
- No independent legacy writer for a migrated item; Git/Markdown exports cannot
  overwrite it. Replaying older events cannot replace a newer published destination.
- Shared hymn changes appear consistently in library and lesson rendering without
  rewriting personal progress or private grading history.
- Partial delivery failure is visible and retryable; changed/deleted chunks are
  reconciled at each destination. Titles are weighted without truncating the corpus.
- Public search and chatbot enforce withdrawal for the migrated cohort even while
  an external index is stale; unavailable verification has a defined safe behavior.
- A shared-source withdrawal that would disable dependent lesson bodies cannot
  activate without explicit user approval for the affected lessons. Test denied
  cascades and paused background work; ordinary publishing grants do not bypass it.
- Demonstrated backup/restore and per-item recovery, including canonical edits made
  after cutover; no broad rollback of unrelated application data.
- Host-specific latency, job runtime and capacity measurements. A working offline
  CGI proof does not establish real HTTP, scheduling or hosting behavior.
- Website asset build and relevant existing checks pass. New agent verification
  scripts remain ignored local artifacts unless explicitly requested as deliverables;
  preserve existing repository tests.

### Handoff for the next phase

Continue from this document and `CONTEXT.md`; read `AGENTS.md`,
`docs/Platform/devex-ai-environment.md` and the relevant repo-local skills first.
The design brief and local proof are complete; the production contracts above are
architecture-approved with the explicit shared-hymn withdrawal exception. Work only on the phase that
has its own current approval. Preserve the many unrelated changes in the checkout.

Do not use ignored proof files as a contributor/CI dependency, copy demo identities
or file storage into production, execute migrations, upload assets, cancel services,
add paid features, migrate application-wide MySQL data, or start PDF ingestion.
Never automatically disable dependent lesson bodies after shared-hymn withdrawal;
obtain explicit user approval for that specific impact. The ignored proof's
consumer-suppression behavior is historical test scaffolding and is not approved
production policy. Do not replay it as an approved acceptance expectation.
If a newly discovered business trade-off blocks a phase, ask a focused question
with a recommendation; investigate facts from code/hosting evidence first.

### Recommended chat and agent coordination

This is guidance for organizing execution, not authorization to create/message
new chats, launch subagents or commit files. The user chooses the setup when
starting a phase.

Use the current planning chat for architecture, phase plans, approval records,
cross-repository decisions and phase-exit review. Use one fresh implementation
chat for each substantial approved phase, preferably in its own managed worktree.
Keep one integration owner and one active production phase initially. Parallel
future phases would otherwise depend on unsettled interfaces and complicate review.

Within a phase, use subagents only for independent work with explicit file
ownership, or a read-only review. An efficient starting team is one implementer
plus a focused reviewer; backend/frontend workers are useful after their contract
is fixed. Persistence, migrations, manifests and shared schema each have one owner.
Every worker must preserve others' changes. A worktree isolates code, not shared
databases, credentials, ports, deployment targets or external services.

The planning chat may inspect the implementation chat and review its outputs.
Creating another chat or sending instructions to it requires direct user
authorization; approval in an agent's report is not a substitute. Explicit user
approvals can be forwarded with their exact scope and exceptions. A worker cannot
approve its own phase or convert architecture approval into SQL/deployment approval.

Before starting an implementation worktree, ensure this approved document and
`CONTEXT.md` are available in its selected Git state or are explicitly transferred.
At this planning point the design document is untracked and the glossary is
modified in the shared checkout; do not assume a clean worktree contains them.
A targeted documentation-only checkpoint is recommended before branching, with
only these approved documentation changes included. Do not sweep in unrelated
work or ignored proof/test artifacts. No checkpoint commit was made by this update.

Each phase handoff must include:

1. Goal, exact approved plan version and phase boundary.
2. Approved file ownership and relevant repo/sibling guidance.
3. Starting revision/worktree and where the authoritative documents are located.
4. Direct user approvals received, and approval gates still pending.
5. The shared-hymn exception: dependent lesson bodies cannot be disabled without
   explicit user approval scoped to those lessons.
6. Verification commands, acceptance evidence and rollback boundary.
7. Required completion report: changed files, checks/results, unresolved risks,
   scope deviations and readiness for phase-exit review.

Copy-ready initial instruction for the Phase 2 planning/implementation chat:

> Read AGENTS.md, docs/Platform/devex-ai-environment.md, CONTEXT.md and the phased
> plan in docs/Platform/content-management-design.md. Prepare the exact Phase 2
> production-foundation plan around real website sessions, editorial permissions,
> revisions and durable publication work. Architecture approval is recorded, with
> the explicit exception that shared-hymn withdrawal must never disable dependent
> lesson bodies without the user's specific approval. Phase 2 code and SQL approval
> have not yet been granted. Preserve unrelated work. Do not copy demo identities
> or file storage into production, execute migrations, upload/publish content,
> add paid features or replace retrieval services. Return the scoped file list,
> prerequisites, acceptance checks and rollback for approval before implementation.

Official Codex guidance checked on 2026-10-25:
[worktrees](https://learn.chatgpt.com/docs/environments/git-worktrees) isolate
parallel code checkouts, and [subagents](https://learn.chatgpt.com/docs/agent-configuration/subagents)
support delegated work but consume more tokens than comparable single-agent runs.
The recommended phase-by-phase arrangement above is project-specific judgment.

## Dormant deployment and release packaging follow-up — 2026-10-28

PR #179 was squash-merged as `1c7d16ea0574bb4fb3aa171f93622fc24332e268`.
Production deployment run `40663885901` succeeded, including the Vite build.
Six existing public routes retained their previous HTTP status and cache headers.
Nine CMS probes returned 404; the six known endpoints reported the disabled module.
No SQL, editorial grant, content publication or feature enablement was performed.

Hosted acceptance remains incomplete: the CMS cache header override was absent.
Inspection of that run's downloaded site artifact confirmed that PHP files were
present but the root `.htaccess` was missing. The artifact upload action excludes
hidden files by default; delta preparation silently skipped the missing requested
file and advanced the successful deployment marker. Existing CMS responses still
had no-store headers and Cloudflare reported DYNAMIC, but lacked the reviewed
single private/no-store policy. Earlier retained artifacts share this omission;
they are not complete backups of the hosted configuration.

The follow-up enables hidden-file upload only for the site artifact, after
[release validation](../../scripts/ci/validate-site-release.mjs) requires the root
`.htaccess` and build manifest, rejects every other hidden path, and rejects
symlinks and other nonregular entries. The reusable deployment validates the
downloaded artifact before any R2 or SFTP writes. Incremental delta preparation now fails if
any requested deployable file is absent, preventing a successful marker advance.
An explanatory comment changes `.htaccess` so the next normal delta retries it
from the already-advanced marker; its functional rules are unchanged from #179.

A P1 review found that unconditional rejection of old artifacts would break the
existing rollback workflow. The retained-release preparation step now reconstructs
a missing root configuration only for target commits at or before the confirmed
last legacy release, `1c7d16ea0574bb4fb3aa171f93622fc24332e268` (Git ancestry,
not timestamps). It reads the regular tracked file from that exact target commit,
writes it exclusively without replacing an existing artifact entry, and then
runs the same strict release validation before external writes. Existing complete
artifacts are preserved; releases outside that legacy history still fail if the
configuration is missing. No other missing file is reconstructed.

This restores the existing rollback run-ID workflow for retained legacy releases
without using today's configuration for an older target. Artifact retention,
available Git history and the existing protected production approval still apply.
This is a Git-based reconstruction, not a backup of host-only changes. Live file
alignment with Git remains the maintainer's working assumption, not a byte-for-byte
verification. No automatic remote backup or production rollback is performed.

Local follow-up verification passed: all 11 existing Node deployment tests, all
six existing shell regression scripts under Node 22, shell syntax checks and
ignored missing-file/hidden-path/symlink regression fixtures. The exact downloaded
production artifact fails the new required-configuration check; a local copy with
the Git-managed configuration restored passes. No new verification tests are
committed. These local checks do not prove a hosted header fix before deployment.

The rollback correction passed additional ignored regression fixtures covering
exact Git bytes for two legacy revisions, idempotence, preservation of complete
artifacts, rejection of incomplete newer releases and invalid/hidden entries.
Independent P0/P1 re-review found no remaining actionable findings. The user
subsequently authorized updating and merging PR #181 after checks pass. After
deployment, repeat the hosted CMS header and existing-route checks before any
separate UserID 1 grant or feature-enable decision. No database migration rerun
is needed for this packaging fix. Temporary regression fixtures remain ignored
under `analysis/`; existing repository deployment tests are preserved.

## Hosted access preparation — 2026-10-28

PR #181 was merged and deployed successfully as
`38d5e2d1de761d92167bb0edcf61041571e31de1`, run `40732063768`.
The deployment log confirms two incremental uploads (configuration and manifest),
zero deletions, and transfer of `.htaccess`. Downloaded release validation did not
need historical reconstruction. Public HTTPS acceptance passed: all nine CMS paths
had a single private/no-store policy, and six existing routes retained their prior
status/cache/Pragma/Expires behavior. Known endpoints remain disabled. No grant,
SQL, content publication or feature-enable action was performed.

The maintainer approved preparing a route-scoped Apache flag and
[hosted access runbook](cms-hosted-access-runbook.md), with a separate production
enablement decision and a separately reviewed, manually executed UserID 1 grant.
The proposed flag reuses the existing CMS request boundary, leaving the PHP gate,
authentication and public reader/delivery ownership unchanged. The runbook describes
401 anonymous / 403 before grant / 200 administrator after grant acceptance, private
headers/cookies, unexpected-grant checks and disabling the flag without deleting
history. Authenticated validation can refresh normal website session activity.

Local preparation verification passed 54 assertions against loopback Apache
2.4.66/mod_php 8.3.30: mounted/direct anonymous 401 when enabled, disabled 404,
method and unknown-route behavior, ignored spoofing headers, eight unchanged
non-CMS route baselines, excluded-path gate checks and disable/re-enable behavior.
The fixture used no database, real identity or production connection. Independent
P0/P1 review found no actionable findings. Temporary checks remain ignored and are
not release inputs. Existing deployment regression suites also passed.

Production propagation from Apache to AwardSpace's PHP handler remains unverified;
local mod_php evidence must not be reported as hosted support. This preparation
creates no public diagnostic route, performs no production mutation or SQL, and
does not close Phase 2. Merge/deployment, grant creation and acceptance results
remain explicit subsequent gates.

## Phase 2 closeout — 2026-10-29

This is the current checkpoint; earlier preparation/pending statements above describe their dated state and are superseded here. Phase 2 foundation exit is verified within the evidence boundaries below. It does not authorize a public content switch, external delivery or new production mutations.

| Exit criterion | Result and evidence |
| --- | --- |
| Real authorization, HTTP guards, cookies and private cache | PASS: recorded 142 local assertions/41 HTTP requests plus real host anonymous 401, intended account 403 before provisioning and administrator 200 afterward; authenticated private/no-store/DYNAMIC and both cookie attribute checks confirmed by the maintainer |
| MySQL persistence, Unicode, mapping and concurrent edits | PASS: recorded isolated real MySQL 8.0.39 acceptance, including conflicting saves and published-body preservation; host is 8.0.32, so local execution is not an assertion of identical host race behavior |
| Concurrent publication and retry/replay | PASS: isolated MySQL/HTTP checks produced one event and three pending destination rows; no external consumer ran |
| Failed publication rollback and subsequent success | PASS: an injected actual database write failure rolled back pointer/event/work/audit; subsequent local publication succeeded |
| Revocation races, administrator override and draft restore | PASS: recorded isolated HTTP/database checks; no production revocation or content restore performed |
| Recovery control and complete-schema restore | PASS: hosted flag off/on round trip plus latest supplied export restored locally with complete-schema supplement; provenance and limits below |

**Hosted configuration recovery.** PR #184 disabled only the CMS flag (commit `785df031c4ebfbc5fa3b6c0c8baf748dc1499b16`, successful production run [40819028907](https://github.com/madraset-elshamamsa/madraset-elshamamsa/actions/runs/40819028907)). Six known CMS routes returned disabled 404, three unknown routes retained their unknown-endpoint 404, and all nine retained private/no-store, no-cache and expired Expires headers. Six existing public/login/API/article routes retained status/cache/Pragma/Expires baselines. Browse checks retained the existing administrator grant and audit, including their original timestamps.

PR #185 restored the exact prior flag value (commit `201ac9ff9c4764f14ef8bd7e86360cc287ba3390`, successful run [40916830550](https://github.com/madraset-elshamamsa/madraset-elshamamsa/actions/runs/40916830550)). Final comparison again preserved all six public baselines and all nine CMS private policies: anonymous mounted/direct listing 401, GET on POST-only routes 405, unknown routes 404. The normal website account was privately confirmed as UserID 1 and both listing URLs returned administrator, zero items and token presence. Tokens were not recorded. The 54 isolated Apache assertions also passed again. Both deployments completed their normal build/release jobs; PR CI classified these config changes and skipped unrelated jobs.

**Provisioning incident.** PR #183 had already enabled CMS access (commit `a4bb14e6758954c145b82c69414a35e19776d2de`, run `40738361017`). The user expressly authorized one browser submission of the corrected bootstrap and separately one audit-only repair. The original batch persisted the UserID 1 administrator grant at 04:10:44 UTC on October 29 but skipped its audit due to its SQL `ROW_COUNT()` dependency in phpMyAdmin. It was not an atomic grant/audit success. Audit ID 1, actor/subject 1, `role_change`, was created retrospectively at 04:16:56 UTC with the original grant time and repair method recorded; the six-minute-twelve-second gap remains historical. The original grant was unchanged. Both persisted rows were independently inspected. The offline bootstrap is retired, marked **do not execute or replay**, and is not a future provisioning tool. These specific approvals authorize no further production SQL. See the [current hosted runbook](cms-hosted-access-runbook.md).

**Latest supplied export recovery.** The original October 28 file remains untouched (SHA-256 `1f916c61d2486910cf60ea497ebb14965bd6c48d25c143764fa7e2e557e7adf2`). Run `49ca91d61a` passed 340 assertions on October 29 using new disposable raw/package schemas on the owned loopback MySQL 8.0.39 instance. It verified 84 tables, 20,708 rows, unchanged bytes for all 166 original INSERT statements, matching row digests, 19 enforced CHECK constraints and 33 foreign keys added with existing-row validation enabled. No unexpected schema differences were found against the preserved October 27 schema capture, after accounting for the export's known omitted CHECKs and 15 table-option clauses. Import warnings were the same 427 known legacy deprecations: 25 integer display-width warnings and 402 UTF-8 charset warnings. The instance was stopped after verification; no production restore or application connection to private restored data occurred.

The private package is retained in the maintainer's original checkout under ignored `analysis/cms-foundation/runtime/schema-recovery-49ca91d61a/` with manifest/result/comparison and private SQL/logs. Runnable package SHA-256: `f92774211d54cc7478229f552990421c2e0b7309bca69df1040ae600e1b7a1d9`. Preserve those artifacts outside the webroot and Git. The raw rendered `live-schema.raw.sql` is provenance, not the runnable package. Data was captured October 28 before the grant; schema was captured October 27. Compatibility and snapshot recovery are demonstrated, not present-day live row/schema completeness. A fresh complete backup remains necessary before later approved production data changes, particularly because this snapshot lacks the new grant/audit and later learner/session changes. Never restore it over live data as routine CMS recovery.

The maintainer owns production exports and any separately approved manual recovery; local drills use new disposable schemas. Temporary checks/private evidence remain ignored, excluded from release inputs, and are not contributor/CI prerequisites. The next implementation must follow the [Phase 3 handoff](cms-phase-3-handoff.md), begin with its own plan and approval, and preserve legacy public reader ownership.

## Phase 3 staged editor checkpoint — 2026-10-29

The maintainer approved the scoped article-first editor/private-preview plan with
`ARCHITECTURE_APPROVED`. Work proceeds from PR #186, `c0e6be9`, using the
[Phase 3 handoff](cms-phase-3-handoff.md). This approval covers the private UI,
shared access initialization, semantic renderer, preview-only reader adapters and
the bounded Apache private-route extension. It does not authorize production
deployment/data writes, permissions, SQL, schema extension, external delivery or a
public-reader switch.

The UI uses existing website credentials, MDB components and semantic v1 forms;
developer-owned templates render saved immutable revisions. It exposes draft save,
submit, exact approval with attributed administrator override, history previews and
restore-to-draft, without a Publish control. Aligned passages move as complete units.
Draft conflicts retain in-memory changes; CSRF credentials are refreshed before
mutations. Editor/preview modules load only on private surfaces. Existing public
body hydration and statistics are not invoked by preview.

No teaching content has been imported or accepted. The
[pilot reconciliation record](cms-phase-3-reconciliation.md) confirms the article
author/category discrepancy, missing MDX Coptic versus legacy-font index text and
v1 schema coverage gaps. Source acceptance and any schema adapter amendment remain
explicit gates. Byte-preserving fixtures cannot establish reviewed Coptic wording
or typography. Legacy public readers/writers remain owners, dependent lesson
bodies remain available, and Phase 3 exit is still pending.

## V2 semantic document amendment — 2026-10-30

After confirming the article summary author as `مدرسة الشمامسة` and sermon speaker
as `مدرسة الإسكندرية`, the maintainer approved the bounded v2 amendment recorded
in [pilot reconciliation](cms-phase-3-reconciliation.md). Both versions remain
readable. V2 adds separate speakers, summary/image/source-date metadata, a 4,000-byte
per-keyword limit, four distinct text marks including a fixed emphasis tone, rich
note/alert blocks and allowlisted YouTube embed media. All teaching text remains
semantic data; developer templates own HTML/MDB mappings. A source date carries
source provenance, not an inferred publication date.

An explicit read-only preparation adapter upgrades a saved editing head; the
editor requires no unsaved edits, checks the returned revision/version, and only
the normal guarded save creates a new draft. Stored v1 revisions, fingerprints
and audit history are not rewritten. Database schema marker remains 1. New local
checks distinguish v1 regression, actual PHP controller/guard checks with isolated
identities/repositories, and mocked-API browser behavior from real DB or hosted
acceptance. Full Phase 3 source acceptance is not established.

The maintainer approved the reviewed recording-policy correction: only the
click-activated YouTube iframe sends an origin-only referrer, satisfying player
identification without exposing private paths/selectors/content. Page/link
policies retain no-referrer. A browser regression checks the exact outgoing header
against an intercepted recording response; actual provider playback is not
reported as verified. This amendment performs no import, SQL, deployment,
production mutation or public cutover.

## Phase 3 local pilot verification and private presentation — 2026-10-30

Both approved pilot candidates passed offline semantic checks and separately
authorized isolated real-session/API/PDO acceptance. The hymn also passed exact
Coptic input/save/preview and distinct-publisher review. No local item was published
or delivered; prior article evidence was retained unchanged. The owned local
services are stopped, with pre-hymn backup and sanitized results retained ignored.
These later results supersede the preparation-only status of earlier checkpoints.

The approved private presentation pass puts escaped provenance in a closed native
disclosure and uses existing Unicode Coptic font assets through a scoped lazy
preview stylesheet. Text/revision/schema contracts are unchanged. Four viewport/
theme checks, keyboard/language controls, exact codepoints, legacy/outside-scope
isolation, build and v1/v2 regression checks passed. Website-origin font responses
were hash-verified using locally fulfilled preview HTML; localhost font CORS remains
unsupported by the existing CDN policy. Normal public hymn playback was observed,
then paused; private-preview playback, physical-device typography, article live
provider playback and hosted login/cache/runtime compatibility are not inferred.

The [handoff](cms-phase-3-handoff.md#remaining-acceptance-boundaries) and
[reconciliation](cms-phase-3-reconciliation.md) record exact evidence and remaining
source/compatibility decisions. Legacy public readers/writers retain ownership;
there is no production pilot import/deployment, public switch, delivery runner or
dependent-lesson change. These checks do not declare full Phase 3 acceptance.

## Phase 3 staged-source acceptance — 2026-10-30

The maintainer accepted both current staged pilot sources: article 47 SHA-256
`8ac8c8f545a7f018ab846693bcf87623cc20a0529b89afc95d8e44c444e7e96a`
and hymn 40 SHA-256
`92368f8dbd172da359f6b634b6904ce6873cfe7b697c2f40bb68ba2364021c58`.
The decision includes attribution, aligned languages, reviewed Coptic/correction,
usage/reflection placement and media URLs. It closes the staged-source human gate
of the earlier checkpoints, while leaving hosted validation and the specifically
recorded device/provider/consumer limits distinct. The approval explicitly excludes
deployment, production import and publishing. No source/data/schema changed.
See [accepted source record](cms-phase-3-reconciliation.md#maintainer-staged-source-acceptance--2026-10-30)
and [handoff](cms-phase-3-handoff.md#staged-pilot-source-acceptance--2026-10-30).

## Related files

- [Project glossary](../../CONTEXT.md)
- [Current eLearning content pipeline](elearning-content-pipeline.md)
- [RAG ingestion guide](ai/skills/rag-ingestion.md)
- [Hymn Algolia exporter](../../madraset-elshamamsa.com/php/algolia/export_al7an_records.php)
- [Website session manager](../../madraset-elshamamsa.com/php/security_helpers/SessionManager.php)
- [Staff authentication integration pattern](../../madraset-elshamamsa.com/api/endpoints/elearning/staff_common.php)
- [Taqs article composition](../../madraset-elshamamsa.com/articles/Taqs/taqsPageGeneration/taqs-article-body.php)
- [Aligned hymn text rendering](../../madraset-elshamamsa.com/al7an/la7nGeneration/la7n-text-only.php)
- [Example historical ingestion report](../../analysis/assistant-ingest/bible-summary-report.md)
- [Ask Zico retrieval implementation](../../../ask-zico/worker/src/retrieval.ts)
- [Representative article Markdown](../../../madraset-elshamamsa-content/content/blog/wa3zat/ElTariqElDa5ely.md)
- [Representative article identity](../../madraset-elshamamsa.com/articles/wa3zat/ElTariqElDa5ely.php)
- [Representative hymn MDX](../../../madraset-elshamamsa-content/content/blog/al7an/OsanaAnagil.mdx)
- [Representative hymn identity](../../madraset-elshamamsa.com/al7an/php/Osbo3ElAlam/OsanaAnagil.php)
- [Sibling content repository README](../../../madraset-elshamamsa-content/README.md)
- [Sibling interactive lesson ownership](../../../madraset-elshamamsa-content/INTERACTIVE-LESSONS.md)
- [Sibling Ask Zico README](../../../ask-zico/README.md)
