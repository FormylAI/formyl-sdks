# CaseSideTrialsInner

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Trial** | **int64** |  | 
**Status** | **string** |  | 
**Outcome** | **interface{}** | What the agent answered: any JSON value, or null. | 
**Error** | **NullableString** | The agent&#39;s error, with status &#x60;error&#x60;. | 
**TraceId** | Pointer to **NullableString** | 1.15.0. The trial&#39;s trace, as &#x60;listOutputs&#x60;&#39; &#x60;traceId&#x60;: null until it is resolved, or once that trace is deleted. Always answered by 1.15.0; absent from an older api. | [optional] 
**Scores** | [**[]CaseSideTrialsInnerScoresInner**](CaseSideTrialsInnerScoresInner.md) | The scorer&#39;s scores of this trial, by judge trial; none when it was never scored. | 

## Methods

### NewCaseSideTrialsInner

`func NewCaseSideTrialsInner(trial int64, status string, outcome interface{}, error_ NullableString, scores []CaseSideTrialsInnerScoresInner, ) *CaseSideTrialsInner`

NewCaseSideTrialsInner instantiates a new CaseSideTrialsInner object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewCaseSideTrialsInnerWithDefaults

`func NewCaseSideTrialsInnerWithDefaults() *CaseSideTrialsInner`

NewCaseSideTrialsInnerWithDefaults instantiates a new CaseSideTrialsInner object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetTrial

`func (o *CaseSideTrialsInner) GetTrial() int64`

GetTrial returns the Trial field if non-nil, zero value otherwise.

### GetTrialOk

`func (o *CaseSideTrialsInner) GetTrialOk() (*int64, bool)`

GetTrialOk returns a tuple with the Trial field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetTrial

`func (o *CaseSideTrialsInner) SetTrial(v int64)`

SetTrial sets Trial field to given value.


### GetStatus

`func (o *CaseSideTrialsInner) GetStatus() string`

GetStatus returns the Status field if non-nil, zero value otherwise.

### GetStatusOk

`func (o *CaseSideTrialsInner) GetStatusOk() (*string, bool)`

GetStatusOk returns a tuple with the Status field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetStatus

`func (o *CaseSideTrialsInner) SetStatus(v string)`

SetStatus sets Status field to given value.


### GetOutcome

`func (o *CaseSideTrialsInner) GetOutcome() interface{}`

GetOutcome returns the Outcome field if non-nil, zero value otherwise.

### GetOutcomeOk

`func (o *CaseSideTrialsInner) GetOutcomeOk() (*interface{}, bool)`

GetOutcomeOk returns a tuple with the Outcome field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetOutcome

`func (o *CaseSideTrialsInner) SetOutcome(v interface{})`

SetOutcome sets Outcome field to given value.


### SetOutcomeNil

`func (o *CaseSideTrialsInner) SetOutcomeNil(b bool)`

 SetOutcomeNil sets the value for Outcome to be an explicit nil

### UnsetOutcome
`func (o *CaseSideTrialsInner) UnsetOutcome()`

UnsetOutcome ensures that no value is present for Outcome, not even an explicit nil
### GetError

`func (o *CaseSideTrialsInner) GetError() string`

GetError returns the Error field if non-nil, zero value otherwise.

### GetErrorOk

`func (o *CaseSideTrialsInner) GetErrorOk() (*string, bool)`

GetErrorOk returns a tuple with the Error field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetError

`func (o *CaseSideTrialsInner) SetError(v string)`

SetError sets Error field to given value.


### SetErrorNil

`func (o *CaseSideTrialsInner) SetErrorNil(b bool)`

 SetErrorNil sets the value for Error to be an explicit nil

### UnsetError
`func (o *CaseSideTrialsInner) UnsetError()`

UnsetError ensures that no value is present for Error, not even an explicit nil
### GetTraceId

`func (o *CaseSideTrialsInner) GetTraceId() string`

GetTraceId returns the TraceId field if non-nil, zero value otherwise.

### GetTraceIdOk

`func (o *CaseSideTrialsInner) GetTraceIdOk() (*string, bool)`

GetTraceIdOk returns a tuple with the TraceId field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetTraceId

`func (o *CaseSideTrialsInner) SetTraceId(v string)`

SetTraceId sets TraceId field to given value.

### HasTraceId

`func (o *CaseSideTrialsInner) HasTraceId() bool`

HasTraceId returns a boolean if a field has been set.

### SetTraceIdNil

`func (o *CaseSideTrialsInner) SetTraceIdNil(b bool)`

 SetTraceIdNil sets the value for TraceId to be an explicit nil

### UnsetTraceId
`func (o *CaseSideTrialsInner) UnsetTraceId()`

UnsetTraceId ensures that no value is present for TraceId, not even an explicit nil
### GetScores

`func (o *CaseSideTrialsInner) GetScores() []CaseSideTrialsInnerScoresInner`

GetScores returns the Scores field if non-nil, zero value otherwise.

### GetScoresOk

`func (o *CaseSideTrialsInner) GetScoresOk() (*[]CaseSideTrialsInnerScoresInner, bool)`

GetScoresOk returns a tuple with the Scores field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetScores

`func (o *CaseSideTrialsInner) SetScores(v []CaseSideTrialsInnerScoresInner)`

SetScores sets Scores field to given value.



[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


