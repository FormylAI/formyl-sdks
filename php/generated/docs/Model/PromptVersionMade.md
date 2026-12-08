# PromptVersionMade

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**id** | **string** |  |
**prompt_id** | **string** |  |
**name** | **string** |  |
**version** | **int** |  |
**kind** | **string** |  |
**text** | **string** |  | [optional]
**messages** | [**\Formyl\Model\PromptMessage[]**](PromptMessage.md) |  | [optional]
**variables** | **string[]** | The variables in the content, each once, in the order they first appear. |
**model** | [**\Formyl\Model\PromptModel**](PromptModel.md) |  |
**note** | **string** |  |
**author_member_id** | **string** |  |
**author_key_id** | **string** |  |
**created_at** | **\DateTime** |  |
**made** | **bool** | Whether this request made it (201); false for the newest, which has this content and model (200). |

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
