import { describe, expect, test } from "vitest";
import app from "../src/index";
import type { AssistantMessageResponse, Env, StoredChunk } from "../src/types";

function createEnv(chunks: StoredChunk[]): Env {
  return {
    BETA_ACCESS_TOKEN: "secret-token",
    RETRIEVAL_TOP_K: "3",
    ASSISTANT_CHUNKS: {
      get: async (key) => {
        if (key === "lexical:wa3zat") {
          return chunks;
        }

        return chunks.find((chunk) => chunk.chunk_id === key) ?? null;
      },
    },
  };
}

describe("assistant worker", () => {
  test("returns health status", async () => {
    const response = await app.request("/health", {}, createEnv([]));

    expect(response.status).toBe(200);
    await expect(response.json()).resolves.toEqual({
      ok: true,
      service: "assistant",
    });
  });

  test("requires beta token for message requests", async () => {
    const response = await app.request(
      "/api/assistant/message",
      {
        method: "POST",
        body: JSON.stringify({ message: "سلام" }),
      },
      createEnv([]),
    );

    expect(response.status).toBe(401);
    await expect(response.json()).resolves.toEqual({
      error: "invalid_beta_token",
    });
  });

  test("validates message request JSON", async () => {
    const response = await app.request(
      "/api/assistant/message",
      {
        method: "POST",
        headers: {
          "content-type": "application/json",
          "x-assistant-beta-token": "secret-token",
        },
        body: JSON.stringify({ message: "" }),
      },
      createEnv([]),
    );

    expect(response.status).toBe(400);
    await expect(response.json()).resolves.toEqual({
      error: "invalid_request",
    });
  });

  test("returns hydrated chunks in the final response shape", async () => {
    const response = await app.request(
      "/api/assistant/message",
      {
        method: "POST",
        headers: {
          "content-type": "application/json",
          "x-assistant-beta-token": "secret-token",
        },
        body: JSON.stringify({
          conversation_id: "conversation-1",
          message: "إيه معنى الطريق الداخلي؟",
          locale: "ar",
        }),
      },
      createEnv([
        {
          doc_id: "wa3zat:ElTariqElDa5ely",
          chunk_id: "wa3zat:ElTariqElDa5ely:0",
          title: "الطريق الداخلي",
          url: "https://madraset-elshamamsa.com/articles/wa3zat/ElTariqElDa5ely.php",
          text: "حلّ مشاكل الحياة بالنسبة للإنسان بيكون من الداخل.",
          search_text: "حل مشاكل الحياه بالنسبه للانسان بيكون من الداخل الطريق الداخلي",
          score: 0,
          content_type: "article",
          library: "وعظات",
          section: "الحاجة للدخول إلى الأعماق",
          language: "ar",
        },
      ]),
    );

    expect(response.status).toBe(200);
    const body = (await response.json()) as AssistantMessageResponse;
    expect(body.answer).toBe("");
    expect(body.citations).toHaveLength(1);
    expect(body.citations[0].snippet).toContain("حلّ مشاكل الحياة");
    expect(body.retrieved_chunks[0].text).toContain("حلّ مشاكل الحياة");
    expect(body.retrieved_chunks[0]).not.toHaveProperty("search_text");
    expect(body.debug?.normalized_query).toBe("ايه معني الطريق الداخلي");
    expect(body.debug?.retrieval_mode).toBe("controlled_hybrid");
  });

  test("returns protected retrieval debug counts", async () => {
    const response = await app.request(
      "/debug/retrieval",
      {
        method: "POST",
        headers: {
          "content-type": "application/json",
          "x-assistant-beta-token": "secret-token",
        },
        body: JSON.stringify({
          message: "إيه معنى الطريق الداخلي؟",
        }),
      },
      createEnv([
        {
          doc_id: "wa3zat:ElTariqElDa5ely",
          chunk_id: "wa3zat:ElTariqElDa5ely:0",
          title: "الطريق الداخلي",
          url: "https://madraset-elshamamsa.com/articles/wa3zat/ElTariqElDa5ely.php",
          text: "حلّ مشاكل الحياة بالنسبة للإنسان بيكون من الداخل.",
          search_text: "حل مشاكل الحياه بالنسبه للانسان بيكون من الداخل الطريق الداخلي",
          content_type: "article",
          library: "وعظات",
          section: "الحاجة للدخول إلى الأعماق",
          language: "ar",
        },
      ]),
    );

    expect(response.status).toBe(200);
    const body = await response.json();
    expect(body).toMatchObject({
      normalized_query: "ايه معني الطريق الداخلي",
      kv: {
        lexical_type: "array",
        lexical_count: 1,
        sample_key: "wa3zat:ElTariqElDa5ely:0",
        sample_type: "object",
      },
      lexical: {
        candidate_count: 1,
        top_ids: ["wa3zat:ElTariqElDa5ely:0"],
      },
      hydration: {
        hydrated_count: 1,
        missing_ids: [],
      },
    });
    expect(JSON.stringify(body)).not.toContain("حلّ مشاكل الحياة");
  });
});
