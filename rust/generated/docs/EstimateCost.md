# EstimateCost

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**arms** | **String** | `both` or `candidate`: the runs costed. | 
**per_output** | Option<[**models::EstimateCostPerOutput**](EstimateCostPerOutput.md)> |  | 
**total_micros** | Option<[**models::EstimateRange**](EstimateRange.md)> | The planned run's cost, cases × trials × the per-output cost (the judge part only when `agentMicros` is null), the low count with the low cost and the high with the high; with `arms=both` its ends err high, as `perOutput`'s do. Null when `perOutput` is. | 
**unpriced** | [**models::EstimateCostUnpriced**](EstimateCostUnpriced.md) |  | 
**missing_traces** | Option<[**models::EstimateCount**](EstimateCount.md)> | Agent trials completed `ok` with no trace (with `no_traces`, every one of the untraced run's); null when traces couldn't be read (`unavailable`). | 
**reason** | Option<**String**> | Null with the full cost; `mostly_unpriced` (no cost), `no_traces` or `unavailable` (the judge part only; no cost when `perOutput` is null). A string, so later values don't break a client. | 

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


