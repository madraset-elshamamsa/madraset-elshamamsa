import { Hono } from "hono";
import { normalizeArabicForSearch } from "./arabic";
import { assertBetaAccess } from "./auth";
import { parseAssistantMessageRequest } from "./request";
import { debugRetrieveChunks, retrieveChunks } from "./retrieval";
import { createRetrievalOnlyResponse } from "./response";
import type { Env } from "./types";

const app = new Hono<{ Bindings: Env }>();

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

  return c.json(
    createRetrievalOnlyResponse({
      conversationId: request.conversation_id,
      query: request.message,
      normalizedQuery,
      chunks,
    }),
  );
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
