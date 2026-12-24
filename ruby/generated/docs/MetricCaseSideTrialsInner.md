# Formyl::MetricCaseSideTrialsInner

## Properties

| Name | Type | Description | Notes |
| ---- | ---- | ----------- | ----- |
| **trial** | **Integer** |  |  |
| **status** | [**OutputStatus**](OutputStatus.md) |  |  |
| **outcome** | **Object** | What the agent answered: any JSON value, or null. |  |
| **error** | **String** | The agent&#39;s error, with status &#x60;error&#x60;. |  |
| **trace_id** | **String** | The trial&#39;s trace, as &#x60;listOutputs&#x60;&#39; &#x60;traceId&#x60;. |  |
| **value** | **Float** | The trial&#39;s value of the metric; null for &#x60;agent_error_rate&#x60;, a failed trial, or an &#x60;ok&#x60; one without the metric. |  |
| **past** | **Boolean** | For a share, whether the value is past the threshold; null without a value, and for a metric. |  |

