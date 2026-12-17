# ComputeUsagePoolsInner

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**MachineIds** | **[]string** |  | 
**Models** | [**[]ComputeModel**](ComputeModel.md) |  | 
**Totals** | [**ComputeTotals**](ComputeTotals.md) |  | 

## Methods

### NewComputeUsagePoolsInner

`func NewComputeUsagePoolsInner(machineIds []string, models []ComputeModel, totals ComputeTotals, ) *ComputeUsagePoolsInner`

NewComputeUsagePoolsInner instantiates a new ComputeUsagePoolsInner object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewComputeUsagePoolsInnerWithDefaults

`func NewComputeUsagePoolsInnerWithDefaults() *ComputeUsagePoolsInner`

NewComputeUsagePoolsInnerWithDefaults instantiates a new ComputeUsagePoolsInner object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetMachineIds

`func (o *ComputeUsagePoolsInner) GetMachineIds() []string`

GetMachineIds returns the MachineIds field if non-nil, zero value otherwise.

### GetMachineIdsOk

`func (o *ComputeUsagePoolsInner) GetMachineIdsOk() (*[]string, bool)`

GetMachineIdsOk returns a tuple with the MachineIds field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetMachineIds

`func (o *ComputeUsagePoolsInner) SetMachineIds(v []string)`

SetMachineIds sets MachineIds field to given value.


### GetModels

`func (o *ComputeUsagePoolsInner) GetModels() []ComputeModel`

GetModels returns the Models field if non-nil, zero value otherwise.

### GetModelsOk

`func (o *ComputeUsagePoolsInner) GetModelsOk() (*[]ComputeModel, bool)`

GetModelsOk returns a tuple with the Models field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetModels

`func (o *ComputeUsagePoolsInner) SetModels(v []ComputeModel)`

SetModels sets Models field to given value.


### GetTotals

`func (o *ComputeUsagePoolsInner) GetTotals() ComputeTotals`

GetTotals returns the Totals field if non-nil, zero value otherwise.

### GetTotalsOk

`func (o *ComputeUsagePoolsInner) GetTotalsOk() (*ComputeTotals, bool)`

GetTotalsOk returns a tuple with the Totals field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetTotals

`func (o *ComputeUsagePoolsInner) SetTotals(v ComputeTotals)`

SetTotals sets Totals field to given value.



[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


