# RunRefused

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Error** | **string** |  | 
**Limit** | Pointer to **int64** |  | [optional] 
**Scorers** | Pointer to **[]string** | For &#x60;unknown_scorer&#x60;, the ids that are not the project&#39;s scorers; for &#x60;scorer_archived&#x60;, the archived ones; for &#x60;pairwise_scorer&#x60; (1.19.0), the pairwise ones; as sent. | [optional] 
**Names** | Pointer to **[]string** | For &#x60;duplicate_scorer_name&#x60;, the names more than one of the scorers sent has. | [optional] 

## Methods

### NewRunRefused

`func NewRunRefused(error_ string, ) *RunRefused`

NewRunRefused instantiates a new RunRefused object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewRunRefusedWithDefaults

`func NewRunRefusedWithDefaults() *RunRefused`

NewRunRefusedWithDefaults instantiates a new RunRefused object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetError

`func (o *RunRefused) GetError() string`

GetError returns the Error field if non-nil, zero value otherwise.

### GetErrorOk

`func (o *RunRefused) GetErrorOk() (*string, bool)`

GetErrorOk returns a tuple with the Error field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetError

`func (o *RunRefused) SetError(v string)`

SetError sets Error field to given value.


### GetLimit

`func (o *RunRefused) GetLimit() int64`

GetLimit returns the Limit field if non-nil, zero value otherwise.

### GetLimitOk

`func (o *RunRefused) GetLimitOk() (*int64, bool)`

GetLimitOk returns a tuple with the Limit field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetLimit

`func (o *RunRefused) SetLimit(v int64)`

SetLimit sets Limit field to given value.

### HasLimit

`func (o *RunRefused) HasLimit() bool`

HasLimit returns a boolean if a field has been set.

### GetScorers

`func (o *RunRefused) GetScorers() []string`

GetScorers returns the Scorers field if non-nil, zero value otherwise.

### GetScorersOk

`func (o *RunRefused) GetScorersOk() (*[]string, bool)`

GetScorersOk returns a tuple with the Scorers field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetScorers

`func (o *RunRefused) SetScorers(v []string)`

SetScorers sets Scorers field to given value.

### HasScorers

`func (o *RunRefused) HasScorers() bool`

HasScorers returns a boolean if a field has been set.

### GetNames

`func (o *RunRefused) GetNames() []string`

GetNames returns the Names field if non-nil, zero value otherwise.

### GetNamesOk

`func (o *RunRefused) GetNamesOk() (*[]string, bool)`

GetNamesOk returns a tuple with the Names field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetNames

`func (o *RunRefused) SetNames(v []string)`

SetNames sets Names field to given value.

### HasNames

`func (o *RunRefused) HasNames() bool`

HasNames returns a boolean if a field has been set.


[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


