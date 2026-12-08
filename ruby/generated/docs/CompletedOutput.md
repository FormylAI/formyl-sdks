# Formyl::CompletedOutput

## Properties

| Name | Type | Description | Notes |
| ---- | ---- | ----------- | ----- |
| **case_key** | **String** |  |  |
| **trial** | **Integer** |  |  |
| **outcome** | **Object** | What the agent answered: any JSON value. Null or left out for none. | [optional] |
| **status** | [**OutputStatus**](OutputStatus.md) |  |  |
| **error** | **String** | What went wrong, with status &#x60;error&#x60; only. | [optional] |
| **started_at** | **Time** | ISO 8601 with a zone. |  |
| **finished_at** | **Time** | ISO 8601 with a zone; not before &#x60;startedAt&#x60;. |  |
| **metrics** | **Hash&lt;String, Float&gt;** | Numbers by name (latency, cost, tokens…), each finite. &#x60;{}&#x60; when left out. | [optional] |

