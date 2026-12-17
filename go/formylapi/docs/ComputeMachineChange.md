# ComputeMachineChange

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Machine** | [**ComputeMachine**](ComputeMachine.md) |  | 
**Resettles** | [**NullableResettles**](Resettles.md) | Null when the change prices no call differently. | 

## Methods

### NewComputeMachineChange

`func NewComputeMachineChange(machine ComputeMachine, resettles NullableResettles, ) *ComputeMachineChange`

NewComputeMachineChange instantiates a new ComputeMachineChange object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewComputeMachineChangeWithDefaults

`func NewComputeMachineChangeWithDefaults() *ComputeMachineChange`

NewComputeMachineChangeWithDefaults instantiates a new ComputeMachineChange object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetMachine

`func (o *ComputeMachineChange) GetMachine() ComputeMachine`

GetMachine returns the Machine field if non-nil, zero value otherwise.

### GetMachineOk

`func (o *ComputeMachineChange) GetMachineOk() (*ComputeMachine, bool)`

GetMachineOk returns a tuple with the Machine field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetMachine

`func (o *ComputeMachineChange) SetMachine(v ComputeMachine)`

SetMachine sets Machine field to given value.


### GetResettles

`func (o *ComputeMachineChange) GetResettles() Resettles`

GetResettles returns the Resettles field if non-nil, zero value otherwise.

### GetResettlesOk

`func (o *ComputeMachineChange) GetResettlesOk() (*Resettles, bool)`

GetResettlesOk returns a tuple with the Resettles field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetResettles

`func (o *ComputeMachineChange) SetResettles(v Resettles)`

SetResettles sets Resettles field to given value.


### SetResettlesNil

`func (o *ComputeMachineChange) SetResettlesNil(b bool)`

 SetResettlesNil sets the value for Resettles to be an explicit nil

### UnsetResettles
`func (o *ComputeMachineChange) UnsetResettles()`

UnsetResettles ensures that no value is present for Resettles, not even an explicit nil

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


