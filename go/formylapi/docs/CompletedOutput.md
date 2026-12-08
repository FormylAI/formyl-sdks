# CompletedOutput

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**CaseKey** | **string** |  | 
**Trial** | **int64** |  | 
**Outcome** | Pointer to **interface{}** | What the agent answered: any JSON value. Null or left out for none. | [optional] 
**Status** | **string** |  | 
**Error** | Pointer to **NullableString** | What went wrong, with status &#x60;error&#x60; only. | [optional] 
**StartedAt** | **time.Time** | ISO 8601 with a zone. | 
**FinishedAt** | **time.Time** | ISO 8601 with a zone; not before &#x60;startedAt&#x60;. | 
**Metrics** | Pointer to **map[string]float64** | Numbers by name (latency, cost, tokens…), each finite. &#x60;{}&#x60; when left out. | [optional] 

## Methods

### NewCompletedOutput

`func NewCompletedOutput(caseKey string, trial int64, status string, startedAt time.Time, finishedAt time.Time, ) *CompletedOutput`

NewCompletedOutput instantiates a new CompletedOutput object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewCompletedOutputWithDefaults

`func NewCompletedOutputWithDefaults() *CompletedOutput`

NewCompletedOutputWithDefaults instantiates a new CompletedOutput object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetCaseKey

`func (o *CompletedOutput) GetCaseKey() string`

GetCaseKey returns the CaseKey field if non-nil, zero value otherwise.

### GetCaseKeyOk

`func (o *CompletedOutput) GetCaseKeyOk() (*string, bool)`

GetCaseKeyOk returns a tuple with the CaseKey field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetCaseKey

`func (o *CompletedOutput) SetCaseKey(v string)`

SetCaseKey sets CaseKey field to given value.


### GetTrial

`func (o *CompletedOutput) GetTrial() int64`

GetTrial returns the Trial field if non-nil, zero value otherwise.

### GetTrialOk

`func (o *CompletedOutput) GetTrialOk() (*int64, bool)`

GetTrialOk returns a tuple with the Trial field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetTrial

`func (o *CompletedOutput) SetTrial(v int64)`

SetTrial sets Trial field to given value.


### GetOutcome

`func (o *CompletedOutput) GetOutcome() interface{}`

GetOutcome returns the Outcome field if non-nil, zero value otherwise.

### GetOutcomeOk

`func (o *CompletedOutput) GetOutcomeOk() (*interface{}, bool)`

GetOutcomeOk returns a tuple with the Outcome field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetOutcome

`func (o *CompletedOutput) SetOutcome(v interface{})`

SetOutcome sets Outcome field to given value.

### HasOutcome

`func (o *CompletedOutput) HasOutcome() bool`

HasOutcome returns a boolean if a field has been set.

### SetOutcomeNil

`func (o *CompletedOutput) SetOutcomeNil(b bool)`

 SetOutcomeNil sets the value for Outcome to be an explicit nil

### UnsetOutcome
`func (o *CompletedOutput) UnsetOutcome()`

UnsetOutcome ensures that no value is present for Outcome, not even an explicit nil
### GetStatus

`func (o *CompletedOutput) GetStatus() string`

GetStatus returns the Status field if non-nil, zero value otherwise.

### GetStatusOk

`func (o *CompletedOutput) GetStatusOk() (*string, bool)`

GetStatusOk returns a tuple with the Status field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetStatus

`func (o *CompletedOutput) SetStatus(v string)`

SetStatus sets Status field to given value.


### GetError

`func (o *CompletedOutput) GetError() string`

GetError returns the Error field if non-nil, zero value otherwise.

### GetErrorOk

`func (o *CompletedOutput) GetErrorOk() (*string, bool)`

GetErrorOk returns a tuple with the Error field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetError

`func (o *CompletedOutput) SetError(v string)`

SetError sets Error field to given value.

### HasError

`func (o *CompletedOutput) HasError() bool`

HasError returns a boolean if a field has been set.

### SetErrorNil

`func (o *CompletedOutput) SetErrorNil(b bool)`

 SetErrorNil sets the value for Error to be an explicit nil

### UnsetError
`func (o *CompletedOutput) UnsetError()`

UnsetError ensures that no value is present for Error, not even an explicit nil
### GetStartedAt

`func (o *CompletedOutput) GetStartedAt() time.Time`

GetStartedAt returns the StartedAt field if non-nil, zero value otherwise.

### GetStartedAtOk

`func (o *CompletedOutput) GetStartedAtOk() (*time.Time, bool)`

GetStartedAtOk returns a tuple with the StartedAt field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetStartedAt

`func (o *CompletedOutput) SetStartedAt(v time.Time)`

SetStartedAt sets StartedAt field to given value.


### GetFinishedAt

`func (o *CompletedOutput) GetFinishedAt() time.Time`

GetFinishedAt returns the FinishedAt field if non-nil, zero value otherwise.

### GetFinishedAtOk

`func (o *CompletedOutput) GetFinishedAtOk() (*time.Time, bool)`

GetFinishedAtOk returns a tuple with the FinishedAt field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetFinishedAt

`func (o *CompletedOutput) SetFinishedAt(v time.Time)`

SetFinishedAt sets FinishedAt field to given value.


### GetMetrics

`func (o *CompletedOutput) GetMetrics() map[string]float64`

GetMetrics returns the Metrics field if non-nil, zero value otherwise.

### GetMetricsOk

`func (o *CompletedOutput) GetMetricsOk() (*map[string]float64, bool)`

GetMetricsOk returns a tuple with the Metrics field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetMetrics

`func (o *CompletedOutput) SetMetrics(v map[string]float64)`

SetMetrics sets Metrics field to given value.

### HasMetrics

`func (o *CompletedOutput) HasMetrics() bool`

HasMetrics returns a boolean if a field has been set.


[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


