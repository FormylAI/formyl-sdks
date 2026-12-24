# RunDetail

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Id** | **string** |  | 
**ProjectId** | **string** |  | 
**Name** | **string** |  | 
**Dataset** | [**RunDataset**](RunDataset.md) |  | 
**Trials** | **int64** |  | 
**Scorers** | **[]string** | The scorers the run is scored by, by id. | 
**Metadata** | **map[string]interface{}** |  | 
**Git** | [**RunGit**](RunGit.md) |  | 
**Source** | [**RunSource**](RunSource.md) |  | 
**Status** | [**RunStatus**](RunStatus.md) |  | 
**StartedAt** | **time.Time** |  | 
**FinishedAt** | **NullableTime** |  | 
**PromptVersionId** | Pointer to **NullableString** | 1.24.0. The prompt version the run used (createRun&#39;s &#x60;promptVersion&#x60;), or null. Always answered from 1.24.0; a client that meets an older api reads its absence as none. | [optional] 
**Outputs** | [**RunDetailAllOfOutputs**](RunDetailAllOfOutputs.md) |  | 
**JudgeCost** | Pointer to [**JudgeCost**](JudgeCost.md) |  | [optional] 
**TraceLinks** | Pointer to [**TraceLinks**](TraceLinks.md) |  | [optional] 

## Methods

### NewRunDetail

`func NewRunDetail(id string, projectId string, name string, dataset RunDataset, trials int64, scorers []string, metadata map[string]interface{}, git RunGit, source RunSource, status RunStatus, startedAt time.Time, finishedAt NullableTime, outputs RunDetailAllOfOutputs, ) *RunDetail`

NewRunDetail instantiates a new RunDetail object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewRunDetailWithDefaults

`func NewRunDetailWithDefaults() *RunDetail`

NewRunDetailWithDefaults instantiates a new RunDetail object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetId

`func (o *RunDetail) GetId() string`

GetId returns the Id field if non-nil, zero value otherwise.

### GetIdOk

`func (o *RunDetail) GetIdOk() (*string, bool)`

GetIdOk returns a tuple with the Id field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetId

`func (o *RunDetail) SetId(v string)`

SetId sets Id field to given value.


### GetProjectId

`func (o *RunDetail) GetProjectId() string`

GetProjectId returns the ProjectId field if non-nil, zero value otherwise.

### GetProjectIdOk

`func (o *RunDetail) GetProjectIdOk() (*string, bool)`

GetProjectIdOk returns a tuple with the ProjectId field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetProjectId

`func (o *RunDetail) SetProjectId(v string)`

SetProjectId sets ProjectId field to given value.


### GetName

`func (o *RunDetail) GetName() string`

GetName returns the Name field if non-nil, zero value otherwise.

### GetNameOk

`func (o *RunDetail) GetNameOk() (*string, bool)`

GetNameOk returns a tuple with the Name field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetName

`func (o *RunDetail) SetName(v string)`

SetName sets Name field to given value.


### GetDataset

`func (o *RunDetail) GetDataset() RunDataset`

GetDataset returns the Dataset field if non-nil, zero value otherwise.

### GetDatasetOk

`func (o *RunDetail) GetDatasetOk() (*RunDataset, bool)`

GetDatasetOk returns a tuple with the Dataset field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetDataset

`func (o *RunDetail) SetDataset(v RunDataset)`

SetDataset sets Dataset field to given value.


### GetTrials

`func (o *RunDetail) GetTrials() int64`

GetTrials returns the Trials field if non-nil, zero value otherwise.

### GetTrialsOk

`func (o *RunDetail) GetTrialsOk() (*int64, bool)`

GetTrialsOk returns a tuple with the Trials field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetTrials

`func (o *RunDetail) SetTrials(v int64)`

SetTrials sets Trials field to given value.


### GetScorers

`func (o *RunDetail) GetScorers() []string`

GetScorers returns the Scorers field if non-nil, zero value otherwise.

### GetScorersOk

`func (o *RunDetail) GetScorersOk() (*[]string, bool)`

GetScorersOk returns a tuple with the Scorers field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetScorers

`func (o *RunDetail) SetScorers(v []string)`

SetScorers sets Scorers field to given value.


### GetMetadata

`func (o *RunDetail) GetMetadata() map[string]interface{}`

GetMetadata returns the Metadata field if non-nil, zero value otherwise.

### GetMetadataOk

`func (o *RunDetail) GetMetadataOk() (*map[string]interface{}, bool)`

GetMetadataOk returns a tuple with the Metadata field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetMetadata

`func (o *RunDetail) SetMetadata(v map[string]interface{})`

SetMetadata sets Metadata field to given value.


### GetGit

`func (o *RunDetail) GetGit() RunGit`

GetGit returns the Git field if non-nil, zero value otherwise.

### GetGitOk

`func (o *RunDetail) GetGitOk() (*RunGit, bool)`

GetGitOk returns a tuple with the Git field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetGit

`func (o *RunDetail) SetGit(v RunGit)`

SetGit sets Git field to given value.


### GetSource

`func (o *RunDetail) GetSource() RunSource`

GetSource returns the Source field if non-nil, zero value otherwise.

### GetSourceOk

`func (o *RunDetail) GetSourceOk() (*RunSource, bool)`

GetSourceOk returns a tuple with the Source field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetSource

`func (o *RunDetail) SetSource(v RunSource)`

SetSource sets Source field to given value.


### GetStatus

`func (o *RunDetail) GetStatus() RunStatus`

GetStatus returns the Status field if non-nil, zero value otherwise.

### GetStatusOk

`func (o *RunDetail) GetStatusOk() (*RunStatus, bool)`

GetStatusOk returns a tuple with the Status field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetStatus

`func (o *RunDetail) SetStatus(v RunStatus)`

SetStatus sets Status field to given value.


### GetStartedAt

`func (o *RunDetail) GetStartedAt() time.Time`

GetStartedAt returns the StartedAt field if non-nil, zero value otherwise.

### GetStartedAtOk

`func (o *RunDetail) GetStartedAtOk() (*time.Time, bool)`

GetStartedAtOk returns a tuple with the StartedAt field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetStartedAt

`func (o *RunDetail) SetStartedAt(v time.Time)`

SetStartedAt sets StartedAt field to given value.


### GetFinishedAt

`func (o *RunDetail) GetFinishedAt() time.Time`

GetFinishedAt returns the FinishedAt field if non-nil, zero value otherwise.

### GetFinishedAtOk

`func (o *RunDetail) GetFinishedAtOk() (*time.Time, bool)`

GetFinishedAtOk returns a tuple with the FinishedAt field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetFinishedAt

`func (o *RunDetail) SetFinishedAt(v time.Time)`

SetFinishedAt sets FinishedAt field to given value.


### SetFinishedAtNil

`func (o *RunDetail) SetFinishedAtNil(b bool)`

 SetFinishedAtNil sets the value for FinishedAt to be an explicit nil

### UnsetFinishedAt
`func (o *RunDetail) UnsetFinishedAt()`

UnsetFinishedAt ensures that no value is present for FinishedAt, not even an explicit nil
### GetPromptVersionId

`func (o *RunDetail) GetPromptVersionId() string`

GetPromptVersionId returns the PromptVersionId field if non-nil, zero value otherwise.

### GetPromptVersionIdOk

`func (o *RunDetail) GetPromptVersionIdOk() (*string, bool)`

GetPromptVersionIdOk returns a tuple with the PromptVersionId field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetPromptVersionId

`func (o *RunDetail) SetPromptVersionId(v string)`

SetPromptVersionId sets PromptVersionId field to given value.

### HasPromptVersionId

`func (o *RunDetail) HasPromptVersionId() bool`

HasPromptVersionId returns a boolean if a field has been set.

### SetPromptVersionIdNil

`func (o *RunDetail) SetPromptVersionIdNil(b bool)`

 SetPromptVersionIdNil sets the value for PromptVersionId to be an explicit nil

### UnsetPromptVersionId
`func (o *RunDetail) UnsetPromptVersionId()`

UnsetPromptVersionId ensures that no value is present for PromptVersionId, not even an explicit nil
### GetOutputs

`func (o *RunDetail) GetOutputs() RunDetailAllOfOutputs`

GetOutputs returns the Outputs field if non-nil, zero value otherwise.

### GetOutputsOk

`func (o *RunDetail) GetOutputsOk() (*RunDetailAllOfOutputs, bool)`

GetOutputsOk returns a tuple with the Outputs field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetOutputs

`func (o *RunDetail) SetOutputs(v RunDetailAllOfOutputs)`

SetOutputs sets Outputs field to given value.


### GetJudgeCost

`func (o *RunDetail) GetJudgeCost() JudgeCost`

GetJudgeCost returns the JudgeCost field if non-nil, zero value otherwise.

### GetJudgeCostOk

`func (o *RunDetail) GetJudgeCostOk() (*JudgeCost, bool)`

GetJudgeCostOk returns a tuple with the JudgeCost field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetJudgeCost

`func (o *RunDetail) SetJudgeCost(v JudgeCost)`

SetJudgeCost sets JudgeCost field to given value.

### HasJudgeCost

`func (o *RunDetail) HasJudgeCost() bool`

HasJudgeCost returns a boolean if a field has been set.

### GetTraceLinks

`func (o *RunDetail) GetTraceLinks() TraceLinks`

GetTraceLinks returns the TraceLinks field if non-nil, zero value otherwise.

### GetTraceLinksOk

`func (o *RunDetail) GetTraceLinksOk() (*TraceLinks, bool)`

GetTraceLinksOk returns a tuple with the TraceLinks field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetTraceLinks

`func (o *RunDetail) SetTraceLinks(v TraceLinks)`

SetTraceLinks sets TraceLinks field to given value.

### HasTraceLinks

`func (o *RunDetail) HasTraceLinks() bool`

HasTraceLinks returns a boolean if a field has been set.


[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


