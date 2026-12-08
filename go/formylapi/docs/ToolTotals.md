# ToolTotals

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Calls** | **int64** |  | 
**Errors** | **int64** |  | 
**DurationUs** | **int64** | The calls&#39; durations summed. | 

## Methods

### NewToolTotals

`func NewToolTotals(calls int64, errors int64, durationUs int64, ) *ToolTotals`

NewToolTotals instantiates a new ToolTotals object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewToolTotalsWithDefaults

`func NewToolTotalsWithDefaults() *ToolTotals`

NewToolTotalsWithDefaults instantiates a new ToolTotals object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetCalls

`func (o *ToolTotals) GetCalls() int64`

GetCalls returns the Calls field if non-nil, zero value otherwise.

### GetCallsOk

`func (o *ToolTotals) GetCallsOk() (*int64, bool)`

GetCallsOk returns a tuple with the Calls field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetCalls

`func (o *ToolTotals) SetCalls(v int64)`

SetCalls sets Calls field to given value.


### GetErrors

`func (o *ToolTotals) GetErrors() int64`

GetErrors returns the Errors field if non-nil, zero value otherwise.

### GetErrorsOk

`func (o *ToolTotals) GetErrorsOk() (*int64, bool)`

GetErrorsOk returns a tuple with the Errors field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetErrors

`func (o *ToolTotals) SetErrors(v int64)`

SetErrors sets Errors field to given value.


### GetDurationUs

`func (o *ToolTotals) GetDurationUs() int64`

GetDurationUs returns the DurationUs field if non-nil, zero value otherwise.

### GetDurationUsOk

`func (o *ToolTotals) GetDurationUsOk() (*int64, bool)`

GetDurationUsOk returns a tuple with the DurationUs field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetDurationUs

`func (o *ToolTotals) SetDurationUs(v int64)`

SetDurationUs sets DurationUs field to given value.



[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


