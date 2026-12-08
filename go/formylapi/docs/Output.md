# Output

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Id** | **string** |  | 
**CaseKey** | **string** |  | 
**Trial** | **int64** |  | 
**Status** | **NullableString** | Null while reserved and not completed. | 
**Outcome** | **interface{}** | Any JSON value; null until completed. | 
**Error** | **NullableString** |  | 
**StartedAt** | **NullableTime** |  | 
**FinishedAt** | **NullableTime** |  | 
**Metrics** | **map[string]float64** |  | 
**TraceId** | **NullableString** | The output&#39;s trace: the newest trace that named the run and the output (&#x60;formyl.run&#x60;, &#x60;formyl.output&#x60;), resolved when the run finishes, 5 minutes and an hour later (and 5 minutes after outputs are completed, the run&#39;s last pass at least an hour after its last); null until then, or once that trace is deleted (1.9.0). | 

## Methods

### NewOutput

`func NewOutput(id string, caseKey string, trial int64, status NullableString, outcome interface{}, error_ NullableString, startedAt NullableTime, finishedAt NullableTime, metrics map[string]float64, traceId NullableString, ) *Output`

NewOutput instantiates a new Output object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewOutputWithDefaults

`func NewOutputWithDefaults() *Output`

NewOutputWithDefaults instantiates a new Output object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetId

`func (o *Output) GetId() string`

GetId returns the Id field if non-nil, zero value otherwise.

### GetIdOk

`func (o *Output) GetIdOk() (*string, bool)`

GetIdOk returns a tuple with the Id field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetId

`func (o *Output) SetId(v string)`

SetId sets Id field to given value.


### GetCaseKey

`func (o *Output) GetCaseKey() string`

GetCaseKey returns the CaseKey field if non-nil, zero value otherwise.

### GetCaseKeyOk

`func (o *Output) GetCaseKeyOk() (*string, bool)`

GetCaseKeyOk returns a tuple with the CaseKey field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetCaseKey

`func (o *Output) SetCaseKey(v string)`

SetCaseKey sets CaseKey field to given value.


### GetTrial

`func (o *Output) GetTrial() int64`

GetTrial returns the Trial field if non-nil, zero value otherwise.

### GetTrialOk

`func (o *Output) GetTrialOk() (*int64, bool)`

GetTrialOk returns a tuple with the Trial field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetTrial

`func (o *Output) SetTrial(v int64)`

SetTrial sets Trial field to given value.


### GetStatus

`func (o *Output) GetStatus() string`

GetStatus returns the Status field if non-nil, zero value otherwise.

### GetStatusOk

`func (o *Output) GetStatusOk() (*string, bool)`

GetStatusOk returns a tuple with the Status field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetStatus

`func (o *Output) SetStatus(v string)`

SetStatus sets Status field to given value.


### SetStatusNil

`func (o *Output) SetStatusNil(b bool)`

 SetStatusNil sets the value for Status to be an explicit nil

### UnsetStatus
`func (o *Output) UnsetStatus()`

UnsetStatus ensures that no value is present for Status, not even an explicit nil
### GetOutcome

`func (o *Output) GetOutcome() interface{}`

GetOutcome returns the Outcome field if non-nil, zero value otherwise.

### GetOutcomeOk

`func (o *Output) GetOutcomeOk() (*interface{}, bool)`

GetOutcomeOk returns a tuple with the Outcome field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetOutcome

`func (o *Output) SetOutcome(v interface{})`

SetOutcome sets Outcome field to given value.


### SetOutcomeNil

`func (o *Output) SetOutcomeNil(b bool)`

 SetOutcomeNil sets the value for Outcome to be an explicit nil

### UnsetOutcome
`func (o *Output) UnsetOutcome()`

UnsetOutcome ensures that no value is present for Outcome, not even an explicit nil
### GetError

`func (o *Output) GetError() string`

GetError returns the Error field if non-nil, zero value otherwise.

### GetErrorOk

`func (o *Output) GetErrorOk() (*string, bool)`

GetErrorOk returns a tuple with the Error field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetError

`func (o *Output) SetError(v string)`

SetError sets Error field to given value.


### SetErrorNil

`func (o *Output) SetErrorNil(b bool)`

 SetErrorNil sets the value for Error to be an explicit nil

### UnsetError
`func (o *Output) UnsetError()`

UnsetError ensures that no value is present for Error, not even an explicit nil
### GetStartedAt

`func (o *Output) GetStartedAt() time.Time`

GetStartedAt returns the StartedAt field if non-nil, zero value otherwise.

### GetStartedAtOk

`func (o *Output) GetStartedAtOk() (*time.Time, bool)`

GetStartedAtOk returns a tuple with the StartedAt field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetStartedAt

`func (o *Output) SetStartedAt(v time.Time)`

SetStartedAt sets StartedAt field to given value.


### SetStartedAtNil

`func (o *Output) SetStartedAtNil(b bool)`

 SetStartedAtNil sets the value for StartedAt to be an explicit nil

### UnsetStartedAt
`func (o *Output) UnsetStartedAt()`

UnsetStartedAt ensures that no value is present for StartedAt, not even an explicit nil
### GetFinishedAt

`func (o *Output) GetFinishedAt() time.Time`

GetFinishedAt returns the FinishedAt field if non-nil, zero value otherwise.

### GetFinishedAtOk

`func (o *Output) GetFinishedAtOk() (*time.Time, bool)`

GetFinishedAtOk returns a tuple with the FinishedAt field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetFinishedAt

`func (o *Output) SetFinishedAt(v time.Time)`

SetFinishedAt sets FinishedAt field to given value.


### SetFinishedAtNil

`func (o *Output) SetFinishedAtNil(b bool)`

 SetFinishedAtNil sets the value for FinishedAt to be an explicit nil

### UnsetFinishedAt
`func (o *Output) UnsetFinishedAt()`

UnsetFinishedAt ensures that no value is present for FinishedAt, not even an explicit nil
### GetMetrics

`func (o *Output) GetMetrics() map[string]float64`

GetMetrics returns the Metrics field if non-nil, zero value otherwise.

### GetMetricsOk

`func (o *Output) GetMetricsOk() (*map[string]float64, bool)`

GetMetricsOk returns a tuple with the Metrics field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetMetrics

`func (o *Output) SetMetrics(v map[string]float64)`

SetMetrics sets Metrics field to given value.


### SetMetricsNil

`func (o *Output) SetMetricsNil(b bool)`

 SetMetricsNil sets the value for Metrics to be an explicit nil

### UnsetMetrics
`func (o *Output) UnsetMetrics()`

UnsetMetrics ensures that no value is present for Metrics, not even an explicit nil
### GetTraceId

`func (o *Output) GetTraceId() string`

GetTraceId returns the TraceId field if non-nil, zero value otherwise.

### GetTraceIdOk

`func (o *Output) GetTraceIdOk() (*string, bool)`

GetTraceIdOk returns a tuple with the TraceId field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetTraceId

`func (o *Output) SetTraceId(v string)`

SetTraceId sets TraceId field to given value.


### SetTraceIdNil

`func (o *Output) SetTraceIdNil(b bool)`

 SetTraceIdNil sets the value for TraceId to be an explicit nil

### UnsetTraceId
`func (o *Output) UnsetTraceId()`

UnsetTraceId ensures that no value is present for TraceId, not even an explicit nil

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


