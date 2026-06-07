import type {
  Env,
  RetrievalDebugReport,
  RetrievedChunk,
  StoredChunk,
  VectorizeMatch,
} from "./types";

type RetrievalCandidate = {
  chunk_id: string;
  rank: number;
  source: "vector" | "lexical";
  score: number;
  chunk?: StoredChunk;
};

const DEFAULT_TOP_K = 5;
const DEFAULT_CANDIDATE_K = 30;
const RRF_K = 60;
const LEXICAL_SCORE_WEIGHT = 0.001;
const BROAD_TITLE_INTRO_PRIOR = 15;
const LEXICAL_CORPUS_KEY = "lexical:wa3zat";

export async function retrieveChunks(
  env: Env,
  normalizedQuery: string,
): Promise<RetrievedChunk[]> {
  const topK = parsePositiveInt(env.RETRIEVAL_TOP_K, DEFAULT_TOP_K, 20);
  const candidateK = parsePositiveInt(
    env.RETRIEVAL_CANDIDATE_K,
    DEFAULT_CANDIDATE_K,
    100,
  );

  const [vectorCandidates, lexicalCandidates] = await Promise.all([
    retrieveVectorCandidates(env, normalizedQuery, candidateK),
    retrieveLexicalCandidates(env, normalizedQuery, candidateK),
  ]);

  const fused = fuseCandidates([...vectorCandidates, ...lexicalCandidates]);
  const hydrated = await hydrateCandidates(env, fused, topK);

  return hydrated.slice(0, topK);
}

export async function debugRetrieveChunks(
  env: Env,
  normalizedQuery: string,
): Promise<RetrievalDebugReport> {
  const topK = parsePositiveInt(env.RETRIEVAL_TOP_K, DEFAULT_TOP_K, 20);
  const candidateK = parsePositiveInt(
    env.RETRIEVAL_CANDIDATE_K,
    DEFAULT_CANDIDATE_K,
    100,
  );
  const sampleKey = "wa3zat:ElTariqElDa5ely:0";
  const lexicalCorpus = await env.ASSISTANT_CHUNKS?.get(LEXICAL_CORPUS_KEY, {
    type: "json",
  });
  const sampleChunk = await env.ASSISTANT_CHUNKS?.get(sampleKey, { type: "json" });
  const lexicalCandidates = await retrieveLexicalCandidates(
    env,
    normalizedQuery,
    candidateK,
  );

  let vectorCandidates: RetrievalCandidate[] = [];
  let embeddingLength = 0;
  let vectorError: string | undefined;
  try {
    const vectorDebug = await retrieveVectorCandidatesWithDebug(
      env,
      normalizedQuery,
      candidateK,
    );
    vectorCandidates = vectorDebug.candidates;
    embeddingLength = vectorDebug.embeddingLength;
  } catch (error) {
    vectorError = error instanceof Error ? error.message : String(error);
  }

  const fused = fuseCandidates([...vectorCandidates, ...lexicalCandidates]);
  const hydrated = await hydrateCandidates(env, fused, topK);
  const requestedIds = fused.slice(0, topK).map((candidate) => candidate.chunk_id);
  const hydratedIds = new Set(hydrated.map((chunk) => chunk.chunk_id));

  return {
    normalized_query: normalizedQuery,
    kv: {
      lexical_type: valueKind(lexicalCorpus),
      lexical_count: Array.isArray(lexicalCorpus) ? lexicalCorpus.length : 0,
      sample_key: sampleKey,
      sample_type: valueKind(sampleChunk),
    },
    lexical: {
      candidate_count: lexicalCandidates.length,
      top_ids: lexicalCandidates.slice(0, topK).map((candidate) => candidate.chunk_id),
    },
    vector: {
      candidate_count: vectorCandidates.length,
      top_ids: vectorCandidates.slice(0, topK).map((candidate) => candidate.chunk_id),
      embedding_length: embeddingLength,
      error: vectorError,
    },
    hydration: {
      requested_ids: requestedIds,
      hydrated_count: hydrated.length,
      missing_ids: requestedIds.filter((id) => !hydratedIds.has(id)),
    },
  };
}

