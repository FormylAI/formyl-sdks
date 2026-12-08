# Formyl.Model.PriceChange

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Provider** | **string** | Lowercased when kept. | 
**Model** | **string** |  | 
**Prices** | [**Rates**](Rates.md) |  | 
**Aliases** | **List&lt;string&gt;** | Other model names its calls go by (a deployment&#39;s name, say). | [optional] 
**Tiers** | [**List&lt;PriceChangeTiersInner&gt;**](PriceChangeTiersInner.md) | Prices by prompt length: a call with more input tokens than a tier&#39;s &#x60;aboveInputTokens&#x60; is priced at the highest such tier&#39;s rates. Thresholds are distinct. | [optional] 
**EffectiveFrom** | **string** | An ISO 8601 date-time with a zone, or a date (midnight UTC): the earliest start of a call it prices. See setPrice for the default. It is kept to the millisecond (finer digits are dropped), and \&quot;the same &#x60;effectiveFrom&#x60;\&quot;, which replaces a version, means the same millisecond: send a version&#39;s &#x60;effectiveFrom&#x60; as setPrice or listPrices answered it. | [optional] 

[[Back to Model list]](../../README.md#documentation-for-models) [[Back to API list]](../../README.md#documentation-for-api-endpoints) [[Back to README]](../../README.md)

