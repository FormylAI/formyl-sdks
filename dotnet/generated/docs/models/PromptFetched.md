# Formyl.Model.PromptFetched
1.23.0. A version as the prompts service answers a fetch: `text` for a `text` prompt, `messages` for a `chat` prompt. `label` is the label asked for (`latest` included), null for a fetch by version.

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Id** | **Guid** | The version&#39;s ID; the ETag is it, quoted. | 
**Name** | **string** |  | 
**VarVersion** | **long** |  | 
**Kind** | **string** |  | 
**Variables** | **List&lt;string&gt;** | The variables in the content, each once, in the order they first appear. | 
**Model** | [**PromptModel**](PromptModel.md) |  | 
**CreatedAt** | **DateTimeOffset** |  | 
**Label** | **string** |  | 
**Text** | **string** |  | [optional] 
**Messages** | [**List&lt;PromptMessage&gt;**](PromptMessage.md) |  | [optional] 

[[Back to Model list]](../../README.md#documentation-for-models) [[Back to API list]](../../README.md#documentation-for-api-endpoints) [[Back to README]](../../README.md)

