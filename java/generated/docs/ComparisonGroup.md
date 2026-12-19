

# ComparisonGroup

1.56.0. One group of a candidate's matched cases, by the value each holds of the `groupBy` key. It has numbers, never a verdict.

## Properties

| Name | Type | Description | Notes |
|------------ | ------------- | ------------- | -------------|
|**label** | **String** | The value as written (&#x60;4&#x60;, &#x60;true&#x60;, &#x60;search&#x60;), a bin&#39;s range (&#x60;&lt; 11&#x60;, &#x60;11 to &lt; 21&#x60;, &#x60;≥ 21&#x60;), or &#x60;(not set)&#x60;. |  |
|**value** | [**ComparisonGroupValue**](ComparisonGroupValue.md) |  |  |
|**range** | [**ComparisonGroupRange**](ComparisonGroupRange.md) |  |  |
|**cases** | **Long** | The candidate&#39;s matched cases in the group. |  |
|**metrics** | [**List&lt;GroupMetric&gt;**](GroupMetric.md) | Each output metric both runs carry and each declared ratio, by name; never &#x60;agent_error_rate&#x60;. |  |



