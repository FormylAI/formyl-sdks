# PriceChange

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**provider** | **String** | Lowercased when kept. | 
**model** | **String** |  | 
**aliases** | Option<**Vec<String>**> | Other model names its calls go by (a deployment's name, say). | [optional]
**prices** | [**models::Rates**](Rates.md) |  | 
**tiers** | Option<[**Vec<models::PriceChangeTiersInner>**](PriceChangeTiersInner.md)> | Prices by prompt length: a call with more input tokens than a tier's `aboveInputTokens` is priced at the highest such tier's rates. Thresholds are distinct. | [optional]
**effective_from** | Option<**String**> | An ISO 8601 date-time with a zone, or a date (midnight UTC): the earliest start of a call it prices. See setPrice for the default. It is kept to the millisecond (finer digits are dropped), and \"the same `effectiveFrom`\", which replaces a version, means the same millisecond: send a version's `effectiveFrom` as setPrice or listPrices answered it. | [optional]

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


