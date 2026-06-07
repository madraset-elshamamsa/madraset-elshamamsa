import { describe, expect, test } from "vitest";
import { createRetrievalOnlyResponse } from "../src/response";

describe("createRetrievalOnlyResponse", () => {
  test("returns raw retrieved chunks inside the stable assistant envelope", () => {
    const response = createRetrievalOnlyResponse({
      conversationId: "conversation-1",
      query: "ما معنى الطريق الداخلي؟",
      normalizedQuery: "ما معني الطريق الداخلي",
      chunks: [
        {
          doc_id: "wa3zat:ElTariqElDa5ely",
          chunk_id: "wa3zat:ElTariqElDa5ely:0",
          title: "الطريق الداخلي",
          url: "https://madraset-elshamamsa.com/articles/wa3zat/ElTariqElDa5ely.php",
          text: "## الحاجة للدخول إلى الأعماق\n\nحلّ مشاكل الحياة من الداخل.",
          score: 0.82,
          content_type: "article",
          library: "وعظات",
          section: "الحاجة للدخول إلى الأعماق",
          language: "ar",
        },
      ],
    });

    expect(response.answer).toBe("");
    expect(response.confidence).toBe("retrieval_only");
    expect(response.citations).toEqual([
      {
        title: "الطريق الداخلي",
        url: "https://madraset-elshamamsa.com/articles/wa3zat/ElTariqElDa5ely.php",
        snippet: "## الحاجة للدخول إلى الأعماق\n\nحلّ مشاكل الحياة من الداخل.",
      },
    ]);
    expect(response.retrieved_chunks[0]).not.toHaveProperty("search_text");
    expect(response.debug).toMatchObject({
      normalized_query: "ما معني الطريق الداخلي",
      retrieval_mode: "controlled_hybrid",
    });
  });
});
