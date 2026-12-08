# ReviewQueueScorer

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Id** | **string** |  | 
**Name** | **string** |  | 
**Kind** | [**ScorerKind**](ScorerKind.md) |  | 
**ValueType** | [**ScoreValueType**](ScoreValueType.md) |  | 
**Config** | **map[string]interface{}** |  | 

## Methods

### NewReviewQueueScorer

`func NewReviewQueueScorer(id string, name string, kind ScorerKind, valueType ScoreValueType, config map[string]interface{}, ) *ReviewQueueScorer`

NewReviewQueueScorer instantiates a new ReviewQueueScorer object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewReviewQueueScorerWithDefaults

`func NewReviewQueueScorerWithDefaults() *ReviewQueueScorer`

NewReviewQueueScorerWithDefaults instantiates a new ReviewQueueScorer object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetId

`func (o *ReviewQueueScorer) GetId() string`

GetId returns the Id field if non-nil, zero value otherwise.

### GetIdOk

`func (o *ReviewQueueScorer) GetIdOk() (*string, bool)`

GetIdOk returns a tuple with the Id field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetId

`func (o *ReviewQueueScorer) SetId(v string)`

SetId sets Id field to given value.


### GetName

`func (o *ReviewQueueScorer) GetName() string`

GetName returns the Name field if non-nil, zero value otherwise.

### GetNameOk

`func (o *ReviewQueueScorer) GetNameOk() (*string, bool)`

GetNameOk returns a tuple with the Name field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetName

`func (o *ReviewQueueScorer) SetName(v string)`

SetName sets Name field to given value.


### GetKind

`func (o *ReviewQueueScorer) GetKind() ScorerKind`

GetKind returns the Kind field if non-nil, zero value otherwise.

### GetKindOk

`func (o *ReviewQueueScorer) GetKindOk() (*ScorerKind, bool)`

GetKindOk returns a tuple with the Kind field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetKind

`func (o *ReviewQueueScorer) SetKind(v ScorerKind)`

SetKind sets Kind field to given value.


### GetValueType

`func (o *ReviewQueueScorer) GetValueType() ScoreValueType`

GetValueType returns the ValueType field if non-nil, zero value otherwise.

### GetValueTypeOk

`func (o *ReviewQueueScorer) GetValueTypeOk() (*ScoreValueType, bool)`

GetValueTypeOk returns a tuple with the ValueType field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetValueType

`func (o *ReviewQueueScorer) SetValueType(v ScoreValueType)`

SetValueType sets ValueType field to given value.


### GetConfig

`func (o *ReviewQueueScorer) GetConfig() map[string]interface{}`

GetConfig returns the Config field if non-nil, zero value otherwise.

### GetConfigOk

`func (o *ReviewQueueScorer) GetConfigOk() (*map[string]interface{}, bool)`

GetConfigOk returns a tuple with the Config field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetConfig

`func (o *ReviewQueueScorer) SetConfig(v map[string]interface{})`

SetConfig sets Config field to given value.



[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


