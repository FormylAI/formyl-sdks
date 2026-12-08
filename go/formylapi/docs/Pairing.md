# Pairing

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Id** | **string** |  | 
**ProjectId** | **string** |  | 
**Status** | **string** | Derived when read, as a comparison&#39;s pairwise &#x60;state&#x60;: &#x60;done&#x60; once every pair has all its judgements (each judge trial in both orders, a verdict or an error each) and neither run is &#x60;running&#x60;; &#x60;judging&#x60; otherwise. A pair whose jobs formyl gave up sending keeps it &#x60;judging&#x60; until they are sent again (the runbook), and a run cut off partway (never finished) until it is finished or deleted. | 
**Scorer** | [**PairwiseComparisonScorer**](PairwiseComparisonScorer.md) |  | 
**Baseline** | [**PairingRun**](PairingRun.md) |  | 
**Candidate** | [**PairingRun**](PairingRun.md) |  | 
**Counts** | [**PairCounts**](PairCounts.md) |  | 
**JudgeCost** | [**JudgeCost**](JudgeCost.md) |  | 
**CreatedAt** | **time.Time** |  | 

## Methods

### NewPairing

`func NewPairing(id string, projectId string, status string, scorer PairwiseComparisonScorer, baseline PairingRun, candidate PairingRun, counts PairCounts, judgeCost JudgeCost, createdAt time.Time, ) *Pairing`

NewPairing instantiates a new Pairing object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewPairingWithDefaults

`func NewPairingWithDefaults() *Pairing`

NewPairingWithDefaults instantiates a new Pairing object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetId

`func (o *Pairing) GetId() string`

GetId returns the Id field if non-nil, zero value otherwise.

### GetIdOk

`func (o *Pairing) GetIdOk() (*string, bool)`

GetIdOk returns a tuple with the Id field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetId

`func (o *Pairing) SetId(v string)`

SetId sets Id field to given value.


### GetProjectId

`func (o *Pairing) GetProjectId() string`

GetProjectId returns the ProjectId field if non-nil, zero value otherwise.

### GetProjectIdOk

`func (o *Pairing) GetProjectIdOk() (*string, bool)`

GetProjectIdOk returns a tuple with the ProjectId field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetProjectId

`func (o *Pairing) SetProjectId(v string)`

SetProjectId sets ProjectId field to given value.


### GetStatus

`func (o *Pairing) GetStatus() string`

GetStatus returns the Status field if non-nil, zero value otherwise.

### GetStatusOk

`func (o *Pairing) GetStatusOk() (*string, bool)`

GetStatusOk returns a tuple with the Status field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetStatus

`func (o *Pairing) SetStatus(v string)`

SetStatus sets Status field to given value.


### GetScorer

`func (o *Pairing) GetScorer() PairwiseComparisonScorer`

GetScorer returns the Scorer field if non-nil, zero value otherwise.

### GetScorerOk

`func (o *Pairing) GetScorerOk() (*PairwiseComparisonScorer, bool)`

GetScorerOk returns a tuple with the Scorer field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetScorer

`func (o *Pairing) SetScorer(v PairwiseComparisonScorer)`

SetScorer sets Scorer field to given value.


### GetBaseline

`func (o *Pairing) GetBaseline() PairingRun`

GetBaseline returns the Baseline field if non-nil, zero value otherwise.

### GetBaselineOk

`func (o *Pairing) GetBaselineOk() (*PairingRun, bool)`

GetBaselineOk returns a tuple with the Baseline field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetBaseline

`func (o *Pairing) SetBaseline(v PairingRun)`

SetBaseline sets Baseline field to given value.


### GetCandidate

`func (o *Pairing) GetCandidate() PairingRun`

GetCandidate returns the Candidate field if non-nil, zero value otherwise.

### GetCandidateOk

`func (o *Pairing) GetCandidateOk() (*PairingRun, bool)`

GetCandidateOk returns a tuple with the Candidate field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetCandidate

`func (o *Pairing) SetCandidate(v PairingRun)`

SetCandidate sets Candidate field to given value.


### GetCounts

`func (o *Pairing) GetCounts() PairCounts`

GetCounts returns the Counts field if non-nil, zero value otherwise.

### GetCountsOk

`func (o *Pairing) GetCountsOk() (*PairCounts, bool)`

GetCountsOk returns a tuple with the Counts field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetCounts

`func (o *Pairing) SetCounts(v PairCounts)`

SetCounts sets Counts field to given value.


### GetJudgeCost

`func (o *Pairing) GetJudgeCost() JudgeCost`

GetJudgeCost returns the JudgeCost field if non-nil, zero value otherwise.

### GetJudgeCostOk

`func (o *Pairing) GetJudgeCostOk() (*JudgeCost, bool)`

GetJudgeCostOk returns a tuple with the JudgeCost field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetJudgeCost

`func (o *Pairing) SetJudgeCost(v JudgeCost)`

SetJudgeCost sets JudgeCost field to given value.


### GetCreatedAt

`func (o *Pairing) GetCreatedAt() time.Time`

GetCreatedAt returns the CreatedAt field if non-nil, zero value otherwise.

### GetCreatedAtOk

`func (o *Pairing) GetCreatedAtOk() (*time.Time, bool)`

GetCreatedAtOk returns a tuple with the CreatedAt field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetCreatedAt

`func (o *Pairing) SetCreatedAt(v time.Time)`

SetCreatedAt sets CreatedAt field to given value.



[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


