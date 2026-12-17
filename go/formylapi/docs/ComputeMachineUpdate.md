# ComputeMachineUpdate

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Name** | Pointer to **string** |  | [optional] 
**Models** | Pointer to [**[]ComputeModel**](ComputeModel.md) |  | [optional] 

## Methods

### NewComputeMachineUpdate

`func NewComputeMachineUpdate() *ComputeMachineUpdate`

NewComputeMachineUpdate instantiates a new ComputeMachineUpdate object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewComputeMachineUpdateWithDefaults

`func NewComputeMachineUpdateWithDefaults() *ComputeMachineUpdate`

NewComputeMachineUpdateWithDefaults instantiates a new ComputeMachineUpdate object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetName

`func (o *ComputeMachineUpdate) GetName() string`

GetName returns the Name field if non-nil, zero value otherwise.

### GetNameOk

`func (o *ComputeMachineUpdate) GetNameOk() (*string, bool)`

GetNameOk returns a tuple with the Name field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetName

`func (o *ComputeMachineUpdate) SetName(v string)`

SetName sets Name field to given value.

### HasName

`func (o *ComputeMachineUpdate) HasName() bool`

HasName returns a boolean if a field has been set.

### GetModels

`func (o *ComputeMachineUpdate) GetModels() []ComputeModel`

GetModels returns the Models field if non-nil, zero value otherwise.

### GetModelsOk

`func (o *ComputeMachineUpdate) GetModelsOk() (*[]ComputeModel, bool)`

GetModelsOk returns a tuple with the Models field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetModels

`func (o *ComputeMachineUpdate) SetModels(v []ComputeModel)`

SetModels sets Models field to given value.

### HasModels

`func (o *ComputeMachineUpdate) HasModels() bool`

HasModels returns a boolean if a field has been set.


[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


