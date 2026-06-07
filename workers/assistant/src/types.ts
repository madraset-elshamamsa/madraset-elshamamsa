export type Confidence = "retrieval_only" | "low" | "medium" | "high";
export type RetrievalMode = "controlled_hybrid" | "controlled_vector" | "controlled_lexical";

export type AssistantMessageRequest = {
  conversation_id?: string;
  message: string;
  page_context?: {
    url?: string;
    title?: string;
  };
  locale?: string;
};

export type RetrievedChunk = {
  doc_id: string;
  chunk_id: string;
  title: string;
  url: string;
  text: string;
  score: number;
  content_type?: string;
  library?: string;
  section?: string;
  language?: string;
};

export type StoredChunk = Omit<RetrievedChunk, "score"> & {
  score?: number;
  search_text?: string;
  source_ref?: string;
};

export type Citation = {
  title: string;
  url: string;
  snippet: string;
};

export type SuggestedAction = {
  type: "navigate_to_url";
  label: string;
  url: string;
};

export type AssistantMessageResponse = {
  message_id: string;
  conversation_id?: string;
  answer: string;
  citations: Citation[];
  suggested_actions: SuggestedAction[];
  confidence: Confidence;
  trace_id?: string;
  retrieved_chunks: RetrievedChunk[];
  debug?: {
    query: string;
    normalized_query: string;
    retrieval_mode: RetrievalMode;
  };
};

export type BetaAccessEnv = {
  BETA_ACCESS_TOKEN?: string;
};

export type AssistantAiBinding = {
  run: (model: string, input: Record<string, unknown>) => Promise<unknown>;
};

export type VectorizeMatch = {
  id: string;
  score?: number;
  metadata?: Record<string, unknown>;
};

export type VectorizeBinding = {
  query: (
    vector: number[],
    options?: {
      topK?: number;
      returnMetadata?: boolean;
    },
  ) => Promise<{
    matches?: VectorizeMatch[];
  }>;
};

export type ChunkLookupBinding = {
  get: (key: string, options?: { type: "json" }) => Promise<unknown | null>;
};

export type RetrievalDebugReport = {
  normalized_query: string;
  kv: {
    lexical_type: "array" | "object" | "string" | "null" | "other";
    lexical_count: number;
    sample_key: string;
    sample_type: "array" | "object" | "string" | "null" | "other";
  };
  lexical: {
    candidate_count: number;
    top_ids: string[];
  };
  vector: {
    candidate_count: number;
    top_ids: string[];
    embedding_length: number;
    error?: string;
  };
  hydration: {
    requested_ids: string[];
    hydrated_count: number;
    missing_ids: string[];
  };
};

export type Env = BetaAccessEnv & {
  ASSISTANT_ENV?: string;
  ASSISTANT_EMBEDDING_MODEL?: string;
  RETRIEVAL_TOP_K?: string;
  RETRIEVAL_CANDIDATE_K?: string;
  ASSISTANT_AI?: AssistantAiBinding;
  ASSISTANT_VECTORIZE?: VectorizeBinding;
  ASSISTANT_CHUNKS?: ChunkLookupBinding;
};

export type BetaAccessResult =
  | {
    ok: true;
  }
  | {
    ok: false;
    status: 401;
    error: "invalid_beta_token";
  };
