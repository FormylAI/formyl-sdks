# ProviderKeyCheck

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Ok** | **bool** |  | 
**Status** | Pointer to **int64** | The provider&#39;s HTTP status, when it answered other than 200. | [optional] 
**Reason** | Pointer to **string** | Why not, when &#x60;ok&#x60; is false. | [optional] 

## Methods

### NewProviderKeyCheck

`func NewProviderKeyCheck(ok bool, ) *ProviderKeyCheck`

NewProviderKeyCheck instantiates a new ProviderKeyCheck object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewProviderKeyCheckWithDefaults

`func NewProviderKeyCheckWithDefaults() *ProviderKeyCheck`

NewProviderKeyCheckWithDefaults instantiates a new ProviderKeyCheck object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetOk

`func (o *ProviderKeyCheck) GetOk() bool`

GetOk returns the Ok field if non-nil, zero value otherwise.

### GetOkOk

`func (o *ProviderKeyCheck) GetOkOk() (*bool, bool)`

GetOkOk returns a tuple with the Ok field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetOk

`func (o *ProviderKeyCheck) SetOk(v bool)`

SetOk sets Ok field to given value.


### GetStatus

`func (o *ProviderKeyCheck) GetStatus() int64`

GetStatus returns the Status field if non-nil, zero value otherwise.

### GetStatusOk

`func (o *ProviderKeyCheck) GetStatusOk() (*int64, bool)`

GetStatusOk returns a tuple with the Status field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetStatus

`func (o *ProviderKeyCheck) SetStatus(v int64)`

SetStatus sets Status field to given value.

### HasStatus

`func (o *ProviderKeyCheck) HasStatus() bool`

HasStatus returns a boolean if a field has been set.

### GetReason

`func (o *ProviderKeyCheck) GetReason() string`

GetReason returns the Reason field if non-nil, zero value otherwise.

### GetReasonOk

`func (o *ProviderKeyCheck) GetReasonOk() (*string, bool)`

GetReasonOk returns a tuple with the Reason field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetReason

`func (o *ProviderKeyCheck) SetReason(v string)`

SetReason sets Reason field to given value.

### HasReason

`func (o *ProviderKeyCheck) HasReason() bool`

HasReason returns a boolean if a field has been set.


[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


