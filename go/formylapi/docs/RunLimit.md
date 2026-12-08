# RunLimit

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Error** | **string** |  | 
**Limit** | **int64** | The limit: bytes for a config, metadata, an output or a body; outputs otherwise. | 
**Outputs** | Pointer to [**[]OutputPair**](OutputPair.md) | For &#x60;output_too_large&#x60;, the outputs over it. | [optional] 

## Methods

### NewRunLimit

`func NewRunLimit(error_ string, limit int64, ) *RunLimit`

NewRunLimit instantiates a new RunLimit object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewRunLimitWithDefaults

`func NewRunLimitWithDefaults() *RunLimit`

NewRunLimitWithDefaults instantiates a new RunLimit object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetError

`func (o *RunLimit) GetError() string`

GetError returns the Error field if non-nil, zero value otherwise.

### GetErrorOk

`func (o *RunLimit) GetErrorOk() (*string, bool)`

GetErrorOk returns a tuple with the Error field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetError

`func (o *RunLimit) SetError(v string)`

SetError sets Error field to given value.


### GetLimit

`func (o *RunLimit) GetLimit() int64`

GetLimit returns the Limit field if non-nil, zero value otherwise.

### GetLimitOk

`func (o *RunLimit) GetLimitOk() (*int64, bool)`

GetLimitOk returns a tuple with the Limit field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetLimit

`func (o *RunLimit) SetLimit(v int64)`

SetLimit sets Limit field to given value.


### GetOutputs

`func (o *RunLimit) GetOutputs() []OutputPair`

GetOutputs returns the Outputs field if non-nil, zero value otherwise.

### GetOutputsOk

`func (o *RunLimit) GetOutputsOk() (*[]OutputPair, bool)`

GetOutputsOk returns a tuple with the Outputs field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetOutputs

`func (o *RunLimit) SetOutputs(v []OutputPair)`

SetOutputs sets Outputs field to given value.

### HasOutputs

`func (o *RunLimit) HasOutputs() bool`

HasOutputs returns a boolean if a field has been set.


[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


