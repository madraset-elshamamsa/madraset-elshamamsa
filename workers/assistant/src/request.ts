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
    conversation_id:
      typeof candidate.conversation_id === "string" && candidate.conversation_id.trim()
        ? candidate.conversation_id.trim()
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
  };
}
