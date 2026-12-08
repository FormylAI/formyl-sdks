

# TraceNotFound


## Properties

| Name | Type | Description | Notes |
|------------ | ------------- | ------------- | -------------|
|**error** | [**ErrorEnum**](#ErrorEnum) |  |  |
|**traceIds** | **List&lt;String&gt;** | For &#x60;trace_not_found&#x60;, the trace IDs sent that the project doesn&#39;t hold (another project&#39;s or workspace&#39;s, deleted, unknown, or not arrived yet), in the order sent. The same answer whoever holds them. |  [optional] |



## Enum: ErrorEnum

| Name | Value |
|---- | -----|
| NOT_FOUND | &quot;not_found&quot; |
| UNKNOWN_PROJECT | &quot;unknown_project&quot; |
| TRACE_NOT_FOUND | &quot;trace_not_found&quot; |
| UNKNOWN_DEFAULT_OPEN_API | &quot;unknown_default_open_api&quot; |



