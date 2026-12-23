# DecisionPolicySummary

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Sha256** | **NullableString** |  | 
**Parsed** | **map[string]interface{}** |  | 
**Error** | **map[string]interface{}** |  | 
**Files** | [**[]DecisionPolicyFileSummary**](DecisionPolicyFileSummary.md) |  | 

## Methods

### NewDecisionPolicySummary

`func NewDecisionPolicySummary(sha256 NullableString, parsed map[string]interface{}, error_ map[string]interface{}, files []DecisionPolicyFileSummary, ) *DecisionPolicySummary`

NewDecisionPolicySummary instantiates a new DecisionPolicySummary object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewDecisionPolicySummaryWithDefaults

`func NewDecisionPolicySummaryWithDefaults() *DecisionPolicySummary`

NewDecisionPolicySummaryWithDefaults instantiates a new DecisionPolicySummary object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetSha256

`func (o *DecisionPolicySummary) GetSha256() string`

GetSha256 returns the Sha256 field if non-nil, zero value otherwise.

### GetSha256Ok

`func (o *DecisionPolicySummary) GetSha256Ok() (*string, bool)`

GetSha256Ok returns a tuple with the Sha256 field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetSha256

`func (o *DecisionPolicySummary) SetSha256(v string)`

SetSha256 sets Sha256 field to given value.


### SetSha256Nil

`func (o *DecisionPolicySummary) SetSha256Nil(b bool)`

 SetSha256Nil sets the value for Sha256 to be an explicit nil

### UnsetSha256
`func (o *DecisionPolicySummary) UnsetSha256()`

UnsetSha256 ensures that no value is present for Sha256, not even an explicit nil
### GetParsed

`func (o *DecisionPolicySummary) GetParsed() map[string]interface{}`

GetParsed returns the Parsed field if non-nil, zero value otherwise.

### GetParsedOk

`func (o *DecisionPolicySummary) GetParsedOk() (*map[string]interface{}, bool)`

GetParsedOk returns a tuple with the Parsed field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetParsed

`func (o *DecisionPolicySummary) SetParsed(v map[string]interface{})`

SetParsed sets Parsed field to given value.


### SetParsedNil

`func (o *DecisionPolicySummary) SetParsedNil(b bool)`

 SetParsedNil sets the value for Parsed to be an explicit nil

### UnsetParsed
`func (o *DecisionPolicySummary) UnsetParsed()`

UnsetParsed ensures that no value is present for Parsed, not even an explicit nil
### GetError

`func (o *DecisionPolicySummary) GetError() map[string]interface{}`

GetError returns the Error field if non-nil, zero value otherwise.

### GetErrorOk

`func (o *DecisionPolicySummary) GetErrorOk() (*map[string]interface{}, bool)`

GetErrorOk returns a tuple with the Error field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetError

`func (o *DecisionPolicySummary) SetError(v map[string]interface{})`

SetError sets Error field to given value.


### SetErrorNil

`func (o *DecisionPolicySummary) SetErrorNil(b bool)`

 SetErrorNil sets the value for Error to be an explicit nil

### UnsetError
`func (o *DecisionPolicySummary) UnsetError()`

UnsetError ensures that no value is present for Error, not even an explicit nil
### GetFiles

`func (o *DecisionPolicySummary) GetFiles() []DecisionPolicyFileSummary`

GetFiles returns the Files field if non-nil, zero value otherwise.

### GetFilesOk

`func (o *DecisionPolicySummary) GetFilesOk() (*[]DecisionPolicyFileSummary, bool)`

GetFilesOk returns a tuple with the Files field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetFiles

`func (o *DecisionPolicySummary) SetFiles(v []DecisionPolicyFileSummary)`

SetFiles sets Files field to given value.



[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


