# DecisionRuns

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Candidate** | [**RunIdentity**](RunIdentity.md) |  | 
**Baseline** | [**NullableRunIdentity**](RunIdentity.md) | The baseline run; null without one, or once it is deleted. | 

## Methods

### NewDecisionRuns

`func NewDecisionRuns(candidate RunIdentity, baseline NullableRunIdentity, ) *DecisionRuns`

NewDecisionRuns instantiates a new DecisionRuns object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewDecisionRunsWithDefaults

`func NewDecisionRunsWithDefaults() *DecisionRuns`

NewDecisionRunsWithDefaults instantiates a new DecisionRuns object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetCandidate

`func (o *DecisionRuns) GetCandidate() RunIdentity`

GetCandidate returns the Candidate field if non-nil, zero value otherwise.

### GetCandidateOk

`func (o *DecisionRuns) GetCandidateOk() (*RunIdentity, bool)`

GetCandidateOk returns a tuple with the Candidate field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetCandidate

`func (o *DecisionRuns) SetCandidate(v RunIdentity)`

SetCandidate sets Candidate field to given value.


### GetBaseline

`func (o *DecisionRuns) GetBaseline() RunIdentity`

GetBaseline returns the Baseline field if non-nil, zero value otherwise.

### GetBaselineOk

`func (o *DecisionRuns) GetBaselineOk() (*RunIdentity, bool)`

GetBaselineOk returns a tuple with the Baseline field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetBaseline

`func (o *DecisionRuns) SetBaseline(v RunIdentity)`

SetBaseline sets Baseline field to given value.


### SetBaselineNil

`func (o *DecisionRuns) SetBaselineNil(b bool)`

 SetBaselineNil sets the value for Baseline to be an explicit nil

### UnsetBaseline
`func (o *DecisionRuns) UnsetBaseline()`

UnsetBaseline ensures that no value is present for Baseline, not even an explicit nil

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


