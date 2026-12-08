# PromptVersionInput

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Kind** | **string** |  | 
**Text** | Pointer to **string** |  | [optional] 
**Messages** | Pointer to [**[]PromptMessage**](PromptMessage.md) |  | [optional] 
**Model** | [**PromptModel**](PromptModel.md) |  | 
**Note** | Pointer to **NullableString** | What changed, for people; no part of the version&#39;s identity. | [optional] 

## Methods

### NewPromptVersionInput

`func NewPromptVersionInput(kind string, model PromptModel, ) *PromptVersionInput`

NewPromptVersionInput instantiates a new PromptVersionInput object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewPromptVersionInputWithDefaults

`func NewPromptVersionInputWithDefaults() *PromptVersionInput`

NewPromptVersionInputWithDefaults instantiates a new PromptVersionInput object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetKind

`func (o *PromptVersionInput) GetKind() string`

GetKind returns the Kind field if non-nil, zero value otherwise.

### GetKindOk

`func (o *PromptVersionInput) GetKindOk() (*string, bool)`

GetKindOk returns a tuple with the Kind field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetKind

`func (o *PromptVersionInput) SetKind(v string)`

SetKind sets Kind field to given value.


### GetText

`func (o *PromptVersionInput) GetText() string`

GetText returns the Text field if non-nil, zero value otherwise.

### GetTextOk

`func (o *PromptVersionInput) GetTextOk() (*string, bool)`

GetTextOk returns a tuple with the Text field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetText

`func (o *PromptVersionInput) SetText(v string)`

SetText sets Text field to given value.

### HasText

`func (o *PromptVersionInput) HasText() bool`

HasText returns a boolean if a field has been set.

### GetMessages

`func (o *PromptVersionInput) GetMessages() []PromptMessage`

GetMessages returns the Messages field if non-nil, zero value otherwise.

### GetMessagesOk

`func (o *PromptVersionInput) GetMessagesOk() (*[]PromptMessage, bool)`

GetMessagesOk returns a tuple with the Messages field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetMessages

`func (o *PromptVersionInput) SetMessages(v []PromptMessage)`

SetMessages sets Messages field to given value.

### HasMessages

`func (o *PromptVersionInput) HasMessages() bool`

HasMessages returns a boolean if a field has been set.

### GetModel

`func (o *PromptVersionInput) GetModel() PromptModel`

GetModel returns the Model field if non-nil, zero value otherwise.

### GetModelOk

`func (o *PromptVersionInput) GetModelOk() (*PromptModel, bool)`

GetModelOk returns a tuple with the Model field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetModel

`func (o *PromptVersionInput) SetModel(v PromptModel)`

SetModel sets Model field to given value.


### GetNote

`func (o *PromptVersionInput) GetNote() string`

GetNote returns the Note field if non-nil, zero value otherwise.

### GetNoteOk

`func (o *PromptVersionInput) GetNoteOk() (*string, bool)`

GetNoteOk returns a tuple with the Note field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetNote

`func (o *PromptVersionInput) SetNote(v string)`

SetNote sets Note field to given value.

### HasNote

`func (o *PromptVersionInput) HasNote() bool`

HasNote returns a boolean if a field has been set.

### SetNoteNil

`func (o *PromptVersionInput) SetNoteNil(b bool)`

 SetNoteNil sets the value for Note to be an explicit nil

### UnsetNote
`func (o *PromptVersionInput) UnsetNote()`

UnsetNote ensures that no value is present for Note, not even an explicit nil

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


