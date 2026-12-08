

# ScoreLimit


## Properties

| Name | Type | Description | Notes |
|------------ | ------------- | ------------- | -------------|
|**error** | [**ErrorEnum**](#ErrorEnum) |  |  |
|**limit** | **Long** | The limit: bytes for a reason or a body; scores otherwise. |  |
|**scores** | [**List&lt;ScoreNamed&gt;**](ScoreNamed.md) | For &#x60;reason_too_large&#x60;, the scores over it. |  [optional] |



## Enum: ErrorEnum

| Name | Value |
|---- | -----|
| REASON_TOO_LARGE | &quot;reason_too_large&quot; |
| TOO_MANY_SCORES_IN_REQUEST | &quot;too_many_scores_in_request&quot; |
| REQUEST_TOO_LARGE | &quot;request_too_large&quot; |
| UNKNOWN_DEFAULT_OPEN_API | &quot;unknown_default_open_api&quot; |



