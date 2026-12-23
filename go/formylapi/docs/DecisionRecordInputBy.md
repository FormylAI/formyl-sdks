# DecisionRecordInputBy

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Kind** | **string** |  | 
**Login** | **string** | The GitHub login that added the label, as sent. | 
**Path** | **string** | The policy file&#39;s path. | 
**Line** | **NullableInt64** | The exception&#39;s line in the file, when known. | 

## Methods

### NewDecisionRecordInputBy

`func NewDecisionRecordInputBy(kind string, login string, path string, line NullableInt64, ) *DecisionRecordInputBy`

NewDecisionRecordInputBy instantiates a new DecisionRecordInputBy object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewDecisionRecordInputByWithDefaults

`func NewDecisionRecordInputByWithDefaults() *DecisionRecordInputBy`

NewDecisionRecordInputByWithDefaults instantiates a new DecisionRecordInputBy object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetKind

`func (o *DecisionRecordInputBy) GetKind() string`

GetKind returns the Kind field if non-nil, zero value otherwise.

### GetKindOk

`func (o *DecisionRecordInputBy) GetKindOk() (*string, bool)`

GetKindOk returns a tuple with the Kind field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetKind

`func (o *DecisionRecordInputBy) SetKind(v string)`

SetKind sets Kind field to given value.


### GetLogin

`func (o *DecisionRecordInputBy) GetLogin() string`

GetLogin returns the Login field if non-nil, zero value otherwise.

### GetLoginOk

`func (o *DecisionRecordInputBy) GetLoginOk() (*string, bool)`

GetLoginOk returns a tuple with the Login field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetLogin

`func (o *DecisionRecordInputBy) SetLogin(v string)`

SetLogin sets Login field to given value.


### GetPath

`func (o *DecisionRecordInputBy) GetPath() string`

GetPath returns the Path field if non-nil, zero value otherwise.

### GetPathOk

`func (o *DecisionRecordInputBy) GetPathOk() (*string, bool)`

GetPathOk returns a tuple with the Path field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetPath

`func (o *DecisionRecordInputBy) SetPath(v string)`

SetPath sets Path field to given value.


### GetLine

`func (o *DecisionRecordInputBy) GetLine() int64`

GetLine returns the Line field if non-nil, zero value otherwise.

### GetLineOk

`func (o *DecisionRecordInputBy) GetLineOk() (*int64, bool)`

GetLineOk returns a tuple with the Line field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetLine

`func (o *DecisionRecordInputBy) SetLine(v int64)`

SetLine sets Line field to given value.


### SetLineNil

`func (o *DecisionRecordInputBy) SetLineNil(b bool)`

 SetLineNil sets the value for Line to be an explicit nil

### UnsetLine
`func (o *DecisionRecordInputBy) UnsetLine()`

UnsetLine ensures that no value is present for Line, not even an explicit nil

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


