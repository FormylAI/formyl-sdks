# Formyl.Model.ComparisonEstimateTarget

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Direction** | **string** | &#x60;higher_is_better&#x60; or &#x60;lower_is_better&#x60;, as &#x60;getComparison&#x60; gives it. | 
**ValueType** | **string** | The scorer&#39;s value type; &#x60;number&#x60; for a metric. | 
**Scorer** | [**EstimateScorer**](EstimateScorer.md) | The scorer sized; null for a metric. | 
**Metric** | **string** | The metric sized; null for a scorer. | 
**Over** | **double** | 1.63.0. The threshold of a share target asked with &#x60;over&#x60;. | [optional] 
**Under** | **double** | 1.63.0. The threshold of a share target asked with &#x60;under&#x60;. | [optional] 

[[Back to Model list]](../../README.md#documentation-for-models) [[Back to API list]](../../README.md#documentation-for-api-endpoints) [[Back to README]](../../README.md)

