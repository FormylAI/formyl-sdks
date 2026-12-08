# Run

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

## Methods

### NewRun

`func NewRun(id string, projectId string, name string, dataset RunDataset, trials int64, scorers []string, metadata map[string]interface{}, git RunGit, source RunSource, status RunStatus, startedAt time.Time, finishedAt NullableTime, ) *Run`

NewRun instantiates a new Run object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewRunWithDefaults

`func NewRunWithDefaults() *Run`

NewRunWithDefaults instantiates a new Run object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetId

`func (o *Run) GetId() string`

GetId returns the Id field if non-nil, zero value otherwise.

### GetIdOk

`func (o *Run) GetIdOk() (*string, bool)`

GetIdOk returns a tuple with the Id field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetId

`func (o *Run) SetId(v string)`

SetId sets Id field to given value.


### GetProjectId

`func (o *Run) GetProjectId() string`

GetProjectId returns the ProjectId field if non-nil, zero value otherwise.

### GetProjectIdOk

`func (o *Run) GetProjectIdOk() (*string, bool)`

GetProjectIdOk returns a tuple with the ProjectId field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetProjectId

`func (o *Run) SetProjectId(v string)`

SetProjectId sets ProjectId field to given value.


### GetName

`func (o *Run) GetName() string`

GetName returns the Name field if non-nil, zero value otherwise.

### GetNameOk

`func (o *Run) GetNameOk() (*string, bool)`

GetNameOk returns a tuple with the Name field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetName

`func (o *Run) SetName(v string)`

SetName sets Name field to given value.


### GetDataset

`func (o *Run) GetDataset() RunDataset`

GetDataset returns the Dataset field if non-nil, zero value otherwise.

### GetDatasetOk

`func (o *Run) GetDatasetOk() (*RunDataset, bool)`

GetDatasetOk returns a tuple with the Dataset field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetDataset

`func (o *Run) SetDataset(v RunDataset)`

SetDataset sets Dataset field to given value.


### GetTrials

`func (o *Run) GetTrials() int64`

GetTrials returns the Trials field if non-nil, zero value otherwise.

### GetTrialsOk

`func (o *Run) GetTrialsOk() (*int64, bool)`

GetTrialsOk returns a tuple with the Trials field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetTrials

`func (o *Run) SetTrials(v int64)`

SetTrials sets Trials field to given value.


### GetScorers

`func (o *Run) GetScorers() []string`

GetScorers returns the Scorers field if non-nil, zero value otherwise.

### GetScorersOk

`func (o *Run) GetScorersOk() (*[]string, bool)`

GetScorersOk returns a tuple with the Scorers field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetScorers

`func (o *Run) SetScorers(v []string)`

SetScorers sets Scorers field to given value.


### GetMetadata

`func (o *Run) GetMetadata() map[string]interface{}`

GetMetadata returns the Metadata field if non-nil, zero value otherwise.

### GetMetadataOk

`func (o *Run) GetMetadataOk() (*map[string]interface{}, bool)`

GetMetadataOk returns a tuple with the Metadata field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetMetadata

`func (o *Run) SetMetadata(v map[string]interface{})`

SetMetadata sets Metadata field to given value.


### GetGit

`func (o *Run) GetGit() RunGit`

GetGit returns the Git field if non-nil, zero value otherwise.

### GetGitOk

`func (o *Run) GetGitOk() (*RunGit, bool)`

GetGitOk returns a tuple with the Git field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetGit

`func (o *Run) SetGit(v RunGit)`

SetGit sets Git field to given value.


### GetSource

`func (o *Run) GetSource() RunSource`

GetSource returns the Source field if non-nil, zero value otherwise.

### GetSourceOk

`func (o *Run) GetSourceOk() (*RunSource, bool)`

GetSourceOk returns a tuple with the Source field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetSource

`func (o *Run) SetSource(v RunSource)`

SetSource sets Source field to given value.


### GetStatus

`func (o *Run) GetStatus() RunStatus`

GetStatus returns the Status field if non-nil, zero value otherwise.

### GetStatusOk

`func (o *Run) GetStatusOk() (*RunStatus, bool)`

GetStatusOk returns a tuple with the Status field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetStatus

`func (o *Run) SetStatus(v RunStatus)`

SetStatus sets Status field to given value.


### GetStartedAt

`func (o *Run) GetStartedAt() time.Time`

GetStartedAt returns the StartedAt field if non-nil, zero value otherwise.

### GetStartedAtOk

`func (o *Run) GetStartedAtOk() (*time.Time, bool)`

GetStartedAtOk returns a tuple with the StartedAt field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetStartedAt

`func (o *Run) SetStartedAt(v time.Time)`

SetStartedAt sets StartedAt field to given value.


### GetFinishedAt

`func (o *Run) GetFinishedAt() time.Time`

GetFinishedAt returns the FinishedAt field if non-nil, zero value otherwise.

### GetFinishedAtOk

`func (o *Run) GetFinishedAtOk() (*time.Time, bool)`

GetFinishedAtOk returns a tuple with the FinishedAt field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetFinishedAt

`func (o *Run) SetFinishedAt(v time.Time)`

SetFinishedAt sets FinishedAt field to given value.


### SetFinishedAtNil

`func (o *Run) SetFinishedAtNil(b bool)`

 SetFinishedAtNil sets the value for FinishedAt to be an explicit nil

### UnsetFinishedAt
`func (o *Run) UnsetFinishedAt()`

UnsetFinishedAt ensures that no value is present for FinishedAt, not even an explicit nil
### GetPromptVersionId

`func (o *Run) GetPromptVersionId() string`

GetPromptVersionId returns the PromptVersionId field if non-nil, zero value otherwise.

### GetPromptVersionIdOk

`func (o *Run) GetPromptVersionIdOk() (*string, bool)`

GetPromptVersionIdOk returns a tuple with the PromptVersionId field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetPromptVersionId

`func (o *Run) SetPromptVersionId(v string)`

SetPromptVersionId sets PromptVersionId field to given value.

### HasPromptVersionId

`func (o *Run) HasPromptVersionId() bool`

HasPromptVersionId returns a boolean if a field has been set.

### SetPromptVersionIdNil

`func (o *Run) SetPromptVersionIdNil(b bool)`

 SetPromptVersionIdNil sets the value for PromptVersionId to be an explicit nil

### UnsetPromptVersionId
`func (o *Run) UnsetPromptVersionId()`

UnsetPromptVersionId ensures that no value is present for PromptVersionId, not even an explicit nil

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


