# Formyl.Model.PromptVersionMade

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Id** | **Guid** |  | 
**PromptId** | **Guid** |  | 
**Name** | **string** |  | 
**VarVersion** | **long** |  | 
**Kind** | **string** |  | 
**Variables** | **List&lt;string&gt;** | The variables in the content, each once, in the order they first appear. | 
**Model** | [**PromptModel**](PromptModel.md) |  | 
**CreatedAt** | **DateTimeOffset** |  | 
**Made** | **bool** | Whether this request made it (201); false for the newest, which has this content and model (200). | 
**Text** | **string** |  | [optional] 
**Messages** | [**List&lt;PromptMessage&gt;**](PromptMessage.md) |  | [optional] 
**Note** | **string** |  | 
**AuthorMemberId** | **string** |  | 
**AuthorKeyId** | **Guid** |  | 

[[Back to Model list]](../../README.md#documentation-for-models) [[Back to API list]](../../README.md#documentation-for-api-endpoints) [[Back to README]](../../README.md)

