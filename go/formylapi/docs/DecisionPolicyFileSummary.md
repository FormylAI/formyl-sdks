# DecisionPolicyFileSummary

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Role** | [**DecisionPolicyFileRole**](DecisionPolicyFileRole.md) |  | 
**Path** | **string** |  | 
**Commit** | **NullableString** |  | 
**Sha256** | **NullableString** |  | 
**Error** | **NullableString** |  | 

## Methods

### NewDecisionPolicyFileSummary

`func NewDecisionPolicyFileSummary(role DecisionPolicyFileRole, path string, commit NullableString, sha256 NullableString, error_ NullableString, ) *DecisionPolicyFileSummary`

NewDecisionPolicyFileSummary instantiates a new DecisionPolicyFileSummary object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewDecisionPolicyFileSummaryWithDefaults

`func NewDecisionPolicyFileSummaryWithDefaults() *DecisionPolicyFileSummary`

NewDecisionPolicyFileSummaryWithDefaults instantiates a new DecisionPolicyFileSummary object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetRole

`func (o *DecisionPolicyFileSummary) GetRole() DecisionPolicyFileRole`

GetRole returns the Role field if non-nil, zero value otherwise.

### GetRoleOk

`func (o *DecisionPolicyFileSummary) GetRoleOk() (*DecisionPolicyFileRole, bool)`

GetRoleOk returns a tuple with the Role field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetRole

`func (o *DecisionPolicyFileSummary) SetRole(v DecisionPolicyFileRole)`

SetRole sets Role field to given value.


### GetPath

`func (o *DecisionPolicyFileSummary) GetPath() string`

GetPath returns the Path field if non-nil, zero value otherwise.

### GetPathOk

`func (o *DecisionPolicyFileSummary) GetPathOk() (*string, bool)`

GetPathOk returns a tuple with the Path field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetPath

`func (o *DecisionPolicyFileSummary) SetPath(v string)`

SetPath sets Path field to given value.


### GetCommit

`func (o *DecisionPolicyFileSummary) GetCommit() string`

GetCommit returns the Commit field if non-nil, zero value otherwise.

### GetCommitOk

`func (o *DecisionPolicyFileSummary) GetCommitOk() (*string, bool)`

GetCommitOk returns a tuple with the Commit field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetCommit

`func (o *DecisionPolicyFileSummary) SetCommit(v string)`

SetCommit sets Commit field to given value.


### SetCommitNil

`func (o *DecisionPolicyFileSummary) SetCommitNil(b bool)`

 SetCommitNil sets the value for Commit to be an explicit nil

### UnsetCommit
`func (o *DecisionPolicyFileSummary) UnsetCommit()`

UnsetCommit ensures that no value is present for Commit, not even an explicit nil
### GetSha256

`func (o *DecisionPolicyFileSummary) GetSha256() string`

GetSha256 returns the Sha256 field if non-nil, zero value otherwise.

### GetSha256Ok

`func (o *DecisionPolicyFileSummary) GetSha256Ok() (*string, bool)`

GetSha256Ok returns a tuple with the Sha256 field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetSha256

`func (o *DecisionPolicyFileSummary) SetSha256(v string)`

SetSha256 sets Sha256 field to given value.


### SetSha256Nil

`func (o *DecisionPolicyFileSummary) SetSha256Nil(b bool)`

 SetSha256Nil sets the value for Sha256 to be an explicit nil

### UnsetSha256
`func (o *DecisionPolicyFileSummary) UnsetSha256()`

UnsetSha256 ensures that no value is present for Sha256, not even an explicit nil
### GetError

`func (o *DecisionPolicyFileSummary) GetError() string`

GetError returns the Error field if non-nil, zero value otherwise.

### GetErrorOk

`func (o *DecisionPolicyFileSummary) GetErrorOk() (*string, bool)`

GetErrorOk returns a tuple with the Error field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetError

`func (o *DecisionPolicyFileSummary) SetError(v string)`

SetError sets Error field to given value.


### SetErrorNil

`func (o *DecisionPolicyFileSummary) SetErrorNil(b bool)`

 SetErrorNil sets the value for Error to be an explicit nil

### UnsetError
`func (o *DecisionPolicyFileSummary) UnsetError()`

UnsetError ensures that no value is present for Error, not even an explicit nil

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


