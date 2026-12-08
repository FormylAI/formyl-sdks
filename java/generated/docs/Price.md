

# Price


## Properties

| Name | Type | Description | Notes |
|------------ | ------------- | ------------- | -------------|
|**provider** | **String** |  |  |
|**model** | **String** |  |  |
|**aliases** | **List&lt;String&gt;** |  |  |
|**inputPerMTok** | **BigDecimal** |  |  |
|**cachedInputPerMTok** | **BigDecimal** | Cached input; a workspace price set without one shows its input price. |  |
|**cacheWritePerMTok** | **BigDecimal** |  |  |
|**outputPerMTok** | **BigDecimal** |  |  |
|**tiers** | [**List&lt;PriceTier&gt;**](PriceTier.md) |  |  |
|**version** | **Long** | A workspace price&#39;s version (1, 2, ...), which the spans it prices record; null for a built-in price without one. |  |
|**effectiveFrom** | **OffsetDateTime** |  |  |
|**checkedAt** | **LocalDate** | The day a built-in price was read from the vendor&#39;s page, or a workspace price was set. |  |
|**sourceUrl** | **String** | The page a built-in price was read from. |  |



