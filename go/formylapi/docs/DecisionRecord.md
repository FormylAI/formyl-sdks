# DecisionRecord

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Id** | **string** |  | 
**RunId** | **string** | The candidate run it was recorded on. | 
**V** | **int64** | The record&#39;s format. A client refuses to replay one it doesn&#39;t know. | 
**Colour** | [**DecisionColour**](DecisionColour.md) |  | 
**Why** | **string** | As createDecision took it. | 
**By** | [**NullableDecisionRecordBy**](DecisionRecordBy.md) |  | 
**Result** | **map[string]interface{}** | As createDecision took it. | 
**Error** | [**NullableDecisionError**](DecisionError.md) |  | 
**Comparison** | [**NullableDecisionComparison**](DecisionComparison.md) | The comparison it was decided on; null for an &#x60;error&#x60; before one was read, or once stripped. | 
**Policy** | [**DecisionPolicy**](DecisionPolicy.md) |  | 
**Inputs** | **map[string]interface{}** | As createDecision took it. | 
**PullRequest** | [**NullableDecisionPullRequest**](DecisionPullRequest.md) |  | 
**BaselineRunId** | **NullableString** | The run it was compared with, in lowercase; null without one, or once stripped. | 
**Client** | [**DecisionClient**](DecisionClient.md) |  | 
**KeyId** | **NullableString** | The API key that recorded it; null when a person did. | 
**Verification** | [**DecisionVerification**](DecisionVerification.md) |  | 
**Runs** | [**DecisionRuns**](DecisionRuns.md) |  | 
**Api** | [**DecisionApi**](DecisionApi.md) |  | 
**Stripped** | **bool** | Whether its baseline run has been deleted since: then its comparison, its baseline and &#x60;runs.baseline&#x60; are null, and what was decided stays. | 
**StrippedAt** | **NullableTime** | When it was stripped; null when it wasn&#39;t. | 
**CreatedAt** | **time.Time** |  | 

## Methods

### NewDecisionRecord

`func NewDecisionRecord(id string, runId string, v int64, colour DecisionColour, why string, by NullableDecisionRecordBy, result map[string]interface{}, error_ NullableDecisionError, comparison NullableDecisionComparison, policy DecisionPolicy, inputs map[string]interface{}, pullRequest NullableDecisionPullRequest, baselineRunId NullableString, client DecisionClient, keyId NullableString, verification DecisionVerification, runs DecisionRuns, api DecisionApi, stripped bool, strippedAt NullableTime, createdAt time.Time, ) *DecisionRecord`

NewDecisionRecord instantiates a new DecisionRecord object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewDecisionRecordWithDefaults

`func NewDecisionRecordWithDefaults() *DecisionRecord`

NewDecisionRecordWithDefaults instantiates a new DecisionRecord object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetId

`func (o *DecisionRecord) GetId() string`

GetId returns the Id field if non-nil, zero value otherwise.

### GetIdOk

`func (o *DecisionRecord) GetIdOk() (*string, bool)`

GetIdOk returns a tuple with the Id field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetId

`func (o *DecisionRecord) SetId(v string)`

SetId sets Id field to given value.


### GetRunId

`func (o *DecisionRecord) GetRunId() string`

GetRunId returns the RunId field if non-nil, zero value otherwise.

### GetRunIdOk

`func (o *DecisionRecord) GetRunIdOk() (*string, bool)`

GetRunIdOk returns a tuple with the RunId field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetRunId

`func (o *DecisionRecord) SetRunId(v string)`

SetRunId sets RunId field to given value.


### GetV

`func (o *DecisionRecord) GetV() int64`

GetV returns the V field if non-nil, zero value otherwise.

### GetVOk

`func (o *DecisionRecord) GetVOk() (*int64, bool)`

GetVOk returns a tuple with the V field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetV

`func (o *DecisionRecord) SetV(v int64)`

SetV sets V field to given value.


### GetColour

`func (o *DecisionRecord) GetColour() DecisionColour`

GetColour returns the Colour field if non-nil, zero value otherwise.

### GetColourOk

`func (o *DecisionRecord) GetColourOk() (*DecisionColour, bool)`

GetColourOk returns a tuple with the Colour field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetColour

`func (o *DecisionRecord) SetColour(v DecisionColour)`

SetColour sets Colour field to given value.


### GetWhy

`func (o *DecisionRecord) GetWhy() string`

GetWhy returns the Why field if non-nil, zero value otherwise.

### GetWhyOk

`func (o *DecisionRecord) GetWhyOk() (*string, bool)`

GetWhyOk returns a tuple with the Why field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetWhy

`func (o *DecisionRecord) SetWhy(v string)`

SetWhy sets Why field to given value.


### GetBy

`func (o *DecisionRecord) GetBy() DecisionRecordBy`

GetBy returns the By field if non-nil, zero value otherwise.

### GetByOk

`func (o *DecisionRecord) GetByOk() (*DecisionRecordBy, bool)`

