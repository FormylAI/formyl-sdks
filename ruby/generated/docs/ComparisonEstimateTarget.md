# Formyl::ComparisonEstimateTarget

## Properties

| Name | Type | Description | Notes |
| ---- | ---- | ----------- | ----- |
| **scorer** | [**EstimateScorer**](EstimateScorer.md) | The scorer sized; null for a metric. |  |
| **metric** | **String** | The metric sized; null for a scorer. |  |
| **direction** | **String** | &#x60;higher_is_better&#x60; or &#x60;lower_is_better&#x60;, as &#x60;getComparison&#x60; gives it. |  |
| **value_type** | **String** | The scorer&#39;s value type; &#x60;number&#x60; for a metric. |  |
| **over** | **Float** | 1.63.0. The threshold of a share target asked with &#x60;over&#x60;. | [optional] |
| **under** | **Float** | 1.63.0. The threshold of a share target asked with &#x60;under&#x60;. | [optional] |

