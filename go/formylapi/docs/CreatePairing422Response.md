# CreatePairing422Response

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Error** | **string** |  | 
**Limit** | Pointer to **int64** | For &#x60;limit_pairings&#x60;, the pairings judging at once. | [optional] 

## Methods

### NewCreatePairing422Response

`func NewCreatePairing422Response(error_ string, ) *CreatePairing422Response`

NewCreatePairing422Response instantiates a new CreatePairing422Response object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewCreatePairing422ResponseWithDefaults

`func NewCreatePairing422ResponseWithDefaults() *CreatePairing422Response`

NewCreatePairing422ResponseWithDefaults instantiates a new CreatePairing422Response object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetError

`func (o *CreatePairing422Response) GetError() string`

GetError returns the Error field if non-nil, zero value otherwise.

### GetErrorOk

`func (o *CreatePairing422Response) GetErrorOk() (*string, bool)`

GetErrorOk returns a tuple with the Error field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetError

`func (o *CreatePairing422Response) SetError(v string)`

SetError sets Error field to given value.


### GetLimit

`func (o *CreatePairing422Response) GetLimit() int64`

GetLimit returns the Limit field if non-nil, zero value otherwise.

### GetLimitOk

`func (o *CreatePairing422Response) GetLimitOk() (*int64, bool)`

GetLimitOk returns a tuple with the Limit field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetLimit

`func (o *CreatePairing422Response) SetLimit(v int64)`

SetLimit sets Limit field to given value.

### HasLimit

`func (o *CreatePairing422Response) HasLimit() bool`

HasLimit returns a boolean if a field has been set.


[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


