# TraceMetric

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Direction** | **string** |  | 
**Verdict** | [**Verdict**](Verdict.md) |  | 
**Baseline** | **NullableFloat64** | The baseline&#39;s mean over the cases compared. | 
**Candidate** | **NullableFloat64** | The candidate&#39;s mean over the cases compared. | 
**Missing** | **int64** | Trials of the matched cases completed &#x60;ok&#x60; with no linked trace read, both runs together. | 

## Methods

### NewTraceMetric

`func NewTraceMetric(direction string, verdict Verdict, baseline NullableFloat64, candidate NullableFloat64, missing int64, ) *TraceMetric`

NewTraceMetric instantiates a new TraceMetric object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewTraceMetricWithDefaults

`func NewTraceMetricWithDefaults() *TraceMetric`

NewTraceMetricWithDefaults instantiates a new TraceMetric object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetDirection

`func (o *TraceMetric) GetDirection() string`

GetDirection returns the Direction field if non-nil, zero value otherwise.

### GetDirectionOk

`func (o *TraceMetric) GetDirectionOk() (*string, bool)`

GetDirectionOk returns a tuple with the Direction field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetDirection

`func (o *TraceMetric) SetDirection(v string)`

SetDirection sets Direction field to given value.


### GetVerdict

`func (o *TraceMetric) GetVerdict() Verdict`

GetVerdict returns the Verdict field if non-nil, zero value otherwise.

### GetVerdictOk

`func (o *TraceMetric) GetVerdictOk() (*Verdict, bool)`

GetVerdictOk returns a tuple with the Verdict field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetVerdict

`func (o *TraceMetric) SetVerdict(v Verdict)`

SetVerdict sets Verdict field to given value.


### GetBaseline

`func (o *TraceMetric) GetBaseline() float64`

GetBaseline returns the Baseline field if non-nil, zero value otherwise.

### GetBaselineOk

`func (o *TraceMetric) GetBaselineOk() (*float64, bool)`

GetBaselineOk returns a tuple with the Baseline field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetBaseline

`func (o *TraceMetric) SetBaseline(v float64)`

SetBaseline sets Baseline field to given value.


### SetBaselineNil

`func (o *TraceMetric) SetBaselineNil(b bool)`

 SetBaselineNil sets the value for Baseline to be an explicit nil

### UnsetBaseline
`func (o *TraceMetric) UnsetBaseline()`

UnsetBaseline ensures that no value is present for Baseline, not even an explicit nil
### GetCandidate

`func (o *TraceMetric) GetCandidate() float64`

GetCandidate returns the Candidate field if non-nil, zero value otherwise.

### GetCandidateOk

`func (o *TraceMetric) GetCandidateOk() (*float64, bool)`

GetCandidateOk returns a tuple with the Candidate field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetCandidate

`func (o *TraceMetric) SetCandidate(v float64)`

SetCandidate sets Candidate field to given value.


### SetCandidateNil

`func (o *TraceMetric) SetCandidateNil(b bool)`

 SetCandidateNil sets the value for Candidate to be an explicit nil

### UnsetCandidate
`func (o *TraceMetric) UnsetCandidate()`

UnsetCandidate ensures that no value is present for Candidate, not even an explicit nil
### GetMissing

`func (o *TraceMetric) GetMissing() int64`

GetMissing returns the Missing field if non-nil, zero value otherwise.

### GetMissingOk

`func (o *TraceMetric) GetMissingOk() (*int64, bool)`

GetMissingOk returns a tuple with the Missing field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetMissing

`func (o *TraceMetric) SetMissing(v int64)`

SetMissing sets Missing field to given value.



[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


