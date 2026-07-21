# Ask Zico Historical Record

> Last updated: 2026-07-20 | Status: Historical index

## Summary

Ask Zico launched on 2026-07-18. The documents below preserve the decisions, private-beta assumptions, experiments, and early evaluation evidence that led to the current service. They are useful context, but they are not the maintenance source of truth.

For current behavior, start with the [Ask Zico Technical Overview](../Platform/ask-zico-overview.md) and [Ask Zico Operations](../Platform/ask-zico-operations.md).

## Historical Documents

| Record | Why it is retained |
| --- | --- |
| [Architecture](agentic-chatbot-architecture.md) | Original product boundary and workflow-first RAG design. |
| [Implementation plan](agentic-chatbot-implementation-plan.md) | Phased private-beta and corpus-expansion plan. |
| [AI Search postmortem](agentic-chatbot-ai-search-postmortem.md) | Project-specific evidence for choosing controlled retrieval. |
| [AI Search settings](agentic-chatbot-cloudflare-ai-search-settings.md) | Reproducible diagnostic settings from the managed-search experiment. |
| [Wa3zat retrieval eval](agentic-chatbot-wa3zat-eval.md) | Initial corpus-specific retrieval baseline. |
| [Publication plan](agentic-chatbot-publication-plan.md) | Pre-launch publishing strategy and evidence checklist. |
| [Assistant observability](assistant-observability.md) | Early observability design that informed the live operating loop. |

## Reading Rule

Historical records may use `agentic-chatbot`, private-beta, P0/P1, or planned language. Read those terms as dated snapshots. Do not copy credentials, rollout assumptions, model settings, limits, or evaluation claims into current operations without verifying them against the Worker, configuration, and current security documentation.
