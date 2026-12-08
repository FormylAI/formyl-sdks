

# ModelCase


## Properties

| Name | Type | Description | Notes |
|------------ | ------------- | ------------- | -------------|
|**key** | **String** |  |  |
|**input** | **Object** | Any JSON value. |  |
|**expected** | **Object** | Any JSON value, or null when there is none. |  |
|**metadata** | **Map&lt;String, Object&gt;** |  |  |
|**source** | [**SourceEnum**](#SourceEnum) | &#x60;trace&#x60; for a case made from a trace (then &#x60;traceId&#x60; is set). |  |
|**traceId** | **String** |  |  |
|**createdAt** | **OffsetDateTime** |  |  |



## Enum: SourceEnum

| Name | Value |
|---- | -----|
| TRACE | &quot;trace&quot; |
| UPLOAD | &quot;upload&quot; |
| WRITTEN | &quot;written&quot; |
| UNKNOWN_DEFAULT_OPEN_API | &quot;unknown_default_open_api&quot; |



