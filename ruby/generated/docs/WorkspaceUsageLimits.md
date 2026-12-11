# Formyl::WorkspaceUsageLimits

## Properties

| Name | Type | Description | Notes |
| ---- | ---- | ----------- | ----- |
| **included_spans** | **Integer** | Spans a period includes (Team&#39;s are billed past them); null where none are counted. |  |
| **monthly_ceiling** | **Integer** | The most spans ingest takes in a calendar month (UTC); past it spans are refused. |  |
| **projects** | **Integer** | The most projects; null for no limit. |  |
| **retention_days** | **Integer** |  |  |
| **judge_concurrency** | **Integer** | How many judges score at once. |  |

