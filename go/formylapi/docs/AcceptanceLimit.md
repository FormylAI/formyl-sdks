# AcceptanceLimit

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Error** | **string** |  | 
**Limit** | **int64** | The most acceptances a run holds. | 

## Methods

### NewAcceptanceLimit

`func NewAcceptanceLimit(error_ string, limit int64, ) *AcceptanceLimit`

NewAcceptanceLimit instantiates a new AcceptanceLimit object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewAcceptanceLimitWithDefaults

`func NewAcceptanceLimitWithDefaults() *AcceptanceLimit`

NewAcceptanceLimitWithDefaults instantiates a new AcceptanceLimit object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetError

`func (o *AcceptanceLimit) GetError() string`

GetError returns the Error field if non-nil, zero value otherwise.

### GetErrorOk

`func (o *AcceptanceLimit) GetErrorOk() (*string, bool)`

GetErrorOk returns a tuple with the Error field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetError

`func (o *AcceptanceLimit) SetError(v string)`

SetError sets Error field to given value.


### GetLimit

`func (o *AcceptanceLimit) GetLimit() int64`

GetLimit returns the Limit field if non-nil, zero value otherwise.

### GetLimitOk

`func (o *AcceptanceLimit) GetLimitOk() (*int64, bool)`

GetLimitOk returns a tuple with the Limit field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetLimit

`func (o *AcceptanceLimit) SetLimit(v int64)`

SetLimit sets Limit field to given value.



[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


