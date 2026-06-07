import type { BetaAccessEnv, BetaAccessResult } from "./types";

const BETA_TOKEN_HEADER = "x-assistant-beta-token";

export function assertBetaAccess(
  request: Request,
  env: BetaAccessEnv,
): BetaAccessResult {
  const configuredToken = env.BETA_ACCESS_TOKEN;
  const requestToken = request.headers.get(BETA_TOKEN_HEADER);

  if (!configuredToken || !requestToken || requestToken !== configuredToken) {
    return {
      ok: false,
      status: 401,
      error: "invalid_beta_token",
    };
  }

  return { ok: true };
}
