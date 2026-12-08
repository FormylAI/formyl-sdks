# CreateRunRequest

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Project** | Pointer to **string** | The project&#39;s slug or id. Required, except for a key limited to one project (then that one). | [optional] 
**Dataset** | **string** | The dataset&#39;s name or id. | 
**Version** | **int64** | The version&#39;s number. | 
**Name** | **string** |  | 
**Trials** | Pointer to **int64** | How many times each case is run. At most 100 (422 &#x60;too_many_trials&#x60;). | [optional] [default to 1]
**Scorers** | Pointer to **[]string** | The project&#39;s scorers the run is scored by, at most 100 (422 &#x60;too_many_scorers&#x60;), no two of one name (422 &#x60;duplicate_scorer_name&#x60;), so a scorer&#39;s name is never ambiguous within the run, none archived (422 &#x60;scorer_archived&#x60;; 1.14.0), and none pairwise (value type &#x60;preference&#x60;, 422 &#x60;pairwise_scorer&#x60;; 1.19.0: a pairwise scorer judges a pairing of two runs, &#x60;createPairing&#x60;). | [optional] 
**Metadata** | Pointer to **map[string]interface{}** | The model and anything else the team sends. At most 64 KiB as JSON text (413 &#x60;metadata_too_large&#x60;). | [optional] 
**Git** | Pointer to [**CreateRunRequestGit**](CreateRunRequestGit.md) |  | [optional] 
**Source** | [**RunSourceInput**](RunSourceInput.md) |  | 
**PromptVersion** | Pointer to **string** | 1.24.0. The ID of the prompt version the run&#39;s agent used (a fetch&#39;s &#x60;id&#x60;, getPrompt), one of the project&#39;s prompts&#39; versions: another project&#39;s, another workspace&#39;s, a deleted prompt&#39;s, or anything that isn&#39;t a version&#39;s ID is 422 &#x60;unknown_prompt_version&#x60;. The run answers it as &#x60;promptVersionId&#x60;, and its prompt can&#39;t be deleted while the run names it (deletePrompt&#39;s 409). | [optional] 

## Methods

### NewCreateRunRequest

`func NewCreateRunRequest(dataset string, version int64, name string, source RunSourceInput, ) *CreateRunRequest`

NewCreateRunRequest instantiates a new CreateRunRequest object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewCreateRunRequestWithDefaults

`func NewCreateRunRequestWithDefaults() *CreateRunRequest`

NewCreateRunRequestWithDefaults instantiates a new CreateRunRequest object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetProject

`func (o *CreateRunRequest) GetProject() string`

GetProject returns the Project field if non-nil, zero value otherwise.

### GetProjectOk

`func (o *CreateRunRequest) GetProjectOk() (*string, bool)`

GetProjectOk returns a tuple with the Project field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetProject

`func (o *CreateRunRequest) SetProject(v string)`

SetProject sets Project field to given value.

### HasProject

`func (o *CreateRunRequest) HasProject() bool`

HasProject returns a boolean if a field has been set.

### GetDataset

`func (o *CreateRunRequest) GetDataset() string`

GetDataset returns the Dataset field if non-nil, zero value otherwise.

### GetDatasetOk

`func (o *CreateRunRequest) GetDatasetOk() (*string, bool)`

GetDatasetOk returns a tuple with the Dataset field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetDataset

`func (o *CreateRunRequest) SetDataset(v string)`

SetDataset sets Dataset field to given value.


### GetVersion

`func (o *CreateRunRequest) GetVersion() int64`

GetVersion returns the Version field if non-nil, zero value otherwise.

### GetVersionOk

`func (o *CreateRunRequest) GetVersionOk() (*int64, bool)`

GetVersionOk returns a tuple with the Version field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetVersion

`func (o *CreateRunRequest) SetVersion(v int64)`

SetVersion sets Version field to given value.


### GetName

`func (o *CreateRunRequest) GetName() string`

GetName returns the Name field if non-nil, zero value otherwise.

### GetNameOk

`func (o *CreateRunRequest) GetNameOk() (*string, bool)`

GetNameOk returns a tuple with the Name field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetName

`func (o *CreateRunRequest) SetName(v string)`

SetName sets Name field to given value.


### GetTrials

`func (o *CreateRunRequest) GetTrials() int64`

GetTrials returns the Trials field if non-nil, zero value otherwise.

### GetTrialsOk

`func (o *CreateRunRequest) GetTrialsOk() (*int64, bool)`

GetTrialsOk returns a tuple with the Trials field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetTrials

`func (o *CreateRunRequest) SetTrials(v int64)`

SetTrials sets Trials field to given value.

### HasTrials

`func (o *CreateRunRequest) HasTrials() bool`

HasTrials returns a boolean if a field has been set.

### GetScorers

`func (o *CreateRunRequest) GetScorers() []string`

GetScorers returns the Scorers field if non-nil, zero value otherwise.

### GetScorersOk

`func (o *CreateRunRequest) GetScorersOk() (*[]string, bool)`

GetScorersOk returns a tuple with the Scorers field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetScorers

`func (o *CreateRunRequest) SetScorers(v []string)`

SetScorers sets Scorers field to given value.

### HasScorers

`func (o *CreateRunRequest) HasScorers() bool`

HasScorers returns a boolean if a field has been set.

### GetMetadata

`func (o *CreateRunRequest) GetMetadata() map[string]interface{}`

GetMetadata returns the Metadata field if non-nil, zero value otherwise.

### GetMetadataOk

`func (o *CreateRunRequest) GetMetadataOk() (*map[string]interface{}, bool)`

GetMetadataOk returns a tuple with the Metadata field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetMetadata

`func (o *CreateRunRequest) SetMetadata(v map[string]interface{})`

SetMetadata sets Metadata field to given value.

### HasMetadata

`func (o *CreateRunRequest) HasMetadata() bool`

HasMetadata returns a boolean if a field has been set.

### GetGit

`func (o *CreateRunRequest) GetGit() CreateRunRequestGit`

GetGit returns the Git field if non-nil, zero value otherwise.

### GetGitOk

`func (o *CreateRunRequest) GetGitOk() (*CreateRunRequestGit, bool)`

GetGitOk returns a tuple with the Git field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetGit

`func (o *CreateRunRequest) SetGit(v CreateRunRequestGit)`

SetGit sets Git field to given value.

### HasGit

`func (o *CreateRunRequest) HasGit() bool`

HasGit returns a boolean if a field has been set.

### GetSource

`func (o *CreateRunRequest) GetSource() RunSourceInput`

GetSource returns the Source field if non-nil, zero value otherwise.

### GetSourceOk

`func (o *CreateRunRequest) GetSourceOk() (*RunSourceInput, bool)`

GetSourceOk returns a tuple with the Source field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetSource

`func (o *CreateRunRequest) SetSource(v RunSourceInput)`

SetSource sets Source field to given value.


### GetPromptVersion

`func (o *CreateRunRequest) GetPromptVersion() string`

GetPromptVersion returns the PromptVersion field if non-nil, zero value otherwise.

### GetPromptVersionOk

`func (o *CreateRunRequest) GetPromptVersionOk() (*string, bool)`

GetPromptVersionOk returns a tuple with the PromptVersion field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetPromptVersion

`func (o *CreateRunRequest) SetPromptVersion(v string)`

SetPromptVersion sets PromptVersion field to given value.

### HasPromptVersion

`func (o *CreateRunRequest) HasPromptVersion() bool`

HasPromptVersion returns a boolean if a field has been set.


[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


