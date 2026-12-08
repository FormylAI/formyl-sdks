# Formyl.Model.TraceSummary

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**TraceId** | **string** |  | 
**ProjectId** | **Guid** |  | 
**StartUs** | **long** | The first span&#39;s start. | 
**EndUs** | **long** | The last span&#39;s end. | 
**DurationMs** | **double** |  | 
**Status** | **string** | error when any span is in error. | 
**SpanCount** | **long** |  | 
**ErrorCount** | **long** |  | 
**Calls** | **long** | Model calls. | 
**UnpricedCount** | **long** | Model calls with no known price. | 
**InputTokens** | **long** |  | 
**OutputTokens** | **long** |  | 
**Models** | [**List&lt;ModelUsage&gt;**](ModelUsage.md) |  | 
**Tools** | [**List&lt;TraceSummaryToolsInner&gt;**](TraceSummaryToolsInner.md) |  | 
**Metadata** | **Dictionary&lt;string, string&gt;** | The root span&#39;s string attributes and formyl.metadata.* ones: at most 50 keys and 4 KiB. | 
**RootName** | **string** | The root span&#39;s (null parent) name; null with no root yet. | 
**RootStatus** | **string** |  | 
**RootDurationUs** | **long** |  | 
**CostMicros** | **long** | The priced calls&#39; cost, in millionths of a dollar; null when every call is unpriced. | 
**ConversationId** | **string** |  | 
**FormylRun** | **string** |  | 
**FormylOutput** | **string** |  | 
**ServiceName** | **string** |  | 
**VarEnvironment** | **string** |  | 

[[Back to Model list]](../../README.md#documentation-for-models) [[Back to API list]](../../README.md#documentation-for-api-endpoints) [[Back to README]](../../README.md)

