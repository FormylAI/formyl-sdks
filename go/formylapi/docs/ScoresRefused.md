# ScoresRefused

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Error** | **string** |  | 
**Scorers** | Pointer to **[]string** | For &#x60;unknown_scorer&#x60;, the scorers as sent that are not the run&#39;s; for &#x60;scorer_not_uploadable&#x60;, their names. | [optional] 
**Keys** | Pointer to **[]string** | For &#x60;unknown_case&#x60;, the keys the run&#39;s version doesn&#39;t hold. | [optional] 
**Trials** | Pointer to **int64** | For &#x60;trial_out_of_range&#x60;, the run&#39;s trials. | [optional] 
**Limit** | Pointer to **int64** | For &#x60;label_too_long&#x60;, the characters a label may have. | [optional] 
**Outputs** | Pointer to [**[]OutputPair**](OutputPair.md) | For &#x60;output_not_complete&#x60;, the outputs not completed. | [optional] 
**Scores** | Pointer to [**[]ScoreNamed**](ScoreNamed.md) | The scores refused, each by its scorer&#39;s name; for &#x60;value_type&#x60;, with the scorer&#39;s &#x60;valueType&#x60;; for &#x60;value_out_of_scale&#x60;, with its &#x60;scale&#x60;. | [optional] 

## Methods

### NewScoresRefused

`func NewScoresRefused(error_ string, ) *ScoresRefused`

NewScoresRefused instantiates a new ScoresRefused object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewScoresRefusedWithDefaults

`func NewScoresRefusedWithDefaults() *ScoresRefused`

NewScoresRefusedWithDefaults instantiates a new ScoresRefused object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetError

`func (o *ScoresRefused) GetError() string`

GetError returns the Error field if non-nil, zero value otherwise.

### GetErrorOk

`func (o *ScoresRefused) GetErrorOk() (*string, bool)`

GetErrorOk returns a tuple with the Error field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetError

`func (o *ScoresRefused) SetError(v string)`

SetError sets Error field to given value.


### GetScorers

`func (o *ScoresRefused) GetScorers() []string`

GetScorers returns the Scorers field if non-nil, zero value otherwise.

### GetScorersOk

`func (o *ScoresRefused) GetScorersOk() (*[]string, bool)`

GetScorersOk returns a tuple with the Scorers field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetScorers

`func (o *ScoresRefused) SetScorers(v []string)`

SetScorers sets Scorers field to given value.

### HasScorers

`func (o *ScoresRefused) HasScorers() bool`

HasScorers returns a boolean if a field has been set.

### GetKeys

`func (o *ScoresRefused) GetKeys() []string`

GetKeys returns the Keys field if non-nil, zero value otherwise.

### GetKeysOk

`func (o *ScoresRefused) GetKeysOk() (*[]string, bool)`

GetKeysOk returns a tuple with the Keys field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetKeys

`func (o *ScoresRefused) SetKeys(v []string)`

SetKeys sets Keys field to given value.

### HasKeys

`func (o *ScoresRefused) HasKeys() bool`

HasKeys returns a boolean if a field has been set.

### GetTrials

`func (o *ScoresRefused) GetTrials() int64`

GetTrials returns the Trials field if non-nil, zero value otherwise.

### GetTrialsOk

`func (o *ScoresRefused) GetTrialsOk() (*int64, bool)`

GetTrialsOk returns a tuple with the Trials field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetTrials

`func (o *ScoresRefused) SetTrials(v int64)`

SetTrials sets Trials field to given value.

### HasTrials

`func (o *ScoresRefused) HasTrials() bool`

HasTrials returns a boolean if a field has been set.

### GetLimit

`func (o *ScoresRefused) GetLimit() int64`

GetLimit returns the Limit field if non-nil, zero value otherwise.

### GetLimitOk

`func (o *ScoresRefused) GetLimitOk() (*int64, bool)`

GetLimitOk returns a tuple with the Limit field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetLimit

`func (o *ScoresRefused) SetLimit(v int64)`

SetLimit sets Limit field to given value.

### HasLimit

`func (o *ScoresRefused) HasLimit() bool`

HasLimit returns a boolean if a field has been set.

### GetOutputs

`func (o *ScoresRefused) GetOutputs() []OutputPair`

GetOutputs returns the Outputs field if non-nil, zero value otherwise.

### GetOutputsOk

`func (o *ScoresRefused) GetOutputsOk() (*[]OutputPair, bool)`

GetOutputsOk returns a tuple with the Outputs field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetOutputs

`func (o *ScoresRefused) SetOutputs(v []OutputPair)`

SetOutputs sets Outputs field to given value.

### HasOutputs

`func (o *ScoresRefused) HasOutputs() bool`

HasOutputs returns a boolean if a field has been set.

### GetScores

`func (o *ScoresRefused) GetScores() []ScoreNamed`

GetScores returns the Scores field if non-nil, zero value otherwise.

### GetScoresOk

`func (o *ScoresRefused) GetScoresOk() (*[]ScoreNamed, bool)`

GetScoresOk returns a tuple with the Scores field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetScores

`func (o *ScoresRefused) SetScores(v []ScoreNamed)`

SetScores sets Scores field to given value.

### HasScores

`func (o *ScoresRefused) HasScores() bool`

HasScores returns a boolean if a field has been set.


[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


