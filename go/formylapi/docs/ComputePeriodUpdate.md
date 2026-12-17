# ComputePeriodUpdate

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**From** | Pointer to **time.Time** |  | [optional] 
**To** | Pointer to **NullableTime** |  | [optional] 
**HourlyUsd** | Pointer to **float64** |  | [optional] 

## Methods

### NewComputePeriodUpdate

`func NewComputePeriodUpdate() *ComputePeriodUpdate`

NewComputePeriodUpdate instantiates a new ComputePeriodUpdate object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewComputePeriodUpdateWithDefaults

`func NewComputePeriodUpdateWithDefaults() *ComputePeriodUpdate`

NewComputePeriodUpdateWithDefaults instantiates a new ComputePeriodUpdate object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetFrom

`func (o *ComputePeriodUpdate) GetFrom() time.Time`

GetFrom returns the From field if non-nil, zero value otherwise.

### GetFromOk

`func (o *ComputePeriodUpdate) GetFromOk() (*time.Time, bool)`

GetFromOk returns a tuple with the From field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetFrom

`func (o *ComputePeriodUpdate) SetFrom(v time.Time)`

SetFrom sets From field to given value.

### HasFrom

`func (o *ComputePeriodUpdate) HasFrom() bool`

HasFrom returns a boolean if a field has been set.

### GetTo

`func (o *ComputePeriodUpdate) GetTo() time.Time`

GetTo returns the To field if non-nil, zero value otherwise.

### GetToOk

`func (o *ComputePeriodUpdate) GetToOk() (*time.Time, bool)`

GetToOk returns a tuple with the To field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetTo

`func (o *ComputePeriodUpdate) SetTo(v time.Time)`

SetTo sets To field to given value.

### HasTo

`func (o *ComputePeriodUpdate) HasTo() bool`

HasTo returns a boolean if a field has been set.

### SetToNil

`func (o *ComputePeriodUpdate) SetToNil(b bool)`

 SetToNil sets the value for To to be an explicit nil

### UnsetTo
`func (o *ComputePeriodUpdate) UnsetTo()`

UnsetTo ensures that no value is present for To, not even an explicit nil
### GetHourlyUsd

`func (o *ComputePeriodUpdate) GetHourlyUsd() float64`

GetHourlyUsd returns the HourlyUsd field if non-nil, zero value otherwise.

### GetHourlyUsdOk

`func (o *ComputePeriodUpdate) GetHourlyUsdOk() (*float64, bool)`

GetHourlyUsdOk returns a tuple with the HourlyUsd field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetHourlyUsd

`func (o *ComputePeriodUpdate) SetHourlyUsd(v float64)`

SetHourlyUsd sets HourlyUsd field to given value.

### HasHourlyUsd

`func (o *ComputePeriodUpdate) HasHourlyUsd() bool`

HasHourlyUsd returns a boolean if a field has been set.


[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