function parsePositiveInt(
  value: string | undefined,
  fallback: number,
  max: number,
): number {
  const parsed = Number(value);
  if (!Number.isInteger(parsed) || parsed < 1 || parsed > max) {
    return fallback;
  }

  return parsed;
}

async function retrieveVectorCandidates(
  env: Env,
  normalizedQuery: string,
  candidateK: number,
): Promise<RetrievalCandidate[]> {
  return (await retrieveVectorCandidatesWithDebug(env, normalizedQuery, candidateK)).candidates;
}

async function retrieveVectorCandidatesWithDebug(
  env: Env,
  normalizedQuery: string,
  candidateK: number,
): Promise<{ candidates: RetrievalCandidate[]; embeddingLength: number }> {
  if (!env.ASSISTANT_AI || !env.ASSISTANT_VECTORIZE || !env.ASSISTANT_EMBEDDING_MODEL) {
    return { candidates: [], embeddingLength: 0 };
  }

  const vector = extractEmbedding(
    await env.ASSISTANT_AI.run(env.ASSISTANT_EMBEDDING_MODEL, {
      text: [normalizedQuery],
    }),
  );

  if (!vector.length) {
    return { candidates: [], embeddingLength: 0 };
  }

  const result = await env.ASSISTANT_VECTORIZE.query(vector, {
    topK: candidateK,
    returnMetadata: true,
  });

  return {
    candidates: (result.matches ?? [])
      .filter((match): match is VectorizeMatch => typeof match.id === "string")
      .map((match, index) => ({
        chunk_id: match.id,
        rank: index + 1,
        source: "vector",
        score: typeof match.score === "number" ? match.score : 0,
      })),
    embeddingLength: vector.length,
  };
}

function extractEmbedding(response: unknown): number[] {
  const data = asRecord(response)?.data;
  if (Array.isArray(data) && Array.isArray(data[0])) {
    return data[0].filter(isFiniteNumber);
  }

  const vector = asRecord(response)?.vector;
  if (Array.isArray(vector)) {
    return vector.filter(isFiniteNumber);
  }

  return [];
}

async function retrieveLexicalCandidates(
  env: Env,
  normalizedQuery: string,
  candidateK: number,
): Promise<RetrievalCandidate[]> {
  const corpus = await env.ASSISTANT_CHUNKS?.get(LEXICAL_CORPUS_KEY, { type: "json" });
  if (!Array.isArray(corpus)) {
    return [];
  }

  return corpus
    .filter(isStoredChunk)
    .map((chunk) => ({
      chunk,
      score: scoreLexicalChunk(chunk, normalizedQuery),
    }))
    .filter((entry) => entry.score > 0)
    .sort((a, b) => b.score - a.score)
    .slice(0, candidateK)
    .map((entry, index) => ({
      chunk_id: entry.chunk.chunk_id,
      rank: index + 1,
      source: "lexical",
      score: entry.score,
      chunk: entry.chunk,
    }));
}

function scoreLexicalChunk(chunk: StoredChunk, normalizedQuery: string): number {
  const haystacks = [
    { value: chunk.title, weight: 20 },
    { value: chunk.section, weight: 10 },
    { value: chunk.search_text, weight: 12 },
    { value: chunk.text, weight: 4 },
  ];
  const tokens = normalizedQuery.split(/\s+/).filter((token) => token.length > 1);
  let score = 0;

  for (const haystack of haystacks) {
    const value = haystack.value ?? "";
    if (value.includes(normalizedQuery)) {
      score += haystack.weight;
    }
    for (const token of tokens) {
      if (value.includes(token)) {
        score += Math.max(1, Math.floor(haystack.weight / 4));
      }
    }
  }

  if (isBroadTitleQuery(chunk, normalizedQuery, tokens)) {
    score += BROAD_TITLE_INTRO_PRIOR / (chunkOrdinal(chunk.chunk_id) + 1);
  }

  return score;
}

