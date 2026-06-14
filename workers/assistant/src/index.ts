import { Hono } from "hono";
import { cors } from "hono/cors";
import { normalizeArabicForSearch } from "./arabic";
import { createGroundedAnswer, createHandoffAnswer } from "./answer";
import { assertBetaAccess } from "./auth";
import {
  parseAssistantFeedbackRequest,
  storeAssistantFeedback,
} from "./feedback";
import { parseAssistantMessageRequest } from "./request";
import { debugRetrieveChunks, retrieveChunks } from "./retrieval";
import { createGroundedAnswerResponse } from "./response";
import type { Env } from "./types";

const app = new Hono<{ Bindings: Env }>();

app.use(
  "/api/assistant/*",
  cors({
    origin: "*",
    allowHeaders: ["content-type", "x-assistant-beta-token"],
    allowMethods: ["POST", "OPTIONS"],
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
  const chunks = await retrieveChunks(c.env, normalizedQuery);
  const answerResult = await createGroundedAnswer(c.env, {
    query: request.message,
    chunks,
  });
  const groundedAnswer = answerResult.ok ? answerResult.answer : createHandoffAnswer();

  return c.json(
    createGroundedAnswerResponse({
      conversationId: request.conversation_id,
      query: request.message,
      normalizedQuery,
      chunks,
      groundedAnswer,
      answerDebug: answerResult.debug,
    }),
  );
});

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
