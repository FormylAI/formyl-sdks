# PromptFetched

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Id** | **string** | The version&#39;s ID; the ETag is it, quoted. | 
**Name** | **string** |  | 
**Version** | **int64** |  | 
**Label** | **NullableString** |  | 
**Kind** | **string** |  | 
**Text** | Pointer to **string** |  | [optional] 
**Messages** | Pointer to [**[]PromptMessage**](PromptMessage.md) |  | [optional] 
**Variables** | **[]string** | The variables in the content, each once, in the order they first appear. | 
**Model** | [**PromptModel**](PromptModel.md) |  | 
**CreatedAt** | **time.Time** |  | 

## Methods

### NewPromptFetched

`func NewPromptFetched(id string, name string, version int64, label NullableString, kind string, variables []string, model PromptModel, createdAt time.Time, ) *PromptFetched`

NewPromptFetched instantiates a new PromptFetched object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewPromptFetchedWithDefaults

`func NewPromptFetchedWithDefaults() *PromptFetched`

NewPromptFetchedWithDefaults instantiates a new PromptFetched object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetId

`func (o *PromptFetched) GetId() string`

GetId returns the Id field if non-nil, zero value otherwise.

### GetIdOk

`func (o *PromptFetched) GetIdOk() (*string, bool)`

GetIdOk returns a tuple with the Id field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetId

`func (o *PromptFetched) SetId(v string)`

SetId sets Id field to given value.


### GetName

`func (o *PromptFetched) GetName() string`

GetName returns the Name field if non-nil, zero value otherwise.

### GetNameOk

`func (o *PromptFetched) GetNameOk() (*string, bool)`

GetNameOk returns a tuple with the Name field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetName

`func (o *PromptFetched) SetName(v string)`

SetName sets Name field to given value.


### GetVersion

`func (o *PromptFetched) GetVersion() int64`

GetVersion returns the Version field if non-nil, zero value otherwise.

### GetVersionOk

`func (o *PromptFetched) GetVersionOk() (*int64, bool)`

GetVersionOk returns a tuple with the Version field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetVersion

`func (o *PromptFetched) SetVersion(v int64)`

SetVersion sets Version field to given value.


### GetLabel

`func (o *PromptFetched) GetLabel() string`

GetLabel returns the Label field if non-nil, zero value otherwise.

### GetLabelOk

`func (o *PromptFetched) GetLabelOk() (*string, bool)`

GetLabelOk returns a tuple with the Label field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetLabel

`func (o *PromptFetched) SetLabel(v string)`

SetLabel sets Label field to given value.


### SetLabelNil

`func (o *PromptFetched) SetLabelNil(b bool)`

 SetLabelNil sets the value for Label to be an explicit nil

### UnsetLabel
`func (o *PromptFetched) UnsetLabel()`

UnsetLabel ensures that no value is present for Label, not even an explicit nil
### GetKind

`func (o *PromptFetched) GetKind() string`

GetKind returns the Kind field if non-nil, zero value otherwise.

### GetKindOk

`func (o *PromptFetched) GetKindOk() (*string, bool)`

GetKindOk returns a tuple with the Kind field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetKind

`func (o *PromptFetched) SetKind(v string)`

SetKind sets Kind field to given value.


### GetText

`func (o *PromptFetched) GetText() string`

GetText returns the Text field if non-nil, zero value otherwise.

### GetTextOk

`func (o *PromptFetched) GetTextOk() (*string, bool)`

GetTextOk returns a tuple with the Text field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetText

`func (o *PromptFetched) SetText(v string)`

SetText sets Text field to given value.

### HasText

`func (o *PromptFetched) HasText() bool`

HasText returns a boolean if a field has been set.

### GetMessages

`func (o *PromptFetched) GetMessages() []PromptMessage`

GetMessages returns the Messages field if non-nil, zero value otherwise.

### GetMessagesOk

`func (o *PromptFetched) GetMessagesOk() (*[]PromptMessage, bool)`

GetMessagesOk returns a tuple with the Messages field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetMessages

`func (o *PromptFetched) SetMessages(v []PromptMessage)`

SetMessages sets Messages field to given value.

### HasMessages

`func (o *PromptFetched) HasMessages() bool`

HasMessages returns a boolean if a field has been set.

### GetVariables

`func (o *PromptFetched) GetVariables() []string`

GetVariables returns the Variables field if non-nil, zero value otherwise.

### GetVariablesOk

`func (o *PromptFetched) GetVariablesOk() (*[]string, bool)`

GetVariablesOk returns a tuple with the Variables field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetVariables

`func (o *PromptFetched) SetVariables(v []string)`

SetVariables sets Variables field to given value.


### GetModel

`func (o *PromptFetched) GetModel() PromptModel`

GetModel returns the Model field if non-nil, zero value otherwise.

### GetModelOk

`func (o *PromptFetched) GetModelOk() (*PromptModel, bool)`

GetModelOk returns a tuple with the Model field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetModel

`func (o *PromptFetched) SetModel(v PromptModel)`

SetModel sets Model field to given value.


### GetCreatedAt

`func (o *PromptFetched) GetCreatedAt() time.Time`

GetCreatedAt returns the CreatedAt field if non-nil, zero value otherwise.

### GetCreatedAtOk

`func (o *PromptFetched) GetCreatedAtOk() (*time.Time, bool)`

GetCreatedAtOk returns a tuple with the CreatedAt field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetCreatedAt

`func (o *PromptFetched) SetCreatedAt(v time.Time)`

SetCreatedAt sets CreatedAt field to given value.



[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


