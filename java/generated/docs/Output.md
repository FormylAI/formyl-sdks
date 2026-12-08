

# Output


## Properties

| Name | Type | Description | Notes |
|------------ | ------------- | ------------- | -------------|
|**id** | **UUID** |  |  |
|**caseKey** | **String** |  |  |
|**trial** | **Long** |  |  |
|**status** | [**StatusEnum**](#StatusEnum) | Null while reserved and not completed. |  |
|**outcome** | **Object** | Any JSON value; null until completed. |  |
|**error** | **String** |  |  |
|**startedAt** | **OffsetDateTime** |  |  |
|**finishedAt** | **OffsetDateTime** |  |  |
|**metrics** | **Map&lt;String, BigDecimal&gt;** |  |  |
|**traceId** | **String** | The output&#39;s trace: the newest trace that named the run and the output (&#x60;formyl.run&#x60;, &#x60;formyl.output&#x60;), resolved when the run finishes, 5 minutes and an hour later (and 5 minutes after outputs are completed, the run&#39;s last pass at least an hour after its last); null until then, or once that trace is deleted (1.9.0). |  |



## Enum: StatusEnum

| Name | Value |
|---- | -----|
| OK | &quot;ok&quot; |
| ERROR | &quot;error&quot; |
| UNKNOWN_DEFAULT_OPEN_API | &quot;unknown_default_open_api&quot; |



