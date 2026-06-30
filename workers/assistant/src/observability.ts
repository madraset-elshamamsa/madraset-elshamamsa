import type {
  AssistantMessageRequest,
  AssistantMessageResponse,
  AssistantObservabilityRange,
  AssistantObservabilitySummary,
  AssistantObservabilityTotals,
  Env,
  RetrievedChunk,
  AssistantWorkerCpuTiming,
} from "./types";
import { estimateModelCostUsd } from "./economics";

const ADMIN_TOKEN_HEADER = "x-assistant-admin-token";
const RANGE_DAYS: Record<AssistantObservabilityRange, number> = {
  "24h": 1,
  "7d": 7,
  "30d": 30,
};

export type AssistantObservabilityEventInput = {
  request: AssistantMessageRequest;
  response: AssistantMessageResponse;
  normalizedQuery: string;
  chunks: RetrievedChunk[];
  startedAt: number;
  createdAt?: string;
  workerCpu?: AssistantWorkerCpuTiming;
};

export type AdminAccessResult =
  | { ok: true }
  | { ok: false; status: 401; error: "invalid_admin_token" };

export function assertAdminAccess(request: Request, env: Env): AdminAccessResult {
  const configuredToken = env.ASSISTANT_ADMIN_TOKEN;
  const urlToken = new URL(request.url).searchParams.get("token");
  const requestToken = request.headers.get(ADMIN_TOKEN_HEADER) ?? urlToken;

  if (!configuredToken || !requestToken || requestToken !== configuredToken) {
    return {
      ok: false,
      status: 401,
      error: "invalid_admin_token",
    };
  }

  return { ok: true };
}

