# PromptVersionMade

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
**Made** | **bool** | Whether this request made it (201); false for the newest, which has this content and model (200). | 

## Methods

### NewPromptVersionMade

`func NewPromptVersionMade(id string, promptId string, name string, version int64, kind string, variables []string, model PromptModel, note NullableString, authorMemberId NullableString, authorKeyId NullableString, createdAt time.Time, made bool, ) *PromptVersionMade`

NewPromptVersionMade instantiates a new PromptVersionMade object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewPromptVersionMadeWithDefaults

`func NewPromptVersionMadeWithDefaults() *PromptVersionMade`

NewPromptVersionMadeWithDefaults instantiates a new PromptVersionMade object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetId

`func (o *PromptVersionMade) GetId() string`

GetId returns the Id field if non-nil, zero value otherwise.

### GetIdOk

`func (o *PromptVersionMade) GetIdOk() (*string, bool)`

GetIdOk returns a tuple with the Id field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetId

`func (o *PromptVersionMade) SetId(v string)`

SetId sets Id field to given value.


### GetPromptId

`func (o *PromptVersionMade) GetPromptId() string`

GetPromptId returns the PromptId field if non-nil, zero value otherwise.

### GetPromptIdOk

`func (o *PromptVersionMade) GetPromptIdOk() (*string, bool)`

GetPromptIdOk returns a tuple with the PromptId field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetPromptId

`func (o *PromptVersionMade) SetPromptId(v string)`

SetPromptId sets PromptId field to given value.


### GetName

`func (o *PromptVersionMade) GetName() string`

GetName returns the Name field if non-nil, zero value otherwise.

### GetNameOk

`func (o *PromptVersionMade) GetNameOk() (*string, bool)`

GetNameOk returns a tuple with the Name field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetName

`func (o *PromptVersionMade) SetName(v string)`

SetName sets Name field to given value.


### GetVersion

`func (o *PromptVersionMade) GetVersion() int64`

GetVersion returns the Version field if non-nil, zero value otherwise.

### GetVersionOk

`func (o *PromptVersionMade) GetVersionOk() (*int64, bool)`

GetVersionOk returns a tuple with the Version field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetVersion

`func (o *PromptVersionMade) SetVersion(v int64)`

SetVersion sets Version field to given value.


### GetKind

`func (o *PromptVersionMade) GetKind() string`

GetKind returns the Kind field if non-nil, zero value otherwise.

### GetKindOk

`func (o *PromptVersionMade) GetKindOk() (*string, bool)`

GetKindOk returns a tuple with the Kind field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetKind

`func (o *PromptVersionMade) SetKind(v string)`

SetKind sets Kind field to given value.


### GetText

`func (o *PromptVersionMade) GetText() string`

GetText returns the Text field if non-nil, zero value otherwise.

### GetTextOk

`func (o *PromptVersionMade) GetTextOk() (*string, bool)`

GetTextOk returns a tuple with the Text field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetText

`func (o *PromptVersionMade) SetText(v string)`

SetText sets Text field to given value.

### HasText

`func (o *PromptVersionMade) HasText() bool`

HasText returns a boolean if a field has been set.

### GetMessages

`func (o *PromptVersionMade) GetMessages() []PromptMessage`

GetMessages returns the Messages field if non-nil, zero value otherwise.

### GetMessagesOk

`func (o *PromptVersionMade) GetMessagesOk() (*[]PromptMessage, bool)`

GetMessagesOk returns a tuple with the Messages field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetMessages

`func (o *PromptVersionMade) SetMessages(v []PromptMessage)`

SetMessages sets Messages field to given value.

### HasMessages

`func (o *PromptVersionMade) HasMessages() bool`

HasMessages returns a boolean if a field has been set.

### GetVariables

`func (o *PromptVersionMade) GetVariables() []string`

GetVariables returns the Variables field if non-nil, zero value otherwise.

### GetVariablesOk

`func (o *PromptVersionMade) GetVariablesOk() (*[]string, bool)`

GetVariablesOk returns a tuple with the Variables field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetVariables

