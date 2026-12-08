

# PricedModel


## Properties

| Name | Type | Description | Notes |
|------------ | ------------- | ------------- | -------------|
|**model** | **String** |  |  |
|**aliases** | **List&lt;String&gt;** | Other names a call of it is priced by, as its price in force lists them (at most 20). |  |
|**source** | [**SourceEnum**](#SourceEnum) | Whose price a call of it starting now is priced by, by the prices rule: &#x60;workspace&#x60; when it is one of the workspace&#39;s own (its own price of the model, or of another model that names it as an alias), else &#x60;builtin&#x60;. |  |



## Enum: SourceEnum

| Name | Value |
|---- | -----|
| WORKSPACE | &quot;workspace&quot; |
| BUILTIN | &quot;builtin&quot; |
| UNKNOWN_DEFAULT_OPEN_API | &quot;unknown_default_open_api&quot; |



