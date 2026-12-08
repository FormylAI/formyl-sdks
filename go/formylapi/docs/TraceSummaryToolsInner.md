# TraceSummaryToolsInner

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Tool** | **NullableString** |  | 
**Calls** | **int64** |  | 
**Errors** | **int64** |  | 
**DurationUsSum** | **int64** |  | 

## Methods

### NewTraceSummaryToolsInner

`func NewTraceSummaryToolsInner(tool NullableString, calls int64, errors int64, durationUsSum int64, ) *TraceSummaryToolsInner`

NewTraceSummaryToolsInner instantiates a new TraceSummaryToolsInner object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewTraceSummaryToolsInnerWithDefaults

`func NewTraceSummaryToolsInnerWithDefaults() *TraceSummaryToolsInner`

NewTraceSummaryToolsInnerWithDefaults instantiates a new TraceSummaryToolsInner object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetTool

`func (o *TraceSummaryToolsInner) GetTool() string`

GetTool returns the Tool field if non-nil, zero value otherwise.

### GetToolOk

`func (o *TraceSummaryToolsInner) GetToolOk() (*string, bool)`

GetToolOk returns a tuple with the Tool field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetTool

`func (o *TraceSummaryToolsInner) SetTool(v string)`

SetTool sets Tool field to given value.


### SetToolNil

`func (o *TraceSummaryToolsInner) SetToolNil(b bool)`

 SetToolNil sets the value for Tool to be an explicit nil

### UnsetTool
`func (o *TraceSummaryToolsInner) UnsetTool()`

UnsetTool ensures that no value is present for Tool, not even an explicit nil
### GetCalls

`func (o *TraceSummaryToolsInner) GetCalls() int64`

GetCalls returns the Calls field if non-nil, zero value otherwise.

### GetCallsOk

`func (o *TraceSummaryToolsInner) GetCallsOk() (*int64, bool)`

GetCallsOk returns a tuple with the Calls field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetCalls

`func (o *TraceSummaryToolsInner) SetCalls(v int64)`

SetCalls sets Calls field to given value.


### GetErrors

`func (o *TraceSummaryToolsInner) GetErrors() int64`

GetErrors returns the Errors field if non-nil, zero value otherwise.

### GetErrorsOk

`func (o *TraceSummaryToolsInner) GetErrorsOk() (*int64, bool)`

GetErrorsOk returns a tuple with the Errors field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetErrors

`func (o *TraceSummaryToolsInner) SetErrors(v int64)`

SetErrors sets Errors field to given value.


### GetDurationUsSum

`func (o *TraceSummaryToolsInner) GetDurationUsSum() int64`

GetDurationUsSum returns the DurationUsSum field if non-nil, zero value otherwise.

### GetDurationUsSumOk

`func (o *TraceSummaryToolsInner) GetDurationUsSumOk() (*int64, bool)`

GetDurationUsSumOk returns a tuple with the DurationUsSum field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetDurationUsSum

`func (o *TraceSummaryToolsInner) SetDurationUsSum(v int64)`

SetDurationUsSum sets DurationUsSum field to given value.



[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