`func (o *PromptVersionMade) SetVariables(v []string)`

SetVariables sets Variables field to given value.


### GetModel

`func (o *PromptVersionMade) GetModel() PromptModel`

GetModel returns the Model field if non-nil, zero value otherwise.

### GetModelOk

`func (o *PromptVersionMade) GetModelOk() (*PromptModel, bool)`

GetModelOk returns a tuple with the Model field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetModel

`func (o *PromptVersionMade) SetModel(v PromptModel)`

SetModel sets Model field to given value.


### GetNote

`func (o *PromptVersionMade) GetNote() string`

GetNote returns the Note field if non-nil, zero value otherwise.

### GetNoteOk

`func (o *PromptVersionMade) GetNoteOk() (*string, bool)`

GetNoteOk returns a tuple with the Note field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetNote

`func (o *PromptVersionMade) SetNote(v string)`

SetNote sets Note field to given value.


### SetNoteNil

`func (o *PromptVersionMade) SetNoteNil(b bool)`

 SetNoteNil sets the value for Note to be an explicit nil

### UnsetNote
`func (o *PromptVersionMade) UnsetNote()`

UnsetNote ensures that no value is present for Note, not even an explicit nil
### GetAuthorMemberId

`func (o *PromptVersionMade) GetAuthorMemberId() string`

GetAuthorMemberId returns the AuthorMemberId field if non-nil, zero value otherwise.

### GetAuthorMemberIdOk

`func (o *PromptVersionMade) GetAuthorMemberIdOk() (*string, bool)`

GetAuthorMemberIdOk returns a tuple with the AuthorMemberId field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetAuthorMemberId

`func (o *PromptVersionMade) SetAuthorMemberId(v string)`

SetAuthorMemberId sets AuthorMemberId field to given value.


### SetAuthorMemberIdNil

`func (o *PromptVersionMade) SetAuthorMemberIdNil(b bool)`

 SetAuthorMemberIdNil sets the value for AuthorMemberId to be an explicit nil

### UnsetAuthorMemberId
`func (o *PromptVersionMade) UnsetAuthorMemberId()`

UnsetAuthorMemberId ensures that no value is present for AuthorMemberId, not even an explicit nil
### GetAuthorKeyId

`func (o *PromptVersionMade) GetAuthorKeyId() string`

GetAuthorKeyId returns the AuthorKeyId field if non-nil, zero value otherwise.

### GetAuthorKeyIdOk

`func (o *PromptVersionMade) GetAuthorKeyIdOk() (*string, bool)`

GetAuthorKeyIdOk returns a tuple with the AuthorKeyId field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetAuthorKeyId

`func (o *PromptVersionMade) SetAuthorKeyId(v string)`

SetAuthorKeyId sets AuthorKeyId field to given value.


### SetAuthorKeyIdNil

`func (o *PromptVersionMade) SetAuthorKeyIdNil(b bool)`

 SetAuthorKeyIdNil sets the value for AuthorKeyId to be an explicit nil

### UnsetAuthorKeyId
`func (o *PromptVersionMade) UnsetAuthorKeyId()`

UnsetAuthorKeyId ensures that no value is present for AuthorKeyId, not even an explicit nil
### GetCreatedAt

`func (o *PromptVersionMade) GetCreatedAt() time.Time`

GetCreatedAt returns the CreatedAt field if non-nil, zero value otherwise.

### GetCreatedAtOk

`func (o *PromptVersionMade) GetCreatedAtOk() (*time.Time, bool)`

GetCreatedAtOk returns a tuple with the CreatedAt field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetCreatedAt

`func (o *PromptVersionMade) SetCreatedAt(v time.Time)`

SetCreatedAt sets CreatedAt field to given value.


### GetMade

`func (o *PromptVersionMade) GetMade() bool`

GetMade returns the Made field if non-nil, zero value otherwise.

### GetMadeOk

`func (o *PromptVersionMade) GetMadeOk() (*bool, bool)`

GetMadeOk returns a tuple with the Made field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetMade

`func (o *PromptVersionMade) SetMade(v bool)`

SetMade sets Made field to given value.



[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


