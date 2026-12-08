# PlaygroundLimit

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Error** | **string** |  | 
**Limit** | **int64** | The limit: bytes for the content, the user message (1.27.0) and the body, characters for the request. | 

## Methods

### NewPlaygroundLimit

`func NewPlaygroundLimit(error_ string, limit int64, ) *PlaygroundLimit`

NewPlaygroundLimit instantiates a new PlaygroundLimit object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewPlaygroundLimitWithDefaults

`func NewPlaygroundLimitWithDefaults() *PlaygroundLimit`

NewPlaygroundLimitWithDefaults instantiates a new PlaygroundLimit object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetError

`func (o *PlaygroundLimit) GetError() string`

GetError returns the Error field if non-nil, zero value otherwise.

### GetErrorOk

`func (o *PlaygroundLimit) GetErrorOk() (*string, bool)`

GetErrorOk returns a tuple with the Error field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetError

`func (o *PlaygroundLimit) SetError(v string)`

SetError sets Error field to given value.


### GetLimit

`func (o *PlaygroundLimit) GetLimit() int64`

GetLimit returns the Limit field if non-nil, zero value otherwise.

### GetLimitOk

`func (o *PlaygroundLimit) GetLimitOk() (*int64, bool)`

GetLimitOk returns a tuple with the Limit field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetLimit

`func (o *PlaygroundLimit) SetLimit(v int64)`

SetLimit sets Limit field to given value.



[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


