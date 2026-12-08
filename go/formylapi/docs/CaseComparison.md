# CaseComparison

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**CaseKey** | **string** |  | 
**Change** | **NullableFloat64** | The candidate&#39;s score minus the baseline&#39;s; null unless both runs have one. | 
**Baseline** | [**NullableCaseSide**](CaseSide.md) | The case in the baseline run; null when the run has no completed output of it. | 
**Candidate** | [**NullableCaseSide**](CaseSide.md) | The case in the candidate run; null when the run has no completed output of it. | 

## Methods

### NewCaseComparison

`func NewCaseComparison(caseKey string, change NullableFloat64, baseline NullableCaseSide, candidate NullableCaseSide, ) *CaseComparison`

NewCaseComparison instantiates a new CaseComparison object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewCaseComparisonWithDefaults

`func NewCaseComparisonWithDefaults() *CaseComparison`

NewCaseComparisonWithDefaults instantiates a new CaseComparison object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetCaseKey

`func (o *CaseComparison) GetCaseKey() string`

GetCaseKey returns the CaseKey field if non-nil, zero value otherwise.

### GetCaseKeyOk

`func (o *CaseComparison) GetCaseKeyOk() (*string, bool)`

GetCaseKeyOk returns a tuple with the CaseKey field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetCaseKey

`func (o *CaseComparison) SetCaseKey(v string)`

SetCaseKey sets CaseKey field to given value.


### GetChange

`func (o *CaseComparison) GetChange() float64`

GetChange returns the Change field if non-nil, zero value otherwise.

### GetChangeOk

`func (o *CaseComparison) GetChangeOk() (*float64, bool)`

GetChangeOk returns a tuple with the Change field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetChange

`func (o *CaseComparison) SetChange(v float64)`

SetChange sets Change field to given value.


### SetChangeNil

`func (o *CaseComparison) SetChangeNil(b bool)`

 SetChangeNil sets the value for Change to be an explicit nil

### UnsetChange
`func (o *CaseComparison) UnsetChange()`

UnsetChange ensures that no value is present for Change, not even an explicit nil
### GetBaseline

`func (o *CaseComparison) GetBaseline() CaseSide`

GetBaseline returns the Baseline field if non-nil, zero value otherwise.

### GetBaselineOk

`func (o *CaseComparison) GetBaselineOk() (*CaseSide, bool)`

GetBaselineOk returns a tuple with the Baseline field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetBaseline

`func (o *CaseComparison) SetBaseline(v CaseSide)`

SetBaseline sets Baseline field to given value.


### SetBaselineNil

`func (o *CaseComparison) SetBaselineNil(b bool)`

 SetBaselineNil sets the value for Baseline to be an explicit nil

### UnsetBaseline
`func (o *CaseComparison) UnsetBaseline()`

UnsetBaseline ensures that no value is present for Baseline, not even an explicit nil
### GetCandidate

`func (o *CaseComparison) GetCandidate() CaseSide`

GetCandidate returns the Candidate field if non-nil, zero value otherwise.

### GetCandidateOk

`func (o *CaseComparison) GetCandidateOk() (*CaseSide, bool)`

GetCandidateOk returns a tuple with the Candidate field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetCandidate

`func (o *CaseComparison) SetCandidate(v CaseSide)`

SetCandidate sets Candidate field to given value.


### SetCandidateNil

`func (o *CaseComparison) SetCandidateNil(b bool)`

 SetCandidateNil sets the value for Candidate to be an explicit nil

### UnsetCandidate
`func (o *CaseComparison) UnsetCandidate()`

UnsetCandidate ensures that no value is present for Candidate, not even an explicit nil

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


