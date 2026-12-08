

# PromptRefused


## Properties

| Name | Type | Description | Notes |
|------------ | ------------- | ------------- | -------------|
|**error** | [**ErrorEnum**](#ErrorEnum) |  |  |
|**field** | **String** | For &#x60;invalid_model&#x60;, the setting refused. |  [optional] |
|**limit** | **Long** | For a &#x60;limit_*&#x60;, the limit. |  [optional] |



## Enum: ErrorEnum

| Name | Value |
|---- | -----|
| INVALID_NAME | &quot;invalid_name&quot; |
| INVALID_MODEL | &quot;invalid_model&quot; |
| INVALID_LABEL | &quot;invalid_label&quot; |
| RESERVED_LABEL | &quot;reserved_label&quot; |
| LIMIT_MESSAGES | &quot;limit_messages&quot; |
| LIMIT_VARIABLES | &quot;limit_variables&quot; |
| LIMIT_NOTE | &quot;limit_note&quot; |
| LIMIT_VERSIONS | &quot;limit_versions&quot; |
| LIMIT_PROMPTS | &quot;limit_prompts&quot; |
| LIMIT_LABELS | &quot;limit_labels&quot; |
| UNKNOWN_DEFAULT_OPEN_API | &quot;unknown_default_open_api&quot; |



