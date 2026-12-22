# ShareRefusal

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Error** | **string** |  | 
**Parameter** | Pointer to **string** | For &#x60;invalid_threshold&#x60;, the parameter: &#x60;over&#x60; or &#x60;under&#x60;. | [optional] 
**Limit** | Pointer to **int64** | For &#x60;too_many_shares&#x60;, the most shares. | [optional] 

## Methods

### NewShareRefusal

`func NewShareRefusal(error_ string, ) *ShareRefusal`

NewShareRefusal instantiates a new ShareRefusal object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewShareRefusalWithDefaults

`func NewShareRefusalWithDefaults() *ShareRefusal`

NewShareRefusalWithDefaults instantiates a new ShareRefusal object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetError

`func (o *ShareRefusal) GetError() string`

GetError returns the Error field if non-nil, zero value otherwise.

### GetErrorOk

`func (o *ShareRefusal) GetErrorOk() (*string, bool)`

GetErrorOk returns a tuple with the Error field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetError

`func (o *ShareRefusal) SetError(v string)`

SetError sets Error field to given value.


### GetParameter

`func (o *ShareRefusal) GetParameter() string`

GetParameter returns the Parameter field if non-nil, zero value otherwise.

### GetParameterOk

`func (o *ShareRefusal) GetParameterOk() (*string, bool)`

GetParameterOk returns a tuple with the Parameter field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetParameter

`func (o *ShareRefusal) SetParameter(v string)`

SetParameter sets Parameter field to given value.

### HasParameter

`func (o *ShareRefusal) HasParameter() bool`

HasParameter returns a boolean if a field has been set.

### GetLimit

`func (o *ShareRefusal) GetLimit() int64`

GetLimit returns the Limit field if non-nil, zero value otherwise.

### GetLimitOk

`func (o *ShareRefusal) GetLimitOk() (*int64, bool)`

GetLimitOk returns a tuple with the Limit field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetLimit

`func (o *ShareRefusal) SetLimit(v int64)`

SetLimit sets Limit field to given value.

### HasLimit

`func (o *ShareRefusal) HasLimit() bool`

HasLimit returns a boolean if a field has been set.


[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


