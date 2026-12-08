# PromptRecord

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Id** | **string** |  | 
**Name** | **string** |  | 
**ProjectId** | **string** |  | 
**CreatedAt** | **time.Time** |  | 
**Latest** | [**PromptSummaryLatest**](PromptSummaryLatest.md) |  | 
**Labels** | [**[]PromptLabel**](PromptLabel.md) |  | 
**Moves** | [**[]PromptLabelMove**](PromptLabelMove.md) | The last 50 moves of its labels, newest first. | 

## Methods

### NewPromptRecord

`func NewPromptRecord(id string, name string, projectId string, createdAt time.Time, latest PromptSummaryLatest, labels []PromptLabel, moves []PromptLabelMove, ) *PromptRecord`

NewPromptRecord instantiates a new PromptRecord object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewPromptRecordWithDefaults

`func NewPromptRecordWithDefaults() *PromptRecord`

NewPromptRecordWithDefaults instantiates a new PromptRecord object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetId

`func (o *PromptRecord) GetId() string`

GetId returns the Id field if non-nil, zero value otherwise.

### GetIdOk

`func (o *PromptRecord) GetIdOk() (*string, bool)`

GetIdOk returns a tuple with the Id field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetId

`func (o *PromptRecord) SetId(v string)`

SetId sets Id field to given value.


### GetName

`func (o *PromptRecord) GetName() string`

GetName returns the Name field if non-nil, zero value otherwise.

### GetNameOk

`func (o *PromptRecord) GetNameOk() (*string, bool)`

GetNameOk returns a tuple with the Name field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetName

`func (o *PromptRecord) SetName(v string)`

SetName sets Name field to given value.


### GetProjectId

`func (o *PromptRecord) GetProjectId() string`

GetProjectId returns the ProjectId field if non-nil, zero value otherwise.

### GetProjectIdOk

`func (o *PromptRecord) GetProjectIdOk() (*string, bool)`

GetProjectIdOk returns a tuple with the ProjectId field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetProjectId

`func (o *PromptRecord) SetProjectId(v string)`

SetProjectId sets ProjectId field to given value.


### GetCreatedAt

`func (o *PromptRecord) GetCreatedAt() time.Time`

GetCreatedAt returns the CreatedAt field if non-nil, zero value otherwise.

### GetCreatedAtOk

`func (o *PromptRecord) GetCreatedAtOk() (*time.Time, bool)`

GetCreatedAtOk returns a tuple with the CreatedAt field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetCreatedAt

`func (o *PromptRecord) SetCreatedAt(v time.Time)`

SetCreatedAt sets CreatedAt field to given value.


### GetLatest

`func (o *PromptRecord) GetLatest() PromptSummaryLatest`

GetLatest returns the Latest field if non-nil, zero value otherwise.

### GetLatestOk

`func (o *PromptRecord) GetLatestOk() (*PromptSummaryLatest, bool)`

GetLatestOk returns a tuple with the Latest field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetLatest

`func (o *PromptRecord) SetLatest(v PromptSummaryLatest)`

SetLatest sets Latest field to given value.


### GetLabels

`func (o *PromptRecord) GetLabels() []PromptLabel`

GetLabels returns the Labels field if non-nil, zero value otherwise.

### GetLabelsOk

`func (o *PromptRecord) GetLabelsOk() (*[]PromptLabel, bool)`

GetLabelsOk returns a tuple with the Labels field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetLabels

`func (o *PromptRecord) SetLabels(v []PromptLabel)`

SetLabels sets Labels field to given value.


### GetMoves

`func (o *PromptRecord) GetMoves() []PromptLabelMove`

GetMoves returns the Moves field if non-nil, zero value otherwise.

### GetMovesOk

`func (o *PromptRecord) GetMovesOk() (*[]PromptLabelMove, bool)`

GetMovesOk returns a tuple with the Moves field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetMoves

`func (o *PromptRecord) SetMoves(v []PromptLabelMove)`

SetMoves sets Moves field to given value.



[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


