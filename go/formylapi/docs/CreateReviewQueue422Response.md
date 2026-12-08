# CreateReviewQueue422Response

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Error** | **string** |  | 
**Limit** | Pointer to **int64** |  | [optional] 
**Reviewers** | Pointer to **[]string** |  | [optional] 
**Names** | Pointer to **[]string** |  | [optional] 

## Methods

### NewCreateReviewQueue422Response

`func NewCreateReviewQueue422Response(error_ string, ) *CreateReviewQueue422Response`

NewCreateReviewQueue422Response instantiates a new CreateReviewQueue422Response object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewCreateReviewQueue422ResponseWithDefaults

`func NewCreateReviewQueue422ResponseWithDefaults() *CreateReviewQueue422Response`

NewCreateReviewQueue422ResponseWithDefaults instantiates a new CreateReviewQueue422Response object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetError

`func (o *CreateReviewQueue422Response) GetError() string`

GetError returns the Error field if non-nil, zero value otherwise.

### GetErrorOk

`func (o *CreateReviewQueue422Response) GetErrorOk() (*string, bool)`

GetErrorOk returns a tuple with the Error field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetError

`func (o *CreateReviewQueue422Response) SetError(v string)`

SetError sets Error field to given value.


### GetLimit

`func (o *CreateReviewQueue422Response) GetLimit() int64`

GetLimit returns the Limit field if non-nil, zero value otherwise.

### GetLimitOk

`func (o *CreateReviewQueue422Response) GetLimitOk() (*int64, bool)`

GetLimitOk returns a tuple with the Limit field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetLimit

`func (o *CreateReviewQueue422Response) SetLimit(v int64)`

SetLimit sets Limit field to given value.

### HasLimit

`func (o *CreateReviewQueue422Response) HasLimit() bool`

HasLimit returns a boolean if a field has been set.

### GetReviewers

`func (o *CreateReviewQueue422Response) GetReviewers() []string`

GetReviewers returns the Reviewers field if non-nil, zero value otherwise.

### GetReviewersOk

`func (o *CreateReviewQueue422Response) GetReviewersOk() (*[]string, bool)`

GetReviewersOk returns a tuple with the Reviewers field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetReviewers

`func (o *CreateReviewQueue422Response) SetReviewers(v []string)`

SetReviewers sets Reviewers field to given value.

### HasReviewers

`func (o *CreateReviewQueue422Response) HasReviewers() bool`

HasReviewers returns a boolean if a field has been set.

### GetNames

`func (o *CreateReviewQueue422Response) GetNames() []string`

GetNames returns the Names field if non-nil, zero value otherwise.

### GetNamesOk

`func (o *CreateReviewQueue422Response) GetNamesOk() (*[]string, bool)`

GetNamesOk returns a tuple with the Names field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetNames

`func (o *CreateReviewQueue422Response) SetNames(v []string)`

SetNames sets Names field to given value.

### HasNames

`func (o *CreateReviewQueue422Response) HasNames() bool`

HasNames returns a boolean if a field has been set.


[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


