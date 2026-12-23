

# DecisionComparisonSummary

1.64.0. A recorded comparison without its body: getDecision answers it whole.

## Properties

| Name | Type | Description | Notes |
|------------ | ------------- | ------------- | -------------|
|**sha256** | **String** |  |  |
|**request** | **Map&lt;String, List&lt;String&gt;&gt;** | 1.64.0. The getComparison request the comparison answered: each query parameter with its values in order (&#x60;baseline&#x60;, &#x60;candidate&#x60;, &#x60;scorer&#x60;, &#x60;metrics&#x60;, &#x60;level&#x60;, &#x60;over&#x60;, &#x60;under&#x60;). |  |
|**signature** | **String** |  |  |
|**leftOut** | [**LeftOutEnum**](#LeftOutEnum) |  |  |



## Enum: LeftOutEnum

| Name | Value |
|---- | -----|
| TOO_LARGE | &quot;too_large&quot; |
| FROM_RECORD | &quot;from_record&quot; |
| UNKNOWN_DEFAULT_OPEN_API | &quot;unknown_default_open_api&quot; |



