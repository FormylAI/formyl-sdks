# Formyl::PromptVersionMade

## Properties

| Name | Type | Description | Notes |
| ---- | ---- | ----------- | ----- |
| **id** | **String** |  |  |
| **prompt_id** | **String** |  |  |
| **name** | **String** |  |  |
| **version** | **Integer** |  |  |
| **kind** | [**NewPromptVersionKind**](NewPromptVersionKind.md) |  |  |
| **text** | **String** |  | [optional] |
| **messages** | [**Array&lt;PromptMessage&gt;**](PromptMessage.md) |  | [optional] |
| **variables** | **Array&lt;String&gt;** | The variables in the content, each once, in the order they first appear. |  |
| **model** | [**PromptModel**](PromptModel.md) |  |  |
| **note** | **String** |  |  |
| **author_member_id** | **String** |  |  |
| **author_key_id** | **String** |  |  |
| **created_at** | **Time** |  |  |
| **made** | **Boolean** | Whether this request made it (201); false for the newest, which has this content and model (200). |  |

