import type { AssistantAnswerDebug, AssistantMessageResponse, RetrievedChunk } from "./types";
import type { ValidatedGroundedAnswer } from "./answer";

type RetrievalOnlyResponseInput = {
  conversationId?: string;
  query: string;
  normalizedQuery: string;
  chunks: RetrievedChunk[];
  answerDebug?: AssistantAnswerDebug;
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
      answer: input.answerDebug,
    },
  };
}

export function createGroundedAnswerResponse(
  input: RetrievalOnlyResponseInput & {
    groundedAnswer: ValidatedGroundedAnswer;
  },
): AssistantMessageResponse {
  return {
    message_id: crypto.randomUUID(),
    conversation_id: input.conversationId,
    answer: input.groundedAnswer.answer,
    citations: uniqueCitationsByUrl(input.groundedAnswer.citations),
    suggested_actions: uniqueByUrl(
      input.chunks.filter((chunk) =>
        input.groundedAnswer.cited_chunk_ids.includes(chunk.chunk_id),
      ),
    ).map((chunk) => ({
      type: "navigate_to_url",
      label: chunk.title,
      url: chunk.url,
    })),
    confidence: input.groundedAnswer.confidence,
    retrieved_chunks: input.chunks,
    debug: {
      query: input.query,
      normalized_query: input.normalizedQuery,
      retrieval_mode: "controlled_hybrid",
      answer: input.answerDebug,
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

function uniqueCitationsByUrl(
  citations: ValidatedGroundedAnswer["citations"],
): ValidatedGroundedAnswer["citations"] {
  const seen = new Set<string>();
  const unique: ValidatedGroundedAnswer["citations"] = [];

  for (const citation of citations) {
    if (!seen.has(citation.url)) {
      seen.add(citation.url);
      unique.push(citation);
    }
  }

  return unique;
}
