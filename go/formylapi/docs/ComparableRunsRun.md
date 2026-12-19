# ComparableRunsRun

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Id** | **string** |  | 
**Dataset** | [**RefusedRunDataset**](RefusedRunDataset.md) |  | 
**Environment** | Pointer to [**NullableRunEnvironment**](RunEnvironment.md) | 1.59.0. The environment the run recorded, as &#x60;RunRef.environment&#x60; presents it, or null when it has none or the record isn&#39;t a valid version 1. Absent from an older api. | [optional] 

## Methods

### NewComparableRunsRun

`func NewComparableRunsRun(id string, dataset RefusedRunDataset, ) *ComparableRunsRun`

NewComparableRunsRun instantiates a new ComparableRunsRun object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewComparableRunsRunWithDefaults

`func NewComparableRunsRunWithDefaults() *ComparableRunsRun`

NewComparableRunsRunWithDefaults instantiates a new ComparableRunsRun object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetId

`func (o *ComparableRunsRun) GetId() string`

GetId returns the Id field if non-nil, zero value otherwise.

### GetIdOk

`func (o *ComparableRunsRun) GetIdOk() (*string, bool)`

GetIdOk returns a tuple with the Id field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetId

`func (o *ComparableRunsRun) SetId(v string)`

SetId sets Id field to given value.


### GetDataset

`func (o *ComparableRunsRun) GetDataset() RefusedRunDataset`

GetDataset returns the Dataset field if non-nil, zero value otherwise.

### GetDatasetOk

`func (o *ComparableRunsRun) GetDatasetOk() (*RefusedRunDataset, bool)`

GetDatasetOk returns a tuple with the Dataset field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetDataset

`func (o *ComparableRunsRun) SetDataset(v RefusedRunDataset)`

SetDataset sets Dataset field to given value.


### GetEnvironment

`func (o *ComparableRunsRun) GetEnvironment() RunEnvironment`

GetEnvironment returns the Environment field if non-nil, zero value otherwise.

### GetEnvironmentOk

`func (o *ComparableRunsRun) GetEnvironmentOk() (*RunEnvironment, bool)`

GetEnvironmentOk returns a tuple with the Environment field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetEnvironment

`func (o *ComparableRunsRun) SetEnvironment(v RunEnvironment)`

SetEnvironment sets Environment field to given value.

### HasEnvironment

`func (o *ComparableRunsRun) HasEnvironment() bool`

HasEnvironment returns a boolean if a field has been set.

### SetEnvironmentNil

`func (o *ComparableRunsRun) SetEnvironmentNil(b bool)`

 SetEnvironmentNil sets the value for Environment to be an explicit nil

### UnsetEnvironment
`func (o *ComparableRunsRun) UnsetEnvironment()`

UnsetEnvironment ensures that no value is present for Environment, not even an explicit nil

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


