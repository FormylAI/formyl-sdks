# ComputeMachineInput

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Name** | **string** |  | 
**Models** | [**[]ComputeModel**](ComputeModel.md) |  | 
**Period** | Pointer to [**ComputePeriodInput**](ComputePeriodInput.md) |  | [optional] 

## Methods

### NewComputeMachineInput

`func NewComputeMachineInput(name string, models []ComputeModel, ) *ComputeMachineInput`

NewComputeMachineInput instantiates a new ComputeMachineInput object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewComputeMachineInputWithDefaults

`func NewComputeMachineInputWithDefaults() *ComputeMachineInput`

NewComputeMachineInputWithDefaults instantiates a new ComputeMachineInput object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetName

`func (o *ComputeMachineInput) GetName() string`

GetName returns the Name field if non-nil, zero value otherwise.

### GetNameOk

`func (o *ComputeMachineInput) GetNameOk() (*string, bool)`

GetNameOk returns a tuple with the Name field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetName

`func (o *ComputeMachineInput) SetName(v string)`

SetName sets Name field to given value.


### GetModels

`func (o *ComputeMachineInput) GetModels() []ComputeModel`

GetModels returns the Models field if non-nil, zero value otherwise.

### GetModelsOk

`func (o *ComputeMachineInput) GetModelsOk() (*[]ComputeModel, bool)`

GetModelsOk returns a tuple with the Models field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetModels

`func (o *ComputeMachineInput) SetModels(v []ComputeModel)`

SetModels sets Models field to given value.


### GetPeriod

`func (o *ComputeMachineInput) GetPeriod() ComputePeriodInput`

GetPeriod returns the Period field if non-nil, zero value otherwise.

### GetPeriodOk

`func (o *ComputeMachineInput) GetPeriodOk() (*ComputePeriodInput, bool)`

GetPeriodOk returns a tuple with the Period field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetPeriod

`func (o *ComputeMachineInput) SetPeriod(v ComputePeriodInput)`

SetPeriod sets Period field to given value.

### HasPeriod

`func (o *ComputeMachineInput) HasPeriod() bool`

HasPeriod returns a boolean if a field has been set.


[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


