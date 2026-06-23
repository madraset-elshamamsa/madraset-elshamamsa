import { describe, expect, test } from "vitest";
import { parseAssistantMessageRequest } from "../src/request";

describe("parseAssistantMessageRequest", () => {
  test("parses one-turn follow-up context when provided", () => {
    const request = parseAssistantMessageRequest({
      conversation_id: "conversation-1",
      message: "طب ينفع مثال؟",
      follow_up: {
        parent_message_id: "message-1",
        previous_user_message: "يعني إيه الطريق الداخلي؟",
        previous_assistant_answer: "الطريق الداخلي هو بداية حل المشكلة من القلب.",
        previous_cited_chunk_ids: ["wa3zat:ElTariqElDa5ely:0", "  "],
      },
    });

    expect(request?.follow_up).toEqual({
      parent_message_id: "message-1",
      previous_user_message: "يعني إيه الطريق الداخلي؟",
      previous_assistant_answer: "الطريق الداخلي هو بداية حل المشكلة من القلب.",
      previous_cited_chunk_ids: ["wa3zat:ElTariqElDa5ely:0"],
    });
  });
});
