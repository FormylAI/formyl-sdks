# PlaygroundEvaluationRefused

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Error** | **string** |  | 
**Limit** | Pointer to **int64** | For &#x60;too_many_trials&#x60;, &#x60;too_many_scorers&#x60; and &#x60;limit_playground_outputs&#x60;. | [optional] 
**Scorers** | Pointer to **[]string** | For &#x60;unknown_scorer&#x60;, &#x60;scorer_archived&#x60; and &#x60;pairwise_scorer&#x60;, the scorers refused, as sent. | [optional] 
**Names** | Pointer to **[]string** | For &#x60;duplicate_scorer_name&#x60;, the names more than one of the scorers sent has. | [optional] 
**Provider** | Pointer to **string** | For &#x60;provider_mismatch&#x60;, the prompt version&#39;s provider. | [optional] 
**Fields** | Pointer to **[]string** | For &#x60;settings_conflict&#x60;, the settings that can&#39;t go together. | [optional] 

## Methods

### NewPlaygroundEvaluationRefused

`func NewPlaygroundEvaluationRefused(error_ string, ) *PlaygroundEvaluationRefused`

NewPlaygroundEvaluationRefused instantiates a new PlaygroundEvaluationRefused object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewPlaygroundEvaluationRefusedWithDefaults

`func NewPlaygroundEvaluationRefusedWithDefaults() *PlaygroundEvaluationRefused`

NewPlaygroundEvaluationRefusedWithDefaults instantiates a new PlaygroundEvaluationRefused object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetError

`func (o *PlaygroundEvaluationRefused) GetError() string`

GetError returns the Error field if non-nil, zero value otherwise.

### GetErrorOk

`func (o *PlaygroundEvaluationRefused) GetErrorOk() (*string, bool)`

GetErrorOk returns a tuple with the Error field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetError

`func (o *PlaygroundEvaluationRefused) SetError(v string)`

SetError sets Error field to given value.


### GetLimit

`func (o *PlaygroundEvaluationRefused) GetLimit() int64`

GetLimit returns the Limit field if non-nil, zero value otherwise.

### GetLimitOk

`func (o *PlaygroundEvaluationRefused) GetLimitOk() (*int64, bool)`

GetLimitOk returns a tuple with the Limit field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetLimit

`func (o *PlaygroundEvaluationRefused) SetLimit(v int64)`

SetLimit sets Limit field to given value.

### HasLimit

`func (o *PlaygroundEvaluationRefused) HasLimit() bool`

HasLimit returns a boolean if a field has been set.

### GetScorers

`func (o *PlaygroundEvaluationRefused) GetScorers() []string`

GetScorers returns the Scorers field if non-nil, zero value otherwise.

### GetScorersOk

`func (o *PlaygroundEvaluationRefused) GetScorersOk() (*[]string, bool)`

GetScorersOk returns a tuple with the Scorers field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetScorers

`func (o *PlaygroundEvaluationRefused) SetScorers(v []string)`

SetScorers sets Scorers field to given value.

### HasScorers

`func (o *PlaygroundEvaluationRefused) HasScorers() bool`

HasScorers returns a boolean if a field has been set.

### GetNames

`func (o *PlaygroundEvaluationRefused) GetNames() []string`

GetNames returns the Names field if non-nil, zero value otherwise.

### GetNamesOk

`func (o *PlaygroundEvaluationRefused) GetNamesOk() (*[]string, bool)`

GetNamesOk returns a tuple with the Names field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetNames

`func (o *PlaygroundEvaluationRefused) SetNames(v []string)`

SetNames sets Names field to given value.

### HasNames

`func (o *PlaygroundEvaluationRefused) HasNames() bool`

HasNames returns a boolean if a field has been set.

### GetProvider

`func (o *PlaygroundEvaluationRefused) GetProvider() string`

GetProvider returns the Provider field if non-nil, zero value otherwise.

### GetProviderOk

`func (o *PlaygroundEvaluationRefused) GetProviderOk() (*string, bool)`

GetProviderOk returns a tuple with the Provider field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetProvider

`func (o *PlaygroundEvaluationRefused) SetProvider(v string)`

SetProvider sets Provider field to given value.

### HasProvider

`func (o *PlaygroundEvaluationRefused) HasProvider() bool`

HasProvider returns a boolean if a field has been set.

### GetFields

`func (o *PlaygroundEvaluationRefused) GetFields() []string`

GetFields returns the Fields field if non-nil, zero value otherwise.

### GetFieldsOk

`func (o *PlaygroundEvaluationRefused) GetFieldsOk() (*[]string, bool)`

GetFieldsOk returns a tuple with the Fields field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetFields

`func (o *PlaygroundEvaluationRefused) SetFields(v []string)`

SetFields sets Fields field to given value.

### HasFields

`func (o *PlaygroundEvaluationRefused) HasFields() bool`

HasFields returns a boolean if a field has been set.


[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


