# ConversationSummary

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**ConversationId** | **string** |  | 
**TraceCount** | **int64** |  | 
**SpanCount** | **int64** |  | 
**ErrorCount** | **int64** |  | 
**Calls** | **int64** |  | 
**CostMicros** | **NullableInt64** | Null when every call is unpriced. | 
**UnpricedCount** | **int64** |  | 
**StartUs** | **int64** |  | 
**EndUs** | **int64** |  | 
**LastTraceStartUs** | **int64** |  | 

## Methods

### NewConversationSummary

`func NewConversationSummary(conversationId string, traceCount int64, spanCount int64, errorCount int64, calls int64, costMicros NullableInt64, unpricedCount int64, startUs int64, endUs int64, lastTraceStartUs int64, ) *ConversationSummary`

NewConversationSummary instantiates a new ConversationSummary object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewConversationSummaryWithDefaults

`func NewConversationSummaryWithDefaults() *ConversationSummary`

NewConversationSummaryWithDefaults instantiates a new ConversationSummary object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetConversationId

`func (o *ConversationSummary) GetConversationId() string`

GetConversationId returns the ConversationId field if non-nil, zero value otherwise.

### GetConversationIdOk

`func (o *ConversationSummary) GetConversationIdOk() (*string, bool)`

GetConversationIdOk returns a tuple with the ConversationId field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetConversationId

`func (o *ConversationSummary) SetConversationId(v string)`

SetConversationId sets ConversationId field to given value.


### GetTraceCount

`func (o *ConversationSummary) GetTraceCount() int64`

GetTraceCount returns the TraceCount field if non-nil, zero value otherwise.

### GetTraceCountOk

`func (o *ConversationSummary) GetTraceCountOk() (*int64, bool)`

GetTraceCountOk returns a tuple with the TraceCount field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetTraceCount

`func (o *ConversationSummary) SetTraceCount(v int64)`

SetTraceCount sets TraceCount field to given value.


### GetSpanCount

`func (o *ConversationSummary) GetSpanCount() int64`

GetSpanCount returns the SpanCount field if non-nil, zero value otherwise.

### GetSpanCountOk

`func (o *ConversationSummary) GetSpanCountOk() (*int64, bool)`

GetSpanCountOk returns a tuple with the SpanCount field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetSpanCount

`func (o *ConversationSummary) SetSpanCount(v int64)`

SetSpanCount sets SpanCount field to given value.


### GetErrorCount

`func (o *ConversationSummary) GetErrorCount() int64`

GetErrorCount returns the ErrorCount field if non-nil, zero value otherwise.

### GetErrorCountOk

`func (o *ConversationSummary) GetErrorCountOk() (*int64, bool)`

GetErrorCountOk returns a tuple with the ErrorCount field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetErrorCount

`func (o *ConversationSummary) SetErrorCount(v int64)`

SetErrorCount sets ErrorCount field to given value.


### GetCalls

`func (o *ConversationSummary) GetCalls() int64`

GetCalls returns the Calls field if non-nil, zero value otherwise.

### GetCallsOk

`func (o *ConversationSummary) GetCallsOk() (*int64, bool)`

GetCallsOk returns a tuple with the Calls field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetCalls

`func (o *ConversationSummary) SetCalls(v int64)`

SetCalls sets Calls field to given value.


### GetCostMicros

`func (o *ConversationSummary) GetCostMicros() int64`

GetCostMicros returns the CostMicros field if non-nil, zero value otherwise.

### GetCostMicrosOk

`func (o *ConversationSummary) GetCostMicrosOk() (*int64, bool)`

GetCostMicrosOk returns a tuple with the CostMicros field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetCostMicros

`func (o *ConversationSummary) SetCostMicros(v int64)`

SetCostMicros sets CostMicros field to given value.


### SetCostMicrosNil

`func (o *ConversationSummary) SetCostMicrosNil(b bool)`

 SetCostMicrosNil sets the value for CostMicros to be an explicit nil

### UnsetCostMicros
`func (o *ConversationSummary) UnsetCostMicros()`

UnsetCostMicros ensures that no value is present for CostMicros, not even an explicit nil
### GetUnpricedCount

`func (o *ConversationSummary) GetUnpricedCount() int64`

GetUnpricedCount returns the UnpricedCount field if non-nil, zero value otherwise.

### GetUnpricedCountOk

`func (o *ConversationSummary) GetUnpricedCountOk() (*int64, bool)`

GetUnpricedCountOk returns a tuple with the UnpricedCount field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetUnpricedCount

`func (o *ConversationSummary) SetUnpricedCount(v int64)`

SetUnpricedCount sets UnpricedCount field to given value.


### GetStartUs

`func (o *ConversationSummary) GetStartUs() int64`

GetStartUs returns the StartUs field if non-nil, zero value otherwise.

### GetStartUsOk

`func (o *ConversationSummary) GetStartUsOk() (*int64, bool)`

GetStartUsOk returns a tuple with the StartUs field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetStartUs

`func (o *ConversationSummary) SetStartUs(v int64)`

SetStartUs sets StartUs field to given value.


### GetEndUs

`func (o *ConversationSummary) GetEndUs() int64`

GetEndUs returns the EndUs field if non-nil, zero value otherwise.

### GetEndUsOk

`func (o *ConversationSummary) GetEndUsOk() (*int64, bool)`

GetEndUsOk returns a tuple with the EndUs field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetEndUs

`func (o *ConversationSummary) SetEndUs(v int64)`

SetEndUs sets EndUs field to given value.


### GetLastTraceStartUs

`func (o *ConversationSummary) GetLastTraceStartUs() int64`

GetLastTraceStartUs returns the LastTraceStartUs field if non-nil, zero value otherwise.

### GetLastTraceStartUsOk

`func (o *ConversationSummary) GetLastTraceStartUsOk() (*int64, bool)`

GetLastTraceStartUsOk returns a tuple with the LastTraceStartUs field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetLastTraceStartUs

`func (o *ConversationSummary) SetLastTraceStartUs(v int64)`

SetLastTraceStartUs sets LastTraceStartUs field to given value.



[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


