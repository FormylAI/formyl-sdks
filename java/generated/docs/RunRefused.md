

# RunRefused


## Properties

| Name | Type | Description | Notes |
|------------ | ------------- | ------------- | -------------|
|**error** | [**ErrorEnum**](#ErrorEnum) |  |  |
|**limit** | **Long** |  |  [optional] |
|**scorers** | **List&lt;String&gt;** | For &#x60;unknown_scorer&#x60;, the ids that are not the project&#39;s scorers; for &#x60;scorer_archived&#x60;, the archived ones; for &#x60;pairwise_scorer&#x60; (1.19.0), the pairwise ones; as sent. |  [optional] |
|**names** | **List&lt;String&gt;** | For &#x60;duplicate_scorer_name&#x60;, the names more than one of the scorers sent has. |  [optional] |



## Enum: ErrorEnum

| Name | Value |
|---- | -----|
| TOO_MANY_TRIALS | &quot;too_many_trials&quot; |
| TOO_MANY_SCORERS | &quot;too_many_scorers&quot; |
| UNKNOWN_SCORER | &quot;unknown_scorer&quot; |
| SCORER_ARCHIVED | &quot;scorer_archived&quot; |
| PAIRWISE_SCORER | &quot;pairwise_scorer&quot; |
| DUPLICATE_SCORER_NAME | &quot;duplicate_scorer_name&quot; |
| EMPTY_VERSION | &quot;empty_version&quot; |
| UNKNOWN_PROMPT_VERSION | &quot;unknown_prompt_version&quot; |
| UNKNOWN_DEFAULT_OPEN_API | &quot;unknown_default_open_api&quot; |



