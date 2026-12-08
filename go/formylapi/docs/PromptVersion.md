# PromptVersion

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Id** | **string** |  | 
**PromptId** | **string** |  | 
**Name** | **string** |  | 
**Version** | **int64** |  | 
**Kind** | **string** |  | 
**Text** | Pointer to **string** |  | [optional] 
**Messages** | Pointer to [**[]PromptMessage**](PromptMessage.md) |  | [optional] 
**Variables** | **[]string** | The variables in the content, each once, in the order they first appear. | 
**Model** | [**PromptModel**](PromptModel.md) |  | 
**Note** | **NullableString** |  | 
**AuthorMemberId** | **NullableString** |  | 
**AuthorKeyId** | **NullableString** |  | 
**CreatedAt** | **time.Time** |  | 

## Methods

### NewPromptVersion

`func NewPromptVersion(id string, promptId string, name string, version int64, kind string, variables []string, model PromptModel, note NullableString, authorMemberId NullableString, authorKeyId NullableString, createdAt time.Time, ) *PromptVersion`

NewPromptVersion instantiates a new PromptVersion object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewPromptVersionWithDefaults

`func NewPromptVersionWithDefaults() *PromptVersion`

NewPromptVersionWithDefaults instantiates a new PromptVersion object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetId

`func (o *PromptVersion) GetId() string`

GetId returns the Id field if non-nil, zero value otherwise.

### GetIdOk

`func (o *PromptVersion) GetIdOk() (*string, bool)`

GetIdOk returns a tuple with the Id field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetId

`func (o *PromptVersion) SetId(v string)`

SetId sets Id field to given value.


### GetPromptId

`func (o *PromptVersion) GetPromptId() string`

GetPromptId returns the PromptId field if non-nil, zero value otherwise.

### GetPromptIdOk

`func (o *PromptVersion) GetPromptIdOk() (*string, bool)`

GetPromptIdOk returns a tuple with the PromptId field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetPromptId

`func (o *PromptVersion) SetPromptId(v string)`

SetPromptId sets PromptId field to given value.


### GetName

`func (o *PromptVersion) GetName() string`

GetName returns the Name field if non-nil, zero value otherwise.

### GetNameOk

`func (o *PromptVersion) GetNameOk() (*string, bool)`

GetNameOk returns a tuple with the Name field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetName

`func (o *PromptVersion) SetName(v string)`

SetName sets Name field to given value.


### GetVersion

`func (o *PromptVersion) GetVersion() int64`

GetVersion returns the Version field if non-nil, zero value otherwise.

### GetVersionOk

`func (o *PromptVersion) GetVersionOk() (*int64, bool)`

GetVersionOk returns a tuple with the Version field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetVersion

`func (o *PromptVersion) SetVersion(v int64)`

SetVersion sets Version field to given value.


### GetKind

`func (o *PromptVersion) GetKind() string`

GetKind returns the Kind field if non-nil, zero value otherwise.

### GetKindOk

`func (o *PromptVersion) GetKindOk() (*string, bool)`

GetKindOk returns a tuple with the Kind field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetKind

`func (o *PromptVersion) SetKind(v string)`

SetKind sets Kind field to given value.


### GetText

`func (o *PromptVersion) GetText() string`

GetText returns the Text field if non-nil, zero value otherwise.

### GetTextOk

`func (o *PromptVersion) GetTextOk() (*string, bool)`

GetTextOk returns a tuple with the Text field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetText

`func (o *PromptVersion) SetText(v string)`

SetText sets Text field to given value.

### HasText

`func (o *PromptVersion) HasText() bool`

HasText returns a boolean if a field has been set.

### GetMessages

`func (o *PromptVersion) GetMessages() []PromptMessage`

GetMessages returns the Messages field if non-nil, zero value otherwise.

### GetMessagesOk

`func (o *PromptVersion) GetMessagesOk() (*[]PromptMessage, bool)`

GetMessagesOk returns a tuple with the Messages field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetMessages

`func (o *PromptVersion) SetMessages(v []PromptMessage)`

