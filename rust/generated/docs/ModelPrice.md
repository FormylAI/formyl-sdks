# ModelPrice

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**provider** | Option<**String**> | As the calls named it; null when they named none. | 
**model** | Option<**String**> |  | 
**calls** | **i64** | Its calls in the last `days` days; 0 for a workspace price not used. | 
**unpriced_calls** | **i64** | Of those, the calls priced by nothing when they arrived. | 
**last_seen_us** | Option<**i64**> | The latest start of a trace part that called it (UTC microseconds); null when not used. | 
**source** | [**models::PriceSource**](PriceSource.md) |  | 
**price** | Option<[**models::Price**](Price.md)> | The price a call of it would be priced by now; null when none applies. | 
**upcoming** | [**Vec<models::Price>**](Price.md) | The workspace's own versions set for a later date that will price a call of the model, each from its `effectiveFrom`, soonest first. | 

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


