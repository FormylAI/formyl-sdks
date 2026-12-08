# Formyl.Model.PromptVersion
1.22.0. One version of a prompt, never changed: `text` for a `text` prompt, `messages` for a `chat` prompt. Its author is a member (`authorMemberId`, a Clerk user ID) or an API key (`authorKeyId`).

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
**Text** | **string** |  | [optional] 
**Messages** | [**List&lt;PromptMessage&gt;**](PromptMessage.md) |  | [optional] 
**Note** | **string** |  | 
**AuthorMemberId** | **string** |  | 
**AuthorKeyId** | **Guid** |  | 

[[Back to Model list]](../../README.md#documentation-for-models) [[Back to API list]](../../README.md#documentation-for-api-endpoints) [[Back to README]](../../README.md)

