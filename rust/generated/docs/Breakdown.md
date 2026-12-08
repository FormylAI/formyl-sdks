# Breakdown

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**cases** | **i64** | Matched cases with a traced output in both runs. | 
**traces** | [**models::BreakdownTraces**](BreakdownTraces.md) |  | 
**cost_per_case** | [**models::BreakdownCostPerCase**](BreakdownCostPerCase.md) |  | 
**duration_per_case** | [**models::TraceMetric**](TraceMetric.md) | A case's traced trials' mean duration (first start to last end), in µs. | 
**models** | [**Vec<models::ModelBreakdown>**](ModelBreakdown.md) | The models either run called (the 20 with the most calls), in a fixed order (by provider, then model). | 
**tools** | [**Vec<models::ToolBreakdown>**](ToolBreakdown.md) | The tools either run called (the 20 with the most calls), by name. | 
**omitted** | [**models::BreakdownOmitted**](BreakdownOmitted.md) |  | 

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


