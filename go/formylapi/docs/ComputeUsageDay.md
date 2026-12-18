# ComputeUsageDay

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Day** | **string** |  | 
**RunningMicros** | **int64** |  | 
**SharedMicros** | **int64** |  | 
**ReportedMicros** | **int64** |  | 
**TooLongMicros** | **int64** |  | 
**IdleMicros** | **int64** |  | 
**CallsSettled** | **int64** |  | 
**CallsPending** | **NullableInt64** | The day&#39;s model calls (by the UTC day of their start) that the machine will price once their hour is settled (1.52.0); null when not counted. | 
**CallsTooLong** | **int64** |  | 
**CallsOutside** | **int64** |  | 

## Methods

### NewComputeUsageDay

`func NewComputeUsageDay(day string, runningMicros int64, sharedMicros int64, reportedMicros int64, tooLongMicros int64, idleMicros int64, callsSettled int64, callsPending NullableInt64, callsTooLong int64, callsOutside int64, ) *ComputeUsageDay`

NewComputeUsageDay instantiates a new ComputeUsageDay object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewComputeUsageDayWithDefaults

`func NewComputeUsageDayWithDefaults() *ComputeUsageDay`

NewComputeUsageDayWithDefaults instantiates a new ComputeUsageDay object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetDay

`func (o *ComputeUsageDay) GetDay() string`

GetDay returns the Day field if non-nil, zero value otherwise.

### GetDayOk

`func (o *ComputeUsageDay) GetDayOk() (*string, bool)`

GetDayOk returns a tuple with the Day field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetDay

`func (o *ComputeUsageDay) SetDay(v string)`

SetDay sets Day field to given value.


### GetRunningMicros

`func (o *ComputeUsageDay) GetRunningMicros() int64`

GetRunningMicros returns the RunningMicros field if non-nil, zero value otherwise.

### GetRunningMicrosOk

`func (o *ComputeUsageDay) GetRunningMicrosOk() (*int64, bool)`

GetRunningMicrosOk returns a tuple with the RunningMicros field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetRunningMicros

`func (o *ComputeUsageDay) SetRunningMicros(v int64)`

SetRunningMicros sets RunningMicros field to given value.


### GetSharedMicros

`func (o *ComputeUsageDay) GetSharedMicros() int64`

GetSharedMicros returns the SharedMicros field if non-nil, zero value otherwise.

### GetSharedMicrosOk

`func (o *ComputeUsageDay) GetSharedMicrosOk() (*int64, bool)`

GetSharedMicrosOk returns a tuple with the SharedMicros field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetSharedMicros

`func (o *ComputeUsageDay) SetSharedMicros(v int64)`

SetSharedMicros sets SharedMicros field to given value.


### GetReportedMicros

`func (o *ComputeUsageDay) GetReportedMicros() int64`

GetReportedMicros returns the ReportedMicros field if non-nil, zero value otherwise.

### GetReportedMicrosOk

`func (o *ComputeUsageDay) GetReportedMicrosOk() (*int64, bool)`

GetReportedMicrosOk returns a tuple with the ReportedMicros field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetReportedMicros

`func (o *ComputeUsageDay) SetReportedMicros(v int64)`

SetReportedMicros sets ReportedMicros field to given value.


### GetTooLongMicros

`func (o *ComputeUsageDay) GetTooLongMicros() int64`

GetTooLongMicros returns the TooLongMicros field if non-nil, zero value otherwise.

### GetTooLongMicrosOk

`func (o *ComputeUsageDay) GetTooLongMicrosOk() (*int64, bool)`

GetTooLongMicrosOk returns a tuple with the TooLongMicros field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetTooLongMicros

`func (o *ComputeUsageDay) SetTooLongMicros(v int64)`

SetTooLongMicros sets TooLongMicros field to given value.


### GetIdleMicros

`func (o *ComputeUsageDay) GetIdleMicros() int64`

GetIdleMicros returns the IdleMicros field if non-nil, zero value otherwise.

### GetIdleMicrosOk

`func (o *ComputeUsageDay) GetIdleMicrosOk() (*int64, bool)`

GetIdleMicrosOk returns a tuple with the IdleMicros field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetIdleMicros

`func (o *ComputeUsageDay) SetIdleMicros(v int64)`

SetIdleMicros sets IdleMicros field to given value.


### GetCallsSettled

`func (o *ComputeUsageDay) GetCallsSettled() int64`

GetCallsSettled returns the CallsSettled field if non-nil, zero value otherwise.

### GetCallsSettledOk

`func (o *ComputeUsageDay) GetCallsSettledOk() (*int64, bool)`

GetCallsSettledOk returns a tuple with the CallsSettled field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetCallsSettled

`func (o *ComputeUsageDay) SetCallsSettled(v int64)`

SetCallsSettled sets CallsSettled field to given value.


### GetCallsPending

`func (o *ComputeUsageDay) GetCallsPending() int64`

GetCallsPending returns the CallsPending field if non-nil, zero value otherwise.

### GetCallsPendingOk

`func (o *ComputeUsageDay) GetCallsPendingOk() (*int64, bool)`

GetCallsPendingOk returns a tuple with the CallsPending field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetCallsPending

`func (o *ComputeUsageDay) SetCallsPending(v int64)`

SetCallsPending sets CallsPending field to given value.


### SetCallsPendingNil

`func (o *ComputeUsageDay) SetCallsPendingNil(b bool)`

 SetCallsPendingNil sets the value for CallsPending to be an explicit nil

### UnsetCallsPending
`func (o *ComputeUsageDay) UnsetCallsPending()`

UnsetCallsPending ensures that no value is present for CallsPending, not even an explicit nil
### GetCallsTooLong

`func (o *ComputeUsageDay) GetCallsTooLong() int64`

GetCallsTooLong returns the CallsTooLong field if non-nil, zero value otherwise.

### GetCallsTooLongOk

`func (o *ComputeUsageDay) GetCallsTooLongOk() (*int64, bool)`

GetCallsTooLongOk returns a tuple with the CallsTooLong field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetCallsTooLong

`func (o *ComputeUsageDay) SetCallsTooLong(v int64)`

SetCallsTooLong sets CallsTooLong field to given value.


### GetCallsOutside

`func (o *ComputeUsageDay) GetCallsOutside() int64`

GetCallsOutside returns the CallsOutside field if non-nil, zero value otherwise.

### GetCallsOutsideOk

`func (o *ComputeUsageDay) GetCallsOutsideOk() (*int64, bool)`

GetCallsOutsideOk returns a tuple with the CallsOutside field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetCallsOutside

`func (o *ComputeUsageDay) SetCallsOutside(v int64)`

SetCallsOutside sets CallsOutside field to given value.



[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


