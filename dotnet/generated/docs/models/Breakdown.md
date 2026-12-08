# Formyl.Model.Breakdown
A candidate's breakdown against the baseline (1.9.0), over the matched cases both runs traced.

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Cases** | **long** | Matched cases with a traced output in both runs. | 
**Traces** | [**BreakdownTraces**](BreakdownTraces.md) |  | 
**CostPerCase** | [**BreakdownCostPerCase**](BreakdownCostPerCase.md) |  | 
**DurationPerCase** | [**TraceMetric**](TraceMetric.md) | A case&#39;s traced trials&#39; mean duration (first start to last end), in µs. | 
**Models** | [**List&lt;ModelBreakdown&gt;**](ModelBreakdown.md) | The models either run called (the 20 with the most calls), in a fixed order (by provider, then model). | 
**Tools** | [**List&lt;ToolBreakdown&gt;**](ToolBreakdown.md) | The tools either run called (the 20 with the most calls), by name. | 
**Omitted** | [**BreakdownOmitted**](BreakdownOmitted.md) |  | 

[[Back to Model list]](../../README.md#documentation-for-models) [[Back to API list]](../../README.md#documentation-for-api-endpoints) [[Back to README]](../../README.md)

