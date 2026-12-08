# Formyl::Output

## Properties

| Name | Type | Description | Notes |
| ---- | ---- | ----------- | ----- |
| **id** | **String** |  |  |
| **case_key** | **String** |  |  |
| **trial** | **Integer** |  |  |
| **status** | [**OutputStatus**](OutputStatus.md) |  |  |
| **outcome** | **Object** | Any JSON value; null until completed. |  |
| **error** | **String** |  |  |
| **started_at** | **Time** |  |  |
| **finished_at** | **Time** |  |  |
| **metrics** | **Hash&lt;String, Float&gt;** |  |  |
| **trace_id** | **String** | The output&#39;s trace: the newest trace that named the run and the output (&#x60;formyl.run&#x60;, &#x60;formyl.output&#x60;), resolved when the run finishes, 5 minutes and an hour later (and 5 minutes after outputs are completed, the run&#39;s last pass at least an hour after its last); null until then, or once that trace is deleted (1.9.0). |  |

