# Formyl.Model.DailyTotalsRow
One day's (with `groupBy=day`) or one model's (with `groupBy=model`) totals. Cost is in micros (millionths of a dollar) of the priced model calls. `model` is \"\" for the spans that name no model.

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Spans** | **long** |  | 
**ModelSpans** | **long** | Model calls. | 
**InputTokens** | **long** |  | 
**OutputTokens** | **long** |  | 
**CostMicros** | **long** |  | 
**UnpricedSpans** | **long** | Model calls with no known price. | 
**Errors** | **long** |  | 
**LatencyP50Us** | **long** |  | 
**LatencyP95Us** | **long** |  | 
**LatencyP99Us** | **long** |  | 
**Day** | **DateOnly** |  | [optional] 
**Model** | **string** |  | [optional] 
**Provider** | **string** |  | [optional] 

[[Back to Model list]](../../README.md#documentation-for-models) [[Back to API list]](../../README.md#documentation-for-api-endpoints) [[Back to README]](../../README.md)

