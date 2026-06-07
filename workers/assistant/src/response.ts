import type { AssistantMessageResponse, RetrievedChunk } from "./types";

type RetrievalOnlyResponseInput = {
  conversationId?: string;
  query: string;
  normalizedQuery: string;
  chunks: RetrievedChunk[];
};

export function createRetrievalOnlyResponse(
  input: RetrievalOnlyResponseInput,
): AssistantMessageResponse {
  return {
    message_id: crypto.randomUUID(),
    conversation_id: input.conversationId,
    answer: "",
    citations: input.chunks.map((chunk) => ({
      title: chunk.title,
      url: chunk.url,
      snippet: createSnippet(chunk.text),
    })),
    suggested_actions: uniqueByUrl(input.chunks).map((chunk) => ({
      type: "navigate_to_url",
      label: chunk.title,
      url: chunk.url,
    })),
    confidence: "retrieval_only",
    retrieved_chunks: input.chunks,
    debug: {
      query: input.query,
      normalized_query: input.normalizedQuery,
      retrieval_mode: "controlled_hybrid",
    },
  };
}

function createSnippet(text: string): string {
  return text.trim().slice(0, 280);
}

function uniqueByUrl(chunks: RetrievedChunk[]): RetrievedChunk[] {
  const seen = new Set<string>();
  const unique: RetrievedChunk[] = [];

  for (const chunk of chunks) {
    if (!seen.has(chunk.url)) {
      seen.add(chunk.url);
      unique.push(chunk);
    }
  }

  return unique;
}
