# RetentionFloor

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Days** | **int64** |  | 
**ChangedAt** | **time.Time** |  | 
**Until** | **time.Time** |  | 

## Methods

### NewRetentionFloor

`func NewRetentionFloor(days int64, changedAt time.Time, until time.Time, ) *RetentionFloor`

NewRetentionFloor instantiates a new RetentionFloor object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewRetentionFloorWithDefaults

`func NewRetentionFloorWithDefaults() *RetentionFloor`

NewRetentionFloorWithDefaults instantiates a new RetentionFloor object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetDays

`func (o *RetentionFloor) GetDays() int64`

GetDays returns the Days field if non-nil, zero value otherwise.

### GetDaysOk

`func (o *RetentionFloor) GetDaysOk() (*int64, bool)`

GetDaysOk returns a tuple with the Days field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetDays

`func (o *RetentionFloor) SetDays(v int64)`

SetDays sets Days field to given value.


### GetChangedAt

`func (o *RetentionFloor) GetChangedAt() time.Time`

GetChangedAt returns the ChangedAt field if non-nil, zero value otherwise.

### GetChangedAtOk

`func (o *RetentionFloor) GetChangedAtOk() (*time.Time, bool)`

GetChangedAtOk returns a tuple with the ChangedAt field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetChangedAt

`func (o *RetentionFloor) SetChangedAt(v time.Time)`

SetChangedAt sets ChangedAt field to given value.


### GetUntil

`func (o *RetentionFloor) GetUntil() time.Time`

GetUntil returns the Until field if non-nil, zero value otherwise.

### GetUntilOk

`func (o *RetentionFloor) GetUntilOk() (*time.Time, bool)`

GetUntilOk returns a tuple with the Until field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetUntil

`func (o *RetentionFloor) SetUntil(v time.Time)`

SetUntil sets Until field to given value.



[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


