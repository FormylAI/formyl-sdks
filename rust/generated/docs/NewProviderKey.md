# NewProviderKey

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**name** | **String** | Unique in the workspace, such as \"Anthropic, judges\". No control characters. | 
**provider** | [**models::ProviderName**](ProviderName.md) |  | 
**key** | **String** | The provider's API key. Never answered after it is saved. | 
**base_url** | Option<**String**> | `openai_compatible` only, and required there: the HTTPS endpoint the OpenAI paths go under, such as `https://models.example.com/v1`. Kept without a trailing slash. | [optional]

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


