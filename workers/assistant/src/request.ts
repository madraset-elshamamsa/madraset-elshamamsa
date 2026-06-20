import type { AssistantMessageRequest } from "./types";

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
  };
}
