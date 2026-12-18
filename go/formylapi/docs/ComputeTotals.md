# ComputeTotals

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**RunningMicros** | **int64** | What the machine cost while it ran. | 
**SharedMicros** | **int64** | Shared into the calls in flight, as their cost. | 
**ReportedMicros** | **int64** | The share of calls that reported their own cost, which stands. | 
**TooLongMicros** | **int64** | The share of calls longer than an hour, which stay unpriced. | 
**IdleMicros** | **int64** | While no call was in flight, start-up included. | 
**CallsSettled** | **int64** |  | 
**CallsPending** | **NullableInt64** | The model calls this machine (or pool) will price once their hour is settled, counted from the traces (1.52.0; see getComputeUsage): each call on one machine, so a pool&#39;s is its machines&#39; sum. A machine&#39;s totals can be more than the sum of its days&#39;: a day with pending calls and no settled hour is not in &#x60;days&#x60;. Null when not counted, in every place of the answer; 0 means counted, and none. | 
**CallsTooLong** | **int64** |  | 
**CallsOutside** | **int64** | Calls of its models outside every period of the pool, priced as before. | 

## Methods

### NewComputeTotals

`func NewComputeTotals(runningMicros int64, sharedMicros int64, reportedMicros int64, tooLongMicros int64, idleMicros int64, callsSettled int64, callsPending NullableInt64, callsTooLong int64, callsOutside int64, ) *ComputeTotals`

NewComputeTotals instantiates a new ComputeTotals object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewComputeTotalsWithDefaults

`func NewComputeTotalsWithDefaults() *ComputeTotals`

NewComputeTotalsWithDefaults instantiates a new ComputeTotals object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetRunningMicros

`func (o *ComputeTotals) GetRunningMicros() int64`

GetRunningMicros returns the RunningMicros field if non-nil, zero value otherwise.

### GetRunningMicrosOk

`func (o *ComputeTotals) GetRunningMicrosOk() (*int64, bool)`

GetRunningMicrosOk returns a tuple with the RunningMicros field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetRunningMicros

`func (o *ComputeTotals) SetRunningMicros(v int64)`

SetRunningMicros sets RunningMicros field to given value.


### GetSharedMicros

`func (o *ComputeTotals) GetSharedMicros() int64`

GetSharedMicros returns the SharedMicros field if non-nil, zero value otherwise.

### GetSharedMicrosOk

`func (o *ComputeTotals) GetSharedMicrosOk() (*int64, bool)`

GetSharedMicrosOk returns a tuple with the SharedMicros field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetSharedMicros

`func (o *ComputeTotals) SetSharedMicros(v int64)`

SetSharedMicros sets SharedMicros field to given value.


### GetReportedMicros

`func (o *ComputeTotals) GetReportedMicros() int64`

GetReportedMicros returns the ReportedMicros field if non-nil, zero value otherwise.

### GetReportedMicrosOk

`func (o *ComputeTotals) GetReportedMicrosOk() (*int64, bool)`

GetReportedMicrosOk returns a tuple with the ReportedMicros field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetReportedMicros

`func (o *ComputeTotals) SetReportedMicros(v int64)`

SetReportedMicros sets ReportedMicros field to given value.


### GetTooLongMicros

`func (o *ComputeTotals) GetTooLongMicros() int64`

GetTooLongMicros returns the TooLongMicros field if non-nil, zero value otherwise.

### GetTooLongMicrosOk

`func (o *ComputeTotals) GetTooLongMicrosOk() (*int64, bool)`

GetTooLongMicrosOk returns a tuple with the TooLongMicros field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetTooLongMicros

`func (o *ComputeTotals) SetTooLongMicros(v int64)`

SetTooLongMicros sets TooLongMicros field to given value.


### GetIdleMicros

`func (o *ComputeTotals) GetIdleMicros() int64`

GetIdleMicros returns the IdleMicros field if non-nil, zero value otherwise.

### GetIdleMicrosOk

`func (o *ComputeTotals) GetIdleMicrosOk() (*int64, bool)`

GetIdleMicrosOk returns a tuple with the IdleMicros field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetIdleMicros

`func (o *ComputeTotals) SetIdleMicros(v int64)`

SetIdleMicros sets IdleMicros field to given value.


### GetCallsSettled

`func (o *ComputeTotals) GetCallsSettled() int64`

GetCallsSettled returns the CallsSettled field if non-nil, zero value otherwise.

### GetCallsSettledOk

`func (o *ComputeTotals) GetCallsSettledOk() (*int64, bool)`

GetCallsSettledOk returns a tuple with the CallsSettled field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetCallsSettled

`func (o *ComputeTotals) SetCallsSettled(v int64)`

SetCallsSettled sets CallsSettled field to given value.


### GetCallsPending

`func (o *ComputeTotals) GetCallsPending() int64`

GetCallsPending returns the CallsPending field if non-nil, zero value otherwise.

### GetCallsPendingOk

`func (o *ComputeTotals) GetCallsPendingOk() (*int64, bool)`

GetCallsPendingOk returns a tuple with the CallsPending field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetCallsPending

`func (o *ComputeTotals) SetCallsPending(v int64)`

SetCallsPending sets CallsPending field to given value.


### SetCallsPendingNil

`func (o *ComputeTotals) SetCallsPendingNil(b bool)`

 SetCallsPendingNil sets the value for CallsPending to be an explicit nil

### UnsetCallsPending
`func (o *ComputeTotals) UnsetCallsPending()`

UnsetCallsPending ensures that no value is present for CallsPending, not even an explicit nil
### GetCallsTooLong

`func (o *ComputeTotals) GetCallsTooLong() int64`

GetCallsTooLong returns the CallsTooLong field if non-nil, zero value otherwise.

### GetCallsTooLongOk

`func (o *ComputeTotals) GetCallsTooLongOk() (*int64, bool)`

GetCallsTooLongOk returns a tuple with the CallsTooLong field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetCallsTooLong

`func (o *ComputeTotals) SetCallsTooLong(v int64)`

SetCallsTooLong sets CallsTooLong field to given value.


### GetCallsOutside

`func (o *ComputeTotals) GetCallsOutside() int64`

GetCallsOutside returns the CallsOutside field if non-nil, zero value otherwise.

### GetCallsOutsideOk

`func (o *ComputeTotals) GetCallsOutsideOk() (*int64, bool)`

GetCallsOutsideOk returns a tuple with the CallsOutside field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetCallsOutside

`func (o *ComputeTotals) SetCallsOutside(v int64)`

SetCallsOutside sets CallsOutside field to given value.



[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


