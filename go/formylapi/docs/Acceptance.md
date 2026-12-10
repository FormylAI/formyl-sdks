# Acceptance

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Id** | **string** |  | 
**RunId** | **string** |  | 
**Why** | [**AcceptanceWhy**](AcceptanceWhy.md) |  | 
**By** | [**NullableAcceptanceBy**](AcceptanceBy.md) |  | 
**PullRequest** | [**NullableAcceptancePullRequest**](AcceptancePullRequest.md) | The pull request and its head commit, when there is one. | 
**BaselineRunId** | **NullableString** | The run it was compared with, if any, in lowercase. The baseline run may since have been deleted. | 
**Failures** | [**[]AcceptanceFailure**](AcceptanceFailure.md) | What failed and was let pass. | 
**KeyId** | **NullableString** | The API key that recorded it; null when a person did. | 
**CreatedAt** | **time.Time** |  | 

## Methods

### NewAcceptance

`func NewAcceptance(id string, runId string, why AcceptanceWhy, by NullableAcceptanceBy, pullRequest NullableAcceptancePullRequest, baselineRunId NullableString, failures []AcceptanceFailure, keyId NullableString, createdAt time.Time, ) *Acceptance`

NewAcceptance instantiates a new Acceptance object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewAcceptanceWithDefaults

`func NewAcceptanceWithDefaults() *Acceptance`

NewAcceptanceWithDefaults instantiates a new Acceptance object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetId

`func (o *Acceptance) GetId() string`

GetId returns the Id field if non-nil, zero value otherwise.

### GetIdOk

`func (o *Acceptance) GetIdOk() (*string, bool)`

GetIdOk returns a tuple with the Id field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetId

`func (o *Acceptance) SetId(v string)`

SetId sets Id field to given value.


### GetRunId

`func (o *Acceptance) GetRunId() string`

GetRunId returns the RunId field if non-nil, zero value otherwise.

### GetRunIdOk

`func (o *Acceptance) GetRunIdOk() (*string, bool)`

GetRunIdOk returns a tuple with the RunId field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetRunId

`func (o *Acceptance) SetRunId(v string)`

SetRunId sets RunId field to given value.


### GetWhy

`func (o *Acceptance) GetWhy() AcceptanceWhy`

GetWhy returns the Why field if non-nil, zero value otherwise.

### GetWhyOk

`func (o *Acceptance) GetWhyOk() (*AcceptanceWhy, bool)`

GetWhyOk returns a tuple with the Why field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetWhy

`func (o *Acceptance) SetWhy(v AcceptanceWhy)`

SetWhy sets Why field to given value.


### GetBy

`func (o *Acceptance) GetBy() AcceptanceBy`

GetBy returns the By field if non-nil, zero value otherwise.

### GetByOk

`func (o *Acceptance) GetByOk() (*AcceptanceBy, bool)`

GetByOk returns a tuple with the By field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetBy

`func (o *Acceptance) SetBy(v AcceptanceBy)`

SetBy sets By field to given value.


### SetByNil

`func (o *Acceptance) SetByNil(b bool)`

 SetByNil sets the value for By to be an explicit nil

### UnsetBy
`func (o *Acceptance) UnsetBy()`

UnsetBy ensures that no value is present for By, not even an explicit nil
### GetPullRequest

`func (o *Acceptance) GetPullRequest() AcceptancePullRequest`

GetPullRequest returns the PullRequest field if non-nil, zero value otherwise.

### GetPullRequestOk

`func (o *Acceptance) GetPullRequestOk() (*AcceptancePullRequest, bool)`

GetPullRequestOk returns a tuple with the PullRequest field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetPullRequest

`func (o *Acceptance) SetPullRequest(v AcceptancePullRequest)`

SetPullRequest sets PullRequest field to given value.


### SetPullRequestNil

`func (o *Acceptance) SetPullRequestNil(b bool)`

 SetPullRequestNil sets the value for PullRequest to be an explicit nil

### UnsetPullRequest
`func (o *Acceptance) UnsetPullRequest()`

UnsetPullRequest ensures that no value is present for PullRequest, not even an explicit nil
### GetBaselineRunId

`func (o *Acceptance) GetBaselineRunId() string`

GetBaselineRunId returns the BaselineRunId field if non-nil, zero value otherwise.

### GetBaselineRunIdOk

`func (o *Acceptance) GetBaselineRunIdOk() (*string, bool)`

GetBaselineRunIdOk returns a tuple with the BaselineRunId field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetBaselineRunId

`func (o *Acceptance) SetBaselineRunId(v string)`

SetBaselineRunId sets BaselineRunId field to given value.


### SetBaselineRunIdNil

`func (o *Acceptance) SetBaselineRunIdNil(b bool)`

 SetBaselineRunIdNil sets the value for BaselineRunId to be an explicit nil

### UnsetBaselineRunId
`func (o *Acceptance) UnsetBaselineRunId()`

UnsetBaselineRunId ensures that no value is present for BaselineRunId, not even an explicit nil
### GetFailures

`func (o *Acceptance) GetFailures() []AcceptanceFailure`

GetFailures returns the Failures field if non-nil, zero value otherwise.

### GetFailuresOk

`func (o *Acceptance) GetFailuresOk() (*[]AcceptanceFailure, bool)`

GetFailuresOk returns a tuple with the Failures field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetFailures

`func (o *Acceptance) SetFailures(v []AcceptanceFailure)`

SetFailures sets Failures field to given value.


### GetKeyId

`func (o *Acceptance) GetKeyId() string`

GetKeyId returns the KeyId field if non-nil, zero value otherwise.

### GetKeyIdOk

`func (o *Acceptance) GetKeyIdOk() (*string, bool)`

GetKeyIdOk returns a tuple with the KeyId field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetKeyId

`func (o *Acceptance) SetKeyId(v string)`

SetKeyId sets KeyId field to given value.


### SetKeyIdNil

`func (o *Acceptance) SetKeyIdNil(b bool)`

 SetKeyIdNil sets the value for KeyId to be an explicit nil

### UnsetKeyId
`func (o *Acceptance) UnsetKeyId()`

UnsetKeyId ensures that no value is present for KeyId, not even an explicit nil
### GetCreatedAt

`func (o *Acceptance) GetCreatedAt() time.Time`

GetCreatedAt returns the CreatedAt field if non-nil, zero value otherwise.

### GetCreatedAtOk

`func (o *Acceptance) GetCreatedAtOk() (*time.Time, bool)`

GetCreatedAtOk returns a tuple with the CreatedAt field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetCreatedAt

`func (o *Acceptance) SetCreatedAt(v time.Time)`

SetCreatedAt sets CreatedAt field to given value.



[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


