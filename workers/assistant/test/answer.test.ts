import { describe, expect, test } from "vitest";
import {
  createGroundedAnswer,
  hasStrongRetrieval,
  validateModelAnswer,
} from "../src/answer";
import type { Env, RetrievedChunk } from "../src/types";

const chunks: RetrievedChunk[] = [
  {
    doc_id: "doc:internal-path",
    chunk_id: "doc:internal-path:0",
    title: "Internal Path",
    url: "https://example.test/internal-path",
    text: "The source says the internal path starts from the heart.",
    score: 0.82,
    content_type: "article",
    section: "Intro",
    language: "en",
  },
  {
    doc_id: "doc:repentance",
    chunk_id: "doc:repentance:2",
    title: "Repentance",
    url: "https://example.test/repentance",
    text: "Repentance is described as returning the heart to God.",
    score: 0.66,
    content_type: "article",
    section: "Meaning",
    language: "en",
  },
];

describe("hasStrongRetrieval", () => {
  test("requires at least one retrieved chunk with enough text", () => {
    expect(hasStrongRetrieval([])).toBe(false);
    expect(
      hasStrongRetrieval([
        {
          ...chunks[0],
          text: "Too short",
        },
      ]),
    ).toBe(false);
    expect(hasStrongRetrieval(chunks)).toBe(true);
  });
});

describe("validateModelAnswer", () => {
  test("keeps only citations that map to retrieved chunks", () => {
    const answer = validateModelAnswer(
      {
        answer: "The internal path starts from the heart.",
        cited_chunk_ids: ["doc:internal-path:0", "doc:missing:9"],
        confidence: "high",
      },
      chunks,
    );

    expect(answer).toEqual({
      answer: "The internal path starts from the heart.",
      confidence: "high",
      citations: [
        {
          title: "Internal Path",
          url: "https://example.test/internal-path",
          snippet: "The source says the internal path starts from the heart.",
        },
      ],
      cited_chunk_ids: ["doc:internal-path:0"],
    });
  });

  test("returns null when the model does not cite retrieved chunks", () => {
    expect(
      validateModelAnswer(
        {
          answer: "Unsupported answer.",
          cited_chunk_ids: ["doc:missing:9"],
          confidence: "medium",
        },
        chunks,
      ),
    ).toBeNull();
  });
});

