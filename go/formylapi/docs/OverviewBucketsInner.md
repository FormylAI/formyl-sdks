# OverviewBucketsInner

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**StartUs** | **int64** |  | 
**Traces** | **int64** |  | 
**SpendMicros** | **NullableInt64** |  | 
**Calls** | **int64** |  | 
**UnpricedCalls** | **int64** |  | 
**P50DurationMs** | **NullableFloat64** | Of the traces&#39; durations. | 
**P95DurationMs** | **NullableFloat64** |  | 

## Methods

### NewOverviewBucketsInner

`func NewOverviewBucketsInner(startUs int64, traces int64, spendMicros NullableInt64, calls int64, unpricedCalls int64, p50DurationMs NullableFloat64, p95DurationMs NullableFloat64, ) *OverviewBucketsInner`

NewOverviewBucketsInner instantiates a new OverviewBucketsInner object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewOverviewBucketsInnerWithDefaults

`func NewOverviewBucketsInnerWithDefaults() *OverviewBucketsInner`

NewOverviewBucketsInnerWithDefaults instantiates a new OverviewBucketsInner object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetStartUs

`func (o *OverviewBucketsInner) GetStartUs() int64`

GetStartUs returns the StartUs field if non-nil, zero value otherwise.

### GetStartUsOk

`func (o *OverviewBucketsInner) GetStartUsOk() (*int64, bool)`

GetStartUsOk returns a tuple with the StartUs field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetStartUs

`func (o *OverviewBucketsInner) SetStartUs(v int64)`

SetStartUs sets StartUs field to given value.


### GetTraces

`func (o *OverviewBucketsInner) GetTraces() int64`

GetTraces returns the Traces field if non-nil, zero value otherwise.

### GetTracesOk

`func (o *OverviewBucketsInner) GetTracesOk() (*int64, bool)`

GetTracesOk returns a tuple with the Traces field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetTraces

`func (o *OverviewBucketsInner) SetTraces(v int64)`

SetTraces sets Traces field to given value.


### GetSpendMicros

`func (o *OverviewBucketsInner) GetSpendMicros() int64`

GetSpendMicros returns the SpendMicros field if non-nil, zero value otherwise.

### GetSpendMicrosOk

`func (o *OverviewBucketsInner) GetSpendMicrosOk() (*int64, bool)`

GetSpendMicrosOk returns a tuple with the SpendMicros field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetSpendMicros

`func (o *OverviewBucketsInner) SetSpendMicros(v int64)`

SetSpendMicros sets SpendMicros field to given value.


### SetSpendMicrosNil

`func (o *OverviewBucketsInner) SetSpendMicrosNil(b bool)`

 SetSpendMicrosNil sets the value for SpendMicros to be an explicit nil

### UnsetSpendMicros
`func (o *OverviewBucketsInner) UnsetSpendMicros()`

UnsetSpendMicros ensures that no value is present for SpendMicros, not even an explicit nil
### GetCalls

`func (o *OverviewBucketsInner) GetCalls() int64`

GetCalls returns the Calls field if non-nil, zero value otherwise.

### GetCallsOk

`func (o *OverviewBucketsInner) GetCallsOk() (*int64, bool)`

GetCallsOk returns a tuple with the Calls field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetCalls

`func (o *OverviewBucketsInner) SetCalls(v int64)`

SetCalls sets Calls field to given value.


### GetUnpricedCalls

`func (o *OverviewBucketsInner) GetUnpricedCalls() int64`

GetUnpricedCalls returns the UnpricedCalls field if non-nil, zero value otherwise.

### GetUnpricedCallsOk

`func (o *OverviewBucketsInner) GetUnpricedCallsOk() (*int64, bool)`

GetUnpricedCallsOk returns a tuple with the UnpricedCalls field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetUnpricedCalls

`func (o *OverviewBucketsInner) SetUnpricedCalls(v int64)`

SetUnpricedCalls sets UnpricedCalls field to given value.


### GetP50DurationMs

`func (o *OverviewBucketsInner) GetP50DurationMs() float64`

GetP50DurationMs returns the P50DurationMs field if non-nil, zero value otherwise.

### GetP50DurationMsOk

`func (o *OverviewBucketsInner) GetP50DurationMsOk() (*float64, bool)`

GetP50DurationMsOk returns a tuple with the P50DurationMs field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetP50DurationMs

`func (o *OverviewBucketsInner) SetP50DurationMs(v float64)`

SetP50DurationMs sets P50DurationMs field to given value.


### SetP50DurationMsNil

`func (o *OverviewBucketsInner) SetP50DurationMsNil(b bool)`

 SetP50DurationMsNil sets the value for P50DurationMs to be an explicit nil

### UnsetP50DurationMs
`func (o *OverviewBucketsInner) UnsetP50DurationMs()`

UnsetP50DurationMs ensures that no value is present for P50DurationMs, not even an explicit nil
### GetP95DurationMs

`func (o *OverviewBucketsInner) GetP95DurationMs() float64`

GetP95DurationMs returns the P95DurationMs field if non-nil, zero value otherwise.

### GetP95DurationMsOk

`func (o *OverviewBucketsInner) GetP95DurationMsOk() (*float64, bool)`

GetP95DurationMsOk returns a tuple with the P95DurationMs field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetP95DurationMs

`func (o *OverviewBucketsInner) SetP95DurationMs(v float64)`

SetP95DurationMs sets P95DurationMs field to given value.


### SetP95DurationMsNil

`func (o *OverviewBucketsInner) SetP95DurationMsNil(b bool)`

 SetP95DurationMsNil sets the value for P95DurationMs to be an explicit nil

### UnsetP95DurationMs
`func (o *OverviewBucketsInner) UnsetP95DurationMs()`

UnsetP95DurationMs ensures that no value is present for P95DurationMs, not even an explicit nil

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