SetMessages sets Messages field to given value.

### HasMessages

`func (o *PromptVersion) HasMessages() bool`

HasMessages returns a boolean if a field has been set.

### GetVariables

`func (o *PromptVersion) GetVariables() []string`

GetVariables returns the Variables field if non-nil, zero value otherwise.

### GetVariablesOk

`func (o *PromptVersion) GetVariablesOk() (*[]string, bool)`

GetVariablesOk returns a tuple with the Variables field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetVariables

`func (o *PromptVersion) SetVariables(v []string)`

SetVariables sets Variables field to given value.


### GetModel

`func (o *PromptVersion) GetModel() PromptModel`

GetModel returns the Model field if non-nil, zero value otherwise.

### GetModelOk

`func (o *PromptVersion) GetModelOk() (*PromptModel, bool)`

GetModelOk returns a tuple with the Model field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetModel

`func (o *PromptVersion) SetModel(v PromptModel)`

SetModel sets Model field to given value.


### GetNote

`func (o *PromptVersion) GetNote() string`

GetNote returns the Note field if non-nil, zero value otherwise.

### GetNoteOk

`func (o *PromptVersion) GetNoteOk() (*string, bool)`

GetNoteOk returns a tuple with the Note field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetNote

`func (o *PromptVersion) SetNote(v string)`

SetNote sets Note field to given value.


### SetNoteNil

`func (o *PromptVersion) SetNoteNil(b bool)`

 SetNoteNil sets the value for Note to be an explicit nil

### UnsetNote
`func (o *PromptVersion) UnsetNote()`

UnsetNote ensures that no value is present for Note, not even an explicit nil
### GetAuthorMemberId

`func (o *PromptVersion) GetAuthorMemberId() string`

GetAuthorMemberId returns the AuthorMemberId field if non-nil, zero value otherwise.

### GetAuthorMemberIdOk

`func (o *PromptVersion) GetAuthorMemberIdOk() (*string, bool)`

GetAuthorMemberIdOk returns a tuple with the AuthorMemberId field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetAuthorMemberId

`func (o *PromptVersion) SetAuthorMemberId(v string)`

SetAuthorMemberId sets AuthorMemberId field to given value.


### SetAuthorMemberIdNil

`func (o *PromptVersion) SetAuthorMemberIdNil(b bool)`

 SetAuthorMemberIdNil sets the value for AuthorMemberId to be an explicit nil

### UnsetAuthorMemberId
`func (o *PromptVersion) UnsetAuthorMemberId()`

UnsetAuthorMemberId ensures that no value is present for AuthorMemberId, not even an explicit nil
### GetAuthorKeyId

`func (o *PromptVersion) GetAuthorKeyId() string`

GetAuthorKeyId returns the AuthorKeyId field if non-nil, zero value otherwise.

### GetAuthorKeyIdOk

`func (o *PromptVersion) GetAuthorKeyIdOk() (*string, bool)`

GetAuthorKeyIdOk returns a tuple with the AuthorKeyId field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetAuthorKeyId

`func (o *PromptVersion) SetAuthorKeyId(v string)`

SetAuthorKeyId sets AuthorKeyId field to given value.


### SetAuthorKeyIdNil

`func (o *PromptVersion) SetAuthorKeyIdNil(b bool)`

 SetAuthorKeyIdNil sets the value for AuthorKeyId to be an explicit nil

### UnsetAuthorKeyId
`func (o *PromptVersion) UnsetAuthorKeyId()`

UnsetAuthorKeyId ensures that no value is present for AuthorKeyId, not even an explicit nil
### GetCreatedAt

`func (o *PromptVersion) GetCreatedAt() time.Time`

GetCreatedAt returns the CreatedAt field if non-nil, zero value otherwise.

### GetCreatedAtOk

`func (o *PromptVersion) GetCreatedAtOk() (*time.Time, bool)`

GetCreatedAtOk returns a tuple with the CreatedAt field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetCreatedAt

`func (o *PromptVersion) SetCreatedAt(v time.Time)`

SetCreatedAt sets CreatedAt field to given value.



[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


