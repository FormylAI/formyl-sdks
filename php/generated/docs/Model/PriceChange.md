# PriceChange

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**provider** | **string** | Lowercased when kept. |
**model** | **string** |  |
**aliases** | **string[]** | Other model names its calls go by (a deployment&#39;s name, say). | [optional]
**prices** | [**\Formyl\Model\Rates**](Rates.md) |  |
**tiers** | [**\Formyl\Model\PriceChangeTiersInner[]**](PriceChangeTiersInner.md) | Prices by prompt length: a call with more input tokens than a tier&#39;s &#x60;aboveInputTokens&#x60; is priced at the highest such tier&#39;s rates. Thresholds are distinct. | [optional]
**effective_from** | **string** | An ISO 8601 date-time with a zone, or a date (midnight UTC): the earliest start of a call it prices. See setPrice for the default. It is kept to the millisecond (finer digits are dropped), and \&quot;the same &#x60;effectiveFrom&#x60;\&quot;, which replaces a version, means the same millisecond: send a version&#39;s &#x60;effectiveFrom&#x60; as setPrice or listPrices answered it. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