GetByOk returns a tuple with the By field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetBy

`func (o *DecisionRecord) SetBy(v DecisionRecordBy)`

SetBy sets By field to given value.


### SetByNil

`func (o *DecisionRecord) SetByNil(b bool)`

 SetByNil sets the value for By to be an explicit nil

### UnsetBy
`func (o *DecisionRecord) UnsetBy()`

UnsetBy ensures that no value is present for By, not even an explicit nil
### GetResult

`func (o *DecisionRecord) GetResult() map[string]interface{}`

GetResult returns the Result field if non-nil, zero value otherwise.

### GetResultOk

`func (o *DecisionRecord) GetResultOk() (*map[string]interface{}, bool)`

GetResultOk returns a tuple with the Result field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetResult

`func (o *DecisionRecord) SetResult(v map[string]interface{})`

SetResult sets Result field to given value.


### SetResultNil

`func (o *DecisionRecord) SetResultNil(b bool)`

 SetResultNil sets the value for Result to be an explicit nil

### UnsetResult
`func (o *DecisionRecord) UnsetResult()`

UnsetResult ensures that no value is present for Result, not even an explicit nil
### GetError

`func (o *DecisionRecord) GetError() DecisionError`

GetError returns the Error field if non-nil, zero value otherwise.

### GetErrorOk

`func (o *DecisionRecord) GetErrorOk() (*DecisionError, bool)`

GetErrorOk returns a tuple with the Error field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetError

`func (o *DecisionRecord) SetError(v DecisionError)`

SetError sets Error field to given value.


### SetErrorNil

`func (o *DecisionRecord) SetErrorNil(b bool)`

 SetErrorNil sets the value for Error to be an explicit nil

### UnsetError
`func (o *DecisionRecord) UnsetError()`

UnsetError ensures that no value is present for Error, not even an explicit nil
### GetComparison

`func (o *DecisionRecord) GetComparison() DecisionComparison`

GetComparison returns the Comparison field if non-nil, zero value otherwise.

### GetComparisonOk

`func (o *DecisionRecord) GetComparisonOk() (*DecisionComparison, bool)`

GetComparisonOk returns a tuple with the Comparison field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetComparison

`func (o *DecisionRecord) SetComparison(v DecisionComparison)`

SetComparison sets Comparison field to given value.


### SetComparisonNil

`func (o *DecisionRecord) SetComparisonNil(b bool)`

 SetComparisonNil sets the value for Comparison to be an explicit nil

### UnsetComparison
`func (o *DecisionRecord) UnsetComparison()`

UnsetComparison ensures that no value is present for Comparison, not even an explicit nil
### GetPolicy

`func (o *DecisionRecord) GetPolicy() DecisionPolicy`

GetPolicy returns the Policy field if non-nil, zero value otherwise.

### GetPolicyOk

`func (o *DecisionRecord) GetPolicyOk() (*DecisionPolicy, bool)`

GetPolicyOk returns a tuple with the Policy field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetPolicy

`func (o *DecisionRecord) SetPolicy(v DecisionPolicy)`

SetPolicy sets Policy field to given value.


### GetInputs

`func (o *DecisionRecord) GetInputs() map[string]interface{}`

GetInputs returns the Inputs field if non-nil, zero value otherwise.

### GetInputsOk

`func (o *DecisionRecord) GetInputsOk() (*map[string]interface{}, bool)`

GetInputsOk returns a tuple with the Inputs field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetInputs

`func (o *DecisionRecord) SetInputs(v map[string]interface{})`

SetInputs sets Inputs field to given value.


### SetInputsNil

`func (o *DecisionRecord) SetInputsNil(b bool)`

 SetInputsNil sets the value for Inputs to be an explicit nil

### UnsetInputs
`func (o *DecisionRecord) UnsetInputs()`

UnsetInputs ensures that no value is present for Inputs, not even an explicit nil
### GetPullRequest

`func (o *DecisionRecord) GetPullRequest() DecisionPullRequest`

GetPullRequest returns the PullRequest field if non-nil, zero value otherwise.

### GetPullRequestOk

`func (o *DecisionRecord) GetPullRequestOk() (*DecisionPullRequest, bool)`

GetPullRequestOk returns a tuple with the PullRequest field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetPullRequest

`func (o *DecisionRecord) SetPullRequest(v DecisionPullRequest)`

SetPullRequest sets PullRequest field to given value.


### SetPullRequestNil

`func (o *DecisionRecord) SetPullRequestNil(b bool)`

 SetPullRequestNil sets the value for PullRequest to be an explicit nil

### UnsetPullRequest
`func (o *DecisionRecord) UnsetPullRequest()`

UnsetPullRequest ensures that no value is present for PullRequest, not even an explicit nil
### GetBaselineRunId

`func (o *DecisionRecord) GetBaselineRunId() string`

GetBaselineRunId returns the BaselineRunId field if non-nil, zero value otherwise.

### GetBaselineRunIdOk

`func (o *DecisionRecord) GetBaselineRunIdOk() (*string, bool)`

