import { describe, expect, test } from "vitest";
import { assertBetaAccess } from "../src/auth";

describe("assertBetaAccess", () => {
  test("accepts a matching beta token from the request header", () => {
    const request = new Request("https://worker.test/api/assistant/message", {
      headers: { "x-assistant-beta-token": "secret-token" },
    });

    expect(assertBetaAccess(request, { BETA_ACCESS_TOKEN: "secret-token" })).toEqual({
      ok: true,
    });
  });

  test("rejects a missing or wrong beta token", () => {
    const request = new Request("https://worker.test/api/assistant/message", {
      headers: { "x-assistant-beta-token": "wrong" },
    });

    expect(assertBetaAccess(request, { BETA_ACCESS_TOKEN: "secret-token" })).toEqual({
      ok: false,
      status: 401,
      error: "invalid_beta_token",
    });
  });
});
