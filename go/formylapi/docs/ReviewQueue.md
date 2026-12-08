# ReviewQueue

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Id** | **string** |  | 
**ProjectId** | **string** |  | 
**Name** | **string** |  | 
**Scorer** | [**ReviewQueueScorer**](ReviewQueueScorer.md) |  | 
**Source** | **string** |  | 
**RunId** | **NullableString** | A run queue&#39;s run. | 
**PairingId** | **NullableString** | A pairwise queue&#39;s pairing (&#x60;getPairing&#x60;). | 
**BaselineRunId** | **NullableString** |  | 
**CandidateRunId** | **NullableString** |  | 
**Reviewers** | **[]string** | The members chosen to get its emails (Clerk user IDs), sorted; null when every member does. Any member may review it either way. | 
**Counts** | [**ReviewQueueCounts**](ReviewQueueCounts.md) |  | 
**CreatedBy** | **NullableString** | Who made it: a Clerk user ID, or &#x60;key:&lt;id&gt;&#x60;. | 
**CreatedAt** | **time.Time** |  | 
**ArchivedAt** | **NullableTime** |  | 

## Methods

### NewReviewQueue

`func NewReviewQueue(id string, projectId string, name string, scorer ReviewQueueScorer, source string, runId NullableString, pairingId NullableString, baselineRunId NullableString, candidateRunId NullableString, reviewers []string, counts ReviewQueueCounts, createdBy NullableString, createdAt time.Time, archivedAt NullableTime, ) *ReviewQueue`

NewReviewQueue instantiates a new ReviewQueue object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewReviewQueueWithDefaults

`func NewReviewQueueWithDefaults() *ReviewQueue`

NewReviewQueueWithDefaults instantiates a new ReviewQueue object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetId

`func (o *ReviewQueue) GetId() string`

GetId returns the Id field if non-nil, zero value otherwise.

### GetIdOk

`func (o *ReviewQueue) GetIdOk() (*string, bool)`

GetIdOk returns a tuple with the Id field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetId

`func (o *ReviewQueue) SetId(v string)`

SetId sets Id field to given value.


### GetProjectId

`func (o *ReviewQueue) GetProjectId() string`

GetProjectId returns the ProjectId field if non-nil, zero value otherwise.

### GetProjectIdOk

`func (o *ReviewQueue) GetProjectIdOk() (*string, bool)`

GetProjectIdOk returns a tuple with the ProjectId field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetProjectId

`func (o *ReviewQueue) SetProjectId(v string)`

SetProjectId sets ProjectId field to given value.


### GetName

`func (o *ReviewQueue) GetName() string`

GetName returns the Name field if non-nil, zero value otherwise.

### GetNameOk

`func (o *ReviewQueue) GetNameOk() (*string, bool)`

GetNameOk returns a tuple with the Name field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetName

`func (o *ReviewQueue) SetName(v string)`

SetName sets Name field to given value.


### GetScorer

`func (o *ReviewQueue) GetScorer() ReviewQueueScorer`

GetScorer returns the Scorer field if non-nil, zero value otherwise.

### GetScorerOk

`func (o *ReviewQueue) GetScorerOk() (*ReviewQueueScorer, bool)`

GetScorerOk returns a tuple with the Scorer field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetScorer

`func (o *ReviewQueue) SetScorer(v ReviewQueueScorer)`

SetScorer sets Scorer field to given value.


### GetSource

`func (o *ReviewQueue) GetSource() string`

GetSource returns the Source field if non-nil, zero value otherwise.

### GetSourceOk

`func (o *ReviewQueue) GetSourceOk() (*string, bool)`

GetSourceOk returns a tuple with the Source field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetSource

`func (o *ReviewQueue) SetSource(v string)`

SetSource sets Source field to given value.


### GetRunId

`func (o *ReviewQueue) GetRunId() string`

GetRunId returns the RunId field if non-nil, zero value otherwise.

### GetRunIdOk

`func (o *ReviewQueue) GetRunIdOk() (*string, bool)`

GetRunIdOk returns a tuple with the RunId field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetRunId

`func (o *ReviewQueue) SetRunId(v string)`

SetRunId sets RunId field to given value.


### SetRunIdNil

`func (o *ReviewQueue) SetRunIdNil(b bool)`

 SetRunIdNil sets the value for RunId to be an explicit nil

### UnsetRunId
`func (o *ReviewQueue) UnsetRunId()`

UnsetRunId ensures that no value is present for RunId, not even an explicit nil
### GetPairingId

`func (o *ReviewQueue) GetPairingId() string`

GetPairingId returns the PairingId field if non-nil, zero value otherwise.

### GetPairingIdOk

`func (o *ReviewQueue) GetPairingIdOk() (*string, bool)`

GetPairingIdOk returns a tuple with the PairingId field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetPairingId

`func (o *ReviewQueue) SetPairingId(v string)`

SetPairingId sets PairingId field to given value.


### SetPairingIdNil

`func (o *ReviewQueue) SetPairingIdNil(b bool)`

 SetPairingIdNil sets the value for PairingId to be an explicit nil

### UnsetPairingId
`func (o *ReviewQueue) UnsetPairingId()`

UnsetPairingId ensures that no value is present for PairingId, not even an explicit nil
### GetBaselineRunId

