# BreakdownCostPerCase

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Direction** | **string** |  | 
**Verdict** | [**Verdict**](Verdict.md) |  | 
**Baseline** | **NullableFloat64** | The baseline&#39;s mean over the cases compared. | 
**Candidate** | **NullableFloat64** | The candidate&#39;s mean over the cases compared. | 
**Missing** | **int64** | Trials of the matched cases completed &#x60;ok&#x60; with no linked trace read, both runs together. | 
**Unpriced** | **int64** | Traced trials left out of the cost for an unpriced call, both runs together. | 

## Methods

### NewBreakdownCostPerCase

`func NewBreakdownCostPerCase(direction string, verdict Verdict, baseline NullableFloat64, candidate NullableFloat64, missing int64, unpriced int64, ) *BreakdownCostPerCase`

NewBreakdownCostPerCase instantiates a new BreakdownCostPerCase object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewBreakdownCostPerCaseWithDefaults

`func NewBreakdownCostPerCaseWithDefaults() *BreakdownCostPerCase`

NewBreakdownCostPerCaseWithDefaults instantiates a new BreakdownCostPerCase object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetDirection

`func (o *BreakdownCostPerCase) GetDirection() string`

GetDirection returns the Direction field if non-nil, zero value otherwise.

### GetDirectionOk

`func (o *BreakdownCostPerCase) GetDirectionOk() (*string, bool)`

GetDirectionOk returns a tuple with the Direction field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetDirection

`func (o *BreakdownCostPerCase) SetDirection(v string)`

SetDirection sets Direction field to given value.


### GetVerdict

`func (o *BreakdownCostPerCase) GetVerdict() Verdict`

GetVerdict returns the Verdict field if non-nil, zero value otherwise.

### GetVerdictOk

`func (o *BreakdownCostPerCase) GetVerdictOk() (*Verdict, bool)`

GetVerdictOk returns a tuple with the Verdict field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetVerdict

`func (o *BreakdownCostPerCase) SetVerdict(v Verdict)`

SetVerdict sets Verdict field to given value.


### GetBaseline

`func (o *BreakdownCostPerCase) GetBaseline() float64`

GetBaseline returns the Baseline field if non-nil, zero value otherwise.

### GetBaselineOk

`func (o *BreakdownCostPerCase) GetBaselineOk() (*float64, bool)`

GetBaselineOk returns a tuple with the Baseline field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetBaseline

`func (o *BreakdownCostPerCase) SetBaseline(v float64)`

SetBaseline sets Baseline field to given value.


### SetBaselineNil

`func (o *BreakdownCostPerCase) SetBaselineNil(b bool)`

 SetBaselineNil sets the value for Baseline to be an explicit nil

### UnsetBaseline
`func (o *BreakdownCostPerCase) UnsetBaseline()`

UnsetBaseline ensures that no value is present for Baseline, not even an explicit nil
### GetCandidate

`func (o *BreakdownCostPerCase) GetCandidate() float64`

GetCandidate returns the Candidate field if non-nil, zero value otherwise.

### GetCandidateOk

`func (o *BreakdownCostPerCase) GetCandidateOk() (*float64, bool)`

GetCandidateOk returns a tuple with the Candidate field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetCandidate

`func (o *BreakdownCostPerCase) SetCandidate(v float64)`

SetCandidate sets Candidate field to given value.


### SetCandidateNil

`func (o *BreakdownCostPerCase) SetCandidateNil(b bool)`

 SetCandidateNil sets the value for Candidate to be an explicit nil

### UnsetCandidate
`func (o *BreakdownCostPerCase) UnsetCandidate()`

UnsetCandidate ensures that no value is present for Candidate, not even an explicit nil
### GetMissing

`func (o *BreakdownCostPerCase) GetMissing() int64`

GetMissing returns the Missing field if non-nil, zero value otherwise.

### GetMissingOk

`func (o *BreakdownCostPerCase) GetMissingOk() (*int64, bool)`

GetMissingOk returns a tuple with the Missing field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetMissing

`func (o *BreakdownCostPerCase) SetMissing(v int64)`

SetMissing sets Missing field to given value.


### GetUnpriced

`func (o *BreakdownCostPerCase) GetUnpriced() int64`

GetUnpriced returns the Unpriced field if non-nil, zero value otherwise.

### GetUnpricedOk

`func (o *BreakdownCostPerCase) GetUnpricedOk() (*int64, bool)`

GetUnpricedOk returns a tuple with the Unpriced field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetUnpriced

`func (o *BreakdownCostPerCase) SetUnpriced(v int64)`

SetUnpriced sets Unpriced field to given value.



[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


