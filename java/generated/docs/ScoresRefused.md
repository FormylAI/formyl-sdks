

# ScoresRefused


## Properties

| Name | Type | Description | Notes |
|------------ | ------------- | ------------- | -------------|
|**error** | [**ErrorEnum**](#ErrorEnum) |  |  |
|**scorers** | **List&lt;String&gt;** | For &#x60;unknown_scorer&#x60;, the scorers as sent that are not the run&#39;s; for &#x60;scorer_not_uploadable&#x60;, their names. |  [optional] |
|**keys** | **List&lt;String&gt;** | For &#x60;unknown_case&#x60;, the keys the run&#39;s version doesn&#39;t hold. |  [optional] |
|**trials** | **Long** | For &#x60;trial_out_of_range&#x60;, the run&#39;s trials. |  [optional] |
|**limit** | **Long** | For &#x60;label_too_long&#x60;, the characters a label may have. |  [optional] |
|**outputs** | [**List&lt;OutputPair&gt;**](OutputPair.md) | For &#x60;output_not_complete&#x60;, the outputs not completed. |  [optional] |
|**scores** | [**List&lt;ScoreNamed&gt;**](ScoreNamed.md) | The scores refused, each by its scorer&#39;s name; for &#x60;value_type&#x60;, with the scorer&#39;s &#x60;valueType&#x60;; for &#x60;value_out_of_scale&#x60;, with its &#x60;scale&#x60;. |  [optional] |



## Enum: ErrorEnum

| Name | Value |
|---- | -----|
| UNKNOWN_SCORER | &quot;unknown_scorer&quot; |
| SCORER_NOT_UPLOADABLE | &quot;scorer_not_uploadable&quot; |
| VALUE_TYPE | &quot;value_type&quot; |
| VALUE_NOT_FINITE | &quot;value_not_finite&quot; |
| VALUE_OUT_OF_SCALE | &quot;value_out_of_scale&quot; |
| LABEL_TOO_LONG | &quot;label_too_long&quot; |
| DUPLICATE_SCORE | &quot;duplicate_score&quot; |
| UNKNOWN_CASE | &quot;unknown_case&quot; |
| TRIAL_OUT_OF_RANGE | &quot;trial_out_of_range&quot; |
| OUTPUT_NOT_COMPLETE | &quot;output_not_complete&quot; |
| IDEMPOTENCY_KEY_REUSED | &quot;idempotency_key_reused&quot; |
| SCORE_EXISTS | &quot;score_exists&quot; |
| UNKNOWN_DEFAULT_OPEN_API | &quot;unknown_default_open_api&quot; |



