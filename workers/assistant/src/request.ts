import type { AssistantFollowUpContext, AssistantMessageRequest } from "./types";

export function parseAssistantMessageRequest(value: unknown): AssistantMessageRequest | null {
  if (!value || typeof value !== "object") {
    return null;
  }

  const candidate = value as Partial<AssistantMessageRequest>;
  if (typeof candidate.message !== "string" || candidate.message.trim().length === 0) {
    return null;
  }

  return {
    session_id:
      typeof candidate.session_id === "string" && candidate.session_id.trim()
        ? candidate.session_id.trim()
        : undefined,
    conversation_id:
      typeof candidate.conversation_id === "string" && candidate.conversation_id.trim()
        ? candidate.conversation_id.trim()
        : undefined,
    assistant_device_id:
      typeof candidate.assistant_device_id === "string" && candidate.assistant_device_id.trim()
        ? candidate.assistant_device_id.trim()
        : undefined,
    user_id:
      typeof candidate.user_id === "string" && candidate.user_id.trim()
        ? candidate.user_id.trim()
        : undefined,
    message: candidate.message.trim(),
    page_context:
      candidate.page_context && typeof candidate.page_context === "object"
        ? {
          url:
            typeof candidate.page_context.url === "string"
              ? candidate.page_context.url
              : undefined,
          title:
            typeof candidate.page_context.title === "string"
              ? candidate.page_context.title
              : undefined,
        }
        : undefined,
    locale: typeof candidate.locale === "string" ? candidate.locale : undefined,
    retrieval_only: candidate.retrieval_only === true,
    follow_up: parseFollowUpContext(candidate.follow_up),
  };
}

function parseFollowUpContext(value: unknown): AssistantFollowUpContext | undefined {
  if (!value || typeof value !== "object") {
    return undefined;
  }

  const candidate = value as Partial<AssistantFollowUpContext>;
  const parentMessageId = normalizeString(candidate.parent_message_id);
  const previousUserMessage = normalizeString(candidate.previous_user_message);
  const previousAssistantAnswer = normalizeString(candidate.previous_assistant_answer);
  const previousCitedChunkIds = Array.isArray(candidate.previous_cited_chunk_ids)
    ? uniqueStrings(candidate.previous_cited_chunk_ids.map(normalizeString))
    : [];

  if (!parentMessageId || !previousUserMessage || !previousAssistantAnswer) {
    return undefined;
  }

  return {
    parent_message_id: parentMessageId,
    previous_user_message: previousUserMessage,
    previous_assistant_answer: previousAssistantAnswer,
    previous_cited_chunk_ids: previousCitedChunkIds.slice(0, 4),
  };
}

function normalizeString(value: unknown): string | undefined {
  return typeof value === "string" && value.trim() ? value.trim() : undefined;
}

function uniqueStrings(values: Array<string | undefined>): string[] {
  return Array.from(new Set(values.filter((value): value is string => Boolean(value))));
}
