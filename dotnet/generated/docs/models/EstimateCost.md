# Formyl.Model.EstimateCost

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Arms** | **string** | &#x60;both&#x60; or &#x60;candidate&#x60;: the runs costed. | 
**Unpriced** | [**EstimateCostUnpriced**](EstimateCostUnpriced.md) |  | 
**PerOutput** | [**EstimateCostPerOutput**](EstimateCostPerOutput.md) |  | 
**TotalMicros** | [**EstimateRange**](EstimateRange.md) | The planned run&#39;s cost, cases × trials × the per-output cost (the judge part only when &#x60;agentMicros&#x60; is null), the low count with the low cost and the high with the high; with &#x60;arms&#x3D;both&#x60; its ends err high, as &#x60;perOutput&#x60;&#39;s do. Null when &#x60;perOutput&#x60; is. | 
**MissingTraces** | [**EstimateCount**](EstimateCount.md) | Agent trials completed &#x60;ok&#x60; with no trace (with &#x60;no_traces&#x60;, every one of the untraced run&#39;s); null when traces couldn&#39;t be read (&#x60;unavailable&#x60;). | 
**Reason** | **string** | Null with the full cost; &#x60;mostly_unpriced&#x60; (no cost), &#x60;no_traces&#x60; or &#x60;unavailable&#x60; (the judge part only; no cost when &#x60;perOutput&#x60; is null). A string, so later values don&#39;t break a client. | 

[[Back to Model list]](../../README.md#documentation-for-models) [[Back to API list]](../../README.md#documentation-for-api-endpoints) [[Back to README]](../../README.md)

