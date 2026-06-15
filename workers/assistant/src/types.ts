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
  semanticDomain?: string;
  facets?: string[];
};

export type StoredChunk = Omit<RetrievedChunk, "score"> & {
  score?: number;
  search_text?: string;
  source_ref?: string;
  summary?: string;
  categories?: string[];
  authors?: string[];
  keywords?: string[];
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
    answer?: AssistantAnswerDebug;
  };
};

export type AssistantFeedbackRating = "up" | "down";

export type AssistantFeedbackRequest = {
  session_id: string;
  message_id: string;
  rating: AssistantFeedbackRating;
  created_at: string;
  conversation_id?: string;
  confidence?: Confidence;
  doc_ids?: string[];
  chunk_ids?: string[];
  citation_urls?: string[];
};

export type AssistantFeedbackResponse =
  | {
    ok: true;
  }
  | {
    error: "invalid_request" | "feedback_not_configured" | "feedback_write_failed";
  };

export type AssistantAnswerFailureReason =
  | "weak_retrieval"
  | "missing_config"
  | "llm_http_error"
  | "llm_fetch_error"
  | "empty_content"
  | "invalid_json"
  | "incomplete_answer"
  | "no_valid_citations";

export type AssistantAnswerDebug =
  | {
    mode: "grounded";
    attempts?: number;
  }
  | {
    mode: "handoff";
    reason: AssistantAnswerFailureReason;
    status?: number;
    attempts?: number;
  };

export type BetaAccessEnv = {
  BETA_ACCESS_TOKEN?: string;
};

export type AssistantLlmFetch = (
  input: RequestInfo | URL,
  init?: RequestInit,
) => Promise<Response>;

export type AssistantLlmEnv = {
  ASSISTANT_CHAT_MODEL?: string;
  ASSISTANT_LLM_API_KEY?: string;
  ASSISTANT_LLM_BASE_URL?: string;
  ASSISTANT_LLM_PROVIDER_SORT?: "price" | "throughput" | "latency";
  OPENROUTER_API_KEY?: string;
  ASSISTANT_LLM_FETCH?: AssistantLlmFetch;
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
      filter?: Record<string, unknown>;
    },
  ) => Promise<{
    matches?: VectorizeMatch[];
  }>;
};

export type ChunkLookupBinding = {
  get: (key: string, options?: { type: "json" }) => Promise<unknown | null>;
};

export type D1FeedbackBinding = {
  prepare: (query: string) => {
    bind: (...values: unknown[]) => {
      run: () => Promise<{ success?: boolean }>;
    };
  };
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

export type Env = BetaAccessEnv &
  AssistantLlmEnv & {
    ASSISTANT_ENV?: string;
    ASSISTANT_EMBEDDING_MODEL?: string;
    ASSISTANT_LEXICAL_KEYS?: string;
    RETRIEVAL_TOP_K?: string;
    RETRIEVAL_CANDIDATE_K?: string;
    ASSISTANT_AI?: AssistantAiBinding;
    ASSISTANT_VECTORIZE?: VectorizeBinding;
    ASSISTANT_CHUNKS?: ChunkLookupBinding;
    ASSISTANT_FEEDBACK_DB?: D1FeedbackBinding;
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
