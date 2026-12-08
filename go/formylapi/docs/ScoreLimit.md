# ScoreLimit

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Error** | **string** |  | 
**Limit** | **int64** | The limit: bytes for a reason or a body; scores otherwise. | 
**Scores** | Pointer to [**[]ScoreNamed**](ScoreNamed.md) | For &#x60;reason_too_large&#x60;, the scores over it. | [optional] 

## Methods

### NewScoreLimit

`func NewScoreLimit(error_ string, limit int64, ) *ScoreLimit`

NewScoreLimit instantiates a new ScoreLimit object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewScoreLimitWithDefaults

`func NewScoreLimitWithDefaults() *ScoreLimit`

NewScoreLimitWithDefaults instantiates a new ScoreLimit object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetError

`func (o *ScoreLimit) GetError() string`

GetError returns the Error field if non-nil, zero value otherwise.

### GetErrorOk

`func (o *ScoreLimit) GetErrorOk() (*string, bool)`

GetErrorOk returns a tuple with the Error field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetError

`func (o *ScoreLimit) SetError(v string)`

SetError sets Error field to given value.


### GetLimit

`func (o *ScoreLimit) GetLimit() int64`

GetLimit returns the Limit field if non-nil, zero value otherwise.

### GetLimitOk

`func (o *ScoreLimit) GetLimitOk() (*int64, bool)`

GetLimitOk returns a tuple with the Limit field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetLimit

`func (o *ScoreLimit) SetLimit(v int64)`

SetLimit sets Limit field to given value.


### GetScores

`func (o *ScoreLimit) GetScores() []ScoreNamed`

GetScores returns the Scores field if non-nil, zero value otherwise.

### GetScoresOk

`func (o *ScoreLimit) GetScoresOk() (*[]ScoreNamed, bool)`

GetScoresOk returns a tuple with the Scores field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetScores

`func (o *ScoreLimit) SetScores(v []ScoreNamed)`

SetScores sets Scores field to given value.

### HasScores

`func (o *ScoreLimit) HasScores() bool`

HasScores returns a boolean if a field has been set.


[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


