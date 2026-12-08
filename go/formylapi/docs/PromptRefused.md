# PromptRefused

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Error** | **string** |  | 
**Field** | Pointer to **string** | For &#x60;invalid_model&#x60;, the setting refused. | [optional] 
**Limit** | Pointer to **int64** | For a &#x60;limit_*&#x60;, the limit. | [optional] 

## Methods

### NewPromptRefused

`func NewPromptRefused(error_ string, ) *PromptRefused`

NewPromptRefused instantiates a new PromptRefused object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewPromptRefusedWithDefaults

`func NewPromptRefusedWithDefaults() *PromptRefused`

NewPromptRefusedWithDefaults instantiates a new PromptRefused object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetError

`func (o *PromptRefused) GetError() string`

GetError returns the Error field if non-nil, zero value otherwise.

### GetErrorOk

`func (o *PromptRefused) GetErrorOk() (*string, bool)`

GetErrorOk returns a tuple with the Error field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetError

`func (o *PromptRefused) SetError(v string)`

SetError sets Error field to given value.


### GetField

`func (o *PromptRefused) GetField() string`

GetField returns the Field field if non-nil, zero value otherwise.

### GetFieldOk

`func (o *PromptRefused) GetFieldOk() (*string, bool)`

GetFieldOk returns a tuple with the Field field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetField

`func (o *PromptRefused) SetField(v string)`

SetField sets Field field to given value.

### HasField

`func (o *PromptRefused) HasField() bool`

HasField returns a boolean if a field has been set.

### GetLimit

`func (o *PromptRefused) GetLimit() int64`

GetLimit returns the Limit field if non-nil, zero value otherwise.

### GetLimitOk

`func (o *PromptRefused) GetLimitOk() (*int64, bool)`

GetLimitOk returns a tuple with the Limit field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetLimit

`func (o *PromptRefused) SetLimit(v int64)`

SetLimit sets Limit field to given value.

### HasLimit

`func (o *PromptRefused) HasLimit() bool`

HasLimit returns a boolean if a field has been set.


[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


