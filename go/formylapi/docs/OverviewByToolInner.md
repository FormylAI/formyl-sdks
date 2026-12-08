# OverviewByToolInner

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Tool** | **NullableString** |  | 
**Calls** | **int64** |  | 
**Errors** | **int64** |  | 
**AvgDurationMs** | **NullableFloat64** |  | 

## Methods

### NewOverviewByToolInner

`func NewOverviewByToolInner(tool NullableString, calls int64, errors int64, avgDurationMs NullableFloat64, ) *OverviewByToolInner`

NewOverviewByToolInner instantiates a new OverviewByToolInner object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewOverviewByToolInnerWithDefaults

`func NewOverviewByToolInnerWithDefaults() *OverviewByToolInner`

NewOverviewByToolInnerWithDefaults instantiates a new OverviewByToolInner object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetTool

`func (o *OverviewByToolInner) GetTool() string`

GetTool returns the Tool field if non-nil, zero value otherwise.

### GetToolOk

`func (o *OverviewByToolInner) GetToolOk() (*string, bool)`

GetToolOk returns a tuple with the Tool field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetTool

`func (o *OverviewByToolInner) SetTool(v string)`

SetTool sets Tool field to given value.


### SetToolNil

`func (o *OverviewByToolInner) SetToolNil(b bool)`

 SetToolNil sets the value for Tool to be an explicit nil

### UnsetTool
`func (o *OverviewByToolInner) UnsetTool()`

UnsetTool ensures that no value is present for Tool, not even an explicit nil
### GetCalls

`func (o *OverviewByToolInner) GetCalls() int64`

GetCalls returns the Calls field if non-nil, zero value otherwise.

### GetCallsOk

`func (o *OverviewByToolInner) GetCallsOk() (*int64, bool)`

GetCallsOk returns a tuple with the Calls field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetCalls

`func (o *OverviewByToolInner) SetCalls(v int64)`

SetCalls sets Calls field to given value.


### GetErrors

`func (o *OverviewByToolInner) GetErrors() int64`

GetErrors returns the Errors field if non-nil, zero value otherwise.

### GetErrorsOk

`func (o *OverviewByToolInner) GetErrorsOk() (*int64, bool)`

GetErrorsOk returns a tuple with the Errors field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetErrors

`func (o *OverviewByToolInner) SetErrors(v int64)`

SetErrors sets Errors field to given value.


### GetAvgDurationMs

`func (o *OverviewByToolInner) GetAvgDurationMs() float64`

GetAvgDurationMs returns the AvgDurationMs field if non-nil, zero value otherwise.

### GetAvgDurationMsOk

`func (o *OverviewByToolInner) GetAvgDurationMsOk() (*float64, bool)`

GetAvgDurationMsOk returns a tuple with the AvgDurationMs field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetAvgDurationMs

`func (o *OverviewByToolInner) SetAvgDurationMs(v float64)`

SetAvgDurationMs sets AvgDurationMs field to given value.


### SetAvgDurationMsNil

`func (o *OverviewByToolInner) SetAvgDurationMsNil(b bool)`

 SetAvgDurationMsNil sets the value for AvgDurationMs to be an explicit nil

### UnsetAvgDurationMs
`func (o *OverviewByToolInner) UnsetAvgDurationMs()`

UnsetAvgDurationMs ensures that no value is present for AvgDurationMs, not even an explicit nil

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


