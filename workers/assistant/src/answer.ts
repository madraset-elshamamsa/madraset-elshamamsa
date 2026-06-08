import type {
  AssistantAnswerDebug,
  AssistantAnswerFailureReason,
  Citation,
  Confidence,
  Env,
  RetrievedChunk,
} from "./types";

const DEFAULT_LLM_BASE_URL = "https://openrouter.ai/api/v1";
const DEFAULT_CONFIDENCE: Confidence = "medium";
const MIN_CHUNK_TEXT_LENGTH = 40;
const MAX_MODEL_ATTEMPTS = 2;
const HANDOFF_MESSAGE =
  "مش لاقي في المصادر المتاحة إجابة مؤكدة على السؤال ده. الأفضل تراجع صفحة المصدر أو تسأل خادم مختص عشان المعلومة تكون دقيقة.";

type GroundedAnswerInput = {
  query: string;
  chunks: RetrievedChunk[];
};

type ModelAnswer = {
  answer?: unknown;
  cited_chunk_ids?: unknown;
  confidence?: unknown;
};

export type ValidatedGroundedAnswer = {
  answer: string;
  citations: Citation[];
  cited_chunk_ids: string[];
  confidence: Confidence;
};

export type GroundedAnswerResult =
  | {
    ok: true;
    answer: ValidatedGroundedAnswer;
    debug: AssistantAnswerDebug;
  }
  | {
    ok: false;
    reason: AssistantAnswerFailureReason;
    status?: number;
    debug: AssistantAnswerDebug;
  };

export function hasStrongRetrieval(chunks: RetrievedChunk[]): boolean {
  return chunks.some((chunk) => chunk.text.trim().length >= MIN_CHUNK_TEXT_LENGTH);
}

export async function createGroundedAnswer(
  env: Env,
  input: GroundedAnswerInput,
): Promise<GroundedAnswerResult> {
  if (!hasStrongRetrieval(input.chunks)) {
    return failure("weak_retrieval");
  }

  const apiKey = env.ASSISTANT_LLM_API_KEY ?? env.OPENROUTER_API_KEY;
  const model = env.ASSISTANT_CHAT_MODEL;
  if (!apiKey || !model) {
    return failure("missing_config");
  }

  const baseUrl = (env.ASSISTANT_LLM_BASE_URL ?? DEFAULT_LLM_BASE_URL).replace(/\/$/, "");
  const llmFetch = env.ASSISTANT_LLM_FETCH ?? fetch;

  for (let attempt = 1; attempt <= MAX_MODEL_ATTEMPTS; attempt += 1) {
    let response: Response;
    try {
      response = await llmFetch(`${baseUrl}/chat/completions`, {
        method: "POST",
        headers: {
          authorization: `Bearer ${apiKey}`,
          "content-type": "application/json",
        },
        body: JSON.stringify(createChatCompletionRequest(env, model, input, attempt > 1)),
      });
    } catch {
      return failure("llm_fetch_error", undefined, attempt);
    }

    if (!response.ok) {
      return failure("llm_http_error", response.status, attempt);
    }

    const payload = await readJsonPayload(response);
    if (!payload) {
      return failure("empty_content", undefined, attempt);
    }

    const content = extractMessageContent(payload);
    if (!content) {
      return failure("empty_content", undefined, attempt);
    }

    const parsed = parseModelAnswer(content);
    if (!parsed) {
      if (attempt < MAX_MODEL_ATTEMPTS) {
        continue;
      }
      return failure("invalid_json", undefined, attempt);
    }

    const answer = validateModelAnswer(parsed, input.chunks);
    if (!answer) {
      return failure("no_valid_citations", undefined, attempt);
    }

    return {
      ok: true,
      answer,
      debug: {
        mode: "grounded",
        ...(attempt > 1 ? { attempts: attempt } : {}),
      },
    };
  }

  return failure("invalid_json", undefined, MAX_MODEL_ATTEMPTS);
}

export function createHandoffAnswer(): ValidatedGroundedAnswer {
  return {
    answer: HANDOFF_MESSAGE,
    citations: [],
    cited_chunk_ids: [],
    confidence: "low",
  };
}

export function validateModelAnswer(
  modelAnswer: ModelAnswer | null,
  chunks: RetrievedChunk[],
): ValidatedGroundedAnswer | null {
  if (!modelAnswer || typeof modelAnswer.answer !== "string") {
    return null;
  }

  const answer = modelAnswer.answer.trim();
  if (!answer) {
    return null;
  }

  const chunksById = new Map(chunks.map((chunk) => [chunk.chunk_id, chunk]));
  const citedChunkIdCandidates = Array.isArray(modelAnswer.cited_chunk_ids)
    ? modelAnswer.cited_chunk_ids
    : [];
  const validatedCitations: Citation[] = [];
  const citedChunkIds: string[] = [];
  const seen = new Set<string>();

  for (const citedChunkId of citedChunkIdCandidates) {
    const chunkId = asString(citedChunkId);
    if (!chunkId || seen.has(chunkId)) {
      continue;
    }

    const chunk = chunksById.get(chunkId);
    if (!chunk) {
      continue;
    }

    seen.add(chunkId);
    citedChunkIds.push(chunkId);
    validatedCitations.push({
      title: chunk.title,
      url: chunk.url,
      snippet: createSnippet(chunk.text),
    });
  }

  if (!validatedCitations.length) {
    return null;
  }

  return {
    answer,
    citations: validatedCitations,
    cited_chunk_ids: citedChunkIds,
    confidence: parseConfidence(modelAnswer.confidence),
  };
}

