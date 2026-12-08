# Price

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**provider** | **String** |  | 
**model** | **String** |  | 
**aliases** | **Vec<String>** |  | 
**input_per_m_tok** | **f64** |  | 
**cached_input_per_m_tok** | **f64** | Cached input; a workspace price set without one shows its input price. | 
**cache_write_per_m_tok** | Option<**f64**> |  | 
**output_per_m_tok** | **f64** |  | 
**tiers** | Option<[**Vec<models::PriceTier>**](PriceTier.md)> |  | 
**version** | Option<**i64**> | A workspace price's version (1, 2, ...), which the spans it prices record; null for a built-in price without one. | 
**effective_from** | Option<**chrono::DateTime<chrono::FixedOffset>**> |  | 
**checked_at** | **chrono::NaiveDate** | The day a built-in price was read from the vendor's page, or a workspace price was set. | 
**source_url** | Option<**String**> | The page a built-in price was read from. | 

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


