

# CompletedOutput


## Properties

| Name | Type | Description | Notes |
|------------ | ------------- | ------------- | -------------|
|**caseKey** | **String** |  |  |
|**trial** | **Long** |  |  |
|**outcome** | **Object** | What the agent answered: any JSON value. Null or left out for none. |  [optional] |
|**status** | [**StatusEnum**](#StatusEnum) |  |  |
|**error** | **String** | What went wrong, with status &#x60;error&#x60; only. |  [optional] |
|**startedAt** | **OffsetDateTime** | ISO 8601 with a zone. |  |
|**finishedAt** | **OffsetDateTime** | ISO 8601 with a zone; not before &#x60;startedAt&#x60;. |  |
|**metrics** | **Map&lt;String, BigDecimal&gt;** | Numbers by name (latency, cost, tokens…), each finite. &#x60;{}&#x60; when left out. |  [optional] |



## Enum: StatusEnum

| Name | Value |
|---- | -----|
| OK | &quot;ok&quot; |
| ERROR | &quot;error&quot; |
| UNKNOWN_DEFAULT_OPEN_API | &quot;unknown_default_open_api&quot; |



