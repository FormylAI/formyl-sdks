# Repricing

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**id** | **uuid::Uuid** |  | 
**provider** | **String** |  | 
**model** | **String** | The model whose price changed; its aliases' calls are repriced too. | 
**applies_from** | **chrono::DateTime<chrono::FixedOffset>** | The spans that start from then on (within the retention) are priced again. | 
**price_version** | Option<**i64**> | The version of the price that changed; null for a deleted price. | 
**cause** | **Cause** | `set_price` and `delete_price` (the workspace's own price set or deleted), `builtin` (formyl's table changed), or `seed` (a price set before repricing existed, repriced once). (enum: set_price, delete_price, builtin, seed) | 
**status** | **Status** |  (enum: pending, complete) | 
**spans_repriced** | Option<**i64**> | The spans whose price changed, across the workspace's projects, once complete; null while pending, and always null for a key limited to a project. | 
**created_at** | **chrono::DateTime<chrono::FixedOffset>** |  | 
**completed_at** | Option<**chrono::DateTime<chrono::FixedOffset>**> |  | 
**change** | Option<[**models::RepricingChange**](RepricingChange.md)> | 1.30.0. The price the model's calls were priced at before the repricing and after it; null when the version it names can't be read. Every 1.30.0 api answers it; absent from an older api, which a client reads as not known. | [optional]

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


