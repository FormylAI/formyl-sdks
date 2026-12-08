# ScoreInput

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**CaseKey** | **string** |  | 
**Trial** | **int64** |  | 
**Scorer** | **string** | One of the run&#39;s scorers, by ID or name. | 
**Value** | [**ScoreValue**](ScoreValue.md) |  | 
**Reason** | Pointer to **NullableString** | Why, at most 16 KiB. | [optional] 

## Methods

### NewScoreInput

`func NewScoreInput(caseKey string, trial int64, scorer string, value ScoreValue, ) *ScoreInput`

NewScoreInput instantiates a new ScoreInput object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewScoreInputWithDefaults

`func NewScoreInputWithDefaults() *ScoreInput`

NewScoreInputWithDefaults instantiates a new ScoreInput object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetCaseKey

`func (o *ScoreInput) GetCaseKey() string`

GetCaseKey returns the CaseKey field if non-nil, zero value otherwise.

### GetCaseKeyOk

`func (o *ScoreInput) GetCaseKeyOk() (*string, bool)`

GetCaseKeyOk returns a tuple with the CaseKey field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetCaseKey

`func (o *ScoreInput) SetCaseKey(v string)`

SetCaseKey sets CaseKey field to given value.


### GetTrial

`func (o *ScoreInput) GetTrial() int64`

GetTrial returns the Trial field if non-nil, zero value otherwise.

### GetTrialOk

`func (o *ScoreInput) GetTrialOk() (*int64, bool)`

GetTrialOk returns a tuple with the Trial field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetTrial

`func (o *ScoreInput) SetTrial(v int64)`

SetTrial sets Trial field to given value.


### GetScorer

`func (o *ScoreInput) GetScorer() string`

GetScorer returns the Scorer field if non-nil, zero value otherwise.

### GetScorerOk

`func (o *ScoreInput) GetScorerOk() (*string, bool)`

GetScorerOk returns a tuple with the Scorer field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetScorer

`func (o *ScoreInput) SetScorer(v string)`

SetScorer sets Scorer field to given value.


### GetValue

`func (o *ScoreInput) GetValue() ScoreValue`

GetValue returns the Value field if non-nil, zero value otherwise.

### GetValueOk

`func (o *ScoreInput) GetValueOk() (*ScoreValue, bool)`

GetValueOk returns a tuple with the Value field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetValue

`func (o *ScoreInput) SetValue(v ScoreValue)`

SetValue sets Value field to given value.


### GetReason

`func (o *ScoreInput) GetReason() string`

GetReason returns the Reason field if non-nil, zero value otherwise.

### GetReasonOk

`func (o *ScoreInput) GetReasonOk() (*string, bool)`

GetReasonOk returns a tuple with the Reason field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetReason

`func (o *ScoreInput) SetReason(v string)`

SetReason sets Reason field to given value.

### HasReason

`func (o *ScoreInput) HasReason() bool`

HasReason returns a boolean if a field has been set.

### SetReasonNil

`func (o *ScoreInput) SetReasonNil(b bool)`

 SetReasonNil sets the value for Reason to be an explicit nil

### UnsetReason
`func (o *ScoreInput) UnsetReason()`

UnsetReason ensures that no value is present for Reason, not even an explicit nil

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


