# PromptVersionMade

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**id** | **uuid::Uuid** |  | 
**prompt_id** | **uuid::Uuid** |  | 
**name** | **String** |  | 
**version** | **i64** |  | 
**kind** | **Kind** |  (enum: text, chat) | 
**text** | Option<**String**> |  | [optional]
**messages** | Option<[**Vec<models::PromptMessage>**](PromptMessage.md)> |  | [optional]
**variables** | **Vec<String>** | The variables in the content, each once, in the order they first appear. | 
**model** | [**models::PromptModel**](PromptModel.md) |  | 
**note** | Option<**String**> |  | 
**author_member_id** | Option<**String**> |  | 
**author_key_id** | Option<**uuid::Uuid**> |  | 
**created_at** | **chrono::DateTime<chrono::FixedOffset>** |  | 
**made** | **bool** | Whether this request made it (201); false for the newest, which has this content and model (200). | 

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


