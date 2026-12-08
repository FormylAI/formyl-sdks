

# CaseConflict


## Properties

| Name | Type | Description | Notes |
|------------ | ------------- | ------------- | -------------|
|**error** | [**ErrorEnum**](#ErrorEnum) |  |  |
|**keys** | **List&lt;String&gt;** | For &#x60;duplicate_key&#x60;, the keys the version holds or that were sent twice. |  [optional] |
|**traceIds** | **List&lt;String&gt;** | For addCasesFromTraces&#39; &#x60;duplicate_key&#x60; (1.10.0), the traces whose cases would have those keys. |  [optional] |



## Enum: ErrorEnum

| Name | Value |
|---- | -----|
| VERSION_FROZEN | &quot;version_frozen&quot; |
| DUPLICATE_KEY | &quot;duplicate_key&quot; |
| UNKNOWN_DEFAULT_OPEN_API | &quot;unknown_default_open_api&quot; |



