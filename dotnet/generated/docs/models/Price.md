# Formyl.Model.Price

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Provider** | **string** |  | 
**Model** | **string** |  | 
**Aliases** | **List&lt;string&gt;** |  | 
**InputPerMTok** | **double** |  | 
**CachedInputPerMTok** | **double** | Cached input; a workspace price set without one shows its input price. | 
**OutputPerMTok** | **double** |  | 
**CheckedAt** | **DateOnly** | The day a built-in price was read from the vendor&#39;s page, or a workspace price was set. | 
**CacheWritePerMTok** | **double** |  | 
**Tiers** | [**List&lt;PriceTier&gt;**](PriceTier.md) |  | 
**VarVersion** | **long** | A workspace price&#39;s version (1, 2, ...), which the spans it prices record; null for a built-in price without one. | 
**EffectiveFrom** | **DateTimeOffset** |  | 
**SourceUrl** | **string** | The page a built-in price was read from. | 

[[Back to Model list]](../../README.md#documentation-for-models) [[Back to API list]](../../README.md#documentation-for-api-endpoints) [[Back to README]](../../README.md)

