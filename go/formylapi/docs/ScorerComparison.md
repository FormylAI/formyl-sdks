# ScorerComparison

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Scorer** | [**PairwiseComparisonScorer**](PairwiseComparisonScorer.md) |  | 
**ValueType** | [**ScoreValueType**](ScoreValueType.md) |  | 
**PresentIn** | [**PresentIn**](PresentIn.md) |  | 
**Verdict** | [**NullableVerdict**](Verdict.md) | For a &#x60;number&#x60; or &#x60;boolean&#x60; scorer both runs have; null otherwise. | 
**Labels** | Pointer to **map[string][]int64** | For a &#x60;label&#x60; scorer both runs have: each label&#39;s count of usable scores, &#x60;[baseline, candidate]&#x60;, over the cases both runs have one for. Keys in code-unit order. | [optional] 
**JudgeNoise** | **NullableFloat64** | Of the trials a judge scored more than once (both runs), the share whose scores disagree; null when there were none. | 
**Missing** | **int64** | Trials of the matched cases completed &#x60;ok&#x60; that the scorer never scored, both runs together. | 
**Errored** | **int64** | Trials of the matched cases whose scores from the scorer are errors, both runs together. | 
**OrderEffect** | Pointer to [**NullableOrderEffect**](OrderEffect.md) | 1.55.0. For a &#x60;number&#x60; or &#x60;boolean&#x60; scorer both runs have, when they are a run pair: how much more the candidate scored where it ran second than where it ran first. Null when the runs aren&#39;t a pair, when either order has fewer than 5 usable cases, or when it would take the comparison past its case verdicts limit (a run pair&#39;s order effects are counted before the breakdown). Absent from an older api. | [optional] 

## Methods

### NewScorerComparison

`func NewScorerComparison(scorer PairwiseComparisonScorer, valueType ScoreValueType, presentIn PresentIn, verdict NullableVerdict, judgeNoise NullableFloat64, missing int64, errored int64, ) *ScorerComparison`

NewScorerComparison instantiates a new ScorerComparison object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewScorerComparisonWithDefaults

`func NewScorerComparisonWithDefaults() *ScorerComparison`

NewScorerComparisonWithDefaults instantiates a new ScorerComparison object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetScorer

`func (o *ScorerComparison) GetScorer() PairwiseComparisonScorer`

GetScorer returns the Scorer field if non-nil, zero value otherwise.

### GetScorerOk

`func (o *ScorerComparison) GetScorerOk() (*PairwiseComparisonScorer, bool)`

GetScorerOk returns a tuple with the Scorer field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetScorer

`func (o *ScorerComparison) SetScorer(v PairwiseComparisonScorer)`

SetScorer sets Scorer field to given value.


### GetValueType

`func (o *ScorerComparison) GetValueType() ScoreValueType`

GetValueType returns the ValueType field if non-nil, zero value otherwise.

### GetValueTypeOk

`func (o *ScorerComparison) GetValueTypeOk() (*ScoreValueType, bool)`

GetValueTypeOk returns a tuple with the ValueType field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetValueType

`func (o *ScorerComparison) SetValueType(v ScoreValueType)`

SetValueType sets ValueType field to given value.


### GetPresentIn

`func (o *ScorerComparison) GetPresentIn() PresentIn`

GetPresentIn returns the PresentIn field if non-nil, zero value otherwise.

### GetPresentInOk

`func (o *ScorerComparison) GetPresentInOk() (*PresentIn, bool)`

GetPresentInOk returns a tuple with the PresentIn field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetPresentIn

`func (o *ScorerComparison) SetPresentIn(v PresentIn)`

SetPresentIn sets PresentIn field to given value.


### GetVerdict

`func (o *ScorerComparison) GetVerdict() Verdict`

GetVerdict returns the Verdict field if non-nil, zero value otherwise.

### GetVerdictOk

`func (o *ScorerComparison) GetVerdictOk() (*Verdict, bool)`

