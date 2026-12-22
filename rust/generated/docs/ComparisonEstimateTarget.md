# ComparisonEstimateTarget

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**scorer** | Option<[**models::EstimateScorer**](EstimateScorer.md)> | The scorer sized; null for a metric. | 
**metric** | Option<**String**> | The metric sized; null for a scorer. | 
**direction** | **String** | `higher_is_better` or `lower_is_better`, as `getComparison` gives it. | 
**value_type** | **String** | The scorer's value type; `number` for a metric. | 
**over** | Option<**f64**> | 1.63.0. The threshold of a share target asked with `over`. | [optional]
**under** | Option<**f64**> | 1.63.0. The threshold of a share target asked with `under`. | [optional]

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


