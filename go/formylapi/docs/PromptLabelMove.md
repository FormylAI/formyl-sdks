# PromptLabelMove

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Label** | **string** |  | 
**FromVersion** | **NullableInt64** |  | 
**ToVersion** | **NullableInt64** |  | 
**MemberId** | **NullableString** |  | 
**KeyId** | **NullableString** |  | 
**At** | **time.Time** |  | 

## Methods

### NewPromptLabelMove

`func NewPromptLabelMove(label string, fromVersion NullableInt64, toVersion NullableInt64, memberId NullableString, keyId NullableString, at time.Time, ) *PromptLabelMove`

NewPromptLabelMove instantiates a new PromptLabelMove object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewPromptLabelMoveWithDefaults

`func NewPromptLabelMoveWithDefaults() *PromptLabelMove`

NewPromptLabelMoveWithDefaults instantiates a new PromptLabelMove object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetLabel

`func (o *PromptLabelMove) GetLabel() string`

GetLabel returns the Label field if non-nil, zero value otherwise.

### GetLabelOk

`func (o *PromptLabelMove) GetLabelOk() (*string, bool)`

GetLabelOk returns a tuple with the Label field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetLabel

`func (o *PromptLabelMove) SetLabel(v string)`

SetLabel sets Label field to given value.


### GetFromVersion

`func (o *PromptLabelMove) GetFromVersion() int64`

GetFromVersion returns the FromVersion field if non-nil, zero value otherwise.

### GetFromVersionOk

`func (o *PromptLabelMove) GetFromVersionOk() (*int64, bool)`

GetFromVersionOk returns a tuple with the FromVersion field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetFromVersion

`func (o *PromptLabelMove) SetFromVersion(v int64)`

SetFromVersion sets FromVersion field to given value.


### SetFromVersionNil

`func (o *PromptLabelMove) SetFromVersionNil(b bool)`

 SetFromVersionNil sets the value for FromVersion to be an explicit nil

### UnsetFromVersion
`func (o *PromptLabelMove) UnsetFromVersion()`

UnsetFromVersion ensures that no value is present for FromVersion, not even an explicit nil
### GetToVersion

`func (o *PromptLabelMove) GetToVersion() int64`

GetToVersion returns the ToVersion field if non-nil, zero value otherwise.

### GetToVersionOk

`func (o *PromptLabelMove) GetToVersionOk() (*int64, bool)`

GetToVersionOk returns a tuple with the ToVersion field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetToVersion

`func (o *PromptLabelMove) SetToVersion(v int64)`

SetToVersion sets ToVersion field to given value.


### SetToVersionNil

`func (o *PromptLabelMove) SetToVersionNil(b bool)`

 SetToVersionNil sets the value for ToVersion to be an explicit nil

### UnsetToVersion
`func (o *PromptLabelMove) UnsetToVersion()`

UnsetToVersion ensures that no value is present for ToVersion, not even an explicit nil
### GetMemberId

`func (o *PromptLabelMove) GetMemberId() string`

GetMemberId returns the MemberId field if non-nil, zero value otherwise.

### GetMemberIdOk

`func (o *PromptLabelMove) GetMemberIdOk() (*string, bool)`

GetMemberIdOk returns a tuple with the MemberId field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetMemberId

`func (o *PromptLabelMove) SetMemberId(v string)`

SetMemberId sets MemberId field to given value.


### SetMemberIdNil

`func (o *PromptLabelMove) SetMemberIdNil(b bool)`

 SetMemberIdNil sets the value for MemberId to be an explicit nil

### UnsetMemberId
`func (o *PromptLabelMove) UnsetMemberId()`

UnsetMemberId ensures that no value is present for MemberId, not even an explicit nil
### GetKeyId

`func (o *PromptLabelMove) GetKeyId() string`

GetKeyId returns the KeyId field if non-nil, zero value otherwise.

### GetKeyIdOk

`func (o *PromptLabelMove) GetKeyIdOk() (*string, bool)`

GetKeyIdOk returns a tuple with the KeyId field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetKeyId

`func (o *PromptLabelMove) SetKeyId(v string)`

SetKeyId sets KeyId field to given value.


### SetKeyIdNil

`func (o *PromptLabelMove) SetKeyIdNil(b bool)`

 SetKeyIdNil sets the value for KeyId to be an explicit nil

### UnsetKeyId
`func (o *PromptLabelMove) UnsetKeyId()`

UnsetKeyId ensures that no value is present for KeyId, not even an explicit nil
### GetAt

`func (o *PromptLabelMove) GetAt() time.Time`

GetAt returns the At field if non-nil, zero value otherwise.

### GetAtOk

`func (o *PromptLabelMove) GetAtOk() (*time.Time, bool)`

GetAtOk returns a tuple with the At field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetAt

`func (o *PromptLabelMove) SetAt(v time.Time)`

SetAt sets At field to given value.



[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


