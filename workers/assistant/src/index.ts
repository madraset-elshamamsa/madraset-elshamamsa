import { Hono } from "hono";
import type { Context } from "hono";
import { cors } from "hono/cors";
import { normalizeArabicForSearch } from "./arabic";
import { createGroundedAnswer, createHandoffAnswer } from "./answer";
import { assertBetaAccess } from "./auth";
import {
  parseAssistantFeedbackRequest,
  storeAssistantFeedback,
} from "./feedback";
import {
  assertAdminAccess,
  getAssistantObservabilitySummary,
  renderAssistantObservabilityDashboard,
  storeAssistantQueryEvent,
} from "./observability";
import { parseAssistantMessageRequest } from "./request";
import { debugRetrieveChunks, hydrateChunksByIds, retrieveChunks } from "./retrieval";
import { createGroundedAnswerResponse, createRetrievalOnlyResponse } from "./response";
import type { AssistantMessageRequest, AssistantMessageResponse, Env, RetrievedChunk } from "./types";

const app = new Hono<{ Bindings: Env }>();

app.use(
  "/api/assistant/*",
  cors({
    origin: "*",
    allowHeaders: ["content-type", "x-assistant-beta-token", "x-assistant-admin-token"],
    allowMethods: ["GET", "POST", "OPTIONS"],
    maxAge: 86400,
  }),
);

app.get("/health", (c) =>
  c.json({
    ok: true,
    service: "assistant",
  }),
);

app.post("/api/assistant/message", async (c) => {
  const access = assertBetaAccess(c.req.raw, c.env);
  if (!access.ok) {
    return c.json({ error: access.error }, access.status);
  }

  const startedAt = Date.now();
  let body: unknown;
  try {
    body = await c.req.json();
  } catch {
    return c.json({ error: "invalid_request" }, 400);
  }

  const request = parseAssistantMessageRequest(body);
  if (!request) {
    return c.json({ error: "invalid_request" }, 400);
  }

  const retrievalQuery = buildRetrievalQuery(request);
  const normalizedQuery = normalizeArabicForSearch(retrievalQuery);
  const retrievedChunks = await retrieveChunks(c.env, normalizedQuery);
  const chunks = request.follow_up
    ? mergeChunks(
      await hydrateChunksByIds(c.env, request.follow_up.previous_cited_chunk_ids),
      retrievedChunks,
    )
    : retrievedChunks;
  if (request.retrieval_only) {
    const response = createRetrievalOnlyResponse({
      conversationId: request.conversation_id,
      query: request.message,
      normalizedQuery,
      chunks,
    });

    return c.json(response);
  }

  const answerResult = await createGroundedAnswer(c.env, {
    query: request.message,
    chunks,
    followUp: request.follow_up,
  });
  const groundedAnswer = answerResult.ok ? answerResult.answer : createHandoffAnswer();

  const response = createGroundedAnswerResponse({
    conversationId: request.conversation_id,
    query: request.message,
    normalizedQuery,
    chunks,
    groundedAnswer,
    answerDebug: answerResult.debug,
  });

  await scheduleAssistantQueryEvent(c, {
    request,
    response,
    normalizedQuery,
    chunks,
    startedAt,
  });

  return c.json(response);
});

function buildRetrievalQuery(request: AssistantMessageRequest): string {
  if (!request.follow_up) {
    return request.message;
  }

  return [request.follow_up.previous_user_message, request.message].join("\n");
}

function mergeChunks(primary: RetrievedChunk[], secondary: RetrievedChunk[]): RetrievedChunk[] {
  const chunks: RetrievedChunk[] = [];
  const seen = new Set<string>();

  for (const chunk of [...primary, ...secondary]) {
    if (seen.has(chunk.chunk_id)) {
      continue;
    }
    seen.add(chunk.chunk_id);
    chunks.push(chunk);
  }

  return chunks;
}

type AssistantContext = Context<{ Bindings: Env }>;

async function scheduleAssistantQueryEvent(
  c: AssistantContext,
  input: {
    request: AssistantMessageRequest;
    response: AssistantMessageResponse;
    normalizedQuery: string;
    chunks: RetrievedChunk[];
    startedAt: number;
  },
): Promise<void> {
  const write = storeAssistantQueryEvent(c.env, input);
  try {
    c.executionCtx.waitUntil(write);
  } catch {
    await write;
  }
}

app.post("/api/assistant/feedback", async (c) => {
  const access = assertBetaAccess(c.req.raw, c.env);
  if (!access.ok) {
    return c.json({ error: access.error }, access.status);
  }

  let body: unknown;
  try {
    body = await c.req.json();
  } catch {
    return c.json({ error: "invalid_request" }, 400);
  }

  const request = parseAssistantFeedbackRequest(body);
  if (!request) {
    return c.json({ error: "invalid_request" }, 400);
  }

  const result = await storeAssistantFeedback(c.env, request);
  if (result === "missing_binding") {
    return c.json({ error: "feedback_not_configured" }, 500);
  }
  if (result === "write_failed") {
    return c.json({ error: "feedback_write_failed" }, 500);
  }

  return c.json({ ok: true });
});

app.get("/api/assistant/observability/summary", async (c) => {
  const access = assertAdminAccess(c.req.raw, c.env);
  if (!access.ok) {
    return c.json({ error: access.error }, access.status);
  }

  const summary = await getAssistantObservabilitySummary(
    c.env,
    c.req.query("range") ?? null,
  );
  if (!summary) {
    return c.json({ error: "observability_not_configured" }, 500);
  }

  return c.json(summary);
});

app.get("/admin/assistant/observability", async (c) => {
  const access = assertAdminAccess(c.req.raw, c.env);
  if (!access.ok) {
    return c.html("Missing or invalid assistant admin token.", access.status);
  }

  const summary = await getAssistantObservabilitySummary(
    c.env,
    c.req.query("range") ?? null,
  );
  if (!summary) {
    return c.html("Assistant observability is not configured.", 500);
  }

  return c.html(renderAssistantObservabilityDashboard(summary));
});

app.post("/debug/retrieval", async (c) => {
  const access = assertBetaAccess(c.req.raw, c.env);
  if (!access.ok) {
    return c.json({ error: access.error }, access.status);
  }

  let body: unknown;
  try {
    body = await c.req.json();
  } catch {
    return c.json({ error: "invalid_request" }, 400);
  }

  const request = parseAssistantMessageRequest(body);
  if (!request) {
    return c.json({ error: "invalid_request" }, 400);
  }

  const normalizedQuery = normalizeArabicForSearch(request.message);
  return c.json(await debugRetrieveChunks(c.env, normalizedQuery));
});

export default app;
