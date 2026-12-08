# Scorer

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Id** | **string** |  | 
**ProjectId** | **string** |  | 
**Name** | **string** |  | 
**Kind** | [**ScorerKind**](ScorerKind.md) |  | 
**Config** | **map[string]interface{}** |  | 
**ValueType** | [**ScoreValueType**](ScoreValueType.md) |  | 
**ConfigHash** | **string** | The SHA-256 of the definition&#39;s canonical JSON (name, kind, value type and config). | 
**CreatedAt** | **time.Time** |  | 
**ArchivedAt** | Pointer to **NullableTime** | When an owner archived it, or null (1.14.0). An archived scorer is left out of listScorers unless asked for, and new runs can&#39;t use it; the runs made before keep it. | [optional] 

## Methods

### NewScorer

`func NewScorer(id string, projectId string, name string, kind ScorerKind, config map[string]interface{}, valueType ScoreValueType, configHash string, createdAt time.Time, ) *Scorer`

NewScorer instantiates a new Scorer object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewScorerWithDefaults

`func NewScorerWithDefaults() *Scorer`

NewScorerWithDefaults instantiates a new Scorer object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetId

`func (o *Scorer) GetId() string`

GetId returns the Id field if non-nil, zero value otherwise.

### GetIdOk

`func (o *Scorer) GetIdOk() (*string, bool)`

GetIdOk returns a tuple with the Id field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetId

`func (o *Scorer) SetId(v string)`

SetId sets Id field to given value.


### GetProjectId

`func (o *Scorer) GetProjectId() string`

GetProjectId returns the ProjectId field if non-nil, zero value otherwise.

### GetProjectIdOk

`func (o *Scorer) GetProjectIdOk() (*string, bool)`

GetProjectIdOk returns a tuple with the ProjectId field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetProjectId

`func (o *Scorer) SetProjectId(v string)`

SetProjectId sets ProjectId field to given value.


### GetName

`func (o *Scorer) GetName() string`

GetName returns the Name field if non-nil, zero value otherwise.

### GetNameOk

`func (o *Scorer) GetNameOk() (*string, bool)`

GetNameOk returns a tuple with the Name field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetName

`func (o *Scorer) SetName(v string)`

SetName sets Name field to given value.


### GetKind

`func (o *Scorer) GetKind() ScorerKind`

GetKind returns the Kind field if non-nil, zero value otherwise.

### GetKindOk

`func (o *Scorer) GetKindOk() (*ScorerKind, bool)`

GetKindOk returns a tuple with the Kind field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetKind

`func (o *Scorer) SetKind(v ScorerKind)`

SetKind sets Kind field to given value.


### GetConfig

`func (o *Scorer) GetConfig() map[string]interface{}`

GetConfig returns the Config field if non-nil, zero value otherwise.

### GetConfigOk

`func (o *Scorer) GetConfigOk() (*map[string]interface{}, bool)`

GetConfigOk returns a tuple with the Config field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetConfig

`func (o *Scorer) SetConfig(v map[string]interface{})`

SetConfig sets Config field to given value.


### GetValueType

`func (o *Scorer) GetValueType() ScoreValueType`

GetValueType returns the ValueType field if non-nil, zero value otherwise.

### GetValueTypeOk

`func (o *Scorer) GetValueTypeOk() (*ScoreValueType, bool)`

GetValueTypeOk returns a tuple with the ValueType field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetValueType

`func (o *Scorer) SetValueType(v ScoreValueType)`

SetValueType sets ValueType field to given value.


### GetConfigHash

`func (o *Scorer) GetConfigHash() string`

GetConfigHash returns the ConfigHash field if non-nil, zero value otherwise.

### GetConfigHashOk

`func (o *Scorer) GetConfigHashOk() (*string, bool)`

GetConfigHashOk returns a tuple with the ConfigHash field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetConfigHash

`func (o *Scorer) SetConfigHash(v string)`

SetConfigHash sets ConfigHash field to given value.


### GetCreatedAt

`func (o *Scorer) GetCreatedAt() time.Time`

GetCreatedAt returns the CreatedAt field if non-nil, zero value otherwise.

### GetCreatedAtOk

`func (o *Scorer) GetCreatedAtOk() (*time.Time, bool)`

GetCreatedAtOk returns a tuple with the CreatedAt field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetCreatedAt

`func (o *Scorer) SetCreatedAt(v time.Time)`

SetCreatedAt sets CreatedAt field to given value.


### GetArchivedAt

`func (o *Scorer) GetArchivedAt() time.Time`

GetArchivedAt returns the ArchivedAt field if non-nil, zero value otherwise.

### GetArchivedAtOk

`func (o *Scorer) GetArchivedAtOk() (*time.Time, bool)`

GetArchivedAtOk returns a tuple with the ArchivedAt field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetArchivedAt

`func (o *Scorer) SetArchivedAt(v time.Time)`

SetArchivedAt sets ArchivedAt field to given value.

### HasArchivedAt

`func (o *Scorer) HasArchivedAt() bool`

HasArchivedAt returns a boolean if a field has been set.

### SetArchivedAtNil

`func (o *Scorer) SetArchivedAtNil(b bool)`

 SetArchivedAtNil sets the value for ArchivedAt to be an explicit nil

### UnsetArchivedAt
`func (o *Scorer) UnsetArchivedAt()`

UnsetArchivedAt ensures that no value is present for ArchivedAt, not even an explicit nil

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


