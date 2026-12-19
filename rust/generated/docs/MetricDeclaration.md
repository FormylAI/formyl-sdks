# MetricDeclaration

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**direction** | **Direction** | Anything else is 400 `invalid_direction`. (enum: higher, lower, informational) | 
**unit** | Option<**String**> | Shown beside the numbers (`ms`, `reads`); display only, never converted. 1 to 24 characters, no control character, else 400 `invalid_unit`. Absent or null: none. | [optional]
**ratio** | Option<[**models::MetricRatio**](MetricRatio.md)> | 1.56.0. Declares the metric a rate of two output metrics, so comparisons answer its totals. Absent keeps the stored ratio; null removes it. Every ratio failure is 400 `invalid_ratio` (setMetric's description has the rules). | [optional]

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


