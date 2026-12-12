# SetRetentionAddonRequest

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Days** | **int64** | The retention, in days. A longer one applies to every trace still stored. 30 is Team&#39;s own (no add-on). | 

## Methods

### NewSetRetentionAddonRequest

`func NewSetRetentionAddonRequest(days int64, ) *SetRetentionAddonRequest`

NewSetRetentionAddonRequest instantiates a new SetRetentionAddonRequest object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewSetRetentionAddonRequestWithDefaults

`func NewSetRetentionAddonRequestWithDefaults() *SetRetentionAddonRequest`

NewSetRetentionAddonRequestWithDefaults instantiates a new SetRetentionAddonRequest object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetDays

`func (o *SetRetentionAddonRequest) GetDays() int64`

GetDays returns the Days field if non-nil, zero value otherwise.

### GetDaysOk

`func (o *SetRetentionAddonRequest) GetDaysOk() (*int64, bool)`

GetDaysOk returns a tuple with the Days field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetDays

`func (o *SetRetentionAddonRequest) SetDays(v int64)`

SetDays sets Days field to given value.



[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


