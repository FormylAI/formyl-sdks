# OverLimit

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Error** | **string** | &#x60;too_many_traces&#x60; (1.10.0) is addCasesFromTraces&#39;. | 
**Limit** | **int64** | The limit: bytes for a case or a request, traces for &#x60;too_many_traces&#x60;, cases otherwise. | 
**Keys** | Pointer to **[]string** | For &#x60;case_too_large&#x60;, the keys of the cases over it. | [optional] 

## Methods

### NewOverLimit

`func NewOverLimit(error_ string, limit int64, ) *OverLimit`

NewOverLimit instantiates a new OverLimit object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewOverLimitWithDefaults

`func NewOverLimitWithDefaults() *OverLimit`

NewOverLimitWithDefaults instantiates a new OverLimit object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetError

`func (o *OverLimit) GetError() string`

GetError returns the Error field if non-nil, zero value otherwise.

### GetErrorOk

`func (o *OverLimit) GetErrorOk() (*string, bool)`

GetErrorOk returns a tuple with the Error field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetError

`func (o *OverLimit) SetError(v string)`

SetError sets Error field to given value.


### GetLimit

`func (o *OverLimit) GetLimit() int64`

GetLimit returns the Limit field if non-nil, zero value otherwise.

### GetLimitOk

`func (o *OverLimit) GetLimitOk() (*int64, bool)`

GetLimitOk returns a tuple with the Limit field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetLimit

`func (o *OverLimit) SetLimit(v int64)`

SetLimit sets Limit field to given value.


### GetKeys

`func (o *OverLimit) GetKeys() []string`

GetKeys returns the Keys field if non-nil, zero value otherwise.

### GetKeysOk

`func (o *OverLimit) GetKeysOk() (*[]string, bool)`

GetKeysOk returns a tuple with the Keys field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetKeys

`func (o *OverLimit) SetKeys(v []string)`

SetKeys sets Keys field to given value.

### HasKeys

`func (o *OverLimit) HasKeys() bool`

HasKeys returns a boolean if a field has been set.


[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


