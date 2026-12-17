# ComputeMachine

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Id** | **string** |  | 
**Name** | **string** |  | 
**Models** | [**[]ComputeModel**](ComputeModel.md) |  | 
**CreatedAt** | **time.Time** |  | 
**Periods** | [**[]ComputePeriod**](ComputePeriod.md) | Its last 100 periods, newest first. | 
**MorePeriods** | **bool** | It has older periods than those listed (listComputePeriods). | 

## Methods

### NewComputeMachine

`func NewComputeMachine(id string, name string, models []ComputeModel, createdAt time.Time, periods []ComputePeriod, morePeriods bool, ) *ComputeMachine`

NewComputeMachine instantiates a new ComputeMachine object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewComputeMachineWithDefaults

`func NewComputeMachineWithDefaults() *ComputeMachine`

NewComputeMachineWithDefaults instantiates a new ComputeMachine object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetId

`func (o *ComputeMachine) GetId() string`

GetId returns the Id field if non-nil, zero value otherwise.

### GetIdOk

`func (o *ComputeMachine) GetIdOk() (*string, bool)`

GetIdOk returns a tuple with the Id field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetId

`func (o *ComputeMachine) SetId(v string)`

SetId sets Id field to given value.


### GetName

`func (o *ComputeMachine) GetName() string`

GetName returns the Name field if non-nil, zero value otherwise.

### GetNameOk

`func (o *ComputeMachine) GetNameOk() (*string, bool)`

GetNameOk returns a tuple with the Name field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetName

`func (o *ComputeMachine) SetName(v string)`

SetName sets Name field to given value.


### GetModels

`func (o *ComputeMachine) GetModels() []ComputeModel`

GetModels returns the Models field if non-nil, zero value otherwise.

### GetModelsOk

`func (o *ComputeMachine) GetModelsOk() (*[]ComputeModel, bool)`

GetModelsOk returns a tuple with the Models field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetModels

`func (o *ComputeMachine) SetModels(v []ComputeModel)`

SetModels sets Models field to given value.


### GetCreatedAt

`func (o *ComputeMachine) GetCreatedAt() time.Time`

GetCreatedAt returns the CreatedAt field if non-nil, zero value otherwise.

### GetCreatedAtOk

`func (o *ComputeMachine) GetCreatedAtOk() (*time.Time, bool)`

GetCreatedAtOk returns a tuple with the CreatedAt field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetCreatedAt

`func (o *ComputeMachine) SetCreatedAt(v time.Time)`

SetCreatedAt sets CreatedAt field to given value.


### GetPeriods

`func (o *ComputeMachine) GetPeriods() []ComputePeriod`

GetPeriods returns the Periods field if non-nil, zero value otherwise.

### GetPeriodsOk

`func (o *ComputeMachine) GetPeriodsOk() (*[]ComputePeriod, bool)`

GetPeriodsOk returns a tuple with the Periods field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetPeriods

`func (o *ComputeMachine) SetPeriods(v []ComputePeriod)`

SetPeriods sets Periods field to given value.


### GetMorePeriods

`func (o *ComputeMachine) GetMorePeriods() bool`

GetMorePeriods returns the MorePeriods field if non-nil, zero value otherwise.

### GetMorePeriodsOk

`func (o *ComputeMachine) GetMorePeriodsOk() (*bool, bool)`

GetMorePeriodsOk returns a tuple with the MorePeriods field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetMorePeriods

`func (o *ComputeMachine) SetMorePeriods(v bool)`

SetMorePeriods sets MorePeriods field to given value.



[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


