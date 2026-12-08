# PairwiseComparison

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Scorer** | [**PairwiseComparisonScorer**](PairwiseComparisonScorer.md) |  | 
**PairingId** | **NullableString** | The pairing of the baseline and this candidate by the scorer; null while there is none. | 
**State** | **string** | &#x60;not_judged&#x60; with no pairing; &#x60;judging&#x60; while a pair waits for a judgement or either run is still running; &#x60;judged&#x60; once every pair is in. | 
**Verdict** | [**NullableVerdict**](Verdict.md) | Over each judged case&#39;s outcome for the candidate (win 1, tie 0, loss -1), as a scorer&#39;s; null without a pairing. &#x60;better&#x60; means the candidate is preferred. | 
**WinRate** | [**NullableWinRate**](WinRate.md) | The verdict&#39;s mean and interval rescaled to (x + 1) / 2: the candidate&#39;s win rate, a tie counting half, 0.5 no preference; null without a pairing or with no case judged. | 
**Counts** | [**PairCounts**](PairCounts.md) |  | 
**JudgeCost** | Pointer to [**JudgeCost**](JudgeCost.md) |  | [optional] 

## Methods

### NewPairwiseComparison

`func NewPairwiseComparison(scorer PairwiseComparisonScorer, pairingId NullableString, state string, verdict NullableVerdict, winRate NullableWinRate, counts PairCounts, ) *PairwiseComparison`

NewPairwiseComparison instantiates a new PairwiseComparison object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewPairwiseComparisonWithDefaults

`func NewPairwiseComparisonWithDefaults() *PairwiseComparison`

NewPairwiseComparisonWithDefaults instantiates a new PairwiseComparison object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetScorer

`func (o *PairwiseComparison) GetScorer() PairwiseComparisonScorer`

GetScorer returns the Scorer field if non-nil, zero value otherwise.

### GetScorerOk

`func (o *PairwiseComparison) GetScorerOk() (*PairwiseComparisonScorer, bool)`

GetScorerOk returns a tuple with the Scorer field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetScorer

`func (o *PairwiseComparison) SetScorer(v PairwiseComparisonScorer)`

SetScorer sets Scorer field to given value.


### GetPairingId

`func (o *PairwiseComparison) GetPairingId() string`

GetPairingId returns the PairingId field if non-nil, zero value otherwise.

### GetPairingIdOk

`func (o *PairwiseComparison) GetPairingIdOk() (*string, bool)`

GetPairingIdOk returns a tuple with the PairingId field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetPairingId

`func (o *PairwiseComparison) SetPairingId(v string)`

SetPairingId sets PairingId field to given value.


### SetPairingIdNil

`func (o *PairwiseComparison) SetPairingIdNil(b bool)`

 SetPairingIdNil sets the value for PairingId to be an explicit nil

### UnsetPairingId
`func (o *PairwiseComparison) UnsetPairingId()`

UnsetPairingId ensures that no value is present for PairingId, not even an explicit nil
### GetState

`func (o *PairwiseComparison) GetState() string`

GetState returns the State field if non-nil, zero value otherwise.

### GetStateOk

`func (o *PairwiseComparison) GetStateOk() (*string, bool)`

GetStateOk returns a tuple with the State field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetState

`func (o *PairwiseComparison) SetState(v string)`

SetState sets State field to given value.


### GetVerdict

`func (o *PairwiseComparison) GetVerdict() Verdict`

GetVerdict returns the Verdict field if non-nil, zero value otherwise.

### GetVerdictOk

`func (o *PairwiseComparison) GetVerdictOk() (*Verdict, bool)`

GetVerdictOk returns a tuple with the Verdict field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetVerdict

`func (o *PairwiseComparison) SetVerdict(v Verdict)`

SetVerdict sets Verdict field to given value.


### SetVerdictNil

`func (o *PairwiseComparison) SetVerdictNil(b bool)`

 SetVerdictNil sets the value for Verdict to be an explicit nil

### UnsetVerdict
`func (o *PairwiseComparison) UnsetVerdict()`

UnsetVerdict ensures that no value is present for Verdict, not even an explicit nil
### GetWinRate

`func (o *PairwiseComparison) GetWinRate() WinRate`

GetWinRate returns the WinRate field if non-nil, zero value otherwise.

### GetWinRateOk

`func (o *PairwiseComparison) GetWinRateOk() (*WinRate, bool)`

GetWinRateOk returns a tuple with the WinRate field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetWinRate

`func (o *PairwiseComparison) SetWinRate(v WinRate)`

SetWinRate sets WinRate field to given value.


### SetWinRateNil

`func (o *PairwiseComparison) SetWinRateNil(b bool)`

 SetWinRateNil sets the value for WinRate to be an explicit nil

### UnsetWinRate
`func (o *PairwiseComparison) UnsetWinRate()`

UnsetWinRate ensures that no value is present for WinRate, not even an explicit nil
### GetCounts

`func (o *PairwiseComparison) GetCounts() PairCounts`

GetCounts returns the Counts field if non-nil, zero value otherwise.

### GetCountsOk

`func (o *PairwiseComparison) GetCountsOk() (*PairCounts, bool)`

GetCountsOk returns a tuple with the Counts field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetCounts

`func (o *PairwiseComparison) SetCounts(v PairCounts)`

SetCounts sets Counts field to given value.


### GetJudgeCost

`func (o *PairwiseComparison) GetJudgeCost() JudgeCost`

GetJudgeCost returns the JudgeCost field if non-nil, zero value otherwise.

### GetJudgeCostOk

`func (o *PairwiseComparison) GetJudgeCostOk() (*JudgeCost, bool)`

GetJudgeCostOk returns a tuple with the JudgeCost field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetJudgeCost

`func (o *PairwiseComparison) SetJudgeCost(v JudgeCost)`

SetJudgeCost sets JudgeCost field to given value.

### HasJudgeCost

`func (o *PairwiseComparison) HasJudgeCost() bool`

HasJudgeCost returns a boolean if a field has been set.


[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


