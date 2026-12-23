# DecisionRecordInput

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**V** | **int64** | The record&#39;s format: 1 (any other is 400). | 
**Colour** | [**DecisionColour**](DecisionColour.md) |  | 
**Why** | **string** | Why it is that colour: &#x60;passed&#x60;, &#x60;no_baseline&#x60;, &#x60;accepted&#x60;, &#x60;exception&#x60;, &#x60;warn_mode&#x60;, &#x60;failed&#x60;, &#x60;policy_error&#x60; or &#x60;not_provable&#x60;; for an &#x60;error&#x60;, its step. A documented string, not an enum. | 
**By** | [**NullableDecisionRecordInputBy**](DecisionRecordInputBy.md) |  | 
**Result** | **map[string]interface{}** | The decision as the client&#39;s rules made it: its colour, &#x60;why&#x60;, gate, limits, failures, what exceptions let pass, expired and unused exceptions, &#x60;acceptedBy&#x60;, the policy&#39;s error and path, and its notes, with their text. Null for an &#x60;error&#x60;. | 
**Error** | [**NullableDecisionError**](DecisionError.md) | Where the check ended, for an &#x60;error&#x60;; null otherwise. | 
**Comparison** | [**NullableDecisionComparisonInput**](DecisionComparisonInput.md) | The comparison it was decided on; null for an &#x60;error&#x60; before one was read. | 
**Policy** | [**DecisionPolicy**](DecisionPolicy.md) |  | 
**Inputs** | **map[string]interface{}** | What else the decision was made on, so it can be made again: the scorers named, the missing scores, the day exceptions were dated by, a sequential run&#39;s look and why it stopped, and the like. Null for an &#x60;error&#x60;. | 
**PullRequest** | [**NullableDecisionPullRequest**](DecisionPullRequest.md) | The pull request and its commits, when there is one. | 
**BaselineRunId** | **NullableString** | The run it was compared with, if any; a run of the workspace&#39;s. Kept, and answered, in lowercase. | 
**Client** | [**DecisionClient**](DecisionClient.md) |  | 

## Methods

### NewDecisionRecordInput

`func NewDecisionRecordInput(v int64, colour DecisionColour, why string, by NullableDecisionRecordInputBy, result map[string]interface{}, error_ NullableDecisionError, comparison NullableDecisionComparisonInput, policy DecisionPolicy, inputs map[string]interface{}, pullRequest NullableDecisionPullRequest, baselineRunId NullableString, client DecisionClient, ) *DecisionRecordInput`

NewDecisionRecordInput instantiates a new DecisionRecordInput object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewDecisionRecordInputWithDefaults

`func NewDecisionRecordInputWithDefaults() *DecisionRecordInput`

NewDecisionRecordInputWithDefaults instantiates a new DecisionRecordInput object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetV

`func (o *DecisionRecordInput) GetV() int64`

GetV returns the V field if non-nil, zero value otherwise.

### GetVOk

`func (o *DecisionRecordInput) GetVOk() (*int64, bool)`

GetVOk returns a tuple with the V field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetV

`func (o *DecisionRecordInput) SetV(v int64)`

SetV sets V field to given value.


### GetColour

`func (o *DecisionRecordInput) GetColour() DecisionColour`

GetColour returns the Colour field if non-nil, zero value otherwise.

### GetColourOk

`func (o *DecisionRecordInput) GetColourOk() (*DecisionColour, bool)`

GetColourOk returns a tuple with the Colour field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetColour

`func (o *DecisionRecordInput) SetColour(v DecisionColour)`

SetColour sets Colour field to given value.


### GetWhy

`func (o *DecisionRecordInput) GetWhy() string`

GetWhy returns the Why field if non-nil, zero value otherwise.

### GetWhyOk

`func (o *DecisionRecordInput) GetWhyOk() (*string, bool)`

GetWhyOk returns a tuple with the Why field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetWhy

`func (o *DecisionRecordInput) SetWhy(v string)`

SetWhy sets Why field to given value.


### GetBy

`func (o *DecisionRecordInput) GetBy() DecisionRecordInputBy`

GetBy returns the By field if non-nil, zero value otherwise.

### GetByOk

`func (o *DecisionRecordInput) GetByOk() (*DecisionRecordInputBy, bool)`

GetByOk returns a tuple with the By field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetBy

`func (o *DecisionRecordInput) SetBy(v DecisionRecordInputBy)`

SetBy sets By field to given value.


### SetByNil

`func (o *DecisionRecordInput) SetByNil(b bool)`

 SetByNil sets the value for By to be an explicit nil

### UnsetBy
`func (o *DecisionRecordInput) UnsetBy()`

UnsetBy ensures that no value is present for By, not even an explicit nil
### GetResult

`func (o *DecisionRecordInput) GetResult() map[string]interface{}`

GetResult returns the Result field if non-nil, zero value otherwise.

### GetResultOk

`func (o *DecisionRecordInput) GetResultOk() (*map[string]interface{}, bool)`

GetResultOk returns a tuple with the Result field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetResult

`func (o *DecisionRecordInput) SetResult(v map[string]interface{})`

SetResult sets Result field to given value.


### SetResultNil

`func (o *DecisionRecordInput) SetResultNil(b bool)`

 SetResultNil sets the value for Result to be an explicit nil

