

# MetricCaseComparisonPageMetric


## Properties

| Name | Type | Description | Notes |
|------------ | ------------- | ------------- | -------------|
|**name** | **String** |  |  |
|**builtIn** | **Boolean** | True for &#x60;agent_error_rate&#x60;, formyl&#39;s own. |  |
|**direction** | [**DirectionEnum**](#DirectionEnum) | Which way is better, as the comparison&#39;s &#x60;MetricComparison.direction&#x60; gives it. |  |
|**directionSource** | **String** | As &#x60;MetricComparison.directionSource&#x60;. A plain string, not an enum, so it can gain values. |  |
|**unit** | **String** |  |  |



## Enum: DirectionEnum

| Name | Value |
|---- | -----|
| HIGHER_IS_BETTER | &quot;higher_is_better&quot; |
| LOWER_IS_BETTER | &quot;lower_is_better&quot; |
| UNKNOWN_DEFAULT_OPEN_API | &quot;unknown_default_open_api&quot; |



