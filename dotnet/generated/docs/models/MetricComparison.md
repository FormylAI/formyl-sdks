# Formyl.Model.MetricComparison

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Metric** | **string** |  | 
**BuiltIn** | **bool** | True for &#x60;agent_error_rate&#x60;, formyl&#39;s own (per matched case, the share of its trials whose agent failed), listed first; false for a metric of the outputs. | 
**Direction** | **string** |  | 
**PresentIn** | **PresentIn** |  | 
**Missing** | **long** | Trials of the matched cases completed &#x60;ok&#x60; without the metric, both runs together. | 
**Verdict** | [**Verdict**](Verdict.md) | For a metric both runs&#39; outputs carry; null otherwise. | 

[[Back to Model list]](../../README.md#documentation-for-models) [[Back to API list]](../../README.md#documentation-for-api-endpoints) [[Back to README]](../../README.md)