### UnsetResult
`func (o *DecisionRecordInput) UnsetResult()`

UnsetResult ensures that no value is present for Result, not even an explicit nil
### GetError

`func (o *DecisionRecordInput) GetError() DecisionError`

GetError returns the Error field if non-nil, zero value otherwise.

### GetErrorOk

`func (o *DecisionRecordInput) GetErrorOk() (*DecisionError, bool)`

GetErrorOk returns a tuple with the Error field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetError

`func (o *DecisionRecordInput) SetError(v DecisionError)`

SetError sets Error field to given value.


### SetErrorNil

`func (o *DecisionRecordInput) SetErrorNil(b bool)`

 SetErrorNil sets the value for Error to be an explicit nil

### UnsetError
`func (o *DecisionRecordInput) UnsetError()`

UnsetError ensures that no value is present for Error, not even an explicit nil
### GetComparison

`func (o *DecisionRecordInput) GetComparison() DecisionComparisonInput`

GetComparison returns the Comparison field if non-nil, zero value otherwise.

### GetComparisonOk

`func (o *DecisionRecordInput) GetComparisonOk() (*DecisionComparisonInput, bool)`

GetComparisonOk returns a tuple with the Comparison field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetComparison

`func (o *DecisionRecordInput) SetComparison(v DecisionComparisonInput)`

SetComparison sets Comparison field to given value.


### SetComparisonNil

`func (o *DecisionRecordInput) SetComparisonNil(b bool)`

 SetComparisonNil sets the value for Comparison to be an explicit nil

### UnsetComparison
`func (o *DecisionRecordInput) UnsetComparison()`

UnsetComparison ensures that no value is present for Comparison, not even an explicit nil
### GetPolicy

`func (o *DecisionRecordInput) GetPolicy() DecisionPolicy`

GetPolicy returns the Policy field if non-nil, zero value otherwise.

### GetPolicyOk

`func (o *DecisionRecordInput) GetPolicyOk() (*DecisionPolicy, bool)`

GetPolicyOk returns a tuple with the Policy field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetPolicy

`func (o *DecisionRecordInput) SetPolicy(v DecisionPolicy)`

SetPolicy sets Policy field to given value.


### GetInputs

`func (o *DecisionRecordInput) GetInputs() map[string]interface{}`

GetInputs returns the Inputs field if non-nil, zero value otherwise.

### GetInputsOk

`func (o *DecisionRecordInput) GetInputsOk() (*map[string]interface{}, bool)`

GetInputsOk returns a tuple with the Inputs field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetInputs

`func (o *DecisionRecordInput) SetInputs(v map[string]interface{})`

SetInputs sets Inputs field to given value.


### SetInputsNil

`func (o *DecisionRecordInput) SetInputsNil(b bool)`

 SetInputsNil sets the value for Inputs to be an explicit nil

### UnsetInputs
`func (o *DecisionRecordInput) UnsetInputs()`

UnsetInputs ensures that no value is present for Inputs, not even an explicit nil
### GetPullRequest

`func (o *DecisionRecordInput) GetPullRequest() DecisionPullRequest`

GetPullRequest returns the PullRequest field if non-nil, zero value otherwise.

### GetPullRequestOk

`func (o *DecisionRecordInput) GetPullRequestOk() (*DecisionPullRequest, bool)`

GetPullRequestOk returns a tuple with the PullRequest field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetPullRequest

`func (o *DecisionRecordInput) SetPullRequest(v DecisionPullRequest)`

SetPullRequest sets PullRequest field to given value.


### SetPullRequestNil

`func (o *DecisionRecordInput) SetPullRequestNil(b bool)`

 SetPullRequestNil sets the value for PullRequest to be an explicit nil

### UnsetPullRequest
`func (o *DecisionRecordInput) UnsetPullRequest()`

UnsetPullRequest ensures that no value is present for PullRequest, not even an explicit nil
### GetBaselineRunId

`func (o *DecisionRecordInput) GetBaselineRunId() string`

GetBaselineRunId returns the BaselineRunId field if non-nil, zero value otherwise.

### GetBaselineRunIdOk

`func (o *DecisionRecordInput) GetBaselineRunIdOk() (*string, bool)`

GetBaselineRunIdOk returns a tuple with the BaselineRunId field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetBaselineRunId

`func (o *DecisionRecordInput) SetBaselineRunId(v string)`

SetBaselineRunId sets BaselineRunId field to given value.


### SetBaselineRunIdNil

`func (o *DecisionRecordInput) SetBaselineRunIdNil(b bool)`

 SetBaselineRunIdNil sets the value for BaselineRunId to be an explicit nil

### UnsetBaselineRunId
`func (o *DecisionRecordInput) UnsetBaselineRunId()`

UnsetBaselineRunId ensures that no value is present for BaselineRunId, not even an explicit nil
### GetClient

`func (o *DecisionRecordInput) GetClient() DecisionClient`

GetClient returns the Client field if non-nil, zero value otherwise.

### GetClientOk

`func (o *DecisionRecordInput) GetClientOk() (*DecisionClient, bool)`

GetClientOk returns a tuple with the Client field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetClient

`func (o *DecisionRecordInput) SetClient(v DecisionClient)`

SetClient sets Client field to given value.



[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


