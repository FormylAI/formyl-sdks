

# PromptVersionMade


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
|**made** | **Boolean** | Whether this request made it (201); false for the newest, which has this content and model (200). |  |



## Enum: KindEnum

| Name | Value |
|---- | -----|
| TEXT | &quot;text&quot; |
| CHAT | &quot;chat&quot; |
| UNKNOWN_DEFAULT_OPEN_API | &quot;unknown_default_open_api&quot; |



