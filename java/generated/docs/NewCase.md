

# NewCase


## Properties

| Name | Type | Description | Notes |
|------------ | ------------- | ------------- | -------------|
|**key** | **String** | Unique in the version; any well-formed Unicode text without control characters. Runs match outputs to cases by it. |  |
|**input** | **Object** | What the agent is given: any JSON value. |  |
|**expected** | **Object** | What it should answer, when known: any JSON value. Null or left out when not. |  [optional] |
|**metadata** | **Map&lt;String, Object&gt;** |  |  [optional] |
|**source** | [**SourceEnum**](#SourceEnum) | &#x60;written&#x60; for a case a person or a coding agent wrote; &#x60;upload&#x60; for one sent from elsewhere. |  [optional] |



## Enum: SourceEnum

| Name | Value |
|---- | -----|
| UPLOAD | &quot;upload&quot; |
| WRITTEN | &quot;written&quot; |
| UNKNOWN_DEFAULT_OPEN_API | &quot;unknown_default_open_api&quot; |



