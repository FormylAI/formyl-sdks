# TraceSummary

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**TraceId** | **string** |  | 
**ProjectId** | **string** |  | 
**StartUs** | **int64** | The first span&#39;s start. | 
**EndUs** | **int64** | The last span&#39;s end. | 
**DurationMs** | **float64** |  | 
**Status** | **string** | error when any span is in error. | 
**RootName** | **NullableString** | The root span&#39;s (null parent) name; null with no root yet. | 
**RootStatus** | **NullableString** |  | 
**RootDurationUs** | **NullableInt64** |  | 
**SpanCount** | **int64** |  | 
**ErrorCount** | **int64** |  | 
**Calls** | **int64** | Model calls. | 
**CostMicros** | **NullableInt64** | The priced calls&#39; cost, in millionths of a dollar; null when every call is unpriced. | 
**UnpricedCount** | **int64** | Model calls with no known price. | 
**InputTokens** | **int64** |  | 
**OutputTokens** | **int64** |  | 
**Models** | [**[]ModelUsage**](ModelUsage.md) |  | 
**Tools** | [**[]TraceSummaryToolsInner**](TraceSummaryToolsInner.md) |  | 
**ConversationId** | **NullableString** |  | 
**FormylRun** | **NullableString** |  | 
**FormylOutput** | **NullableString** |  | 
**Metadata** | **map[string]string** | The root span&#39;s string attributes and formyl.metadata.* ones: at most 50 keys and 4 KiB. | 
**ServiceName** | **NullableString** |  | 
**Environment** | **NullableString** |  | 

## Methods

### NewTraceSummary

`func NewTraceSummary(traceId string, projectId string, startUs int64, endUs int64, durationMs float64, status string, rootName NullableString, rootStatus NullableString, rootDurationUs NullableInt64, spanCount int64, errorCount int64, calls int64, costMicros NullableInt64, unpricedCount int64, inputTokens int64, outputTokens int64, models []ModelUsage, tools []TraceSummaryToolsInner, conversationId NullableString, formylRun NullableString, formylOutput NullableString, metadata map[string]string, serviceName NullableString, environment NullableString, ) *TraceSummary`

NewTraceSummary instantiates a new TraceSummary object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewTraceSummaryWithDefaults

`func NewTraceSummaryWithDefaults() *TraceSummary`

NewTraceSummaryWithDefaults instantiates a new TraceSummary object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetTraceId

`func (o *TraceSummary) GetTraceId() string`

GetTraceId returns the TraceId field if non-nil, zero value otherwise.

### GetTraceIdOk

`func (o *TraceSummary) GetTraceIdOk() (*string, bool)`

GetTraceIdOk returns a tuple with the TraceId field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetTraceId

`func (o *TraceSummary) SetTraceId(v string)`

SetTraceId sets TraceId field to given value.


### GetProjectId

`func (o *TraceSummary) GetProjectId() string`

GetProjectId returns the ProjectId field if non-nil, zero value otherwise.

### GetProjectIdOk

`func (o *TraceSummary) GetProjectIdOk() (*string, bool)`

GetProjectIdOk returns a tuple with the ProjectId field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetProjectId

`func (o *TraceSummary) SetProjectId(v string)`

SetProjectId sets ProjectId field to given value.


### GetStartUs

`func (o *TraceSummary) GetStartUs() int64`

GetStartUs returns the StartUs field if non-nil, zero value otherwise.

### GetStartUsOk

`func (o *TraceSummary) GetStartUsOk() (*int64, bool)`

GetStartUsOk returns a tuple with the StartUs field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetStartUs

`func (o *TraceSummary) SetStartUs(v int64)`

SetStartUs sets StartUs field to given value.


### GetEndUs

`func (o *TraceSummary) GetEndUs() int64`

GetEndUs returns the EndUs field if non-nil, zero value otherwise.

### GetEndUsOk

`func (o *TraceSummary) GetEndUsOk() (*int64, bool)`

GetEndUsOk returns a tuple with the EndUs field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetEndUs

`func (o *TraceSummary) SetEndUs(v int64)`

