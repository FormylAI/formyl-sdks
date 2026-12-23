# DecisionRecordSummary

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Id** | **string** |  | 
**RunId** | **string** |  | 
**V** | **int64** |  | 
**Colour** | [**DecisionColour**](DecisionColour.md) |  | 
**Why** | **string** |  | 
**By** | [**NullableDecisionRecordBy**](DecisionRecordBy.md) |  | 
**Result** | **map[string]interface{}** |  | 
**Error** | [**NullableDecisionError**](DecisionError.md) |  | 
**Comparison** | [**NullableDecisionComparisonSummary**](DecisionComparisonSummary.md) |  | 
**Policy** | [**DecisionPolicySummary**](DecisionPolicySummary.md) |  | 
**Inputs** | **map[string]interface{}** |  | 
**PullRequest** | [**NullableDecisionPullRequest**](DecisionPullRequest.md) |  | 
**BaselineRunId** | **NullableString** |  | 
**Client** | [**DecisionClient**](DecisionClient.md) |  | 
**KeyId** | **NullableString** |  | 
**Verification** | [**DecisionVerification**](DecisionVerification.md) |  | 
**Runs** | [**DecisionRuns**](DecisionRuns.md) |  | 
**Api** | [**DecisionApi**](DecisionApi.md) |  | 
**Stripped** | **bool** |  | 
**StrippedAt** | **NullableTime** |  | 
**CreatedAt** | **time.Time** |  | 

## Methods

### NewDecisionRecordSummary

`func NewDecisionRecordSummary(id string, runId string, v int64, colour DecisionColour, why string, by NullableDecisionRecordBy, result map[string]interface{}, error_ NullableDecisionError, comparison NullableDecisionComparisonSummary, policy DecisionPolicySummary, inputs map[string]interface{}, pullRequest NullableDecisionPullRequest, baselineRunId NullableString, client DecisionClient, keyId NullableString, verification DecisionVerification, runs DecisionRuns, api DecisionApi, stripped bool, strippedAt NullableTime, createdAt time.Time, ) *DecisionRecordSummary`

NewDecisionRecordSummary instantiates a new DecisionRecordSummary object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewDecisionRecordSummaryWithDefaults

`func NewDecisionRecordSummaryWithDefaults() *DecisionRecordSummary`

NewDecisionRecordSummaryWithDefaults instantiates a new DecisionRecordSummary object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetId

`func (o *DecisionRecordSummary) GetId() string`

GetId returns the Id field if non-nil, zero value otherwise.

### GetIdOk

`func (o *DecisionRecordSummary) GetIdOk() (*string, bool)`

GetIdOk returns a tuple with the Id field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetId

`func (o *DecisionRecordSummary) SetId(v string)`

SetId sets Id field to given value.


### GetRunId

`func (o *DecisionRecordSummary) GetRunId() string`

GetRunId returns the RunId field if non-nil, zero value otherwise.

### GetRunIdOk

`func (o *DecisionRecordSummary) GetRunIdOk() (*string, bool)`

GetRunIdOk returns a tuple with the RunId field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetRunId

`func (o *DecisionRecordSummary) SetRunId(v string)`

SetRunId sets RunId field to given value.


### GetV

`func (o *DecisionRecordSummary) GetV() int64`

GetV returns the V field if non-nil, zero value otherwise.

### GetVOk

`func (o *DecisionRecordSummary) GetVOk() (*int64, bool)`

GetVOk returns a tuple with the V field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetV

`func (o *DecisionRecordSummary) SetV(v int64)`

SetV sets V field to given value.


### GetColour

`func (o *DecisionRecordSummary) GetColour() DecisionColour`

GetColour returns the Colour field if non-nil, zero value otherwise.

### GetColourOk

`func (o *DecisionRecordSummary) GetColourOk() (*DecisionColour, bool)`

GetColourOk returns a tuple with the Colour field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetColour

`func (o *DecisionRecordSummary) SetColour(v DecisionColour)`

SetColour sets Colour field to given value.


### GetWhy

`func (o *DecisionRecordSummary) GetWhy() string`

GetWhy returns the Why field if non-nil, zero value otherwise.

### GetWhyOk

`func (o *DecisionRecordSummary) GetWhyOk() (*string, bool)`

GetWhyOk returns a tuple with the Why field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetWhy

`func (o *DecisionRecordSummary) SetWhy(v string)`

SetWhy sets Why field to given value.


### GetBy

`func (o *DecisionRecordSummary) GetBy() DecisionRecordBy`

GetBy returns the By field if non-nil, zero value otherwise.

### GetByOk

`func (o *DecisionRecordSummary) GetByOk() (*DecisionRecordBy, bool)`

GetByOk returns a tuple with the By field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetBy

`func (o *DecisionRecordSummary) SetBy(v DecisionRecordBy)`

SetBy sets By field to given value.


### SetByNil

`func (o *DecisionRecordSummary) SetByNil(b bool)`

 SetByNil sets the value for By to be an explicit nil

### UnsetBy
`func (o *DecisionRecordSummary) UnsetBy()`

