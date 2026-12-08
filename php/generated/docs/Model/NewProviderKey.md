# NewProviderKey

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**name** | **string** | Unique in the workspace, such as \&quot;Anthropic, judges\&quot;. No control characters. |
**provider** | [**\Formyl\Model\ProviderName**](ProviderName.md) |  |
**key** | **string** | The provider&#39;s API key. Never answered after it is saved. |
**base_url** | **string** | &#x60;openai_compatible&#x60; only, and required there: the HTTPS endpoint the OpenAI paths go under, such as &#x60;https://models.example.com/v1&#x60;. Kept without a trailing slash. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
