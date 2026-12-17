# Formyl.Model.SpanView

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**SpanId** | **string** |  | 
**Name** | **string** |  | 
**Kind** | **string** |  | 
**StartUs** | **long** |  | 
**EndUs** | **long** |  | 
**DurationUs** | **long** |  | 
**Status** | **string** |  | 
**Priced** | **bool** |  | 
**Attributes** | **Dictionary&lt;string, Object&gt;** |  | 
**Events** | **List&lt;Object&gt;** |  | 
**Resource** | **Dictionary&lt;string, Object&gt;** |  | 
**Cut** | **bool** | A value over 256 KiB was cut; attribute formyl.cut says which. | 
**Dialect** | **string** |  | 
**Orphan** | **bool** | Its parent is not among the trace&#39;s spans; it is shown at the root. | 
**Children** | [**List&lt;SpanView&gt;**](SpanView.md) |  | 
**ParentSpanId** | **string** |  | 
**StatusMessage** | **string** |  | 
**Provider** | **string** |  | 
**Model** | **string** |  | 
**InputTokens** | **long** |  | 
**CachedInputTokens** | **long** |  | 
**OutputTokens** | **long** |  | 
**CostMicros** | **long** | Null exactly when the call is unpriced. | 
**PriceSource** | **string** | (1.11.0) How the span&#39;s cost was priced: the cost its sender reported (&#x60;formyl.cost_usd&#x60;, or its instrumentation&#39;s own cost attribute), the workspace&#39;s own price, the built-in table, or &#x60;none&#x60;, exactly when the span is unpriced (only model calls are priced, so every other span is &#x60;none&#x60;). Null for a span stored before formyl recorded it. | [optional] 
**PriceVersion** | **long** | (1.13.0) The version of the price that priced it: a workspace price&#39;s version (listPrices, setPrice), or a built-in price&#39;s. Null for a reported cost, an unpriced span, or a span stored before formyl recorded it. | [optional] 
**ToolName** | **string** |  | 
**ConversationId** | **string** |  | 
**FormylRun** | **string** |  | 
**FormylOutput** | **string** |  | 
**FormylCaseKey** | **string** |  | 
**PromptVersionId** | **string** | 1.24.0. The prompt version the span names: its attribute &#x60;formyl.prompt_version&#x60;, else its resource&#39;s, when that is a UUID (lower case); else null. Never checked against api: the version may since have been deleted. | 
**CutOriginalBytes** | **long** |  | 
**Compute** | [**SpanCompute**](SpanCompute.md) |  | [optional] 

[[Back to Model list]](../../README.md#documentation-for-models) [[Back to API list]](../../README.md#documentation-for-api-endpoints) [[Back to README]](../../README.md)