`func (o *ReviewQueue) GetBaselineRunId() string`

GetBaselineRunId returns the BaselineRunId field if non-nil, zero value otherwise.

### GetBaselineRunIdOk

`func (o *ReviewQueue) GetBaselineRunIdOk() (*string, bool)`

GetBaselineRunIdOk returns a tuple with the BaselineRunId field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetBaselineRunId

`func (o *ReviewQueue) SetBaselineRunId(v string)`

SetBaselineRunId sets BaselineRunId field to given value.


### SetBaselineRunIdNil

`func (o *ReviewQueue) SetBaselineRunIdNil(b bool)`

 SetBaselineRunIdNil sets the value for BaselineRunId to be an explicit nil

### UnsetBaselineRunId
`func (o *ReviewQueue) UnsetBaselineRunId()`

UnsetBaselineRunId ensures that no value is present for BaselineRunId, not even an explicit nil
### GetCandidateRunId

`func (o *ReviewQueue) GetCandidateRunId() string`

GetCandidateRunId returns the CandidateRunId field if non-nil, zero value otherwise.

### GetCandidateRunIdOk

`func (o *ReviewQueue) GetCandidateRunIdOk() (*string, bool)`

GetCandidateRunIdOk returns a tuple with the CandidateRunId field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetCandidateRunId

`func (o *ReviewQueue) SetCandidateRunId(v string)`

SetCandidateRunId sets CandidateRunId field to given value.


### SetCandidateRunIdNil

`func (o *ReviewQueue) SetCandidateRunIdNil(b bool)`

 SetCandidateRunIdNil sets the value for CandidateRunId to be an explicit nil

### UnsetCandidateRunId
`func (o *ReviewQueue) UnsetCandidateRunId()`

UnsetCandidateRunId ensures that no value is present for CandidateRunId, not even an explicit nil
### GetReviewers

`func (o *ReviewQueue) GetReviewers() []string`

GetReviewers returns the Reviewers field if non-nil, zero value otherwise.

### GetReviewersOk

`func (o *ReviewQueue) GetReviewersOk() (*[]string, bool)`

GetReviewersOk returns a tuple with the Reviewers field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetReviewers

`func (o *ReviewQueue) SetReviewers(v []string)`

SetReviewers sets Reviewers field to given value.


### SetReviewersNil

`func (o *ReviewQueue) SetReviewersNil(b bool)`

 SetReviewersNil sets the value for Reviewers to be an explicit nil

### UnsetReviewers
`func (o *ReviewQueue) UnsetReviewers()`

UnsetReviewers ensures that no value is present for Reviewers, not even an explicit nil
### GetCounts

`func (o *ReviewQueue) GetCounts() ReviewQueueCounts`

GetCounts returns the Counts field if non-nil, zero value otherwise.

### GetCountsOk

`func (o *ReviewQueue) GetCountsOk() (*ReviewQueueCounts, bool)`

GetCountsOk returns a tuple with the Counts field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetCounts

`func (o *ReviewQueue) SetCounts(v ReviewQueueCounts)`

SetCounts sets Counts field to given value.


### GetCreatedBy

`func (o *ReviewQueue) GetCreatedBy() string`

GetCreatedBy returns the CreatedBy field if non-nil, zero value otherwise.

### GetCreatedByOk

`func (o *ReviewQueue) GetCreatedByOk() (*string, bool)`

GetCreatedByOk returns a tuple with the CreatedBy field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetCreatedBy

`func (o *ReviewQueue) SetCreatedBy(v string)`

SetCreatedBy sets CreatedBy field to given value.


### SetCreatedByNil

`func (o *ReviewQueue) SetCreatedByNil(b bool)`

 SetCreatedByNil sets the value for CreatedBy to be an explicit nil

### UnsetCreatedBy
`func (o *ReviewQueue) UnsetCreatedBy()`

UnsetCreatedBy ensures that no value is present for CreatedBy, not even an explicit nil
### GetCreatedAt

`func (o *ReviewQueue) GetCreatedAt() time.Time`

GetCreatedAt returns the CreatedAt field if non-nil, zero value otherwise.

### GetCreatedAtOk

`func (o *ReviewQueue) GetCreatedAtOk() (*time.Time, bool)`

GetCreatedAtOk returns a tuple with the CreatedAt field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetCreatedAt

`func (o *ReviewQueue) SetCreatedAt(v time.Time)`

SetCreatedAt sets CreatedAt field to given value.


### GetArchivedAt

`func (o *ReviewQueue) GetArchivedAt() time.Time`

GetArchivedAt returns the ArchivedAt field if non-nil, zero value otherwise.

### GetArchivedAtOk

`func (o *ReviewQueue) GetArchivedAtOk() (*time.Time, bool)`

GetArchivedAtOk returns a tuple with the ArchivedAt field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetArchivedAt

`func (o *ReviewQueue) SetArchivedAt(v time.Time)`

SetArchivedAt sets ArchivedAt field to given value.


### SetArchivedAtNil

`func (o *ReviewQueue) SetArchivedAtNil(b bool)`

 SetArchivedAtNil sets the value for ArchivedAt to be an explicit nil

### UnsetArchivedAt
`func (o *ReviewQueue) UnsetArchivedAt()`

UnsetArchivedAt ensures that no value is present for ArchivedAt, not even an explicit nil

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


