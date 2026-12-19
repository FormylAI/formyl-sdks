# RunRef

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Id** | **string** |  | 
**Name** | **string** |  | 
**Status** | [**RunStatus**](RunStatus.md) |  | 
**Trials** | **int64** |  | 
**Git** | [**RunGit**](RunGit.md) |  | 
**StartedAt** | **time.Time** |  | 
**FinishedAt** | **NullableTime** |  | 
**Unfinished** | **bool** | The run is not &#x60;finished&#x60;, or lacks a completed output of some case and trial of its version: it is compared over the cases it has. | 
**JudgeCost** | Pointer to [**JudgeCost**](JudgeCost.md) |  | [optional] 
**PromptVersionId** | Pointer to **NullableString** | 1.24.0. The prompt version the run used, or null, as getRun answers it. | [optional] 
**Environment** | Pointer to [**NullableRunEnvironment**](RunEnvironment.md) | 1.53.0. The environment the run recorded in its metadata under &#x60;formyl.environment&#x60;, normalised (unknown top-level keys dropped, &#x60;formyl&#x60; defaulted to &#x60;{}&#x60;, team keys that break the name rule or are formyl&#39;s own dropped), or null when it has none (made before #508) or the record isn&#39;t a valid version 1. | [optional] 
**Flags** | Pointer to [**[]RunFlag**](RunFlag.md) | 1.57.0. What the run&#39;s completed outputs&#39; own times say about how it ran, empty when nothing is flagged: &#x60;duration_drift&#x60;, then &#x60;trials_overlapped&#x60;, or &#x60;timing_not_recorded&#x60; alone. Absent when the run&#39;s flags couldn&#39;t be computed in time or the run has more than 150,000 completed outputs, and from an older api. | [optional] 

## Methods

### NewRunRef

`func NewRunRef(id string, name string, status RunStatus, trials int64, git RunGit, startedAt time.Time, finishedAt NullableTime, unfinished bool, ) *RunRef`

NewRunRef instantiates a new RunRef object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewRunRefWithDefaults

`func NewRunRefWithDefaults() *RunRef`

NewRunRefWithDefaults instantiates a new RunRef object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetId

`func (o *RunRef) GetId() string`

GetId returns the Id field if non-nil, zero value otherwise.

### GetIdOk

`func (o *RunRef) GetIdOk() (*string, bool)`

GetIdOk returns a tuple with the Id field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetId

`func (o *RunRef) SetId(v string)`

SetId sets Id field to given value.


### GetName

`func (o *RunRef) GetName() string`

GetName returns the Name field if non-nil, zero value otherwise.

### GetNameOk

`func (o *RunRef) GetNameOk() (*string, bool)`

GetNameOk returns a tuple with the Name field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetName

`func (o *RunRef) SetName(v string)`

SetName sets Name field to given value.


### GetStatus

`func (o *RunRef) GetStatus() RunStatus`

GetStatus returns the Status field if non-nil, zero value otherwise.

### GetStatusOk

`func (o *RunRef) GetStatusOk() (*RunStatus, bool)`

GetStatusOk returns a tuple with the Status field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetStatus

`func (o *RunRef) SetStatus(v RunStatus)`

SetStatus sets Status field to given value.


### GetTrials

`func (o *RunRef) GetTrials() int64`

GetTrials returns the Trials field if non-nil, zero value otherwise.

### GetTrialsOk

`func (o *RunRef) GetTrialsOk() (*int64, bool)`

GetTrialsOk returns a tuple with the Trials field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetTrials

`func (o *RunRef) SetTrials(v int64)`

SetTrials sets Trials field to given value.


### GetGit

`func (o *RunRef) GetGit() RunGit`

GetGit returns the Git field if non-nil, zero value otherwise.

### GetGitOk

`func (o *RunRef) GetGitOk() (*RunGit, bool)`

GetGitOk returns a tuple with the Git field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetGit

`func (o *RunRef) SetGit(v RunGit)`

SetGit sets Git field to given value.


### GetStartedAt

`func (o *RunRef) GetStartedAt() time.Time`

GetStartedAt returns the StartedAt field if non-nil, zero value otherwise.

### GetStartedAtOk

`func (o *RunRef) GetStartedAtOk() (*time.Time, bool)`

GetStartedAtOk returns a tuple with the StartedAt field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetStartedAt

`func (o *RunRef) SetStartedAt(v time.Time)`

SetStartedAt sets StartedAt field to given value.


### GetFinishedAt

