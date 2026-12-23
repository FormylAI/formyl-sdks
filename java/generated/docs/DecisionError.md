

# DecisionError

1.64.0. Where a check that couldn't decide ended, and what happened.

## Properties

| Name | Type | Description | Notes |
|------------ | ------------- | ------------- | -------------|
|**step** | [**StepEnum**](#StepEnum) | &#x60;scores&#x60;: the scores didn&#39;t arrive in time; &#x60;comparison&#x60;: the comparison was refused or failed; &#x60;api&#x60;: formyl didn&#39;t answer. |  |
|**message** | **String** | The error&#39;s message, as the client printed it. |  |



## Enum: StepEnum

| Name | Value |
|---- | -----|
| SCORES | &quot;scores&quot; |
| COMPARISON | &quot;comparison&quot; |
| API | &quot;api&quot; |
| UNKNOWN_DEFAULT_OPEN_API | &quot;unknown_default_open_api&quot; |