function createChatCompletionRequest(
  env: Env,
  model: string,
  input: GroundedAnswerInput,
  isRetry = false,
): Record<string, unknown> {
  const request: Record<string, unknown> = {
    model,
    messages: [
      {
        role: "system",
        content: createSystemPrompt(isRetry),
      },
      {
        role: "user",
        content: JSON.stringify({
          question: input.query,
          chunks: input.chunks.map((chunk) => ({
            chunk_id: chunk.chunk_id,
            title: chunk.title,
            url: chunk.url,
            section: chunk.section,
            content_type: chunk.content_type,
            text: chunk.text,
          })),
        }),
      },
    ],
    temperature: 0,
    max_tokens: 700,
    response_format: {
      type: "json_schema",
      json_schema: {
        name: "grounded_assistant_answer",
        strict: true,
        schema: {
          type: "object",
          additionalProperties: false,
          required: ["answer", "confidence", "cited_chunk_ids"],
          properties: {
            answer: { type: "string" },
            confidence: { type: "string", enum: ["low", "medium", "high"] },
            cited_chunk_ids: {
              type: "array",
              items: {
                type: "string",
              },
            },
          },
        },
      },
    },
  };

  if (env.ASSISTANT_LLM_PROVIDER_SORT) {
    request.provider = { sort: env.ASSISTANT_LLM_PROVIDER_SORT };
  }

  return request;
}

function createSystemPrompt(isRetry: boolean): string {
  const lines = [
    "You are the private beta assistant for madraset-elshamamsa.com.",
    "Answer only from the provided chunks. If the chunks do not explicitly support the answer, return the handoff message instead of using general knowledge.",
    "For religious and liturgical questions about rites, fast dates, hymn timing, sacramental details, or church practice, refusal is better than speculation unless the provided chunks explicitly answer the question.",
    "Preserve Coptic terms, hymn titles, and transliterated text exactly as they appear in the source.",
    "Voice and tone contract: answer in Egyptian Arabic, friendly and respectful, concise and conversational, not overly formal MSA unless quoting sources, and do not invent slang.",
    "Return cited_chunk_ids only. Do not return citation objects, titles, URLs, snippets, markdown, or prose outside the JSON object.",
    "Every cited_chunk_ids value must exactly match a chunk_id from the provided chunks and must directly support the answer.",
    `Handoff message: ${HANDOFF_MESSAGE}`,
    "Return only JSON matching the requested schema.",
  ];

  if (isRetry) {
    lines.push(
      "Previous output was not valid parseable JSON. Repair the response by returning exactly one JSON object matching the schema.",
    );
  }

  return lines.join("\n");
}

async function readJsonPayload(response: Response): Promise<Record<string, unknown> | null> {
  try {
    return asRecord(await response.json());
  } catch {
    return null;
  }
}

function extractMessageContent(payload: Record<string, unknown> | null): string | null {
  const choices = payload?.choices;
  if (!Array.isArray(choices)) {
    return null;
  }

  const message = asRecord(asRecord(choices[0])?.message);
  return asString(message?.content);
}

function parseModelAnswer(content: string): ModelAnswer | null {
  const trimmed = content.trim();
  const json = trimmed.startsWith("```")
    ? trimmed.replace(/^```(?:json)?\s*/i, "").replace(/\s*```$/, "")
    : trimmed;

  try {
    return asRecord(JSON.parse(json)) as ModelAnswer | null;
  } catch {
    return null;
  }
}

function parseConfidence(value: unknown): Confidence {
  return value === "low" || value === "medium" || value === "high"
    ? value
    : DEFAULT_CONFIDENCE;
}

function failure(
  reason: AssistantAnswerFailureReason,
  status?: number,
  attempts?: number,
): GroundedAnswerResult {
  const debug = {
    mode: "handoff" as const,
    reason,
    ...(status === undefined ? {} : { status }),
    ...(attempts === undefined || attempts <= 1 ? {} : { attempts }),
  };

  return {
    ok: false,
    reason,
    ...(status === undefined ? {} : { status }),
    debug,
  };
}

function createSnippet(text: string): string {
  return text.trim().slice(0, 280);
}

function asRecord(value: unknown): Record<string, unknown> | null {
  return value && typeof value === "object" ? (value as Record<string, unknown>) : null;
}

function asString(value: unknown): string | null {
  return typeof value === "string" ? value : null;
}
