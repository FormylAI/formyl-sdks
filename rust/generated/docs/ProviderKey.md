# ProviderKey

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**id** | **uuid::Uuid** |  | 
**name** | **String** |  | 
**provider** | [**models::ProviderName**](ProviderName.md) |  | 
**base_url** | Option<**String**> | An `openai_compatible` key's endpoint; null for every other provider. | 
**last4** | **String** | The key's last four characters. | 
**created_at** | **chrono::DateTime<chrono::FixedOffset>** |  | 
**last_used_at** | Option<**chrono::DateTime<chrono::FixedOffset>**> | When a judge last used it (to the minute), or null. | 

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


