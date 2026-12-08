

# PromptFetched

1.23.0. A version as the prompts service answers a fetch: `text` for a `text` prompt, `messages` for a `chat` prompt. `label` is the label asked for (`latest` included), null for a fetch by version.

## Properties

| Name | Type | Description | Notes |
|------------ | ------------- | ------------- | -------------|
|**id** | **UUID** | The version&#39;s ID; the ETag is it, quoted. |  |
|**name** | **String** |  |  |
|**version** | **Long** |  |  |
|**label** | **String** |  |  |
|**kind** | [**KindEnum**](#KindEnum) |  |  |
|**text** | **String** |  |  [optional] |
|**messages** | [**List&lt;PromptMessage&gt;**](PromptMessage.md) |  |  [optional] |
|**variables** | **List&lt;String&gt;** | The variables in the content, each once, in the order they first appear. |  |
|**model** | [**PromptModel**](PromptModel.md) |  |  |
|**createdAt** | **OffsetDateTime** |  |  |



## Enum: KindEnum

| Name | Value |
|---- | -----|
| TEXT | &quot;text&quot; |
| CHAT | &quot;chat&quot; |
| UNKNOWN_DEFAULT_OPEN_API | &quot;unknown_default_open_api&quot; |



