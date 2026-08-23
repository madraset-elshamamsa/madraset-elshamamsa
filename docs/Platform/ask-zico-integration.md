# Ask Zico repository integration

## Ownership and version pin

The standalone Worker is owned by
[`madraset-elshamamsa/ask-zico`](https://github.com/madraset-elshamamsa/ask-zico).
This website owns the PHP proxy, browser UI, site identity/abuse controls, and the reviewed
version pin in `scripts/ask-zico-pin.json`.

The pin contains both a release tag and its full commit SHA. The SHA is authoritative: the
bootstrap script fails if the tag resolves to any other commit. The ignored checkout is
`.local/ask-zico`; it is a normal detached Git checkout, not a submodule and not copied into
this repository.

## Bootstrap

Authenticate Git for the organization repository, then run from the repository root:

```powershell
powershell -NoProfile -ExecutionPolicy Bypass -File .\scripts\bootstrap-ask-zico.ps1
```

The script clones/fetches only into `.local/ask-zico`, verifies tag plus SHA, checks out the
exact commit, creates an ignored Worker config from the public example when needed, and
installs root/Worker dependencies. Never edit the detached checkout to make a website fix;
commit Worker changes in the standalone repository and update the reviewed pin.

## Deterministic contract integration test

The website integration can be tested without Cloudflare credentials, D1, KV, Vectorize,
production corpus, or model-provider access:

```powershell
powershell -NoProfile -ExecutionPolicy Bypass -File .\scripts\test-ask-zico-integration.ps1
```

This starts the pinned Ask Zico v1 contract stub in Compose and runs
`madraset-elshamamsa.com/tests/ask-zico-contract-integration.php` in the PHP image. It covers
message, quota-status, feedback, invalid-token, invalid-payload, unavailable-upstream,
Unicode JSON, the private proxy header, and `x-ask-zico-contract-version: 1.1.0` enforcement.
The static Node test also
verifies the repo pin, Compose boundary, removal of the duplicate Worker, and absence of the
legacy beta-token fallback.

## Local Worker development

After bootstrapping, `docker compose --profile ask-zico-worker up assistant-worker web` builds and mounts
`.local/ask-zico/worker`. The `web` container reaches it at `http://assistant-worker:8787`;
`localhost:8787` is only correct from the host. Replace example Cloudflare resource IDs in
the ignored `.local/ask-zico/worker/wrangler.jsonc` and provide matching local secrets before
testing the real Worker.

## Upgrade checklist

1. Review the standalone release notes and exact commit diff.
2. Change tag and full SHA together in `scripts/ask-zico-pin.json`.
3. Re-run bootstrap, the deterministic integration script, website static tests/build, and
   the standalone test/typecheck/contract suite.
4. Verify the PHP proxy still matches the OpenAPI v1 payload and header contract.
5. Commit the pin and documentation change only after review.

## Production rollout order

The v1 contract header is deliberately enforced by PHP. To avoid a mixed-version outage,
manually deploy the reviewed standalone Worker first, verify `/health` returns contract
version `1.1.0`, then deploy the website proxy change. Roll back the website first if the
Worker header check fails. Neither rollout step is performed by the source changes here.

The reviewed consumer pin for this rollout is prerelease `v1.1.0-rc.1` at commit
`217c59f76723d3917b76feb21263fc460791d153`. Promote the Worker release only after the
multilingual production evaluation passes; update both tag and SHA when promoting it.

The website never deploys Ask Zico. Worker deployment is initially manual from the standalone
repository and requires its own production approval. Future CI/CD belongs to Ask Zico and
must use a protected environment; this consumer repository must not gain Worker credentials.
