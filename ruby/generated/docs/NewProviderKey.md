# Formyl::NewProviderKey

## Properties

| Name | Type | Description | Notes |
| ---- | ---- | ----------- | ----- |
| **name** | **String** | Unique in the workspace, such as \&quot;Anthropic, judges\&quot;. No control characters. |  |
| **provider** | [**ProviderName**](ProviderName.md) |  |  |
| **key** | **String** | The provider&#39;s API key. Never answered after it is saved. |  |
| **base_url** | **String** | &#x60;openai_compatible&#x60; only, and required there: the HTTPS endpoint the OpenAI paths go under, such as &#x60;https://models.example.com/v1&#x60;. Kept without a trailing slash. | [optional] |

