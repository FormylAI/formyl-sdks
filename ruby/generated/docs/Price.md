# Formyl::Price

## Properties

| Name | Type | Description | Notes |
| ---- | ---- | ----------- | ----- |
| **provider** | **String** |  |  |
| **model** | **String** |  |  |
| **aliases** | **Array&lt;String&gt;** |  |  |
| **input_per_m_tok** | **Float** |  |  |
| **cached_input_per_m_tok** | **Float** | Cached input; a workspace price set without one shows its input price. |  |
| **cache_write_per_m_tok** | **Float** |  |  |
| **output_per_m_tok** | **Float** |  |  |
| **tiers** | [**Array&lt;PriceTier&gt;**](PriceTier.md) |  |  |
| **version** | **Integer** | A workspace price&#39;s version (1, 2, ...), which the spans it prices record; null for a built-in price without one. |  |
| **effective_from** | **Time** |  |  |
| **checked_at** | **Date** | The day a built-in price was read from the vendor&#39;s page, or a workspace price was set. |  |
| **source_url** | **String** | The page a built-in price was read from. |  |

