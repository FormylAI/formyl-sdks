

# PlaygroundEvaluationRefused


## Properties

| Name | Type | Description | Notes |
|------------ | ------------- | ------------- | -------------|
|**error** | [**ErrorEnum**](#ErrorEnum) |  |  |
|**limit** | **Long** | For &#x60;too_many_trials&#x60;, &#x60;too_many_scorers&#x60; and &#x60;limit_playground_outputs&#x60;. |  [optional] |
|**scorers** | **List&lt;String&gt;** | For &#x60;unknown_scorer&#x60;, &#x60;scorer_archived&#x60; and &#x60;pairwise_scorer&#x60;, the scorers refused, as sent. |  [optional] |
|**names** | **List&lt;String&gt;** | For &#x60;duplicate_scorer_name&#x60;, the names more than one of the scorers sent has. |  [optional] |
|**provider** | **String** | For &#x60;provider_mismatch&#x60;, the prompt version&#39;s provider. |  [optional] |
|**fields** | **List&lt;String&gt;** | For &#x60;settings_conflict&#x60;, the settings that can&#39;t go together. |  [optional] |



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
| PROVIDER_MISMATCH | &quot;provider_mismatch&quot; |
| SETTINGS_CONFLICT | &quot;settings_conflict&quot; |
| LIMIT_PLAYGROUND_OUTPUTS | &quot;limit_playground_outputs&quot; |
| UNKNOWN_DEFAULT_OPEN_API | &quot;unknown_default_open_api&quot; |