function isBroadTitleQuery(
  chunk: StoredChunk,
  normalizedQuery: string,
  queryTokens: string[],
): boolean {
  const title = chunk.title ?? "";
  const titleTokens = tokenize(title);
  if (!titleTokens.length) {
    return false;
  }

  const titleMatches =
    normalizedQuery.includes(title) ||
    titleTokens.every((token) => queryTokens.includes(token));
  if (!titleMatches) {
    return false;
  }

  const sectionTokens = tokenize(chunk.section ?? "");
  return !sectionTokens.some((token) => queryTokens.includes(token));
}

function tokenize(value: string): string[] {
  return value.split(/\s+/).filter((token) => token.length > 1);
}

function chunkOrdinal(chunkId: string): number {
  const rawOrdinal = chunkId.split(":").at(-1);
  const ordinal = Number(rawOrdinal);
  return Number.isInteger(ordinal) && ordinal >= 0 ? ordinal : 0;
}

function fuseCandidates(candidates: RetrievalCandidate[]): RetrievalCandidate[] {
  const byId = new Map<string, RetrievalCandidate & { fusedScore: number }>();

  for (const candidate of candidates) {
    const lexicalBoost =
      candidate.source === "lexical" ? candidate.score * LEXICAL_SCORE_WEIGHT : 0;
    const fusedScore = 1 / (RRF_K + candidate.rank) + lexicalBoost;
    const current = byId.get(candidate.chunk_id);

    if (!current) {
      byId.set(candidate.chunk_id, { ...candidate, fusedScore });
      continue;
    }

    current.fusedScore += fusedScore;
    current.score = Math.max(current.score, candidate.score);
    current.chunk ??= candidate.chunk;
  }

  return [...byId.values()].sort((a, b) => b.fusedScore - a.fusedScore);
}

async function hydrateCandidates(
  env: Env,
  candidates: RetrievalCandidate[],
  limit: number,
): Promise<RetrievedChunk[]> {
  const chunks: RetrievedChunk[] = [];

  for (const candidate of candidates) {
    const stored =
      candidate.chunk ??
      (await env.ASSISTANT_CHUNKS?.get(candidate.chunk_id, { type: "json" }));
    const chunk = toRetrievedChunk(stored, candidate.score);
    if (chunk) {
      chunks.push(chunk);
    }
    if (chunks.length >= limit) {
      break;
    }
  }

  return chunks;
}

function toRetrievedChunk(value: unknown, score: number): RetrievedChunk | null {
  const record = asRecord(value);
  if (!record) {
    return null;
  }

  const docId = stringField(record, "doc_id");
  const chunkId = stringField(record, "chunk_id");
  const title = stringField(record, "title");
  const url = stringField(record, "url");
  const text = stringField(record, "text");

  if (!docId || !chunkId || !title || !url || !text) {
    return null;
  }

  return {
    doc_id: docId,
    chunk_id: chunkId,
    title,
    url,
    text,
    score,
    content_type: stringField(record, "content_type"),
    library: stringField(record, "library"),
    section: stringField(record, "section"),
    language: stringField(record, "language"),
  };
}

function isStoredChunk(value: unknown): value is StoredChunk {
  const record = asRecord(value);
  return Boolean(
    record &&
    stringField(record, "doc_id") &&
    stringField(record, "chunk_id") &&
    stringField(record, "title") &&
    stringField(record, "url") &&
    stringField(record, "text"),
  );
}

function asRecord(value: unknown): Record<string, unknown> | null {
  return value && typeof value === "object" ? (value as Record<string, unknown>) : null;
}

function stringField(source: Record<string, unknown>, key: string): string | undefined {
  const value = source[key];
  return typeof value === "string" ? value : undefined;
}

function isFiniteNumber(value: unknown): value is number {
  return typeof value === "number" && Number.isFinite(value);
}

function valueKind(value: unknown): "array" | "object" | "string" | "null" | "other" {
  if (value === null || value === undefined) return "null";
  if (Array.isArray(value)) return "array";
  if (typeof value === "string") return "string";
  if (typeof value === "object") return "object";
  return "other";
}
