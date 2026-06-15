import { describe, expect, test } from "vitest";
import { retrieveChunks } from "../src/retrieval";
import type { Env, StoredChunk } from "../src/types";

const lookupChunks: Record<string, StoredChunk> = {
  "wa3zat:ElTariqElDa5ely:0": {
    doc_id: "wa3zat:ElTariqElDa5ely",
    chunk_id: "wa3zat:ElTariqElDa5ely:0",
    title: "الطريق الداخلي",
    url: "https://madraset-elshamamsa.com/articles/wa3zat/ElTariqElDa5ely.php",
    text: "حلّ مشاكل الحياة بالنسبة للإنسان بيكون من الداخل.",
    search_text: "الطريق الداخلي حل مشاكل الحياه بالنسبه للانسان بيكون من الداخل",
    content_type: "article",
    library: "وعظات",
    section: "الحاجة للدخول إلى الأعماق",
    language: "ar",
  },
  "wa3zat:Ef5arestia:0": {
    doc_id: "wa3zat:Ef5arestia",
    chunk_id: "wa3zat:Ef5arestia:0",
    title: "الإفخارستيا في مزمور 111",
    url: "https://madraset-elshamamsa.com/articles/wa3zat/Ef5arestia.php",
    text: "الإفخارستيا هي ذبيحة شكر وذكرى خلاص المسيح.",
    search_text: "الافخارستيا هي ذبيحه شكر وذكري خلاص المسيح",
    content_type: "article",
    library: "وعظات",
    section: "المحتوى",
    language: "ar",
  },
};

type KvCall = {
  key: string;
  options: unknown;
};

function createEnv(kvCalls: KvCall[] = []): Env {
  return {
    RETRIEVAL_TOP_K: "2",
    RETRIEVAL_CANDIDATE_K: "10",
    ASSISTANT_EMBEDDING_MODEL: "@cf/test/embed",
    ASSISTANT_AI: {
      run: async () => ({
        data: [[0.1, 0.2, 0.3]],
      }),
    },
    ASSISTANT_VECTORIZE: {
      query: async () => ({
        matches: [
          {
            id: "wa3zat:Ef5arestia:0",
            score: 0.91,
          },
        ],
      }),
    },
    ASSISTANT_CHUNKS: {
      get: async (key, options) => {
        kvCalls.push({ key, options });
        if (key === "lexical:wa3zat") {
          return [lookupChunks["wa3zat:ElTariqElDa5ely:0"]];
        }

        return lookupChunks[key] ?? null;
      },
    },
  };
}