UnsetBy ensures that no value is present for By, not even an explicit nil
### GetResult

`func (o *DecisionRecordSummary) GetResult() map[string]interface{}`

GetResult returns the Result field if non-nil, zero value otherwise.

### GetResultOk

`func (o *DecisionRecordSummary) GetResultOk() (*map[string]interface{}, bool)`

GetResultOk returns a tuple with the Result field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetResult

`func (o *DecisionRecordSummary) SetResult(v map[string]interface{})`

SetResult sets Result field to given value.


### SetResultNil

`func (o *DecisionRecordSummary) SetResultNil(b bool)`

 SetResultNil sets the value for Result to be an explicit nil

### UnsetResult
`func (o *DecisionRecordSummary) UnsetResult()`

UnsetResult ensures that no value is present for Result, not even an explicit nil
### GetError

`func (o *DecisionRecordSummary) GetError() DecisionError`

GetError returns the Error field if non-nil, zero value otherwise.

### GetErrorOk

`func (o *DecisionRecordSummary) GetErrorOk() (*DecisionError, bool)`

GetErrorOk returns a tuple with the Error field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetError

`func (o *DecisionRecordSummary) SetError(v DecisionError)`

SetError sets Error field to given value.


### SetErrorNil

`func (o *DecisionRecordSummary) SetErrorNil(b bool)`

 SetErrorNil sets the value for Error to be an explicit nil

### UnsetError
`func (o *DecisionRecordSummary) UnsetError()`

UnsetError ensures that no value is present for Error, not even an explicit nil
### GetComparison

`func (o *DecisionRecordSummary) GetComparison() DecisionComparisonSummary`

GetComparison returns the Comparison field if non-nil, zero value otherwise.

### GetComparisonOk

`func (o *DecisionRecordSummary) GetComparisonOk() (*DecisionComparisonSummary, bool)`

GetComparisonOk returns a tuple with the Comparison field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetComparison

`func (o *DecisionRecordSummary) SetComparison(v DecisionComparisonSummary)`

SetComparison sets Comparison field to given value.


### SetComparisonNil

`func (o *DecisionRecordSummary) SetComparisonNil(b bool)`

 SetComparisonNil sets the value for Comparison to be an explicit nil

### UnsetComparison
`func (o *DecisionRecordSummary) UnsetComparison()`

UnsetComparison ensures that no value is present for Comparison, not even an explicit nil
### GetPolicy

`func (o *DecisionRecordSummary) GetPolicy() DecisionPolicySummary`

GetPolicy returns the Policy field if non-nil, zero value otherwise.

### GetPolicyOk

`func (o *DecisionRecordSummary) GetPolicyOk() (*DecisionPolicySummary, bool)`

GetPolicyOk returns a tuple with the Policy field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetPolicy

`func (o *DecisionRecordSummary) SetPolicy(v DecisionPolicySummary)`

SetPolicy sets Policy field to given value.


### GetInputs

`func (o *DecisionRecordSummary) GetInputs() map[string]interface{}`

GetInputs returns the Inputs field if non-nil, zero value otherwise.

### GetInputsOk

`func (o *DecisionRecordSummary) GetInputsOk() (*map[string]interface{}, bool)`

GetInputsOk returns a tuple with the Inputs field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetInputs

`func (o *DecisionRecordSummary) SetInputs(v map[string]interface{})`

SetInputs sets Inputs field to given value.


### SetInputsNil

`func (o *DecisionRecordSummary) SetInputsNil(b bool)`

 SetInputsNil sets the value for Inputs to be an explicit nil

### UnsetInputs
`func (o *DecisionRecordSummary) UnsetInputs()`

UnsetInputs ensures that no value is present for Inputs, not even an explicit nil
### GetPullRequest

`func (o *DecisionRecordSummary) GetPullRequest() DecisionPullRequest`

GetPullRequest returns the PullRequest field if non-nil, zero value otherwise.

### GetPullRequestOk

`func (o *DecisionRecordSummary) GetPullRequestOk() (*DecisionPullRequest, bool)`

GetPullRequestOk returns a tuple with the PullRequest field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetPullRequest

`func (o *DecisionRecordSummary) SetPullRequest(v DecisionPullRequest)`

SetPullRequest sets PullRequest field to given value.


### SetPullRequestNil

`func (o *DecisionRecordSummary) SetPullRequestNil(b bool)`

 SetPullRequestNil sets the value for PullRequest to be an explicit nil

### UnsetPullRequest
`func (o *DecisionRecordSummary) UnsetPullRequest()`

UnsetPullRequest ensures that no value is present for PullRequest, not even an explicit nil
### GetBaselineRunId

`func (o *DecisionRecordSummary) GetBaselineRunId() string`

GetBaselineRunId returns the BaselineRunId field if non-nil, zero value otherwise.

### GetBaselineRunIdOk

`func (o *DecisionRecordSummary) GetBaselineRunIdOk() (*string, bool)`

GetBaselineRunIdOk returns a tuple with the BaselineRunId field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetBaselineRunId

