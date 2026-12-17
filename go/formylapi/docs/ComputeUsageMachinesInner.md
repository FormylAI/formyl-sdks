# ComputeUsageMachinesInner

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**MachineId** | **string** |  | 
**Name** | **string** |  | 
**Deleted** | **bool** |  | 
**Days** | [**[]ComputeUsageDay**](ComputeUsageDay.md) |  | 
**Totals** | [**ComputeTotals**](ComputeTotals.md) |  | 

## Methods

### NewComputeUsageMachinesInner

`func NewComputeUsageMachinesInner(machineId string, name string, deleted bool, days []ComputeUsageDay, totals ComputeTotals, ) *ComputeUsageMachinesInner`

NewComputeUsageMachinesInner instantiates a new ComputeUsageMachinesInner object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewComputeUsageMachinesInnerWithDefaults

`func NewComputeUsageMachinesInnerWithDefaults() *ComputeUsageMachinesInner`

NewComputeUsageMachinesInnerWithDefaults instantiates a new ComputeUsageMachinesInner object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetMachineId

`func (o *ComputeUsageMachinesInner) GetMachineId() string`

GetMachineId returns the MachineId field if non-nil, zero value otherwise.

### GetMachineIdOk

`func (o *ComputeUsageMachinesInner) GetMachineIdOk() (*string, bool)`

GetMachineIdOk returns a tuple with the MachineId field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetMachineId

`func (o *ComputeUsageMachinesInner) SetMachineId(v string)`

SetMachineId sets MachineId field to given value.


### GetName

`func (o *ComputeUsageMachinesInner) GetName() string`

GetName returns the Name field if non-nil, zero value otherwise.

### GetNameOk

`func (o *ComputeUsageMachinesInner) GetNameOk() (*string, bool)`

GetNameOk returns a tuple with the Name field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetName

`func (o *ComputeUsageMachinesInner) SetName(v string)`

SetName sets Name field to given value.


### GetDeleted

`func (o *ComputeUsageMachinesInner) GetDeleted() bool`

GetDeleted returns the Deleted field if non-nil, zero value otherwise.

### GetDeletedOk

`func (o *ComputeUsageMachinesInner) GetDeletedOk() (*bool, bool)`

GetDeletedOk returns a tuple with the Deleted field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetDeleted

`func (o *ComputeUsageMachinesInner) SetDeleted(v bool)`

SetDeleted sets Deleted field to given value.


### GetDays

`func (o *ComputeUsageMachinesInner) GetDays() []ComputeUsageDay`

GetDays returns the Days field if non-nil, zero value otherwise.

### GetDaysOk

`func (o *ComputeUsageMachinesInner) GetDaysOk() (*[]ComputeUsageDay, bool)`

GetDaysOk returns a tuple with the Days field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetDays

`func (o *ComputeUsageMachinesInner) SetDays(v []ComputeUsageDay)`

SetDays sets Days field to given value.


### GetTotals

`func (o *ComputeUsageMachinesInner) GetTotals() ComputeTotals`

GetTotals returns the Totals field if non-nil, zero value otherwise.

### GetTotalsOk

`func (o *ComputeUsageMachinesInner) GetTotalsOk() (*ComputeTotals, bool)`

GetTotalsOk returns a tuple with the Totals field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetTotals

`func (o *ComputeUsageMachinesInner) SetTotals(v ComputeTotals)`

SetTotals sets Totals field to given value.



[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


