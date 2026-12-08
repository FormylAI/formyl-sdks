# CreateReviewQueueRequest

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Name** | **string** |  | 
**Scorer** | **string** | The human scorer. | 
**Run** | Pointer to **string** | The run whose outputs are reviewed. | [optional] 
**Baseline** | Pointer to **string** | The baseline run of a pairwise queue. | [optional] 
**Candidate** | Pointer to **string** | The candidate run of a pairwise queue. | [optional] 
**Reviewers** | Pointer to **[]string** | Clerk user IDs of members, who get its emails; left out, every member does. | [optional] 

## Methods

### NewCreateReviewQueueRequest

`func NewCreateReviewQueueRequest(name string, scorer string, ) *CreateReviewQueueRequest`

NewCreateReviewQueueRequest instantiates a new CreateReviewQueueRequest object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewCreateReviewQueueRequestWithDefaults

`func NewCreateReviewQueueRequestWithDefaults() *CreateReviewQueueRequest`

NewCreateReviewQueueRequestWithDefaults instantiates a new CreateReviewQueueRequest object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetName

`func (o *CreateReviewQueueRequest) GetName() string`

GetName returns the Name field if non-nil, zero value otherwise.

### GetNameOk

`func (o *CreateReviewQueueRequest) GetNameOk() (*string, bool)`

GetNameOk returns a tuple with the Name field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetName

`func (o *CreateReviewQueueRequest) SetName(v string)`

SetName sets Name field to given value.


### GetScorer

`func (o *CreateReviewQueueRequest) GetScorer() string`

GetScorer returns the Scorer field if non-nil, zero value otherwise.

### GetScorerOk

`func (o *CreateReviewQueueRequest) GetScorerOk() (*string, bool)`

GetScorerOk returns a tuple with the Scorer field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetScorer

`func (o *CreateReviewQueueRequest) SetScorer(v string)`

SetScorer sets Scorer field to given value.


### GetRun

`func (o *CreateReviewQueueRequest) GetRun() string`

GetRun returns the Run field if non-nil, zero value otherwise.

### GetRunOk

`func (o *CreateReviewQueueRequest) GetRunOk() (*string, bool)`

GetRunOk returns a tuple with the Run field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetRun

`func (o *CreateReviewQueueRequest) SetRun(v string)`

SetRun sets Run field to given value.

### HasRun

`func (o *CreateReviewQueueRequest) HasRun() bool`

HasRun returns a boolean if a field has been set.

### GetBaseline

`func (o *CreateReviewQueueRequest) GetBaseline() string`

GetBaseline returns the Baseline field if non-nil, zero value otherwise.

### GetBaselineOk

`func (o *CreateReviewQueueRequest) GetBaselineOk() (*string, bool)`

GetBaselineOk returns a tuple with the Baseline field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetBaseline

`func (o *CreateReviewQueueRequest) SetBaseline(v string)`

SetBaseline sets Baseline field to given value.

### HasBaseline

`func (o *CreateReviewQueueRequest) HasBaseline() bool`

HasBaseline returns a boolean if a field has been set.

### GetCandidate

`func (o *CreateReviewQueueRequest) GetCandidate() string`

GetCandidate returns the Candidate field if non-nil, zero value otherwise.

### GetCandidateOk

`func (o *CreateReviewQueueRequest) GetCandidateOk() (*string, bool)`

GetCandidateOk returns a tuple with the Candidate field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetCandidate

`func (o *CreateReviewQueueRequest) SetCandidate(v string)`

SetCandidate sets Candidate field to given value.

### HasCandidate

`func (o *CreateReviewQueueRequest) HasCandidate() bool`

HasCandidate returns a boolean if a field has been set.

### GetReviewers

`func (o *CreateReviewQueueRequest) GetReviewers() []string`

GetReviewers returns the Reviewers field if non-nil, zero value otherwise.

### GetReviewersOk

`func (o *CreateReviewQueueRequest) GetReviewersOk() (*[]string, bool)`

GetReviewersOk returns a tuple with the Reviewers field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetReviewers

`func (o *CreateReviewQueueRequest) SetReviewers(v []string)`

SetReviewers sets Reviewers field to given value.

### HasReviewers

`func (o *CreateReviewQueueRequest) HasReviewers() bool`

HasReviewers returns a boolean if a field has been set.


[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


