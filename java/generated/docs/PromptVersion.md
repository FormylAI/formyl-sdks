

# PromptVersion

1.22.0. One version of a prompt, never changed: `text` for a `text` prompt, `messages` for a `chat` prompt. Its author is a member (`authorMemberId`, a Clerk user ID) or an API key (`authorKeyId`).

## Properties

| Name | Type | Description | Notes |
|------------ | ------------- | ------------- | -------------|
|**id** | **UUID** |  |  |
|**promptId** | **UUID** |  |  |
|**name** | **String** |  |  |
|**version** | **Long** |  |  |
|**kind** | [**KindEnum**](#KindEnum) |  |  |
|**text** | **String** |  |  [optional] |
|**messages** | [**List&lt;PromptMessage&gt;**](PromptMessage.md) |  |  [optional] |
|**variables** | **List&lt;String&gt;** | The variables in the content, each once, in the order they first appear. |  |
|**model** | [**PromptModel**](PromptModel.md) |  |  |
|**note** | **String** |  |  |
|**authorMemberId** | **String** |  |  |
|**authorKeyId** | **UUID** |  |  |
|**createdAt** | **OffsetDateTime** |  |  |



## Enum: KindEnum

| Name | Value |
|---- | -----|
| TEXT | &quot;text&quot; |
| CHAT | &quot;chat&quot; |
| UNKNOWN_DEFAULT_OPEN_API | &quot;unknown_default_open_api&quot; |



