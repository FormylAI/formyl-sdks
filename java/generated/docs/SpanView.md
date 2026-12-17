

# SpanView


## Properties

| Name | Type | Description | Notes |
|------------ | ------------- | ------------- | -------------|
|**spanId** | **String** |  |  |
|**parentSpanId** | **String** |  |  |
|**name** | **String** |  |  |
|**kind** | [**KindEnum**](#KindEnum) |  |  |
|**startUs** | **Long** |  |  |
|**endUs** | **Long** |  |  |
|**durationUs** | **Long** |  |  |
|**status** | [**StatusEnum**](#StatusEnum) |  |  |
|**statusMessage** | **String** |  |  |
|**provider** | **String** |  |  |
|**model** | **String** |  |  |
|**inputTokens** | **Long** |  |  |
|**cachedInputTokens** | **Long** |  |  |
|**outputTokens** | **Long** |  |  |
|**costMicros** | **Long** | Null exactly when the call is unpriced. |  |
|**priced** | **Boolean** |  |  |
|**priceSource** | [**PriceSourceEnum**](#PriceSourceEnum) | (1.11.0) How the span&#39;s cost was priced: the cost its sender reported (&#x60;formyl.cost_usd&#x60;, or its instrumentation&#39;s own cost attribute), the workspace&#39;s own price, the built-in table, or &#x60;none&#x60;, exactly when the span is unpriced (only model calls are priced, so every other span is &#x60;none&#x60;). Null for a span stored before formyl recorded it. |  [optional] |
|**priceVersion** | **Long** | (1.13.0) The version of the price that priced it: a workspace price&#39;s version (listPrices, setPrice), or a built-in price&#39;s. Null for a reported cost, an unpriced span, or a span stored before formyl recorded it. |  [optional] |
|**toolName** | **String** |  |  |
|**conversationId** | **String** |  |  |
|**formylRun** | **String** |  |  |
|**formylOutput** | **String** |  |  |
|**formylCaseKey** | **String** |  |  |
|**promptVersionId** | **String** | 1.24.0. The prompt version the span names: its attribute &#x60;formyl.prompt_version&#x60;, else its resource&#39;s, when that is a UUID (lower case); else null. Never checked against api: the version may since have been deleted. |  |
|**attributes** | **Map&lt;String, Object&gt;** |  |  |
|**events** | **List&lt;Object&gt;** |  |  |
|**resource** | **Map&lt;String, Object&gt;** |  |  |
|**cut** | **Boolean** | A value over 256 KiB was cut; attribute formyl.cut says which. |  |
|**cutOriginalBytes** | **Long** |  |  |
|**dialect** | [**DialectEnum**](#DialectEnum) |  |  |
|**orphan** | **Boolean** | Its parent is not among the trace&#39;s spans; it is shown at the root. |  |
|**compute** | [**SpanCompute**](SpanCompute.md) |  |  [optional] |
|**children** | [**List&lt;SpanView&gt;**](SpanView.md) |  |  |



## Enum: KindEnum

| Name | Value |
|---- | -----|
| MODEL | &quot;model&quot; |
| TOOL | &quot;tool&quot; |
| AGENT | &quot;agent&quot; |
| OTHER | &quot;other&quot; |
| UNKNOWN_DEFAULT_OPEN_API | &quot;unknown_default_open_api&quot; |



## Enum: StatusEnum

| Name | Value |
|---- | -----|
| OK | &quot;ok&quot; |
| ERROR | &quot;error&quot; |
| UNSET | &quot;unset&quot; |
| UNKNOWN_DEFAULT_OPEN_API | &quot;unknown_default_open_api&quot; |



## Enum: PriceSourceEnum

| Name | Value |
|---- | -----|
| REPORTED | &quot;reported&quot; |
| WORKSPACE | &quot;workspace&quot; |
| BUILTIN | &quot;builtin&quot; |
| NONE | &quot;none&quot; |
| UNKNOWN_DEFAULT_OPEN_API | &quot;unknown_default_open_api&quot; |



## Enum: DialectEnum

| Name | Value |
|---- | -----|
| GENAI | &quot;genai&quot; |
| VERCEL | &quot;vercel&quot; |
| OPENINFERENCE | &quot;openinference&quot; |
| OPENLLMETRY | &quot;openllmetry&quot; |
| OTEL | &quot;otel&quot; |
| UNKNOWN_DEFAULT_OPEN_API | &quot;unknown_default_open_api&quot; |



