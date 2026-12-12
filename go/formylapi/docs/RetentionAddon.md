# RetentionAddon

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Days** | **int64** | The add-on&#39;s days as Stripe now has it (90 or 365); 30 for none. | 
**RetentionDays** | **int64** | The workspace&#39;s retention, in days. A longer one applies to every trace still stored. | 
**RetentionFloor** | [**NullableRetentionFloor**](RetentionFloor.md) | The floor while it is in force; null otherwise. | 

## Methods

### NewRetentionAddon

`func NewRetentionAddon(days int64, retentionDays int64, retentionFloor NullableRetentionFloor, ) *RetentionAddon`

NewRetentionAddon instantiates a new RetentionAddon object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewRetentionAddonWithDefaults

`func NewRetentionAddonWithDefaults() *RetentionAddon`

NewRetentionAddonWithDefaults instantiates a new RetentionAddon object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetDays

`func (o *RetentionAddon) GetDays() int64`

GetDays returns the Days field if non-nil, zero value otherwise.

### GetDaysOk

`func (o *RetentionAddon) GetDaysOk() (*int64, bool)`

GetDaysOk returns a tuple with the Days field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetDays

`func (o *RetentionAddon) SetDays(v int64)`

SetDays sets Days field to given value.


### GetRetentionDays

`func (o *RetentionAddon) GetRetentionDays() int64`

GetRetentionDays returns the RetentionDays field if non-nil, zero value otherwise.

### GetRetentionDaysOk

`func (o *RetentionAddon) GetRetentionDaysOk() (*int64, bool)`

GetRetentionDaysOk returns a tuple with the RetentionDays field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetRetentionDays

`func (o *RetentionAddon) SetRetentionDays(v int64)`

SetRetentionDays sets RetentionDays field to given value.


### GetRetentionFloor

`func (o *RetentionAddon) GetRetentionFloor() RetentionFloor`

GetRetentionFloor returns the RetentionFloor field if non-nil, zero value otherwise.

### GetRetentionFloorOk

`func (o *RetentionAddon) GetRetentionFloorOk() (*RetentionFloor, bool)`

GetRetentionFloorOk returns a tuple with the RetentionFloor field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetRetentionFloor

`func (o *RetentionAddon) SetRetentionFloor(v RetentionFloor)`

SetRetentionFloor sets RetentionFloor field to given value.


### SetRetentionFloorNil

`func (o *RetentionAddon) SetRetentionFloorNil(b bool)`

 SetRetentionFloorNil sets the value for RetentionFloor to be an explicit nil

### UnsetRetentionFloor
`func (o *RetentionAddon) UnsetRetentionFloor()`

UnsetRetentionFloor ensures that no value is present for RetentionFloor, not even an explicit nil

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