describe("retrieveChunks", () => {
  test("fuses vector and lexical candidates by stable chunk_id and hydrates original text", async () => {
    const kvCalls: KvCall[] = [];
    const chunks = await retrieveChunks(createEnv(kvCalls), "الطريق الداخلي");

    expect(chunks.map((chunk) => chunk.chunk_id)).toEqual([
      "wa3zat:ElTariqElDa5ely:0",
      "wa3zat:Ef5arestia:0",
    ]);
    expect(chunks[0]).toMatchObject({
      doc_id: "wa3zat:ElTariqElDa5ely",
      title: "الطريق الداخلي",
      text: "حلّ مشاكل الحياة بالنسبة للإنسان بيكون من الداخل.",
    });
    expect(chunks[1]).toMatchObject({
      doc_id: "wa3zat:Ef5arestia",
      title: "الإفخارستيا في مزمور 111",
      text: "الإفخارستيا هي ذبيحة شكر وذكرى خلاص المسيح.",
    });
    expect(chunks[0]).not.toHaveProperty("search_text");
    expect(kvCalls).toContainEqual({
      key: "lexical:wa3zat",
      options: { type: "json" },
    });
    expect(kvCalls).toContainEqual({
      key: "wa3zat:Ef5arestia:0",
      options: { type: "json" },
    });
  });

  test("keeps a lexical fallback when vector bindings are unavailable", async () => {
    const env = createEnv();
    delete env.ASSISTANT_AI;
    delete env.ASSISTANT_VECTORIZE;

    const chunks = await retrieveChunks(env, "الطريق الداخلي");

    expect(chunks).toHaveLength(1);
    expect(chunks[0]).toMatchObject({
      chunk_id: "wa3zat:ElTariqElDa5ely:0",
      text: "حلّ مشاكل الحياة بالنسبة للإنسان بيكون من الداخل.",
      score: expect.any(Number),
    });
  });

  test("loads only routed domain lexical shards", async () => {
    const kvCalls: KvCall[] = [];
    const chunks = await retrieveChunks(
      {
        RETRIEVAL_TOP_K: "2",
        RETRIEVAL_CANDIDATE_K: "10",
        ASSISTANT_LEXICAL_KEYS: "lexical:domain",
        ASSISTANT_CHUNKS: {
          get: async (key, options) => {
            kvCalls.push({ key, options });
            if (key === "lexical:domain:ta3lim") {
              return [lookupChunks["wa3zat:Ef5arestia:0"]];
            }
            if (key === "lexical:domain:bible") {
              return [
                {
                  doc_id: "bible-summary:Genesis",
                  chunk_id: "bible-summary:Genesis:0",
                  title: "Genesis",
                  url: "https://madraset-elshamamsa.com/articles/Ketab/Genesis.php",
                  content_type: "bible_summary",
                  library: "Bible Summary",
                  section: "Creation",
                  language: "en",
                  semanticDomain: "bible",
                  facets: ["bible", "book"],
                  summary: "creation covenant genesis summary",
                  keywords: ["genesis", "covenant"],
                },
              ];
            }

            if (key === "bible-summary:Genesis:0") {
              return {
                doc_id: "bible-summary:Genesis",
                chunk_id: "bible-summary:Genesis:0",
                title: "Genesis",
                url: "https://madraset-elshamamsa.com/articles/Ketab/Genesis.php",
                text: "Creation and covenant summary text.",
                search_text: "creation covenant genesis summary",
                content_type: "bible_summary",
                library: "Bible Summary",
                section: "Creation",
                language: "en",
              };
            }

            return lookupChunks[key] ?? null;
          },
        },
      },
      "genesis covenant",
    );

    expect(chunks.map((chunk) => chunk.chunk_id)).toEqual([
      "bible-summary:Genesis:0",
    ]);
    expect(chunks[0]).not.toHaveProperty("search_text");
    expect(kvCalls.map((call) => call.key)).toContain("lexical:domain:bible");
    expect(kvCalls.map((call) => call.key)).not.toContain("lexical:domain:al7an");
  });

  test("filters vector search by routed semantic domains", async () => {
    const queryOptions: unknown[] = [];
    await retrieveChunks(
      {
        RETRIEVAL_TOP_K: "1",
        RETRIEVAL_CANDIDATE_K: "10",
        ASSISTANT_EMBEDDING_MODEL: "@cf/test/embed",
        ASSISTANT_AI: {
          run: async () => ({
            data: [[0.1, 0.2, 0.3]],
          }),
        },
        ASSISTANT_VECTORIZE: {
          query: async (_vector, options) => {
            queryOptions.push(options);
            return { matches: [] };
          },
        },
        ASSISTANT_CHUNKS: {
          get: async () => null,
        },
      },
      "genesis covenant",
    );

    expect(queryOptions[0]).toMatchObject({
      filter: { semanticDomain: { $in: ["bible"] } },
    });
  });

  test("matches Arabic title tokens with leading article variants", async () => {
    const chunks = await retrieveChunks(
      {
        RETRIEVAL_TOP_K: "1",
        RETRIEVAL_CANDIDATE_K: "10",
        ASSISTANT_LEXICAL_KEYS: "lexical:domain",
        ASSISTANT_EMBEDDING_MODEL: "@cf/test/embed",
        ASSISTANT_AI: {
          run: async () => ({
            data: [[0.1, 0.2, 0.3]],
          }),
        },
        ASSISTANT_VECTORIZE: {
          query: async () => ({
            matches: [
              {
                id: "bible-summary:Acts:0",
                score: 0.99,
              },
            ],
          }),
        },
        ASSISTANT_CHUNKS: {
          get: async (key) => {
            if (key === "lexical:domain:bible") {
              return [
                {
                  doc_id: "bible-summary:Deuteronomy",
                  chunk_id: "bible-summary:Deuteronomy:0",
                  title: "تثنية",
                  url: "https://madraset-elshamamsa.com/articles/Ketab/Deuteronomy.php",
                  content_type: "bible_summary",
                  library: "ملخص الكتاب المقدس",
                  section: "تثنية",
                  language: "ar",
                  semanticDomain: "bible",
                  facets: ["bible"],
                  summary: "الوصية والعهد قبل دخول ارض الموعد",
                  keywords: ["سفر التثنية"],
                },
              ];
            }

            if (key === "bible-summary:Deuteronomy:0") {
              return {
                doc_id: "bible-summary:Deuteronomy",
                chunk_id: "bible-summary:Deuteronomy:0",
                title: "تثنية",
                url: "https://madraset-elshamamsa.com/articles/Ketab/Deuteronomy.php",
                text: "ملخص سفر التثنية.",
                search_text: "تثنيه الوصيه العهد",
                content_type: "bible_summary",
                library: "ملخص الكتاب المقدس",
                section: "تثنية",
                language: "ar",
              };
            }

            if (key === "bible-summary:Acts:0") {
              return {
                doc_id: "bible-summary:Acts",
                chunk_id: "bible-summary:Acts:0",
                title: "أعمال الرسل",
                url: "https://madraset-elshamamsa.com/articles/Ketab/Acts.php",
                text: "ملخص سفر اعمال الرسل.",
                search_text: "اعمال الرسل",
                content_type: "bible_summary",
                library: "ملخص الكتاب المقدس",
                section: "أعمال الرسل",
                language: "ar",
              };
            }

            return null;
          },
        },
      },
      "ما فكرة سفر التثنية عن الوصية والعهد؟",
    );

    expect(chunks.map((chunk) => chunk.chunk_id)).toEqual([
      "bible-summary:Deuteronomy:0",
    ]);
  });

  test("prioritizes lexical title matches over vector-only related chunks", async () => {
    const env: Env = {
      RETRIEVAL_TOP_K: "2",
      RETRIEVAL_CANDIDATE_K: "10",
      ASSISTANT_EMBEDDING_MODEL: "@cf/test/embed",
      ASSISTANT_AI: {
        run: async () => ({
          data: [[0.1, 0.2, 0.3]],
        }),
      },
      ASSISTANT_VECTORIZE: {
        query: async () => ({
          matches: [
            {
              id: "wa3zat:ElTariqElDa5ely:11",
              score: 0.99,
            },
            {
              id: "wa3zat:ElTariqElDa5ely:0",
              score: 0.5,
            },
          ],
        }),
      },
      ASSISTANT_CHUNKS: {
        get: async (key) => {
          if (key === "lexical:wa3zat") {
            return [
              lookupChunks["wa3zat:ElTariqElDa5ely:0"],
              {
                ...lookupChunks["wa3zat:ElTariqElDa5ely:0"],
                chunk_id: "wa3zat:ElTariqElDa5ely:11",
                section: "التوبة",
                search_text: "التوبه الميطانيا تغيير الذهن",
              },
            ];
          }

          if (key === "wa3zat:ElTariqElDa5ely:11") {
            return {
              ...lookupChunks["wa3zat:ElTariqElDa5ely:0"],
              chunk_id: "wa3zat:ElTariqElDa5ely:11",
              section: "التوبة",
            };
          }

          return lookupChunks[key] ?? null;
        },
      },
    };

    const chunks = await retrieveChunks(env, "الطريق الداخلي");

    expect(chunks.map((chunk) => chunk.chunk_id)).toEqual([
      "wa3zat:ElTariqElDa5ely:0",
      "wa3zat:ElTariqElDa5ely:11",
    ]);
  });

  test("ranks the intro chunk first for broad title queries", async () => {
    const env = createLexicalOnlyEnv([
      {
        doc_id: "doc:internal-path",
        chunk_id: "doc:internal-path:11",
        title: "internal path",
        url: "https://example.test/internal-path",
        text: "Repentance changes the internal path by returning the heart to God.",
        search_text: "repentance internal path internal heart path change",
        section: "repentance",
        language: "en",
      },
      {
        doc_id: "doc:internal-path",
        chunk_id: "doc:internal-path:0",
        title: "internal path",
        url: "https://example.test/internal-path",
        text: "The internal path starts with the heart, not only external behavior.",
        search_text: "internal path heart external behavior",
        section: "intro",
        language: "en",
      },
    ]);

    const chunks = await retrieveChunks(env, "internal path");

    expect(chunks.map((chunk) => chunk.chunk_id)).toEqual([
      "doc:internal-path:0",
      "doc:internal-path:11",
    ]);
  });

  test("keeps the specific section first when the query names that section", async () => {
    const env = createLexicalOnlyEnv([
      {
        doc_id: "doc:internal-path",
        chunk_id: "doc:internal-path:0",
        title: "internal path",
        url: "https://example.test/internal-path",
        text: "The internal path starts with the heart, not only external behavior.",
        search_text: "internal path heart external behavior",
        section: "intro",
        language: "en",
      },
      {
        doc_id: "doc:internal-path",
        chunk_id: "doc:internal-path:11",
        title: "internal path",
        url: "https://example.test/internal-path",
        text: "Repentance changes the internal path by returning the heart to God.",
        search_text: "repentance internal path internal heart path change",
        section: "repentance",
        language: "en",
      },
    ]);

    const chunks = await retrieveChunks(env, "repentance internal path");

    expect(chunks.map((chunk) => chunk.chunk_id)).toEqual([
      "doc:internal-path:11",
      "doc:internal-path:0",
    ]);
  });

  test("matches lexical metadata when body text does not contain the query", async () => {
    const env = createLexicalOnlyEnv([
      {
        doc_id: "wa3zat:NativityLight",
        chunk_id: "wa3zat:NativityLight:0",
        title: "نور تجسده الطاهر",
        url: "https://madraset-elshamamsa.com/articles/wa3zat/NativityLight.php",
        text: "Body text about incarnation without repeating the metadata term.",
        search_text: "body text about incarnation without repeating the metadata term",
        section: "intro",
        language: "en",
        categories: ["الميلاد"],
        keywords: ["عيد الميلاد"],
        authors: ["أبونا اختبار"],
        summary: "وعظة عن سر التجسد",
      },
    ]);

    const chunks = await retrieveChunks(env, "الميلاد");

    expect(chunks.map((chunk) => chunk.chunk_id)).toEqual([
      "wa3zat:NativityLight:0",
    ]);
    expect(chunks[0]).not.toHaveProperty("search_text");
  });
});

function createLexicalOnlyEnv(chunks: StoredChunk[]): Env {
  return {
    RETRIEVAL_TOP_K: "2",
    RETRIEVAL_CANDIDATE_K: "10",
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
