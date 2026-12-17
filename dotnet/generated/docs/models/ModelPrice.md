# Formyl.Model.ModelPrice

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Calls** | **long** | Its calls in the last &#x60;days&#x60; days; 0 for a workspace price not used. | 
**UnpricedCalls** | **long** | Of those, the calls priced by nothing when they arrived. | 
**Source** | **PriceSource** |  | 
**Upcoming** | [**List&lt;Price&gt;**](Price.md) | The workspace&#39;s own versions set for a later date that will price a call of the model, each from its &#x60;effectiveFrom&#x60;, soonest first. | 
**Provider** | **string** | As the calls named it; null when they named none. | 
**Model** | **string** |  | 
**LastSeenUs** | **long** | The latest start of a trace part that called it (UTC microseconds); null when not used. | 
**Price** | [**Price**](Price.md) | The price a call of it would be priced by now; null when none applies. | 
**Machines** | [**List&lt;ModelMachine&gt;**](ModelMachine.md) | (1.50.0) The workspace&#39;s live machines serving the model by the prices rule (listComputeMachines), by name: while one runs, a call of the model is priced by its time once its hour settles, not by &#x60;price&#x60; (which prices the calls outside every period). Absent when no machine serves it. | [optional] 

[[Back to Model list]](../../README.md#documentation-for-models) [[Back to API list]](../../README.md#documentation-for-api-endpoints) [[Back to README]](../../README.md)