SetEndUs sets EndUs field to given value.


### GetDurationMs

`func (o *TraceSummary) GetDurationMs() float64`

GetDurationMs returns the DurationMs field if non-nil, zero value otherwise.

### GetDurationMsOk

`func (o *TraceSummary) GetDurationMsOk() (*float64, bool)`

GetDurationMsOk returns a tuple with the DurationMs field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetDurationMs

`func (o *TraceSummary) SetDurationMs(v float64)`

SetDurationMs sets DurationMs field to given value.


### GetStatus

`func (o *TraceSummary) GetStatus() string`

GetStatus returns the Status field if non-nil, zero value otherwise.

### GetStatusOk

`func (o *TraceSummary) GetStatusOk() (*string, bool)`

GetStatusOk returns a tuple with the Status field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetStatus

`func (o *TraceSummary) SetStatus(v string)`

SetStatus sets Status field to given value.


### GetRootName

`func (o *TraceSummary) GetRootName() string`

GetRootName returns the RootName field if non-nil, zero value otherwise.

### GetRootNameOk

`func (o *TraceSummary) GetRootNameOk() (*string, bool)`

GetRootNameOk returns a tuple with the RootName field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetRootName

`func (o *TraceSummary) SetRootName(v string)`

SetRootName sets RootName field to given value.


### SetRootNameNil

`func (o *TraceSummary) SetRootNameNil(b bool)`

 SetRootNameNil sets the value for RootName to be an explicit nil

### UnsetRootName
`func (o *TraceSummary) UnsetRootName()`

UnsetRootName ensures that no value is present for RootName, not even an explicit nil
### GetRootStatus

`func (o *TraceSummary) GetRootStatus() string`

GetRootStatus returns the RootStatus field if non-nil, zero value otherwise.

### GetRootStatusOk

`func (o *TraceSummary) GetRootStatusOk() (*string, bool)`

GetRootStatusOk returns a tuple with the RootStatus field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetRootStatus

`func (o *TraceSummary) SetRootStatus(v string)`

SetRootStatus sets RootStatus field to given value.


### SetRootStatusNil

`func (o *TraceSummary) SetRootStatusNil(b bool)`

 SetRootStatusNil sets the value for RootStatus to be an explicit nil

### UnsetRootStatus
`func (o *TraceSummary) UnsetRootStatus()`

UnsetRootStatus ensures that no value is present for RootStatus, not even an explicit nil
### GetRootDurationUs

`func (o *TraceSummary) GetRootDurationUs() int64`

GetRootDurationUs returns the RootDurationUs field if non-nil, zero value otherwise.

### GetRootDurationUsOk

`func (o *TraceSummary) GetRootDurationUsOk() (*int64, bool)`

GetRootDurationUsOk returns a tuple with the RootDurationUs field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetRootDurationUs

`func (o *TraceSummary) SetRootDurationUs(v int64)`

SetRootDurationUs sets RootDurationUs field to given value.


### SetRootDurationUsNil

`func (o *TraceSummary) SetRootDurationUsNil(b bool)`

 SetRootDurationUsNil sets the value for RootDurationUs to be an explicit nil

### UnsetRootDurationUs
`func (o *TraceSummary) UnsetRootDurationUs()`

UnsetRootDurationUs ensures that no value is present for RootDurationUs, not even an explicit nil
### GetSpanCount

`func (o *TraceSummary) GetSpanCount() int64`

GetSpanCount returns the SpanCount field if non-nil, zero value otherwise.

### GetSpanCountOk

`func (o *TraceSummary) GetSpanCountOk() (*int64, bool)`

GetSpanCountOk returns a tuple with the SpanCount field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetSpanCount

`func (o *TraceSummary) SetSpanCount(v int64)`

SetSpanCount sets SpanCount field to given value.


### GetErrorCount

`func (o *TraceSummary) GetErrorCount() int64`

GetErrorCount returns the ErrorCount field if non-nil, zero value otherwise.

### GetErrorCountOk

`func (o *TraceSummary) GetErrorCountOk() (*int64, bool)`

GetErrorCountOk returns a tuple with the ErrorCount field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetErrorCount

`func (o *TraceSummary) SetErrorCount(v int64)`

SetErrorCount sets ErrorCount field to given value.


### GetCalls

`func (o *TraceSummary) GetCalls() int64`

GetCalls returns the Calls field if non-nil, zero value otherwise.

### GetCallsOk

`func (o *TraceSummary) GetCallsOk() (*int64, bool)`

GetCallsOk returns a tuple with the Calls field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetCalls

`func (o *TraceSummary) SetCalls(v int64)`

SetCalls sets Calls field to given value.


### GetCostMicros

`func (o *TraceSummary) GetCostMicros() int64`

GetCostMicros returns the CostMicros field if non-nil, zero value otherwise.

### GetCostMicrosOk

`func (o *TraceSummary) GetCostMicrosOk() (*int64, bool)`

GetCostMicrosOk returns a tuple with the CostMicros field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetCostMicros

`func (o *TraceSummary) SetCostMicros(v int64)`

SetCostMicros sets CostMicros field to given value.


### SetCostMicrosNil

`func (o *TraceSummary) SetCostMicrosNil(b bool)`

 SetCostMicrosNil sets the value for CostMicros to be an explicit nil

### UnsetCostMicros
`func (o *TraceSummary) UnsetCostMicros()`

UnsetCostMicros ensures that no value is present for CostMicros, not even an explicit nil
### GetUnpricedCount

`func (o *TraceSummary) GetUnpricedCount() int64`

GetUnpricedCount returns the UnpricedCount field if non-nil, zero value otherwise.

### GetUnpricedCountOk

`func (o *TraceSummary) GetUnpricedCountOk() (*int64, bool)`

GetUnpricedCountOk returns a tuple with the UnpricedCount field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetUnpricedCount

`func (o *TraceSummary) SetUnpricedCount(v int64)`

SetUnpricedCount sets UnpricedCount field to given value.


### GetInputTokens

`func (o *TraceSummary) GetInputTokens() int64`

GetInputTokens returns the InputTokens field if non-nil, zero value otherwise.

### GetInputTokensOk

`func (o *TraceSummary) GetInputTokensOk() (*int64, bool)`

GetInputTokensOk returns a tuple with the InputTokens field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetInputTokens

`func (o *TraceSummary) SetInputTokens(v int64)`

SetInputTokens sets InputTokens field to given value.


### GetOutputTokens

`func (o *TraceSummary) GetOutputTokens() int64`

GetOutputTokens returns the OutputTokens field if non-nil, zero value otherwise.

### GetOutputTokensOk

`func (o *TraceSummary) GetOutputTokensOk() (*int64, bool)`

GetOutputTokensOk returns a tuple with the OutputTokens field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetOutputTokens

`func (o *TraceSummary) SetOutputTokens(v int64)`

SetOutputTokens sets OutputTokens field to given value.


### GetModels

`func (o *TraceSummary) GetModels() []ModelUsage`

GetModels returns the Models field if non-nil, zero value otherwise.

### GetModelsOk

`func (o *TraceSummary) GetModelsOk() (*[]ModelUsage, bool)`

GetModelsOk returns a tuple with the Models field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetModels

`func (o *TraceSummary) SetModels(v []ModelUsage)`

SetModels sets Models field to given value.


### GetTools

`func (o *TraceSummary) GetTools() []TraceSummaryToolsInner`

GetTools returns the Tools field if non-nil, zero value otherwise.

### GetToolsOk

`func (o *TraceSummary) GetToolsOk() (*[]TraceSummaryToolsInner, bool)`

GetToolsOk returns a tuple with the Tools field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetTools

`func (o *TraceSummary) SetTools(v []TraceSummaryToolsInner)`

SetTools sets Tools field to given value.


### GetConversationId

`func (o *TraceSummary) GetConversationId() string`

GetConversationId returns the ConversationId field if non-nil, zero value otherwise.

### GetConversationIdOk

`func (o *TraceSummary) GetConversationIdOk() (*string, bool)`

GetConversationIdOk returns a tuple with the ConversationId field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetConversationId

