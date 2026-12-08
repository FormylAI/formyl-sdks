# Score

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Id** | **string** |  | 
**OutputId** | **string** |  | 
**CaseKey** | **string** |  | 
**Trial** | **int64** |  | 
**ScorerId** | **string** |  | 
**Scorer** | **string** | The scorer&#39;s name. | 
**JudgeTrial** | **int64** | Which of a judge&#39;s scores of the output this is, from 0; always 0 for the others. | 
**Value** | [**NullableScoreValue**](ScoreValue.md) | The score&#39;s value; null for an error score (1.7.0). | 
**Reason** | **NullableString** |  | 
**Error** | **NullableString** | 1.7.0. Why a check could not score the output (RE2 refused its pattern, a pattern too slow, an outcome over 64 Ki characters for &#x60;regex&#x60;, a case with no expected value or a non-numeric one), or (1.17.0) why a judge could not: &#x60;provider_refused&#x60; (the provider refused the key or the model), &#x60;provider_unavailable&#x60; (the provider failed on every try), &#x60;provider_key_missing&#x60; (the key was deleted), &#x60;judge_unparseable&#x60; (no usable verdict, twice), &#x60;input_too_large&#x60; (a request over 400,000 characters), &#x60;endpoint_refused&#x60; (an OpenAI-compatible endpoint formyl won&#39;t call) or &#x60;invalid_judge&#x60; (a config createScorer would refuse); its &#x60;value&#x60; is then null, and comparisons leave the score out and count it as errored. Null for every other score. | 
**Source** | **string** | Where the score came from. &#x60;uploadScores&#x60; records &#x60;upload&#x60;. | 
**Tokens** | **map[string]float64** | A judge&#39;s tokens; null otherwise. | 
**CostMicros** | **NullableInt64** | A judge&#39;s cost in millionths of a dollar; null otherwise. | 
**CreatedAt** | **time.Time** |  | 

## Methods

### NewScore

`func NewScore(id string, outputId string, caseKey string, trial int64, scorerId string, scorer string, judgeTrial int64, value NullableScoreValue, reason NullableString, error_ NullableString, source string, tokens map[string]float64, costMicros NullableInt64, createdAt time.Time, ) *Score`

NewScore instantiates a new Score object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewScoreWithDefaults

`func NewScoreWithDefaults() *Score`

NewScoreWithDefaults instantiates a new Score object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetId

`func (o *Score) GetId() string`

GetId returns the Id field if non-nil, zero value otherwise.

### GetIdOk

`func (o *Score) GetIdOk() (*string, bool)`

GetIdOk returns a tuple with the Id field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetId

`func (o *Score) SetId(v string)`

SetId sets Id field to given value.


### GetOutputId

`func (o *Score) GetOutputId() string`

GetOutputId returns the OutputId field if non-nil, zero value otherwise.

### GetOutputIdOk

`func (o *Score) GetOutputIdOk() (*string, bool)`

GetOutputIdOk returns a tuple with the OutputId field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetOutputId

`func (o *Score) SetOutputId(v string)`

SetOutputId sets OutputId field to given value.


### GetCaseKey

`func (o *Score) GetCaseKey() string`

GetCaseKey returns the CaseKey field if non-nil, zero value otherwise.

### GetCaseKeyOk

`func (o *Score) GetCaseKeyOk() (*string, bool)`

GetCaseKeyOk returns a tuple with the CaseKey field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetCaseKey

`func (o *Score) SetCaseKey(v string)`

SetCaseKey sets CaseKey field to given value.


### GetTrial

`func (o *Score) GetTrial() int64`

GetTrial returns the Trial field if non-nil, zero value otherwise.

### GetTrialOk

`func (o *Score) GetTrialOk() (*int64, bool)`

GetTrialOk returns a tuple with the Trial field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetTrial

`func (o *Score) SetTrial(v int64)`

SetTrial sets Trial field to given value.


### GetScorerId

`func (o *Score) GetScorerId() string`

GetScorerId returns the ScorerId field if non-nil, zero value otherwise.

### GetScorerIdOk

`func (o *Score) GetScorerIdOk() (*string, bool)`

GetScorerIdOk returns a tuple with the ScorerId field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetScorerId

`func (o *Score) SetScorerId(v string)`

SetScorerId sets ScorerId field to given value.


### GetScorer

`func (o *Score) GetScorer() string`

GetScorer returns the Scorer field if non-nil, zero value otherwise.

### GetScorerOk

`func (o *Score) GetScorerOk() (*string, bool)`

GetScorerOk returns a tuple with the Scorer field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetScorer

`func (o *Score) SetScorer(v string)`

SetScorer sets Scorer field to given value.


### GetJudgeTrial

`func (o *Score) GetJudgeTrial() int64`

GetJudgeTrial returns the JudgeTrial field if non-nil, zero value otherwise.

### GetJudgeTrialOk

`func (o *Score) GetJudgeTrialOk() (*int64, bool)`

GetJudgeTrialOk returns a tuple with the JudgeTrial field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetJudgeTrial

`func (o *Score) SetJudgeTrial(v int64)`

SetJudgeTrial sets JudgeTrial field to given value.


### GetValue

`func (o *Score) GetValue() ScoreValue`

GetValue returns the Value field if non-nil, zero value otherwise.

### GetValueOk

`func (o *Score) GetValueOk() (*ScoreValue, bool)`

GetValueOk returns a tuple with the Value field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetValue

`func (o *Score) SetValue(v ScoreValue)`

SetValue sets Value field to given value.


### SetValueNil

`func (o *Score) SetValueNil(b bool)`

 SetValueNil sets the value for Value to be an explicit nil

### UnsetValue
`func (o *Score) UnsetValue()`

UnsetValue ensures that no value is present for Value, not even an explicit nil
### GetReason

`func (o *Score) GetReason() string`

GetReason returns the Reason field if non-nil, zero value otherwise.

### GetReasonOk

`func (o *Score) GetReasonOk() (*string, bool)`

GetReasonOk returns a tuple with the Reason field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetReason

`func (o *Score) SetReason(v string)`

SetReason sets Reason field to given value.


### SetReasonNil

`func (o *Score) SetReasonNil(b bool)`

 SetReasonNil sets the value for Reason to be an explicit nil

### UnsetReason
`func (o *Score) UnsetReason()`

UnsetReason ensures that no value is present for Reason, not even an explicit nil
### GetError

`func (o *Score) GetError() string`

GetError returns the Error field if non-nil, zero value otherwise.

### GetErrorOk

`func (o *Score) GetErrorOk() (*string, bool)`

GetErrorOk returns a tuple with the Error field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetError

`func (o *Score) SetError(v string)`

SetError sets Error field to given value.


### SetErrorNil

`func (o *Score) SetErrorNil(b bool)`

 SetErrorNil sets the value for Error to be an explicit nil

### UnsetError
`func (o *Score) UnsetError()`

UnsetError ensures that no value is present for Error, not even an explicit nil
### GetSource

`func (o *Score) GetSource() string`

GetSource returns the Source field if non-nil, zero value otherwise.

### GetSourceOk

`func (o *Score) GetSourceOk() (*string, bool)`

GetSourceOk returns a tuple with the Source field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetSource

`func (o *Score) SetSource(v string)`

SetSource sets Source field to given value.


### GetTokens

`func (o *Score) GetTokens() map[string]float64`

GetTokens returns the Tokens field if non-nil, zero value otherwise.

### GetTokensOk

`func (o *Score) GetTokensOk() (*map[string]float64, bool)`

GetTokensOk returns a tuple with the Tokens field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetTokens

`func (o *Score) SetTokens(v map[string]float64)`

SetTokens sets Tokens field to given value.


### SetTokensNil

`func (o *Score) SetTokensNil(b bool)`

 SetTokensNil sets the value for Tokens to be an explicit nil

### UnsetTokens
`func (o *Score) UnsetTokens()`

UnsetTokens ensures that no value is present for Tokens, not even an explicit nil
### GetCostMicros

`func (o *Score) GetCostMicros() int64`

GetCostMicros returns the CostMicros field if non-nil, zero value otherwise.

### GetCostMicrosOk

`func (o *Score) GetCostMicrosOk() (*int64, bool)`

GetCostMicrosOk returns a tuple with the CostMicros field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetCostMicros

`func (o *Score) SetCostMicros(v int64)`

SetCostMicros sets CostMicros field to given value.


### SetCostMicrosNil

`func (o *Score) SetCostMicrosNil(b bool)`

 SetCostMicrosNil sets the value for CostMicros to be an explicit nil

### UnsetCostMicros
`func (o *Score) UnsetCostMicros()`

UnsetCostMicros ensures that no value is present for CostMicros, not even an explicit nil
### GetCreatedAt

`func (o *Score) GetCreatedAt() time.Time`

GetCreatedAt returns the CreatedAt field if non-nil, zero value otherwise.

### GetCreatedAtOk

`func (o *Score) GetCreatedAtOk() (*time.Time, bool)`

GetCreatedAtOk returns a tuple with the CreatedAt field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetCreatedAt

`func (o *Score) SetCreatedAt(v time.Time)`

SetCreatedAt sets CreatedAt field to given value.



[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


