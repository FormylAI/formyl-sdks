# PromptFetched

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**id** | **uuid::Uuid** | The version's ID; the ETag is it, quoted. | 
**name** | **String** |  | 
**version** | **i64** |  | 
**label** | Option<**String**> |  | 
**kind** | **Kind** |  (enum: text, chat) | 
**text** | Option<**String**> |  | [optional]
**messages** | Option<[**Vec<models::PromptMessage>**](PromptMessage.md)> |  | [optional]
**variables** | **Vec<String>** | The variables in the content, each once, in the order they first appear. | 
**model** | [**models::PromptModel**](PromptModel.md) |  | 
**created_at** | **chrono::DateTime<chrono::FixedOffset>** |  | 

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