export async function storeAssistantQueryEvent(
  env: Env,
  input: AssistantObservabilityEventInput,
): Promise<"ok" | "missing_binding" | "write_failed"> {
  if (!env.ASSISTANT_FEEDBACK_DB) {
    return "missing_binding";
  }

  const createdAt = input.createdAt ?? new Date().toISOString();
  const answerDebug = input.response.debug?.answer;
  const answerMode = answerDebug?.mode ?? null;
  const answerFailureReason = answerDebug?.mode === "handoff" ? answerDebug.reason : null;
  const answered = answerDebug?.mode === "grounded" && input.response.answer.trim().length > 0;
  const retrievedReferences = input.chunks.length > 0;
  const citedReferences = input.response.citations.length > 0;
  const latencyMs = Math.max(0, Math.round(Date.now() - input.startedAt));
  const responseKind = answerDebug?.mode === "grounded" ? "model" : answerDebug?.mode === "fallback" ? "fallback" : "fallback";
  const fallbackReason = answerDebug?.mode === "fallback" ? answerDebug.reason : null;
  const quotaBlockReason = fallbackReason && fallbackReason !== "model_provider_error" && fallbackReason !== "retrieval_error"
    ? fallbackReason
    : null;
  const compactContext = answerDebug?.mode === "grounded" && answerDebug.compact_context === true;
  const estimatedModelCostUsd = answerDebug?.mode === "grounded"
    ? answerDebug.estimated_model_cost_usd ?? estimateModelCostUsd(env)
    : 0;
  const modelProvider = answerDebug?.mode === "grounded" ? answerDebug.model_provider ?? null : null;
  const modelName = answerDebug?.mode === "grounded" ? answerDebug.model_name ?? null : null;
  const providerFallbackReason = answerDebug?.mode === "grounded" || answerDebug?.mode === "handoff"
    ? answerDebug.provider_fallback_reason ?? null
    : null;
  const providerAttemptsJson = answerDebug?.mode === "grounded" || answerDebug?.mode === "handoff"
    ? JSON.stringify(answerDebug.provider_attempts ?? [])
    : JSON.stringify([]);
  const workerCpu = input.workerCpu ?? input.response.debug?.worker_cpu ?? null;
  const workerCpuMs = workerCpu ? workerCpu.cpu_ms : null;
  const workerCpuOverBudget = workerCpu?.over_budget ? 1 : 0;
  const workerCpuPhasesJson = JSON.stringify(workerCpu?.phases ?? {});

  try {
    const result = await env.ASSISTANT_FEEDBACK_DB.prepare(
      `INSERT INTO assistant_query_events (
        message_id,
        session_id,
        conversation_id,
        user_id,
        created_at,
        page_url,
        page_title,
        locale,
        query_text,
        normalized_query,
        answered,
        retrieved_references,
        cited_references,
        confidence,
        answer_mode,
        answer_failure_reason,
        retrieval_mode,
        latency_ms,
        semantic_domains_json,
        doc_ids_json,
        chunk_ids_json,
        citation_urls_json,
        is_follow_up,
        parent_message_id,
        follow_up_cited_chunk_ids_json,
        response_kind,
        quota_block_reason,
        estimated_model_cost_usd,
        compact_context,
        fallback_reason,
        model_provider,
        model_name,
        provider_fallback_reason,
        provider_attempts_json,
        worker_cpu_ms,
        worker_cpu_over_budget,
        worker_cpu_phases_json
      ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)`,
    )
      .bind(
        input.response.message_id,
        input.request.session_id ?? null,
        input.response.conversation_id ?? input.request.conversation_id ?? null,
        input.request.user_id ?? null,
        createdAt,
        input.request.page_context?.url ?? null,
        input.request.page_context?.title ?? null,
        input.request.locale ?? null,
        input.request.message,
        input.normalizedQuery,
        answered ? 1 : 0,
        retrievedReferences ? 1 : 0,
        citedReferences ? 1 : 0,
        input.response.confidence,
        answerMode,
        answerFailureReason,
        input.response.debug?.retrieval_mode ?? "controlled_hybrid",
        latencyMs,
        JSON.stringify(uniqueStrings(input.chunks.map((chunk) => chunk.semanticDomain))),
        JSON.stringify(uniqueStrings(input.chunks.map((chunk) => chunk.doc_id))),
        JSON.stringify(uniqueStrings(input.chunks.map((chunk) => chunk.chunk_id))),
        JSON.stringify(uniqueStrings(input.response.citations.map((citation) => citation.url))),
        input.request.follow_up ? 1 : 0,
        input.request.follow_up?.parent_message_id ?? null,
        JSON.stringify(input.request.follow_up?.previous_cited_chunk_ids ?? []),
        responseKind,
        quotaBlockReason,
        estimatedModelCostUsd,
        compactContext ? 1 : 0,
        fallbackReason,
        modelProvider,
        modelName,
        providerFallbackReason,
        providerAttemptsJson,
        workerCpuMs,
        workerCpuOverBudget,
        workerCpuPhasesJson,
      )
      .run();

    return result.success === false ? "write_failed" : "ok";
  } catch {
    return "write_failed";
  }
}

export async function mirrorAssistantFeedbackRating(
  env: Env,
  input: { messageId: string; rating: "up" | "down"; createdAt: string },
): Promise<void> {
  if (!env.ASSISTANT_FEEDBACK_DB) {
    return;
  }

  try {
    await env.ASSISTANT_FEEDBACK_DB.prepare(
      `UPDATE assistant_query_events
        SET rating = ?, feedback_created_at = ?
        WHERE message_id = ?`,
    )
      .bind(input.rating, input.createdAt, input.messageId)
      .run();
  } catch {
    // Feedback persistence should not fail just because observability is absent.
  }
}

