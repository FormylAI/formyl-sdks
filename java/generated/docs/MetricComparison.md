

# MetricComparison


## Properties

| Name | Type | Description | Notes |
|------------ | ------------- | ------------- | -------------|
|**metric** | **String** |  |  |
|**builtIn** | **Boolean** | True for &#x60;agent_error_rate&#x60;, formyl&#39;s own (per matched case, the share of its trials whose agent failed), listed first; false for a metric of the outputs. |  |
|**direction** | [**DirectionEnum**](#DirectionEnum) |  |  |
|**presentIn** | **PresentIn** |  |  |
|**verdict** | [**Verdict**](Verdict.md) | For a metric both runs&#39; outputs carry; null otherwise. |  |
|**missing** | **Long** | Trials of the matched cases completed &#x60;ok&#x60; without the metric, both runs together. |  |



## Enum: DirectionEnum

| Name | Value |
|---- | -----|
| HIGHER_IS_BETTER | &quot;higher_is_better&quot; |
| LOWER_IS_BETTER | &quot;lower_is_better&quot; |
| UNKNOWN_DEFAULT_OPEN_API | &quot;unknown_default_open_api&quot; |



