

# MetricCaseSideTrialsInner


## Properties

| Name | Type | Description | Notes |
|------------ | ------------- | ------------- | -------------|
|**trial** | **Long** |  |  |
|**status** | [**StatusEnum**](#StatusEnum) |  |  |
|**outcome** | **Object** | What the agent answered: any JSON value, or null. |  |
|**error** | **String** | The agent&#39;s error, with status &#x60;error&#x60;. |  |
|**traceId** | **String** | The trial&#39;s trace, as &#x60;listOutputs&#x60;&#39; &#x60;traceId&#x60;. |  |
|**value** | **BigDecimal** | The trial&#39;s value of the metric; null for &#x60;agent_error_rate&#x60;, a failed trial, or an &#x60;ok&#x60; one without the metric. |  |
|**past** | **Boolean** | For a share, whether the value is past the threshold; null without a value, and for a metric. |  |



## Enum: StatusEnum

| Name | Value |
|---- | -----|
| OK | &quot;ok&quot; |
| ERROR | &quot;error&quot; |
| UNKNOWN_DEFAULT_OPEN_API | &quot;unknown_default_open_api&quot; |



