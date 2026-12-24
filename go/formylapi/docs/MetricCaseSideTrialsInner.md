# MetricCaseSideTrialsInner

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Trial** | **int64** |  | 
**Status** | **string** |  | 
**Outcome** | **interface{}** | What the agent answered: any JSON value, or null. | 
**Error** | **NullableString** | The agent&#39;s error, with status &#x60;error&#x60;. | 
**TraceId** | **NullableString** | The trial&#39;s trace, as &#x60;listOutputs&#x60;&#39; &#x60;traceId&#x60;. | 
**Value** | **NullableFloat64** | The trial&#39;s value of the metric; null for &#x60;agent_error_rate&#x60;, a failed trial, or an &#x60;ok&#x60; one without the metric. | 
**Past** | **NullableBool** | For a share, whether the value is past the threshold; null without a value, and for a metric. | 

## Methods

### NewMetricCaseSideTrialsInner

`func NewMetricCaseSideTrialsInner(trial int64, status string, outcome interface{}, error_ NullableString, traceId NullableString, value NullableFloat64, past NullableBool, ) *MetricCaseSideTrialsInner`

NewMetricCaseSideTrialsInner instantiates a new MetricCaseSideTrialsInner object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewMetricCaseSideTrialsInnerWithDefaults

`func NewMetricCaseSideTrialsInnerWithDefaults() *MetricCaseSideTrialsInner`

NewMetricCaseSideTrialsInnerWithDefaults instantiates a new MetricCaseSideTrialsInner object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetTrial

`func (o *MetricCaseSideTrialsInner) GetTrial() int64`

GetTrial returns the Trial field if non-nil, zero value otherwise.

### GetTrialOk

`func (o *MetricCaseSideTrialsInner) GetTrialOk() (*int64, bool)`

GetTrialOk returns a tuple with the Trial field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetTrial

`func (o *MetricCaseSideTrialsInner) SetTrial(v int64)`

SetTrial sets Trial field to given value.


### GetStatus

`func (o *MetricCaseSideTrialsInner) GetStatus() string`

GetStatus returns the Status field if non-nil, zero value otherwise.

### GetStatusOk

`func (o *MetricCaseSideTrialsInner) GetStatusOk() (*string, bool)`

GetStatusOk returns a tuple with the Status field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetStatus

`func (o *MetricCaseSideTrialsInner) SetStatus(v string)`

SetStatus sets Status field to given value.


### GetOutcome

`func (o *MetricCaseSideTrialsInner) GetOutcome() interface{}`

GetOutcome returns the Outcome field if non-nil, zero value otherwise.

### GetOutcomeOk

`func (o *MetricCaseSideTrialsInner) GetOutcomeOk() (*interface{}, bool)`

GetOutcomeOk returns a tuple with the Outcome field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetOutcome

`func (o *MetricCaseSideTrialsInner) SetOutcome(v interface{})`

SetOutcome sets Outcome field to given value.


### SetOutcomeNil

`func (o *MetricCaseSideTrialsInner) SetOutcomeNil(b bool)`

 SetOutcomeNil sets the value for Outcome to be an explicit nil

### UnsetOutcome
`func (o *MetricCaseSideTrialsInner) UnsetOutcome()`

UnsetOutcome ensures that no value is present for Outcome, not even an explicit nil
### GetError

`func (o *MetricCaseSideTrialsInner) GetError() string`

GetError returns the Error field if non-nil, zero value otherwise.

### GetErrorOk

`func (o *MetricCaseSideTrialsInner) GetErrorOk() (*string, bool)`

GetErrorOk returns a tuple with the Error field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetError

`func (o *MetricCaseSideTrialsInner) SetError(v string)`

SetError sets Error field to given value.


### SetErrorNil

`func (o *MetricCaseSideTrialsInner) SetErrorNil(b bool)`

 SetErrorNil sets the value for Error to be an explicit nil

### UnsetError
`func (o *MetricCaseSideTrialsInner) UnsetError()`

UnsetError ensures that no value is present for Error, not even an explicit nil
### GetTraceId

`func (o *MetricCaseSideTrialsInner) GetTraceId() string`

GetTraceId returns the TraceId field if non-nil, zero value otherwise.

### GetTraceIdOk

`func (o *MetricCaseSideTrialsInner) GetTraceIdOk() (*string, bool)`

GetTraceIdOk returns a tuple with the TraceId field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetTraceId

`func (o *MetricCaseSideTrialsInner) SetTraceId(v string)`

SetTraceId sets TraceId field to given value.


### SetTraceIdNil

`func (o *MetricCaseSideTrialsInner) SetTraceIdNil(b bool)`

 SetTraceIdNil sets the value for TraceId to be an explicit nil

### UnsetTraceId
`func (o *MetricCaseSideTrialsInner) UnsetTraceId()`

UnsetTraceId ensures that no value is present for TraceId, not even an explicit nil
### GetValue

`func (o *MetricCaseSideTrialsInner) GetValue() float64`

GetValue returns the Value field if non-nil, zero value otherwise.

### GetValueOk

`func (o *MetricCaseSideTrialsInner) GetValueOk() (*float64, bool)`

GetValueOk returns a tuple with the Value field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetValue

`func (o *MetricCaseSideTrialsInner) SetValue(v float64)`

SetValue sets Value field to given value.


### SetValueNil

`func (o *MetricCaseSideTrialsInner) SetValueNil(b bool)`

 SetValueNil sets the value for Value to be an explicit nil

### UnsetValue
`func (o *MetricCaseSideTrialsInner) UnsetValue()`

UnsetValue ensures that no value is present for Value, not even an explicit nil
### GetPast

`func (o *MetricCaseSideTrialsInner) GetPast() bool`

GetPast returns the Past field if non-nil, zero value otherwise.

### GetPastOk

`func (o *MetricCaseSideTrialsInner) GetPastOk() (*bool, bool)`

GetPastOk returns a tuple with the Past field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetPast

`func (o *MetricCaseSideTrialsInner) SetPast(v bool)`

SetPast sets Past field to given value.


### SetPastNil

`func (o *MetricCaseSideTrialsInner) SetPastNil(b bool)`

 SetPastNil sets the value for Past to be an explicit nil

### UnsetPast
`func (o *MetricCaseSideTrialsInner) UnsetPast()`

UnsetPast ensures that no value is present for Past, not even an explicit nil

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


