# CaseSideTrialsInnerScoresInner

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**JudgeTrial** | **int64** |  | 
**Value** | [**NullableScoreValue**](ScoreValue.md) |  | 
**Reason** | **NullableString** |  | 
**Error** | **NullableString** | Why a check could not score it; then &#x60;value&#x60; is null. | 

## Methods

### NewCaseSideTrialsInnerScoresInner

`func NewCaseSideTrialsInnerScoresInner(judgeTrial int64, value NullableScoreValue, reason NullableString, error_ NullableString, ) *CaseSideTrialsInnerScoresInner`

NewCaseSideTrialsInnerScoresInner instantiates a new CaseSideTrialsInnerScoresInner object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewCaseSideTrialsInnerScoresInnerWithDefaults

`func NewCaseSideTrialsInnerScoresInnerWithDefaults() *CaseSideTrialsInnerScoresInner`

NewCaseSideTrialsInnerScoresInnerWithDefaults instantiates a new CaseSideTrialsInnerScoresInner object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetJudgeTrial

`func (o *CaseSideTrialsInnerScoresInner) GetJudgeTrial() int64`

GetJudgeTrial returns the JudgeTrial field if non-nil, zero value otherwise.

### GetJudgeTrialOk

`func (o *CaseSideTrialsInnerScoresInner) GetJudgeTrialOk() (*int64, bool)`

GetJudgeTrialOk returns a tuple with the JudgeTrial field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetJudgeTrial

`func (o *CaseSideTrialsInnerScoresInner) SetJudgeTrial(v int64)`

SetJudgeTrial sets JudgeTrial field to given value.


### GetValue

`func (o *CaseSideTrialsInnerScoresInner) GetValue() ScoreValue`

GetValue returns the Value field if non-nil, zero value otherwise.

### GetValueOk

`func (o *CaseSideTrialsInnerScoresInner) GetValueOk() (*ScoreValue, bool)`

GetValueOk returns a tuple with the Value field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetValue

`func (o *CaseSideTrialsInnerScoresInner) SetValue(v ScoreValue)`

SetValue sets Value field to given value.


### SetValueNil

`func (o *CaseSideTrialsInnerScoresInner) SetValueNil(b bool)`

 SetValueNil sets the value for Value to be an explicit nil

### UnsetValue
`func (o *CaseSideTrialsInnerScoresInner) UnsetValue()`

UnsetValue ensures that no value is present for Value, not even an explicit nil
### GetReason

`func (o *CaseSideTrialsInnerScoresInner) GetReason() string`

GetReason returns the Reason field if non-nil, zero value otherwise.

### GetReasonOk

`func (o *CaseSideTrialsInnerScoresInner) GetReasonOk() (*string, bool)`

GetReasonOk returns a tuple with the Reason field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetReason

`func (o *CaseSideTrialsInnerScoresInner) SetReason(v string)`

SetReason sets Reason field to given value.


### SetReasonNil

`func (o *CaseSideTrialsInnerScoresInner) SetReasonNil(b bool)`

 SetReasonNil sets the value for Reason to be an explicit nil

### UnsetReason
`func (o *CaseSideTrialsInnerScoresInner) UnsetReason()`

UnsetReason ensures that no value is present for Reason, not even an explicit nil
### GetError

`func (o *CaseSideTrialsInnerScoresInner) GetError() string`

GetError returns the Error field if non-nil, zero value otherwise.

### GetErrorOk

`func (o *CaseSideTrialsInnerScoresInner) GetErrorOk() (*string, bool)`

GetErrorOk returns a tuple with the Error field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetError

`func (o *CaseSideTrialsInnerScoresInner) SetError(v string)`

SetError sets Error field to given value.


### SetErrorNil

`func (o *CaseSideTrialsInnerScoresInner) SetErrorNil(b bool)`

 SetErrorNil sets the value for Error to be an explicit nil

### UnsetError
`func (o *CaseSideTrialsInnerScoresInner) UnsetError()`

UnsetError ensures that no value is present for Error, not even an explicit nil

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