`func (o *DecisionRecordSummary) SetBaselineRunId(v string)`

SetBaselineRunId sets BaselineRunId field to given value.


### SetBaselineRunIdNil

`func (o *DecisionRecordSummary) SetBaselineRunIdNil(b bool)`

 SetBaselineRunIdNil sets the value for BaselineRunId to be an explicit nil

### UnsetBaselineRunId
`func (o *DecisionRecordSummary) UnsetBaselineRunId()`

UnsetBaselineRunId ensures that no value is present for BaselineRunId, not even an explicit nil
### GetClient

`func (o *DecisionRecordSummary) GetClient() DecisionClient`

GetClient returns the Client field if non-nil, zero value otherwise.

### GetClientOk

`func (o *DecisionRecordSummary) GetClientOk() (*DecisionClient, bool)`

GetClientOk returns a tuple with the Client field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetClient

`func (o *DecisionRecordSummary) SetClient(v DecisionClient)`

SetClient sets Client field to given value.


### GetKeyId

`func (o *DecisionRecordSummary) GetKeyId() string`

GetKeyId returns the KeyId field if non-nil, zero value otherwise.

### GetKeyIdOk

`func (o *DecisionRecordSummary) GetKeyIdOk() (*string, bool)`

GetKeyIdOk returns a tuple with the KeyId field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetKeyId

`func (o *DecisionRecordSummary) SetKeyId(v string)`

SetKeyId sets KeyId field to given value.


### SetKeyIdNil

`func (o *DecisionRecordSummary) SetKeyIdNil(b bool)`

 SetKeyIdNil sets the value for KeyId to be an explicit nil

### UnsetKeyId
`func (o *DecisionRecordSummary) UnsetKeyId()`

UnsetKeyId ensures that no value is present for KeyId, not even an explicit nil
### GetVerification

`func (o *DecisionRecordSummary) GetVerification() DecisionVerification`

GetVerification returns the Verification field if non-nil, zero value otherwise.

### GetVerificationOk

`func (o *DecisionRecordSummary) GetVerificationOk() (*DecisionVerification, bool)`

GetVerificationOk returns a tuple with the Verification field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetVerification

`func (o *DecisionRecordSummary) SetVerification(v DecisionVerification)`

SetVerification sets Verification field to given value.


### GetRuns

`func (o *DecisionRecordSummary) GetRuns() DecisionRuns`

GetRuns returns the Runs field if non-nil, zero value otherwise.

### GetRunsOk

`func (o *DecisionRecordSummary) GetRunsOk() (*DecisionRuns, bool)`

GetRunsOk returns a tuple with the Runs field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetRuns

`func (o *DecisionRecordSummary) SetRuns(v DecisionRuns)`

SetRuns sets Runs field to given value.


### GetApi

`func (o *DecisionRecordSummary) GetApi() DecisionApi`

GetApi returns the Api field if non-nil, zero value otherwise.

### GetApiOk

`func (o *DecisionRecordSummary) GetApiOk() (*DecisionApi, bool)`

GetApiOk returns a tuple with the Api field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetApi

`func (o *DecisionRecordSummary) SetApi(v DecisionApi)`

SetApi sets Api field to given value.


### GetStripped

`func (o *DecisionRecordSummary) GetStripped() bool`

GetStripped returns the Stripped field if non-nil, zero value otherwise.

### GetStrippedOk

`func (o *DecisionRecordSummary) GetStrippedOk() (*bool, bool)`

GetStrippedOk returns a tuple with the Stripped field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetStripped

`func (o *DecisionRecordSummary) SetStripped(v bool)`

SetStripped sets Stripped field to given value.


### GetStrippedAt

`func (o *DecisionRecordSummary) GetStrippedAt() time.Time`

GetStrippedAt returns the StrippedAt field if non-nil, zero value otherwise.

### GetStrippedAtOk

`func (o *DecisionRecordSummary) GetStrippedAtOk() (*time.Time, bool)`

GetStrippedAtOk returns a tuple with the StrippedAt field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetStrippedAt

`func (o *DecisionRecordSummary) SetStrippedAt(v time.Time)`

SetStrippedAt sets StrippedAt field to given value.


### SetStrippedAtNil

`func (o *DecisionRecordSummary) SetStrippedAtNil(b bool)`

 SetStrippedAtNil sets the value for StrippedAt to be an explicit nil

### UnsetStrippedAt
`func (o *DecisionRecordSummary) UnsetStrippedAt()`

UnsetStrippedAt ensures that no value is present for StrippedAt, not even an explicit nil
### GetCreatedAt

`func (o *DecisionRecordSummary) GetCreatedAt() time.Time`

GetCreatedAt returns the CreatedAt field if non-nil, zero value otherwise.

### GetCreatedAtOk

`func (o *DecisionRecordSummary) GetCreatedAtOk() (*time.Time, bool)`

GetCreatedAtOk returns a tuple with the CreatedAt field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetCreatedAt

`func (o *DecisionRecordSummary) SetCreatedAt(v time.Time)`

SetCreatedAt sets CreatedAt field to given value.



[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