export async function getAssistantObservabilitySummary(
  env: Env,
  requestedRange: string | null,
): Promise<AssistantObservabilitySummary | null> {
  if (!env.ASSISTANT_FEEDBACK_DB) {
    return null;
  }

  const range = parseRange(requestedRange);
  const since = sinceForRange(range);

  const totalsRows = await env.ASSISTANT_FEEDBACK_DB.prepare(
    `SELECT
      COUNT(*) AS total_queries,
      COALESCE(SUM(answered), 0) AS answered_queries,
      COALESCE(SUM(retrieved_references), 0) AS retrieved_references,
      COALESCE(SUM(cited_references), 0) AS cited_references,
      COALESCE(SUM(CASE WHEN rating = 'up' THEN 1 ELSE 0 END), 0) AS likes,
      COALESCE(SUM(CASE WHEN rating = 'down' THEN 1 ELSE 0 END), 0) AS dislikes,
      COALESCE(SUM(CASE WHEN rating IS NULL THEN 1 ELSE 0 END), 0) AS neutral,
      COALESCE(SUM(worker_cpu_over_budget), 0) AS worker_cpu_over_budget
    FROM assistant_query_events
    WHERE created_at >= ?`,
  ).bind(since).all<Partial<AssistantObservabilityTotals>>();

  const recentRows = await env.ASSISTANT_FEEDBACK_DB.prepare(
    `SELECT created_at, user_id, query_text, answered, retrieved_references,
      cited_references, confidence, answer_mode, answer_failure_reason, rating,
      worker_cpu_ms, worker_cpu_over_budget, worker_cpu_phases_json
    FROM assistant_query_events
    WHERE created_at >= ?
    ORDER BY created_at DESC
    LIMIT 50`,
  ).bind(since).all<AssistantObservabilitySummary["recent_events"][number]>();

  const domainRows = await env.ASSISTANT_FEEDBACK_DB.prepare(
    `SELECT semantic_domains_json,
      COUNT(*) AS total_queries,
      COALESCE(SUM(answered), 0) AS answered_queries,
      COALESCE(SUM(CASE WHEN rating = 'down' THEN 1 ELSE 0 END), 0) AS dislikes
    FROM assistant_query_events
    WHERE created_at >= ?
    GROUP BY semantic_domains_json
    ORDER BY total_queries DESC
    LIMIT 20`,
  ).bind(since).all<AssistantObservabilitySummary["domains"][number]>();

  const failureRows = await env.ASSISTANT_FEEDBACK_DB.prepare(
    `SELECT query_text, answer_failure_reason, COUNT(*) AS total_queries
    FROM assistant_query_events
    WHERE created_at >= ? AND answered = 0
    GROUP BY query_text, answer_failure_reason
    ORDER BY total_queries DESC, query_text ASC
    LIMIT 25`,
  ).bind(since).all<AssistantObservabilitySummary["failures"][number]>();

  const sourceRows = await env.ASSISTANT_FEEDBACK_DB.prepare(
    `SELECT doc_ids_json,
      COUNT(*) AS total_queries,
      COALESCE(SUM(CASE WHEN rating = 'down' THEN 1 ELSE 0 END), 0) AS dislikes
    FROM assistant_query_events
    WHERE created_at >= ? AND doc_ids_json != '[]'
    GROUP BY doc_ids_json
    ORDER BY dislikes DESC, total_queries DESC
    LIMIT 25`,
  ).bind(since).all<AssistantObservabilitySummary["sources"][number]>();

  const cpuRows = await env.ASSISTANT_FEEDBACK_DB.prepare(
    `SELECT created_at, user_id, query_text, worker_cpu_ms, worker_cpu_phases_json
    FROM assistant_query_events
    WHERE created_at >= ? AND worker_cpu_over_budget = 1
    ORDER BY worker_cpu_ms DESC, created_at DESC
    LIMIT 25`,
  ).bind(since).all<AssistantObservabilitySummary["cpu_over_budget"][number]>();

  return {
    range,
    since,
    totals: normalizeTotals(totalsRows.results?.[0]),
    cpu: normalizeCpuSummary(totalsRows.results?.[0]),
    recent_events: recentRows.results ?? [],
    domains: domainRows.results ?? [],
    failures: failureRows.results ?? [],
    sources: sourceRows.results ?? [],
    cpu_over_budget: cpuRows.results ?? [],
  };
}

