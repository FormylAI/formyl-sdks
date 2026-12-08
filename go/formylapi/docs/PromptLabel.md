# PromptLabel

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Label** | **string** |  | 
**Version** | **int64** | The number of the version it points at. | 
**VersionId** | **string** |  | 
**MovedAt** | **time.Time** | When it was set to this version. | 
**PublishedAt** | **NullableTime** | When the prompts service took this pointer; null until it has. | 

## Methods

### NewPromptLabel

`func NewPromptLabel(label string, version int64, versionId string, movedAt time.Time, publishedAt NullableTime, ) *PromptLabel`

NewPromptLabel instantiates a new PromptLabel object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewPromptLabelWithDefaults

`func NewPromptLabelWithDefaults() *PromptLabel`

NewPromptLabelWithDefaults instantiates a new PromptLabel object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetLabel

`func (o *PromptLabel) GetLabel() string`

GetLabel returns the Label field if non-nil, zero value otherwise.

### GetLabelOk

`func (o *PromptLabel) GetLabelOk() (*string, bool)`

GetLabelOk returns a tuple with the Label field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetLabel

`func (o *PromptLabel) SetLabel(v string)`

SetLabel sets Label field to given value.


### GetVersion

`func (o *PromptLabel) GetVersion() int64`

GetVersion returns the Version field if non-nil, zero value otherwise.

### GetVersionOk

`func (o *PromptLabel) GetVersionOk() (*int64, bool)`

GetVersionOk returns a tuple with the Version field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetVersion

`func (o *PromptLabel) SetVersion(v int64)`

SetVersion sets Version field to given value.


### GetVersionId

`func (o *PromptLabel) GetVersionId() string`

GetVersionId returns the VersionId field if non-nil, zero value otherwise.

### GetVersionIdOk

`func (o *PromptLabel) GetVersionIdOk() (*string, bool)`

GetVersionIdOk returns a tuple with the VersionId field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetVersionId

`func (o *PromptLabel) SetVersionId(v string)`

SetVersionId sets VersionId field to given value.


### GetMovedAt

`func (o *PromptLabel) GetMovedAt() time.Time`

GetMovedAt returns the MovedAt field if non-nil, zero value otherwise.

### GetMovedAtOk

`func (o *PromptLabel) GetMovedAtOk() (*time.Time, bool)`

GetMovedAtOk returns a tuple with the MovedAt field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetMovedAt

`func (o *PromptLabel) SetMovedAt(v time.Time)`

SetMovedAt sets MovedAt field to given value.


### GetPublishedAt

`func (o *PromptLabel) GetPublishedAt() time.Time`

GetPublishedAt returns the PublishedAt field if non-nil, zero value otherwise.

### GetPublishedAtOk

`func (o *PromptLabel) GetPublishedAtOk() (*time.Time, bool)`

GetPublishedAtOk returns a tuple with the PublishedAt field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetPublishedAt

`func (o *PromptLabel) SetPublishedAt(v time.Time)`

SetPublishedAt sets PublishedAt field to given value.


### SetPublishedAtNil

`func (o *PromptLabel) SetPublishedAtNil(b bool)`

 SetPublishedAtNil sets the value for PublishedAt to be an explicit nil

### UnsetPublishedAt
`func (o *PromptLabel) UnsetPublishedAt()`

UnsetPublishedAt ensures that no value is present for PublishedAt, not even an explicit nil

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