describe("createGroundedAnswer", () => {
  test("calls an OpenAI-compatible model with retrieved text and parses grounded JSON", async () => {
    const requests: Record<string, unknown>[] = [];
    const env: Env = {
      ASSISTANT_CHAT_MODEL: "google/gemini-flash-lite-test",
      ASSISTANT_LLM_API_KEY: "test-key",
      ASSISTANT_LLM_BASE_URL: "https://llm.example.test/v1",
      ASSISTANT_LLM_FETCH: async (_url, init) => {
        requests.push(JSON.parse(String(init?.body)));
        return new Response(
          JSON.stringify({
            choices: [
              {
                message: {
                  content: JSON.stringify({
                    answer: "The internal path starts from the heart.",
                    confidence: "high",
                    cited_chunk_ids: ["doc:internal-path:0"],
                  }),
                },
              },
            ],
          }),
          { status: 200 },
        );
      },
    };

    const result = await createGroundedAnswer(env, {
      query: "What is the internal path?",
      chunks,
    });

    expect(result).toMatchObject({
      ok: true,
      answer: {
        answer: "The internal path starts from the heart.",
        confidence: "high",
        cited_chunk_ids: ["doc:internal-path:0"],
      },
      debug: {
        mode: "grounded",
      },
    });
    expect(JSON.stringify(requests[0])).toContain(
      "The source says the internal path starts from the heart.",
    );
    expect(requests[0].temperature).toBe(0);
    expect(JSON.stringify(requests[0])).toContain("cited_chunk_ids");
    expect(JSON.stringify(requests[0])).not.toContain('"citations"');
    expect(JSON.stringify(requests[0])).not.toContain("search_text");
  });

  test("retries once when the model returns invalid JSON and keeps the second valid answer", async () => {
    let calls = 0;
    const result = await createGroundedAnswer(
      {
        ASSISTANT_CHAT_MODEL: "test/model",
        ASSISTANT_LLM_API_KEY: "test-key",
        ASSISTANT_LLM_FETCH: async () => {
          calls += 1;
          return new Response(
            JSON.stringify({
              choices: [
                {
                  message: {
                    content:
                      calls === 1
                        ? "not json"
                        : JSON.stringify({
                          answer: "The internal path starts from the heart.",
                          confidence: "high",
                          cited_chunk_ids: ["doc:internal-path:0"],
                        }),
                  },
                },
              ],
            }),
            { status: 200 },
          );
        },
      },
      {
        query: "Question?",
        chunks,
      },
    );

    expect(calls).toBe(2);
    expect(result).toMatchObject({
      ok: true,
      answer: {
        answer: "The internal path starts from the heart.",
        cited_chunk_ids: ["doc:internal-path:0"],
      },
      debug: {
        mode: "grounded",
        attempts: 2,
      },
    });
  });

  test("returns invalid_json after one failed retry", async () => {
    let calls = 0;
    const result = await createGroundedAnswer(
      {
        ASSISTANT_CHAT_MODEL: "test/model",
        ASSISTANT_LLM_API_KEY: "test-key",
        ASSISTANT_LLM_FETCH: async () => {
          calls += 1;
          return new Response(
            JSON.stringify({
              choices: [{ message: { content: "not json" } }],
            }),
            { status: 200 },
          );
        },
      },
      {
        query: "Question?",
        chunks,
      },
    );

    expect(calls).toBe(2);
    expect(result).toMatchObject({
      ok: false,
      reason: "invalid_json",
      debug: {
        mode: "handoff",
        reason: "invalid_json",
        attempts: 2,
      },
    });
  });

  test("returns weak_retrieval when no retrieved chunk is usable", async () => {
    const result = await createGroundedAnswer(
      {
        ASSISTANT_CHAT_MODEL: "test/model",
        ASSISTANT_LLM_API_KEY: "test-key",
      },
      {
        query: "Question?",
        chunks: [],
      },
    );

    expect(result).toMatchObject({
      ok: false,
      reason: "weak_retrieval",
      debug: {
        mode: "handoff",
        reason: "weak_retrieval",
      },
    });
  });

  test("returns missing_config before calling the model when API config is incomplete", async () => {
    let called = false;
    const result = await createGroundedAnswer(
      {
        ASSISTANT_CHAT_MODEL: "test/model",
        ASSISTANT_LLM_FETCH: async () => {
          called = true;
          return new Response("{}", { status: 200 });
        },
      },
      {
        query: "Question?",
        chunks,
      },
    );

    expect(result).toMatchObject({
      ok: false,
      reason: "missing_config",
      debug: {
        mode: "handoff",
        reason: "missing_config",
      },
    });
    expect(called).toBe(false);
  });

  test("returns llm_http_error when the model endpoint rejects the request", async () => {
    const result = await createGroundedAnswer(
      {
        ASSISTANT_CHAT_MODEL: "test/model",
        ASSISTANT_LLM_API_KEY: "test-key",
        ASSISTANT_LLM_FETCH: async () => new Response("rate limited", { status: 429 }),
      },
      {
        query: "Question?",
        chunks,
      },
    );

    expect(result).toMatchObject({
      ok: false,
      reason: "llm_http_error",
      status: 429,
      debug: {
        mode: "handoff",
        reason: "llm_http_error",
        status: 429,
      },
    });
  });

  test("returns invalid_json when model content is not parseable JSON", async () => {
    const result = await createGroundedAnswer(
      {
        ASSISTANT_CHAT_MODEL: "test/model",
        ASSISTANT_LLM_API_KEY: "test-key",
        ASSISTANT_LLM_FETCH: async () =>
          new Response(
            JSON.stringify({
              choices: [{ message: { content: "not json" } }],
            }),
            { status: 200 },
          ),
      },
      {
        query: "Question?",
        chunks,
      },
    );

    expect(result).toMatchObject({
      ok: false,
      reason: "invalid_json",
      debug: {
        mode: "handoff",
        reason: "invalid_json",
      },
    });
  });

  test("returns no_valid_citations when model cites chunks that were not retrieved", async () => {
    const result = await createGroundedAnswer(
      {
        ASSISTANT_CHAT_MODEL: "test/model",
        ASSISTANT_LLM_API_KEY: "test-key",
        ASSISTANT_LLM_FETCH: async () =>
          new Response(
            JSON.stringify({
              choices: [
                {
                  message: {
                    content: JSON.stringify({
                      answer: "Unsupported answer.",
                      confidence: "medium",
                      cited_chunk_ids: ["missing"],
                    }),
                  },
                },
              ],
            }),
            { status: 200 },
          ),
      },
      {
        query: "Question?",
        chunks,
      },
    );

    expect(result).toMatchObject({
      ok: false,
      reason: "no_valid_citations",
      debug: {
        mode: "handoff",
        reason: "no_valid_citations",
      },
    });
  });
});
