# Formyl::PromptFetched

## Properties

| Name | Type | Description | Notes |
| ---- | ---- | ----------- | ----- |
| **id** | **String** | The version&#39;s ID; the ETag is it, quoted. |  |
| **name** | **String** |  |  |
| **version** | **Integer** |  |  |
| **label** | **String** |  |  |
| **kind** | [**NewPromptVersionKind**](NewPromptVersionKind.md) |  |  |
| **text** | **String** |  | [optional] |
| **messages** | [**Array&lt;PromptMessage&gt;**](PromptMessage.md) |  | [optional] |
| **variables** | **Array&lt;String&gt;** | The variables in the content, each once, in the order they first appear. |  |
| **model** | [**PromptModel**](PromptModel.md) |  |  |
| **created_at** | **Time** |  |  |

