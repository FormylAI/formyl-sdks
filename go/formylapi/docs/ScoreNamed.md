# ScoreNamed

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**CaseKey** | **string** |  | 
**Trial** | **int64** |  | 
**Scorer** | **string** | The scorer&#39;s name. | 
**ValueType** | Pointer to [**ScoreValueType**](ScoreValueType.md) |  | [optional] 
**Scale** | Pointer to [**Scale**](Scale.md) |  | [optional] 

## Methods

### NewScoreNamed

`func NewScoreNamed(caseKey string, trial int64, scorer string, ) *ScoreNamed`

NewScoreNamed instantiates a new ScoreNamed object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewScoreNamedWithDefaults

`func NewScoreNamedWithDefaults() *ScoreNamed`

NewScoreNamedWithDefaults instantiates a new ScoreNamed object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetCaseKey

`func (o *ScoreNamed) GetCaseKey() string`

GetCaseKey returns the CaseKey field if non-nil, zero value otherwise.

### GetCaseKeyOk

`func (o *ScoreNamed) GetCaseKeyOk() (*string, bool)`

GetCaseKeyOk returns a tuple with the CaseKey field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetCaseKey

`func (o *ScoreNamed) SetCaseKey(v string)`

SetCaseKey sets CaseKey field to given value.


### GetTrial

`func (o *ScoreNamed) GetTrial() int64`

GetTrial returns the Trial field if non-nil, zero value otherwise.

### GetTrialOk

`func (o *ScoreNamed) GetTrialOk() (*int64, bool)`

GetTrialOk returns a tuple with the Trial field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetTrial

`func (o *ScoreNamed) SetTrial(v int64)`

SetTrial sets Trial field to given value.


### GetScorer

`func (o *ScoreNamed) GetScorer() string`

GetScorer returns the Scorer field if non-nil, zero value otherwise.

### GetScorerOk

`func (o *ScoreNamed) GetScorerOk() (*string, bool)`

GetScorerOk returns a tuple with the Scorer field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetScorer

`func (o *ScoreNamed) SetScorer(v string)`

SetScorer sets Scorer field to given value.


### GetValueType

`func (o *ScoreNamed) GetValueType() ScoreValueType`

GetValueType returns the ValueType field if non-nil, zero value otherwise.

### GetValueTypeOk

`func (o *ScoreNamed) GetValueTypeOk() (*ScoreValueType, bool)`

GetValueTypeOk returns a tuple with the ValueType field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetValueType

`func (o *ScoreNamed) SetValueType(v ScoreValueType)`

SetValueType sets ValueType field to given value.

### HasValueType

`func (o *ScoreNamed) HasValueType() bool`

HasValueType returns a boolean if a field has been set.

### GetScale

`func (o *ScoreNamed) GetScale() Scale`

GetScale returns the Scale field if non-nil, zero value otherwise.

### GetScaleOk

`func (o *ScoreNamed) GetScaleOk() (*Scale, bool)`

GetScaleOk returns a tuple with the Scale field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetScale

`func (o *ScoreNamed) SetScale(v Scale)`

SetScale sets Scale field to given value.

### HasScale

`func (o *ScoreNamed) HasScale() bool`

HasScale returns a boolean if a field has been set.


[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


