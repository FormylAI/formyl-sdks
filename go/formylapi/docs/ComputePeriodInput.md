# ComputePeriodInput

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**From** | **time.Time** |  | 
**To** | Pointer to **NullableTime** | When it stopped, or stops; absent or null while it runs. | [optional] 
**HourlyUsd** | **float64** | USD an hour, to the micro. | 

## Methods

### NewComputePeriodInput

`func NewComputePeriodInput(from time.Time, hourlyUsd float64, ) *ComputePeriodInput`

NewComputePeriodInput instantiates a new ComputePeriodInput object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewComputePeriodInputWithDefaults

`func NewComputePeriodInputWithDefaults() *ComputePeriodInput`

NewComputePeriodInputWithDefaults instantiates a new ComputePeriodInput object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetFrom

`func (o *ComputePeriodInput) GetFrom() time.Time`

GetFrom returns the From field if non-nil, zero value otherwise.

### GetFromOk

`func (o *ComputePeriodInput) GetFromOk() (*time.Time, bool)`

GetFromOk returns a tuple with the From field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetFrom

`func (o *ComputePeriodInput) SetFrom(v time.Time)`

SetFrom sets From field to given value.


### GetTo

`func (o *ComputePeriodInput) GetTo() time.Time`

GetTo returns the To field if non-nil, zero value otherwise.

### GetToOk

`func (o *ComputePeriodInput) GetToOk() (*time.Time, bool)`

GetToOk returns a tuple with the To field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetTo

`func (o *ComputePeriodInput) SetTo(v time.Time)`

SetTo sets To field to given value.

### HasTo

`func (o *ComputePeriodInput) HasTo() bool`

HasTo returns a boolean if a field has been set.

### SetToNil

`func (o *ComputePeriodInput) SetToNil(b bool)`

 SetToNil sets the value for To to be an explicit nil

### UnsetTo
`func (o *ComputePeriodInput) UnsetTo()`

UnsetTo ensures that no value is present for To, not even an explicit nil
### GetHourlyUsd

`func (o *ComputePeriodInput) GetHourlyUsd() float64`

GetHourlyUsd returns the HourlyUsd field if non-nil, zero value otherwise.

### GetHourlyUsdOk

`func (o *ComputePeriodInput) GetHourlyUsdOk() (*float64, bool)`

GetHourlyUsdOk returns a tuple with the HourlyUsd field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetHourlyUsd

`func (o *ComputePeriodInput) SetHourlyUsd(v float64)`

SetHourlyUsd sets HourlyUsd field to given value.



[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