GetBaselineRunIdOk returns a tuple with the BaselineRunId field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetBaselineRunId

`func (o *DecisionRecord) SetBaselineRunId(v string)`

SetBaselineRunId sets BaselineRunId field to given value.


### SetBaselineRunIdNil

`func (o *DecisionRecord) SetBaselineRunIdNil(b bool)`

 SetBaselineRunIdNil sets the value for BaselineRunId to be an explicit nil

### UnsetBaselineRunId
`func (o *DecisionRecord) UnsetBaselineRunId()`

UnsetBaselineRunId ensures that no value is present for BaselineRunId, not even an explicit nil
### GetClient

`func (o *DecisionRecord) GetClient() DecisionClient`

GetClient returns the Client field if non-nil, zero value otherwise.

### GetClientOk

`func (o *DecisionRecord) GetClientOk() (*DecisionClient, bool)`

GetClientOk returns a tuple with the Client field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetClient

`func (o *DecisionRecord) SetClient(v DecisionClient)`

SetClient sets Client field to given value.


### GetKeyId

`func (o *DecisionRecord) GetKeyId() string`

GetKeyId returns the KeyId field if non-nil, zero value otherwise.

### GetKeyIdOk

`func (o *DecisionRecord) GetKeyIdOk() (*string, bool)`

GetKeyIdOk returns a tuple with the KeyId field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetKeyId

`func (o *DecisionRecord) SetKeyId(v string)`

SetKeyId sets KeyId field to given value.


### SetKeyIdNil

`func (o *DecisionRecord) SetKeyIdNil(b bool)`

 SetKeyIdNil sets the value for KeyId to be an explicit nil

### UnsetKeyId
`func (o *DecisionRecord) UnsetKeyId()`

UnsetKeyId ensures that no value is present for KeyId, not even an explicit nil
### GetVerification

`func (o *DecisionRecord) GetVerification() DecisionVerification`

GetVerification returns the Verification field if non-nil, zero value otherwise.

### GetVerificationOk

`func (o *DecisionRecord) GetVerificationOk() (*DecisionVerification, bool)`

GetVerificationOk returns a tuple with the Verification field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetVerification

`func (o *DecisionRecord) SetVerification(v DecisionVerification)`

SetVerification sets Verification field to given value.


### GetRuns

`func (o *DecisionRecord) GetRuns() DecisionRuns`

GetRuns returns the Runs field if non-nil, zero value otherwise.

### GetRunsOk

`func (o *DecisionRecord) GetRunsOk() (*DecisionRuns, bool)`

GetRunsOk returns a tuple with the Runs field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetRuns

`func (o *DecisionRecord) SetRuns(v DecisionRuns)`

SetRuns sets Runs field to given value.


### GetApi

`func (o *DecisionRecord) GetApi() DecisionApi`

GetApi returns the Api field if non-nil, zero value otherwise.

### GetApiOk

`func (o *DecisionRecord) GetApiOk() (*DecisionApi, bool)`

GetApiOk returns a tuple with the Api field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetApi

`func (o *DecisionRecord) SetApi(v DecisionApi)`

SetApi sets Api field to given value.


### GetStripped

`func (o *DecisionRecord) GetStripped() bool`

GetStripped returns the Stripped field if non-nil, zero value otherwise.

### GetStrippedOk

`func (o *DecisionRecord) GetStrippedOk() (*bool, bool)`

GetStrippedOk returns a tuple with the Stripped field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetStripped

`func (o *DecisionRecord) SetStripped(v bool)`

SetStripped sets Stripped field to given value.


### GetStrippedAt

`func (o *DecisionRecord) GetStrippedAt() time.Time`

GetStrippedAt returns the StrippedAt field if non-nil, zero value otherwise.

### GetStrippedAtOk

`func (o *DecisionRecord) GetStrippedAtOk() (*time.Time, bool)`

GetStrippedAtOk returns a tuple with the StrippedAt field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetStrippedAt

`func (o *DecisionRecord) SetStrippedAt(v time.Time)`

SetStrippedAt sets StrippedAt field to given value.


### SetStrippedAtNil

`func (o *DecisionRecord) SetStrippedAtNil(b bool)`

 SetStrippedAtNil sets the value for StrippedAt to be an explicit nil

### UnsetStrippedAt
`func (o *DecisionRecord) UnsetStrippedAt()`

UnsetStrippedAt ensures that no value is present for StrippedAt, not even an explicit nil
### GetCreatedAt

`func (o *DecisionRecord) GetCreatedAt() time.Time`

GetCreatedAt returns the CreatedAt field if non-nil, zero value otherwise.

### GetCreatedAtOk

`func (o *DecisionRecord) GetCreatedAtOk() (*time.Time, bool)`

GetCreatedAtOk returns a tuple with the CreatedAt field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetCreatedAt

`func (o *DecisionRecord) SetCreatedAt(v time.Time)`

SetCreatedAt sets CreatedAt field to given value.



[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


