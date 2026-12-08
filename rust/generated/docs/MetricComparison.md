# MetricComparison

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**metric** | **String** |  | 
**built_in** | **bool** | True for `agent_error_rate`, formyl's own (per matched case, the share of its trials whose agent failed), listed first; false for a metric of the outputs. | 
**direction** | **Direction** |  (enum: higher_is_better, lower_is_better) | 
**present_in** | [**models::PresentIn**](PresentIn.md) |  | 
**verdict** | Option<[**models::Verdict**](Verdict.md)> | For a metric both runs' outputs carry; null otherwise. | 
**missing** | **i64** | Trials of the matched cases completed `ok` without the metric, both runs together. | 

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


