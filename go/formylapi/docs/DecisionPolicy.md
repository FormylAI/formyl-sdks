# DecisionPolicy

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Sha256** | **NullableString** | The SHA-256 of the policy as applied (&#x60;parsed&#x60;), or of its error, lowercase hex; null with no policy file. | 
**Parsed** | **map[string]interface{}** | The policy as applied, parsed (in the GitHub Action, the base commit&#39;s limits and mode with the pull request&#39;s exceptions); null with no policy file, or an error. | 
**Error** | **map[string]interface{}** | The policy file&#39;s error (&#x60;message&#x60;, &#x60;path&#x60;, &#x60;line&#x60;); null when it had none. | 
**Files** | [**[]DecisionPolicyFile**](DecisionPolicyFile.md) |  | 

## Methods

### NewDecisionPolicy

`func NewDecisionPolicy(sha256 NullableString, parsed map[string]interface{}, error_ map[string]interface{}, files []DecisionPolicyFile, ) *DecisionPolicy`

NewDecisionPolicy instantiates a new DecisionPolicy object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewDecisionPolicyWithDefaults

`func NewDecisionPolicyWithDefaults() *DecisionPolicy`

NewDecisionPolicyWithDefaults instantiates a new DecisionPolicy object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetSha256

`func (o *DecisionPolicy) GetSha256() string`

GetSha256 returns the Sha256 field if non-nil, zero value otherwise.

### GetSha256Ok

`func (o *DecisionPolicy) GetSha256Ok() (*string, bool)`

GetSha256Ok returns a tuple with the Sha256 field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetSha256

`func (o *DecisionPolicy) SetSha256(v string)`

SetSha256 sets Sha256 field to given value.


### SetSha256Nil

`func (o *DecisionPolicy) SetSha256Nil(b bool)`

 SetSha256Nil sets the value for Sha256 to be an explicit nil

### UnsetSha256
`func (o *DecisionPolicy) UnsetSha256()`

UnsetSha256 ensures that no value is present for Sha256, not even an explicit nil
### GetParsed

`func (o *DecisionPolicy) GetParsed() map[string]interface{}`

GetParsed returns the Parsed field if non-nil, zero value otherwise.

### GetParsedOk

`func (o *DecisionPolicy) GetParsedOk() (*map[string]interface{}, bool)`

GetParsedOk returns a tuple with the Parsed field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetParsed

`func (o *DecisionPolicy) SetParsed(v map[string]interface{})`

SetParsed sets Parsed field to given value.


### SetParsedNil

`func (o *DecisionPolicy) SetParsedNil(b bool)`

 SetParsedNil sets the value for Parsed to be an explicit nil

### UnsetParsed
`func (o *DecisionPolicy) UnsetParsed()`

UnsetParsed ensures that no value is present for Parsed, not even an explicit nil
### GetError

`func (o *DecisionPolicy) GetError() map[string]interface{}`

GetError returns the Error field if non-nil, zero value otherwise.

### GetErrorOk

`func (o *DecisionPolicy) GetErrorOk() (*map[string]interface{}, bool)`

GetErrorOk returns a tuple with the Error field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetError

`func (o *DecisionPolicy) SetError(v map[string]interface{})`

SetError sets Error field to given value.


### SetErrorNil

`func (o *DecisionPolicy) SetErrorNil(b bool)`

 SetErrorNil sets the value for Error to be an explicit nil

### UnsetError
`func (o *DecisionPolicy) UnsetError()`

UnsetError ensures that no value is present for Error, not even an explicit nil
### GetFiles

`func (o *DecisionPolicy) GetFiles() []DecisionPolicyFile`

GetFiles returns the Files field if non-nil, zero value otherwise.

### GetFilesOk

`func (o *DecisionPolicy) GetFilesOk() (*[]DecisionPolicyFile, bool)`

GetFilesOk returns a tuple with the Files field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetFiles

`func (o *DecisionPolicy) SetFiles(v []DecisionPolicyFile)`

SetFiles sets Files field to given value.



[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