export function renderAssistantObservabilityDashboard(summary: AssistantObservabilitySummary): string {
  const answeredRate = percentage(summary.totals.answered_queries, summary.totals.total_queries);
  const retrievedRate = percentage(summary.totals.retrieved_references, summary.totals.total_queries);
  const citedRate = percentage(summary.totals.cited_references, summary.totals.total_queries);

  return `<!doctype html>
<html lang="en" dir="ltr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Assistant Observability</title>
  <style>
    :root { color-scheme: light; --ink: #172026; --muted: #65717a; --line: #d9e1e7; --panel: #ffffff; --bg: #f4f7f9; --accent: #176f6b; --danger: #b33a3a; }
    * { box-sizing: border-box; }
    body { margin: 0; background: var(--bg); color: var(--ink); font: 14px/1.5 ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif; }
    main { width: min(1180px, calc(100% - 32px)); margin: 32px auto; }
    header { display: flex; justify-content: space-between; gap: 16px; align-items: end; margin-bottom: 22px; }
    h1 { margin: 0; font-size: 28px; letter-spacing: 0; }
    h2 { margin: 0 0 12px; font-size: 16px; }
    .muted { color: var(--muted); }
    .grid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 12px; }
    .card, section { background: var(--panel); border: 1px solid var(--line); border-radius: 8px; padding: 16px; box-shadow: 0 1px 2px rgba(23, 32, 38, .04); }
    .metric { font-size: 26px; font-weight: 700; margin-top: 4px; }
    .stack { display: grid; gap: 16px; margin-top: 16px; }
    table { width: 100%; border-collapse: collapse; }
    th, td { padding: 9px 8px; border-bottom: 1px solid var(--line); text-align: left; vertical-align: top; }
    th { color: var(--muted); font-weight: 650; font-size: 12px; text-transform: uppercase; }
    .pill { display: inline-flex; align-items: center; border-radius: 999px; padding: 2px 8px; background: #e6f2f1; color: var(--accent); font-weight: 650; }
    .bad { background: #f8e8e8; color: var(--danger); }
    .query { max-width: 420px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    @media (max-width: 820px) { .grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } header { display: block; } }
  </style>
</head>
<body>
  <main>
    <header>
      <div>
        <h1>Assistant Observability</h1>
        <div class="muted">Range: ${escapeHtml(summary.range)} since ${escapeHtml(summary.since)}</div>
      </div>
      <div class="muted">Raw admin view from D1</div>
    </header>
    <div class="grid">
      ${metricCard("Queries", summary.totals.total_queries)}
      ${metricCard("Answered", `${summary.totals.answered_queries} (${answeredRate})`)}
      ${metricCard("Retrieved refs", `${summary.totals.retrieved_references} (${retrievedRate})`)}
      ${metricCard("Cited refs", `${summary.totals.cited_references} (${citedRate})`)}
      ${metricCard("Likes", summary.totals.likes)}
      ${metricCard("Dislikes", summary.totals.dislikes)}
      ${metricCard("Neutral", summary.totals.neutral)}
      ${metricCard("Retrieval health", retrievedRate)}
      ${metricCard("CPU > 8ms", `${summary.cpu.over_budget_queries} (${summary.cpu.over_budget_percent})`)}
    </div>
    <div class="stack">
      <section><h2>Recent Events</h2>${eventsTable(summary.recent_events)}</section>
      <section><h2>Worker CPU Over Budget</h2>${cpuTable(summary.cpu_over_budget)}</section>
      <section><h2>Unanswered Queries</h2>${failuresTable(summary.failures)}</section>
      <section><h2>Semantic Domains</h2>${domainsTable(summary.domains)}</section>
      <section><h2>Sources</h2>${sourcesTable(summary.sources)}</section>
    </div>
  </main>
</body>
</html>`;
}

function parseRange(value: string | null): AssistantObservabilityRange {
  return value === "24h" || value === "30d" ? value : "7d";
}

function sinceForRange(range: AssistantObservabilityRange): string {
  const since = new Date(Date.now() - RANGE_DAYS[range] * 24 * 60 * 60 * 1000);
  return since.toISOString();
}

function normalizeTotals(row: Partial<AssistantObservabilityTotals> | undefined): AssistantObservabilityTotals {
  return {
    total_queries: numberValue(row?.total_queries),
    answered_queries: numberValue(row?.answered_queries),
    retrieved_references: numberValue(row?.retrieved_references),
    cited_references: numberValue(row?.cited_references),
    likes: numberValue(row?.likes),
    dislikes: numberValue(row?.dislikes),
    neutral: numberValue(row?.neutral),
  };
}

