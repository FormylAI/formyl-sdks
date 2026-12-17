# ComputePeriod

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Id** | **string** |  | 
**MachineId** | **string** |  | 
**From** | **time.Time** |  | 
**To** | **NullableTime** |  | 
**HourlyUsd** | **float64** | USD an hour. | 
**HourlyMicros** | **int64** | The same rate in micros (millionths of a dollar) an hour. | 
**CreatedAt** | **time.Time** |  | 

## Methods

### NewComputePeriod

`func NewComputePeriod(id string, machineId string, from time.Time, to NullableTime, hourlyUsd float64, hourlyMicros int64, createdAt time.Time, ) *ComputePeriod`

NewComputePeriod instantiates a new ComputePeriod object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewComputePeriodWithDefaults

`func NewComputePeriodWithDefaults() *ComputePeriod`

NewComputePeriodWithDefaults instantiates a new ComputePeriod object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetId

`func (o *ComputePeriod) GetId() string`

GetId returns the Id field if non-nil, zero value otherwise.

### GetIdOk

`func (o *ComputePeriod) GetIdOk() (*string, bool)`

GetIdOk returns a tuple with the Id field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetId

`func (o *ComputePeriod) SetId(v string)`

SetId sets Id field to given value.


### GetMachineId

`func (o *ComputePeriod) GetMachineId() string`

GetMachineId returns the MachineId field if non-nil, zero value otherwise.

### GetMachineIdOk

`func (o *ComputePeriod) GetMachineIdOk() (*string, bool)`

GetMachineIdOk returns a tuple with the MachineId field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetMachineId

`func (o *ComputePeriod) SetMachineId(v string)`

SetMachineId sets MachineId field to given value.


### GetFrom

`func (o *ComputePeriod) GetFrom() time.Time`

GetFrom returns the From field if non-nil, zero value otherwise.

### GetFromOk

`func (o *ComputePeriod) GetFromOk() (*time.Time, bool)`

GetFromOk returns a tuple with the From field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetFrom

`func (o *ComputePeriod) SetFrom(v time.Time)`

SetFrom sets From field to given value.


### GetTo

`func (o *ComputePeriod) GetTo() time.Time`

GetTo returns the To field if non-nil, zero value otherwise.

### GetToOk

`func (o *ComputePeriod) GetToOk() (*time.Time, bool)`

GetToOk returns a tuple with the To field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetTo

`func (o *ComputePeriod) SetTo(v time.Time)`

SetTo sets To field to given value.


### SetToNil

`func (o *ComputePeriod) SetToNil(b bool)`

 SetToNil sets the value for To to be an explicit nil

### UnsetTo
`func (o *ComputePeriod) UnsetTo()`

UnsetTo ensures that no value is present for To, not even an explicit nil
### GetHourlyUsd

`func (o *ComputePeriod) GetHourlyUsd() float64`

GetHourlyUsd returns the HourlyUsd field if non-nil, zero value otherwise.

### GetHourlyUsdOk

`func (o *ComputePeriod) GetHourlyUsdOk() (*float64, bool)`

GetHourlyUsdOk returns a tuple with the HourlyUsd field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetHourlyUsd

`func (o *ComputePeriod) SetHourlyUsd(v float64)`

SetHourlyUsd sets HourlyUsd field to given value.


### GetHourlyMicros

`func (o *ComputePeriod) GetHourlyMicros() int64`

GetHourlyMicros returns the HourlyMicros field if non-nil, zero value otherwise.

### GetHourlyMicrosOk

`func (o *ComputePeriod) GetHourlyMicrosOk() (*int64, bool)`

GetHourlyMicrosOk returns a tuple with the HourlyMicros field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetHourlyMicros

`func (o *ComputePeriod) SetHourlyMicros(v int64)`

SetHourlyMicros sets HourlyMicros field to given value.


### GetCreatedAt

`func (o *ComputePeriod) GetCreatedAt() time.Time`

GetCreatedAt returns the CreatedAt field if non-nil, zero value otherwise.

### GetCreatedAtOk

`func (o *ComputePeriod) GetCreatedAtOk() (*time.Time, bool)`

GetCreatedAtOk returns a tuple with the CreatedAt field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetCreatedAt

`func (o *ComputePeriod) SetCreatedAt(v time.Time)`

SetCreatedAt sets CreatedAt field to given value.



[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


