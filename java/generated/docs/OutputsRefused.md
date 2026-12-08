

# OutputsRefused


## Properties

| Name | Type | Description | Notes |
|------------ | ------------- | ------------- | -------------|
|**error** | [**ErrorEnum**](#ErrorEnum) |  |  |
|**keys** | **List&lt;String&gt;** | For &#x60;unknown_case&#x60;, the keys the run&#39;s version doesn&#39;t hold. |  [optional] |
|**trials** | **Long** | For &#x60;trial_out_of_range&#x60;, the run&#39;s trials. |  [optional] |
|**outputs** | [**List&lt;OutputsRefusedOutputsInner&gt;**](OutputsRefusedOutputsInner.md) | The outputs refused; for &#x60;metric_not_finite&#x60;, with the metric. |  [optional] |



## Enum: ErrorEnum

| Name | Value |
|---- | -----|
| UNKNOWN_CASE | &quot;unknown_case&quot; |
| TRIAL_OUT_OF_RANGE | &quot;trial_out_of_range&quot; |
| DUPLICATE_OUTPUT | &quot;duplicate_output&quot; |
| METRIC_NOT_FINITE | &quot;metric_not_finite&quot; |
| OUTCOME_NOT_FINITE | &quot;outcome_not_finite&quot; |
| IDEMPOTENCY_KEY_REUSED | &quot;idempotency_key_reused&quot; |
| OUTPUT_COMPLETE | &quot;output_complete&quot; |
| UNKNOWN_DEFAULT_OPEN_API | &quot;unknown_default_open_api&quot; |



