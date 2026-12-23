# DecisionPolicyFile

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Role** | [**DecisionPolicyFileRole**](DecisionPolicyFileRole.md) |  | 
**Path** | **string** | The file&#39;s path in the repository. | 
**Commit** | **NullableString** | The commit it was read at, when known. | 
**Sha256** | **NullableString** | The SHA-256 of its text (one leading byte order mark dropped, CRLF read as LF), lowercase hex; null when it couldn&#39;t be read. | 
**Text** | **NullableString** | The file&#39;s text, at most 65,536 bytes of UTF-8 (else 400); null when it couldn&#39;t be read, or the client was asked to leave it out (its SHA-256 kept). | 
**Error** | **NullableString** | Why it couldn&#39;t be read; null when it was. | 

## Methods

### NewDecisionPolicyFile

`func NewDecisionPolicyFile(role DecisionPolicyFileRole, path string, commit NullableString, sha256 NullableString, text NullableString, error_ NullableString, ) *DecisionPolicyFile`

NewDecisionPolicyFile instantiates a new DecisionPolicyFile object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewDecisionPolicyFileWithDefaults

`func NewDecisionPolicyFileWithDefaults() *DecisionPolicyFile`

NewDecisionPolicyFileWithDefaults instantiates a new DecisionPolicyFile object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetRole

`func (o *DecisionPolicyFile) GetRole() DecisionPolicyFileRole`

GetRole returns the Role field if non-nil, zero value otherwise.

### GetRoleOk

`func (o *DecisionPolicyFile) GetRoleOk() (*DecisionPolicyFileRole, bool)`

GetRoleOk returns a tuple with the Role field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetRole

`func (o *DecisionPolicyFile) SetRole(v DecisionPolicyFileRole)`

SetRole sets Role field to given value.


### GetPath

`func (o *DecisionPolicyFile) GetPath() string`

GetPath returns the Path field if non-nil, zero value otherwise.

### GetPathOk

`func (o *DecisionPolicyFile) GetPathOk() (*string, bool)`

GetPathOk returns a tuple with the Path field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetPath

`func (o *DecisionPolicyFile) SetPath(v string)`

SetPath sets Path field to given value.


### GetCommit

`func (o *DecisionPolicyFile) GetCommit() string`

GetCommit returns the Commit field if non-nil, zero value otherwise.

### GetCommitOk

`func (o *DecisionPolicyFile) GetCommitOk() (*string, bool)`

GetCommitOk returns a tuple with the Commit field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetCommit

`func (o *DecisionPolicyFile) SetCommit(v string)`

SetCommit sets Commit field to given value.


### SetCommitNil

`func (o *DecisionPolicyFile) SetCommitNil(b bool)`

 SetCommitNil sets the value for Commit to be an explicit nil

### UnsetCommit
`func (o *DecisionPolicyFile) UnsetCommit()`

UnsetCommit ensures that no value is present for Commit, not even an explicit nil
### GetSha256

`func (o *DecisionPolicyFile) GetSha256() string`

GetSha256 returns the Sha256 field if non-nil, zero value otherwise.

### GetSha256Ok

`func (o *DecisionPolicyFile) GetSha256Ok() (*string, bool)`

GetSha256Ok returns a tuple with the Sha256 field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetSha256

`func (o *DecisionPolicyFile) SetSha256(v string)`

SetSha256 sets Sha256 field to given value.


### SetSha256Nil

`func (o *DecisionPolicyFile) SetSha256Nil(b bool)`

 SetSha256Nil sets the value for Sha256 to be an explicit nil

### UnsetSha256
`func (o *DecisionPolicyFile) UnsetSha256()`

UnsetSha256 ensures that no value is present for Sha256, not even an explicit nil
### GetText

`func (o *DecisionPolicyFile) GetText() string`

GetText returns the Text field if non-nil, zero value otherwise.

### GetTextOk

`func (o *DecisionPolicyFile) GetTextOk() (*string, bool)`

GetTextOk returns a tuple with the Text field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetText

`func (o *DecisionPolicyFile) SetText(v string)`

SetText sets Text field to given value.


### SetTextNil

`func (o *DecisionPolicyFile) SetTextNil(b bool)`

 SetTextNil sets the value for Text to be an explicit nil

### UnsetText
`func (o *DecisionPolicyFile) UnsetText()`

UnsetText ensures that no value is present for Text, not even an explicit nil
### GetError

`func (o *DecisionPolicyFile) GetError() string`

GetError returns the Error field if non-nil, zero value otherwise.

### GetErrorOk

`func (o *DecisionPolicyFile) GetErrorOk() (*string, bool)`

GetErrorOk returns a tuple with the Error field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetError

`func (o *DecisionPolicyFile) SetError(v string)`

SetError sets Error field to given value.


### SetErrorNil

`func (o *DecisionPolicyFile) SetErrorNil(b bool)`

 SetErrorNil sets the value for Error to be an explicit nil

### UnsetError
`func (o *DecisionPolicyFile) UnsetError()`

UnsetError ensures that no value is present for Error, not even an explicit nil

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


