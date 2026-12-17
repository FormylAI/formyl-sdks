# ComputeUsage

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**From** | **string** |  | 
**To** | **string** |  | 
**SettledThrough** | **NullableTime** | The end of the workspace&#39;s latest settled hour; null before any is. Hours before it a change queued to settle again (&#x60;resettles&#x60;) keep their earlier figures until they are. | 
**Machines** | [**[]ComputeUsageMachinesInner**](ComputeUsageMachinesInner.md) |  | 
**Pools** | [**[]ComputeUsagePoolsInner**](ComputeUsagePoolsInner.md) |  | 

## Methods

### NewComputeUsage

`func NewComputeUsage(from string, to string, settledThrough NullableTime, machines []ComputeUsageMachinesInner, pools []ComputeUsagePoolsInner, ) *ComputeUsage`

NewComputeUsage instantiates a new ComputeUsage object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewComputeUsageWithDefaults

`func NewComputeUsageWithDefaults() *ComputeUsage`

NewComputeUsageWithDefaults instantiates a new ComputeUsage object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetFrom

`func (o *ComputeUsage) GetFrom() string`

GetFrom returns the From field if non-nil, zero value otherwise.

### GetFromOk

`func (o *ComputeUsage) GetFromOk() (*string, bool)`

GetFromOk returns a tuple with the From field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetFrom

`func (o *ComputeUsage) SetFrom(v string)`

SetFrom sets From field to given value.


### GetTo

`func (o *ComputeUsage) GetTo() string`

GetTo returns the To field if non-nil, zero value otherwise.

### GetToOk

`func (o *ComputeUsage) GetToOk() (*string, bool)`

GetToOk returns a tuple with the To field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetTo

`func (o *ComputeUsage) SetTo(v string)`

SetTo sets To field to given value.


### GetSettledThrough

`func (o *ComputeUsage) GetSettledThrough() time.Time`

GetSettledThrough returns the SettledThrough field if non-nil, zero value otherwise.

### GetSettledThroughOk

`func (o *ComputeUsage) GetSettledThroughOk() (*time.Time, bool)`

GetSettledThroughOk returns a tuple with the SettledThrough field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetSettledThrough

`func (o *ComputeUsage) SetSettledThrough(v time.Time)`

SetSettledThrough sets SettledThrough field to given value.


### SetSettledThroughNil

`func (o *ComputeUsage) SetSettledThroughNil(b bool)`

 SetSettledThroughNil sets the value for SettledThrough to be an explicit nil

### UnsetSettledThrough
`func (o *ComputeUsage) UnsetSettledThrough()`

UnsetSettledThrough ensures that no value is present for SettledThrough, not even an explicit nil
### GetMachines

`func (o *ComputeUsage) GetMachines() []ComputeUsageMachinesInner`

GetMachines returns the Machines field if non-nil, zero value otherwise.

### GetMachinesOk

`func (o *ComputeUsage) GetMachinesOk() (*[]ComputeUsageMachinesInner, bool)`

GetMachinesOk returns a tuple with the Machines field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetMachines

`func (o *ComputeUsage) SetMachines(v []ComputeUsageMachinesInner)`

SetMachines sets Machines field to given value.


### GetPools

`func (o *ComputeUsage) GetPools() []ComputeUsagePoolsInner`

GetPools returns the Pools field if non-nil, zero value otherwise.

### GetPoolsOk

`func (o *ComputeUsage) GetPoolsOk() (*[]ComputeUsagePoolsInner, bool)`

GetPoolsOk returns a tuple with the Pools field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetPools

`func (o *ComputeUsage) SetPools(v []ComputeUsagePoolsInner)`

SetPools sets Pools field to given value.



[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