GetVerdictOk returns a tuple with the Verdict field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetVerdict

`func (o *ScorerComparison) SetVerdict(v Verdict)`

SetVerdict sets Verdict field to given value.


### SetVerdictNil

`func (o *ScorerComparison) SetVerdictNil(b bool)`

 SetVerdictNil sets the value for Verdict to be an explicit nil

### UnsetVerdict
`func (o *ScorerComparison) UnsetVerdict()`

UnsetVerdict ensures that no value is present for Verdict, not even an explicit nil
### GetLabels

`func (o *ScorerComparison) GetLabels() map[string][]int64`

GetLabels returns the Labels field if non-nil, zero value otherwise.

### GetLabelsOk

`func (o *ScorerComparison) GetLabelsOk() (*map[string][]int64, bool)`

GetLabelsOk returns a tuple with the Labels field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetLabels

`func (o *ScorerComparison) SetLabels(v map[string][]int64)`

SetLabels sets Labels field to given value.

### HasLabels

`func (o *ScorerComparison) HasLabels() bool`

HasLabels returns a boolean if a field has been set.

### GetJudgeNoise

`func (o *ScorerComparison) GetJudgeNoise() float64`

GetJudgeNoise returns the JudgeNoise field if non-nil, zero value otherwise.

### GetJudgeNoiseOk

`func (o *ScorerComparison) GetJudgeNoiseOk() (*float64, bool)`

GetJudgeNoiseOk returns a tuple with the JudgeNoise field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetJudgeNoise

`func (o *ScorerComparison) SetJudgeNoise(v float64)`

SetJudgeNoise sets JudgeNoise field to given value.


### SetJudgeNoiseNil

`func (o *ScorerComparison) SetJudgeNoiseNil(b bool)`

 SetJudgeNoiseNil sets the value for JudgeNoise to be an explicit nil

### UnsetJudgeNoise
`func (o *ScorerComparison) UnsetJudgeNoise()`

UnsetJudgeNoise ensures that no value is present for JudgeNoise, not even an explicit nil
### GetMissing

`func (o *ScorerComparison) GetMissing() int64`

GetMissing returns the Missing field if non-nil, zero value otherwise.

### GetMissingOk

`func (o *ScorerComparison) GetMissingOk() (*int64, bool)`

GetMissingOk returns a tuple with the Missing field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetMissing

`func (o *ScorerComparison) SetMissing(v int64)`

SetMissing sets Missing field to given value.


### GetErrored

`func (o *ScorerComparison) GetErrored() int64`

GetErrored returns the Errored field if non-nil, zero value otherwise.

### GetErroredOk

`func (o *ScorerComparison) GetErroredOk() (*int64, bool)`

GetErroredOk returns a tuple with the Errored field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetErrored

`func (o *ScorerComparison) SetErrored(v int64)`

SetErrored sets Errored field to given value.


### GetOrderEffect

`func (o *ScorerComparison) GetOrderEffect() OrderEffect`

GetOrderEffect returns the OrderEffect field if non-nil, zero value otherwise.

### GetOrderEffectOk

`func (o *ScorerComparison) GetOrderEffectOk() (*OrderEffect, bool)`

GetOrderEffectOk returns a tuple with the OrderEffect field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetOrderEffect

`func (o *ScorerComparison) SetOrderEffect(v OrderEffect)`

SetOrderEffect sets OrderEffect field to given value.

### HasOrderEffect

`func (o *ScorerComparison) HasOrderEffect() bool`

HasOrderEffect returns a boolean if a field has been set.

### SetOrderEffectNil

`func (o *ScorerComparison) SetOrderEffectNil(b bool)`

 SetOrderEffectNil sets the value for OrderEffect to be an explicit nil

### UnsetOrderEffect
`func (o *ScorerComparison) UnsetOrderEffect()`

UnsetOrderEffect ensures that no value is present for OrderEffect, not even an explicit nil

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


