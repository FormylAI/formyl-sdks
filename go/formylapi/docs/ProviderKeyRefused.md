# ProviderKeyRefused

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Error** | **string** |  | 
**Reason** | Pointer to **string** | Why the endpoint was refused (&#x60;endpoint_refused&#x60; only). | [optional] 
**Limit** | Pointer to **int64** | The most keys a workspace may have (&#x60;limit_provider_keys&#x60; only). | [optional] 

## Methods

### NewProviderKeyRefused

`func NewProviderKeyRefused(error_ string, ) *ProviderKeyRefused`

NewProviderKeyRefused instantiates a new ProviderKeyRefused object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewProviderKeyRefusedWithDefaults

`func NewProviderKeyRefusedWithDefaults() *ProviderKeyRefused`

NewProviderKeyRefusedWithDefaults instantiates a new ProviderKeyRefused object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetError

`func (o *ProviderKeyRefused) GetError() string`

GetError returns the Error field if non-nil, zero value otherwise.

### GetErrorOk

`func (o *ProviderKeyRefused) GetErrorOk() (*string, bool)`

GetErrorOk returns a tuple with the Error field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetError

`func (o *ProviderKeyRefused) SetError(v string)`

SetError sets Error field to given value.


### GetReason

`func (o *ProviderKeyRefused) GetReason() string`

GetReason returns the Reason field if non-nil, zero value otherwise.

### GetReasonOk

`func (o *ProviderKeyRefused) GetReasonOk() (*string, bool)`

GetReasonOk returns a tuple with the Reason field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetReason

`func (o *ProviderKeyRefused) SetReason(v string)`

SetReason sets Reason field to given value.

### HasReason

`func (o *ProviderKeyRefused) HasReason() bool`

HasReason returns a boolean if a field has been set.

### GetLimit

`func (o *ProviderKeyRefused) GetLimit() int64`

GetLimit returns the Limit field if non-nil, zero value otherwise.

### GetLimitOk

`func (o *ProviderKeyRefused) GetLimitOk() (*int64, bool)`

GetLimitOk returns a tuple with the Limit field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetLimit

`func (o *ProviderKeyRefused) SetLimit(v int64)`

SetLimit sets Limit field to given value.

### HasLimit

`func (o *ProviderKeyRefused) HasLimit() bool`

HasLimit returns a boolean if a field has been set.


[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


