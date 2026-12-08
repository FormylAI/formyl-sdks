

# NewPromptVersion

1.22.0. A `text` prompt gives `text`, a `chat` prompt `messages` (1 to 100), and never both.

## Properties

| Name | Type | Description | Notes |
|------------ | ------------- | ------------- | -------------|
|**kind** | [**KindEnum**](#KindEnum) |  |  |
|**text** | **String** |  |  [optional] |
|**messages** | [**List&lt;PromptMessage&gt;**](PromptMessage.md) |  |  [optional] |
|**model** | [**PromptModel**](PromptModel.md) |  |  |
|**note** | **String** | What changed, for people; no part of the version&#39;s identity. |  [optional] |



## Enum: KindEnum

| Name | Value |
|---- | -----|
| TEXT | &quot;text&quot; |
| CHAT | &quot;chat&quot; |
| UNKNOWN_DEFAULT_OPEN_API | &quot;unknown_default_open_api&quot; |



