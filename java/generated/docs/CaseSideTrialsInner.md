

# CaseSideTrialsInner


## Properties

| Name | Type | Description | Notes |
|------------ | ------------- | ------------- | -------------|
|**trial** | **Long** |  |  |
|**status** | [**StatusEnum**](#StatusEnum) |  |  |
|**outcome** | **Object** | What the agent answered: any JSON value, or null. |  |
|**error** | **String** | The agent&#39;s error, with status &#x60;error&#x60;. |  |
|**traceId** | **String** | 1.15.0. The trial&#39;s trace, as &#x60;listOutputs&#x60;&#39; &#x60;traceId&#x60;: null until it is resolved, or once that trace is deleted. Always answered by 1.15.0; absent from an older api. |  [optional] |
|**scores** | [**List&lt;CaseSideTrialsInnerScoresInner&gt;**](CaseSideTrialsInnerScoresInner.md) | The scorer&#39;s scores of this trial, by judge trial; none when it was never scored. |  |



## Enum: StatusEnum

| Name | Value |
|---- | -----|
| OK | &quot;ok&quot; |
| ERROR | &quot;error&quot; |
| UNKNOWN_DEFAULT_OPEN_API | &quot;unknown_default_open_api&quot; |