`func (o *RunRef) GetFinishedAt() time.Time`

GetFinishedAt returns the FinishedAt field if non-nil, zero value otherwise.

### GetFinishedAtOk

`func (o *RunRef) GetFinishedAtOk() (*time.Time, bool)`

GetFinishedAtOk returns a tuple with the FinishedAt field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetFinishedAt

`func (o *RunRef) SetFinishedAt(v time.Time)`

SetFinishedAt sets FinishedAt field to given value.


### SetFinishedAtNil

`func (o *RunRef) SetFinishedAtNil(b bool)`

 SetFinishedAtNil sets the value for FinishedAt to be an explicit nil

### UnsetFinishedAt
`func (o *RunRef) UnsetFinishedAt()`

UnsetFinishedAt ensures that no value is present for FinishedAt, not even an explicit nil
### GetUnfinished

`func (o *RunRef) GetUnfinished() bool`

GetUnfinished returns the Unfinished field if non-nil, zero value otherwise.

### GetUnfinishedOk

`func (o *RunRef) GetUnfinishedOk() (*bool, bool)`

GetUnfinishedOk returns a tuple with the Unfinished field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetUnfinished

`func (o *RunRef) SetUnfinished(v bool)`

SetUnfinished sets Unfinished field to given value.


### GetJudgeCost

`func (o *RunRef) GetJudgeCost() JudgeCost`

GetJudgeCost returns the JudgeCost field if non-nil, zero value otherwise.

### GetJudgeCostOk

`func (o *RunRef) GetJudgeCostOk() (*JudgeCost, bool)`

GetJudgeCostOk returns a tuple with the JudgeCost field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetJudgeCost

`func (o *RunRef) SetJudgeCost(v JudgeCost)`

SetJudgeCost sets JudgeCost field to given value.

### HasJudgeCost

`func (o *RunRef) HasJudgeCost() bool`

HasJudgeCost returns a boolean if a field has been set.

### GetPromptVersionId

`func (o *RunRef) GetPromptVersionId() string`

GetPromptVersionId returns the PromptVersionId field if non-nil, zero value otherwise.

### GetPromptVersionIdOk

`func (o *RunRef) GetPromptVersionIdOk() (*string, bool)`

GetPromptVersionIdOk returns a tuple with the PromptVersionId field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetPromptVersionId

`func (o *RunRef) SetPromptVersionId(v string)`

SetPromptVersionId sets PromptVersionId field to given value.

### HasPromptVersionId

`func (o *RunRef) HasPromptVersionId() bool`

HasPromptVersionId returns a boolean if a field has been set.

### SetPromptVersionIdNil

`func (o *RunRef) SetPromptVersionIdNil(b bool)`

 SetPromptVersionIdNil sets the value for PromptVersionId to be an explicit nil

### UnsetPromptVersionId
`func (o *RunRef) UnsetPromptVersionId()`

UnsetPromptVersionId ensures that no value is present for PromptVersionId, not even an explicit nil
### GetEnvironment

`func (o *RunRef) GetEnvironment() RunEnvironment`

GetEnvironment returns the Environment field if non-nil, zero value otherwise.

### GetEnvironmentOk

`func (o *RunRef) GetEnvironmentOk() (*RunEnvironment, bool)`

GetEnvironmentOk returns a tuple with the Environment field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetEnvironment

`func (o *RunRef) SetEnvironment(v RunEnvironment)`

SetEnvironment sets Environment field to given value.

### HasEnvironment

`func (o *RunRef) HasEnvironment() bool`

HasEnvironment returns a boolean if a field has been set.

### SetEnvironmentNil

`func (o *RunRef) SetEnvironmentNil(b bool)`

 SetEnvironmentNil sets the value for Environment to be an explicit nil

### UnsetEnvironment
`func (o *RunRef) UnsetEnvironment()`

UnsetEnvironment ensures that no value is present for Environment, not even an explicit nil
### GetFlags

`func (o *RunRef) GetFlags() []RunFlag`

GetFlags returns the Flags field if non-nil, zero value otherwise.

### GetFlagsOk

`func (o *RunRef) GetFlagsOk() (*[]RunFlag, bool)`

GetFlagsOk returns a tuple with the Flags field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetFlags

`func (o *RunRef) SetFlags(v []RunFlag)`

SetFlags sets Flags field to given value.

### HasFlags

`func (o *RunRef) HasFlags() bool`

HasFlags returns a boolean if a field has been set.


[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


