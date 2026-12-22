# ShareComparison

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Metric** | **string** |  | 
**Side** | **string** |  | 
**Threshold** | **float64** | The threshold, in the metric&#39;s own units. | 
**PresentIn** | **string** | Which runs&#39; outputs carry the metric (&#x60;agent_error_rate&#x60;, formyl&#39;s own, and a derived ratio are no output&#39;s: &#x60;neither&#x60;). Only &#x60;both&#x60; is compared. | 
**Baseline** | **NullableFloat64** | The baseline&#39;s share, the mean of its cases&#39; shares over the cases compared; null with none. | 
**Candidate** | **NullableFloat64** | The candidate&#39;s share, as &#x60;baseline&#x60;; null with none. | 
**Verdict** | [**NullableVerdict**](Verdict.md) | Lower is better (more cases past the threshold is &#x60;worse&#x60;), at &#x60;level&#x60;, with its &#x60;limitBound&#x60; as &#x60;agent_error_rate&#x60;&#39;s. Null unless &#x60;presentIn&#x60; is &#x60;both&#x60;. | 
**Missing** | **int64** | Trials completed &#x60;ok&#x60; without the metric, in both runs. | 

## Methods

### NewShareComparison

`func NewShareComparison(metric string, side string, threshold float64, presentIn string, baseline NullableFloat64, candidate NullableFloat64, verdict NullableVerdict, missing int64, ) *ShareComparison`

NewShareComparison instantiates a new ShareComparison object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewShareComparisonWithDefaults

`func NewShareComparisonWithDefaults() *ShareComparison`

NewShareComparisonWithDefaults instantiates a new ShareComparison object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetMetric

`func (o *ShareComparison) GetMetric() string`

GetMetric returns the Metric field if non-nil, zero value otherwise.

### GetMetricOk

`func (o *ShareComparison) GetMetricOk() (*string, bool)`

GetMetricOk returns a tuple with the Metric field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetMetric

`func (o *ShareComparison) SetMetric(v string)`

SetMetric sets Metric field to given value.


### GetSide

`func (o *ShareComparison) GetSide() string`

GetSide returns the Side field if non-nil, zero value otherwise.

### GetSideOk

`func (o *ShareComparison) GetSideOk() (*string, bool)`

GetSideOk returns a tuple with the Side field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetSide

`func (o *ShareComparison) SetSide(v string)`

SetSide sets Side field to given value.


### GetThreshold

`func (o *ShareComparison) GetThreshold() float64`

GetThreshold returns the Threshold field if non-nil, zero value otherwise.

### GetThresholdOk

`func (o *ShareComparison) GetThresholdOk() (*float64, bool)`

GetThresholdOk returns a tuple with the Threshold field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetThreshold

`func (o *ShareComparison) SetThreshold(v float64)`

SetThreshold sets Threshold field to given value.


### GetPresentIn

`func (o *ShareComparison) GetPresentIn() string`

GetPresentIn returns the PresentIn field if non-nil, zero value otherwise.

### GetPresentInOk

`func (o *ShareComparison) GetPresentInOk() (*string, bool)`

GetPresentInOk returns a tuple with the PresentIn field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetPresentIn

`func (o *ShareComparison) SetPresentIn(v string)`

SetPresentIn sets PresentIn field to given value.


### GetBaseline

`func (o *ShareComparison) GetBaseline() float64`

GetBaseline returns the Baseline field if non-nil, zero value otherwise.

### GetBaselineOk

`func (o *ShareComparison) GetBaselineOk() (*float64, bool)`

GetBaselineOk returns a tuple with the Baseline field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetBaseline

`func (o *ShareComparison) SetBaseline(v float64)`

SetBaseline sets Baseline field to given value.


### SetBaselineNil

`func (o *ShareComparison) SetBaselineNil(b bool)`

 SetBaselineNil sets the value for Baseline to be an explicit nil

### UnsetBaseline
`func (o *ShareComparison) UnsetBaseline()`

UnsetBaseline ensures that no value is present for Baseline, not even an explicit nil
### GetCandidate

`func (o *ShareComparison) GetCandidate() float64`

GetCandidate returns the Candidate field if non-nil, zero value otherwise.

### GetCandidateOk

`func (o *ShareComparison) GetCandidateOk() (*float64, bool)`

GetCandidateOk returns a tuple with the Candidate field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetCandidate

`func (o *ShareComparison) SetCandidate(v float64)`

SetCandidate sets Candidate field to given value.


### SetCandidateNil

`func (o *ShareComparison) SetCandidateNil(b bool)`

 SetCandidateNil sets the value for Candidate to be an explicit nil

### UnsetCandidate
`func (o *ShareComparison) UnsetCandidate()`

UnsetCandidate ensures that no value is present for Candidate, not even an explicit nil
### GetVerdict

`func (o *ShareComparison) GetVerdict() Verdict`

GetVerdict returns the Verdict field if non-nil, zero value otherwise.

### GetVerdictOk

`func (o *ShareComparison) GetVerdictOk() (*Verdict, bool)`

GetVerdictOk returns a tuple with the Verdict field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetVerdict

`func (o *ShareComparison) SetVerdict(v Verdict)`

SetVerdict sets Verdict field to given value.


### SetVerdictNil

`func (o *ShareComparison) SetVerdictNil(b bool)`

 SetVerdictNil sets the value for Verdict to be an explicit nil

### UnsetVerdict
`func (o *ShareComparison) UnsetVerdict()`

UnsetVerdict ensures that no value is present for Verdict, not even an explicit nil
### GetMissing

`func (o *ShareComparison) GetMissing() int64`

GetMissing returns the Missing field if non-nil, zero value otherwise.

### GetMissingOk

`func (o *ShareComparison) GetMissingOk() (*int64, bool)`

GetMissingOk returns a tuple with the Missing field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetMissing

`func (o *ShareComparison) SetMissing(v int64)`

SetMissing sets Missing field to given value.



[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