`func (o *TraceSummary) SetConversationId(v string)`

SetConversationId sets ConversationId field to given value.


### SetConversationIdNil

`func (o *TraceSummary) SetConversationIdNil(b bool)`

 SetConversationIdNil sets the value for ConversationId to be an explicit nil

### UnsetConversationId
`func (o *TraceSummary) UnsetConversationId()`

UnsetConversationId ensures that no value is present for ConversationId, not even an explicit nil
### GetFormylRun

`func (o *TraceSummary) GetFormylRun() string`

GetFormylRun returns the FormylRun field if non-nil, zero value otherwise.

### GetFormylRunOk

`func (o *TraceSummary) GetFormylRunOk() (*string, bool)`

GetFormylRunOk returns a tuple with the FormylRun field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetFormylRun

`func (o *TraceSummary) SetFormylRun(v string)`

SetFormylRun sets FormylRun field to given value.


### SetFormylRunNil

`func (o *TraceSummary) SetFormylRunNil(b bool)`

 SetFormylRunNil sets the value for FormylRun to be an explicit nil

### UnsetFormylRun
`func (o *TraceSummary) UnsetFormylRun()`

UnsetFormylRun ensures that no value is present for FormylRun, not even an explicit nil
### GetFormylOutput

`func (o *TraceSummary) GetFormylOutput() string`

GetFormylOutput returns the FormylOutput field if non-nil, zero value otherwise.

### GetFormylOutputOk

`func (o *TraceSummary) GetFormylOutputOk() (*string, bool)`

GetFormylOutputOk returns a tuple with the FormylOutput field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetFormylOutput

`func (o *TraceSummary) SetFormylOutput(v string)`

SetFormylOutput sets FormylOutput field to given value.


### SetFormylOutputNil

`func (o *TraceSummary) SetFormylOutputNil(b bool)`

 SetFormylOutputNil sets the value for FormylOutput to be an explicit nil

### UnsetFormylOutput
`func (o *TraceSummary) UnsetFormylOutput()`

UnsetFormylOutput ensures that no value is present for FormylOutput, not even an explicit nil
### GetMetadata

`func (o *TraceSummary) GetMetadata() map[string]string`

GetMetadata returns the Metadata field if non-nil, zero value otherwise.

### GetMetadataOk

`func (o *TraceSummary) GetMetadataOk() (*map[string]string, bool)`

GetMetadataOk returns a tuple with the Metadata field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetMetadata

`func (o *TraceSummary) SetMetadata(v map[string]string)`

SetMetadata sets Metadata field to given value.


### GetServiceName

`func (o *TraceSummary) GetServiceName() string`

GetServiceName returns the ServiceName field if non-nil, zero value otherwise.

### GetServiceNameOk

`func (o *TraceSummary) GetServiceNameOk() (*string, bool)`

GetServiceNameOk returns a tuple with the ServiceName field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetServiceName

`func (o *TraceSummary) SetServiceName(v string)`

SetServiceName sets ServiceName field to given value.


### SetServiceNameNil

`func (o *TraceSummary) SetServiceNameNil(b bool)`

 SetServiceNameNil sets the value for ServiceName to be an explicit nil

### UnsetServiceName
`func (o *TraceSummary) UnsetServiceName()`

UnsetServiceName ensures that no value is present for ServiceName, not even an explicit nil
### GetEnvironment

`func (o *TraceSummary) GetEnvironment() string`

GetEnvironment returns the Environment field if non-nil, zero value otherwise.

### GetEnvironmentOk

`func (o *TraceSummary) GetEnvironmentOk() (*string, bool)`

GetEnvironmentOk returns a tuple with the Environment field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetEnvironment

`func (o *TraceSummary) SetEnvironment(v string)`

SetEnvironment sets Environment field to given value.


### SetEnvironmentNil

`func (o *TraceSummary) SetEnvironmentNil(b bool)`

 SetEnvironmentNil sets the value for Environment to be an explicit nil

### UnsetEnvironment
`func (o *TraceSummary) UnsetEnvironment()`

UnsetEnvironment ensures that no value is present for Environment, not even an explicit nil

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


