

# TraceSummary


## Properties

| Name | Type | Description | Notes |
|------------ | ------------- | ------------- | -------------|
|**traceId** | **String** |  |  |
|**projectId** | **UUID** |  |  |
|**startUs** | **Long** | The first span&#39;s start. |  |
|**endUs** | **Long** | The last span&#39;s end. |  |
|**durationMs** | **BigDecimal** |  |  |
|**status** | [**StatusEnum**](#StatusEnum) | error when any span is in error. |  |
|**rootName** | **String** | The root span&#39;s (null parent) name; null with no root yet. |  |
|**rootStatus** | [**RootStatusEnum**](#RootStatusEnum) |  |  |
|**rootDurationUs** | **Long** |  |  |
|**spanCount** | **Long** |  |  |
|**errorCount** | **Long** |  |  |
|**calls** | **Long** | Model calls. |  |
|**costMicros** | **Long** | The priced calls&#39; cost, in millionths of a dollar; null when every call is unpriced. |  |
|**unpricedCount** | **Long** | Model calls with no known price. |  |
|**inputTokens** | **Long** |  |  |
|**outputTokens** | **Long** |  |  |
|**models** | [**List&lt;ModelUsage&gt;**](ModelUsage.md) |  |  |
|**tools** | [**List&lt;TraceSummaryToolsInner&gt;**](TraceSummaryToolsInner.md) |  |  |
|**conversationId** | **String** |  |  |
|**formylRun** | **String** |  |  |
|**formylOutput** | **String** |  |  |
|**metadata** | **Map&lt;String, String&gt;** | The root span&#39;s string attributes and formyl.metadata.* ones: at most 50 keys and 4 KiB. |  |
|**serviceName** | **String** |  |  |
|**environment** | **String** |  |  |



## Enum: StatusEnum

| Name | Value |
|---- | -----|
| OK | &quot;ok&quot; |
| ERROR | &quot;error&quot; |
| UNKNOWN_DEFAULT_OPEN_API | &quot;unknown_default_open_api&quot; |



## Enum: RootStatusEnum

| Name | Value |
|---- | -----|
| OK | &quot;ok&quot; |
| ERROR | &quot;error&quot; |
| UNSET | &quot;unset&quot; |
| UNKNOWN_DEFAULT_OPEN_API | &quot;unknown_default_open_api&quot; |



