# Price

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**provider** | **string** |  |
**model** | **string** |  |
**aliases** | **string[]** |  |
**input_per_m_tok** | **float** |  |
**cached_input_per_m_tok** | **float** | Cached input; a workspace price set without one shows its input price. |
**cache_write_per_m_tok** | **float** |  |
**output_per_m_tok** | **float** |  |
**tiers** | [**\Formyl\Model\PriceTier[]**](PriceTier.md) |  |
**version** | **int** | A workspace price&#39;s version (1, 2, ...), which the spans it prices record; null for a built-in price without one. |
**effective_from** | **\DateTime** |  |
**checked_at** | **\DateTime** | The day a built-in price was read from the vendor&#39;s page, or a workspace price was set. |
**source_url** | **string** | The page a built-in price was read from. |

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
