# OverviewTotals

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Traces** | **int64** |  | 
**ErrorTraces** | **int64** |  | 
**P50DurationMs** | **NullableFloat64** |  | 
**P95DurationMs** | **NullableFloat64** |  | 

## Methods

### NewOverviewTotals

`func NewOverviewTotals(traces int64, errorTraces int64, p50DurationMs NullableFloat64, p95DurationMs NullableFloat64, ) *OverviewTotals`

NewOverviewTotals instantiates a new OverviewTotals object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewOverviewTotalsWithDefaults

`func NewOverviewTotalsWithDefaults() *OverviewTotals`

NewOverviewTotalsWithDefaults instantiates a new OverviewTotals object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetTraces

`func (o *OverviewTotals) GetTraces() int64`

GetTraces returns the Traces field if non-nil, zero value otherwise.

### GetTracesOk

`func (o *OverviewTotals) GetTracesOk() (*int64, bool)`

GetTracesOk returns a tuple with the Traces field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetTraces

`func (o *OverviewTotals) SetTraces(v int64)`

SetTraces sets Traces field to given value.


### GetErrorTraces

`func (o *OverviewTotals) GetErrorTraces() int64`

GetErrorTraces returns the ErrorTraces field if non-nil, zero value otherwise.

### GetErrorTracesOk

`func (o *OverviewTotals) GetErrorTracesOk() (*int64, bool)`

GetErrorTracesOk returns a tuple with the ErrorTraces field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetErrorTraces

`func (o *OverviewTotals) SetErrorTraces(v int64)`

SetErrorTraces sets ErrorTraces field to given value.


### GetP50DurationMs

`func (o *OverviewTotals) GetP50DurationMs() float64`

GetP50DurationMs returns the P50DurationMs field if non-nil, zero value otherwise.

### GetP50DurationMsOk

`func (o *OverviewTotals) GetP50DurationMsOk() (*float64, bool)`

GetP50DurationMsOk returns a tuple with the P50DurationMs field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetP50DurationMs

`func (o *OverviewTotals) SetP50DurationMs(v float64)`

SetP50DurationMs sets P50DurationMs field to given value.


### SetP50DurationMsNil

`func (o *OverviewTotals) SetP50DurationMsNil(b bool)`

 SetP50DurationMsNil sets the value for P50DurationMs to be an explicit nil

### UnsetP50DurationMs
`func (o *OverviewTotals) UnsetP50DurationMs()`

UnsetP50DurationMs ensures that no value is present for P50DurationMs, not even an explicit nil
### GetP95DurationMs

`func (o *OverviewTotals) GetP95DurationMs() float64`

GetP95DurationMs returns the P95DurationMs field if non-nil, zero value otherwise.

### GetP95DurationMsOk

`func (o *OverviewTotals) GetP95DurationMsOk() (*float64, bool)`

GetP95DurationMsOk returns a tuple with the P95DurationMs field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetP95DurationMs

`func (o *OverviewTotals) SetP95DurationMs(v float64)`

SetP95DurationMs sets P95DurationMs field to given value.


### SetP95DurationMsNil

`func (o *OverviewTotals) SetP95DurationMsNil(b bool)`

 SetP95DurationMsNil sets the value for P95DurationMs to be an explicit nil

### UnsetP95DurationMs
`func (o *OverviewTotals) UnsetP95DurationMs()`

UnsetP95DurationMs ensures that no value is present for P95DurationMs, not even an explicit nil

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