function normalizeCpuSummary(row: Record<string, unknown> | undefined): AssistantObservabilitySummary["cpu"] {
  const overBudget = numberValue(row?.worker_cpu_over_budget);
  const total = numberValue(row?.total_queries);
  return {
    over_budget_queries: overBudget,
    over_budget_percent: percentage(overBudget, total),
  };
}

function numberValue(value: unknown): number {
  return typeof value === "number" && Number.isFinite(value) ? value : 0;
}

function uniqueStrings(values: Array<string | undefined>): string[] {
  return Array.from(new Set(values.filter((value): value is string => Boolean(value))));
}

function percentage(part: number, total: number): string {
  if (!total) return "0%";
  return `${Math.round((part / total) * 100)}%`;
}

function metricCard(label: string, value: string | number): string {
  return `<div class="card"><div class="muted">${escapeHtml(label)}</div><div class="metric">${escapeHtml(String(value))}</div></div>`;
}

function eventsTable(rows: AssistantObservabilitySummary["recent_events"]): string {
  return table(
    ["Time", "User", "Query", "Answered", "Refs", "Cited", "Rating", "Reason"],
    rows.map((row) => [
      row.created_at,
      row.user_id ?? "N/A",
      `<div class="query">${escapeHtml(row.query_text)}</div>`,
      pill(row.answered ? "yes" : "no", !row.answered),
      row.retrieved_references ? "yes" : "no",
      row.cited_references ? "yes" : "no",
      row.rating ?? "-",
      row.answer_failure_reason ?? row.answer_mode ?? "-",
    ]),
  );
}

function failuresTable(rows: AssistantObservabilitySummary["failures"]): string {
  return table(
    ["Query", "Reason", "Count"],
    rows.map((row) => [row.query_text, row.answer_failure_reason ?? "unknown", String(row.total_queries)]),
  );
}

function domainsTable(rows: AssistantObservabilitySummary["domains"]): string {
  return table(
    ["Domains", "Queries", "Answered", "Dislikes"],
    rows.map((row) => [row.semantic_domains_json, String(row.total_queries), String(row.answered_queries), String(row.dislikes)]),
  );
}

function sourcesTable(rows: AssistantObservabilitySummary["sources"]): string {
  return table(
    ["Doc IDs", "Queries", "Dislikes"],
    rows.map((row) => [row.doc_ids_json, String(row.total_queries), String(row.dislikes)]),
  );
}

function cpuTable(rows: AssistantObservabilitySummary["cpu_over_budget"]): string {
  return table(
    ["Time", "User", "Query", "CPU ms", "Worst Phase"],
    rows.map((row) => [
      row.created_at,
      row.user_id ?? "N/A",
      `<div class="query">${escapeHtml(row.query_text)}</div>`,
      String(row.worker_cpu_ms ?? "-"),
      escapeHtml(worstCpuPhase(row.worker_cpu_phases_json)),
    ]),
  );
}

function worstCpuPhase(phasesJson: string | null): string {
  if (!phasesJson) return "-";
  try {
    const phases = JSON.parse(phasesJson) as Record<string, unknown>;
    let bestName = "-";
    let bestValue = -1;
    for (const [name, value] of Object.entries(phases)) {
      if (typeof value === "number" && value > bestValue) {
        bestName = name;
        bestValue = value;
      }
    }
    return bestValue >= 0 ? `${bestName}: ${bestValue}ms` : "-";
  } catch {
    return "-";
  }
}

function table(headers: string[], rows: string[][]): string {
  if (!rows.length) {
    return `<p class="muted">No rows for this range.</p>`;
  }

  return `<table><thead><tr>${headers.map((header) => `<th>${escapeHtml(header)}</th>`).join("")}</tr></thead><tbody>${rows
    .map((row) => `<tr>${row.map((cell) => `<td>${cell}</td>`).join("")}</tr>`)
    .join("")}</tbody></table>`;
}

function pill(label: string, bad = false): string {
  return `<span class="pill${bad ? " bad" : ""}">${escapeHtml(label)}</span>`;
}

function escapeHtml(value: string): string {
  return value
    .replace(/&/g, "&amp;")
    .replace(/</g, "&lt;")
    .replace(/>/g, "&gt;")
    .replace(/"/g, "&quot;")
    .replace(/'/g, "&#039;");
}


