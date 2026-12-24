# MetricCaseComparison

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**CaseKey** | **string** |  | 
**Change** | **NullableFloat64** | The candidate&#39;s value minus the baseline&#39;s, as the verdict differences them; null unless both have one. | 
**Crossed** | **NullableString** | For a share: &#x60;now_past&#x60; when none of the case&#39;s trials was past the threshold in the baseline and some is in the candidate, &#x60;no_longer_past&#x60; the other way; null otherwise, and for a metric. A plain string, not an enum. | 
**Baseline** | [**NullableMetricCaseSide**](MetricCaseSide.md) | The case in the baseline run; null when the run has no completed output of it. | 
**Candidate** | [**NullableMetricCaseSide**](MetricCaseSide.md) | The case in the candidate run; null when the run has no completed output of it. | 

## Methods

### NewMetricCaseComparison

`func NewMetricCaseComparison(caseKey string, change NullableFloat64, crossed NullableString, baseline NullableMetricCaseSide, candidate NullableMetricCaseSide, ) *MetricCaseComparison`

NewMetricCaseComparison instantiates a new MetricCaseComparison object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewMetricCaseComparisonWithDefaults

`func NewMetricCaseComparisonWithDefaults() *MetricCaseComparison`

NewMetricCaseComparisonWithDefaults instantiates a new MetricCaseComparison object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetCaseKey

`func (o *MetricCaseComparison) GetCaseKey() string`

GetCaseKey returns the CaseKey field if non-nil, zero value otherwise.

### GetCaseKeyOk

`func (o *MetricCaseComparison) GetCaseKeyOk() (*string, bool)`

GetCaseKeyOk returns a tuple with the CaseKey field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetCaseKey

`func (o *MetricCaseComparison) SetCaseKey(v string)`

SetCaseKey sets CaseKey field to given value.


### GetChange

`func (o *MetricCaseComparison) GetChange() float64`

GetChange returns the Change field if non-nil, zero value otherwise.

### GetChangeOk

`func (o *MetricCaseComparison) GetChangeOk() (*float64, bool)`

GetChangeOk returns a tuple with the Change field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetChange

`func (o *MetricCaseComparison) SetChange(v float64)`

SetChange sets Change field to given value.


### SetChangeNil

`func (o *MetricCaseComparison) SetChangeNil(b bool)`

 SetChangeNil sets the value for Change to be an explicit nil

### UnsetChange
`func (o *MetricCaseComparison) UnsetChange()`

UnsetChange ensures that no value is present for Change, not even an explicit nil
### GetCrossed

`func (o *MetricCaseComparison) GetCrossed() string`

GetCrossed returns the Crossed field if non-nil, zero value otherwise.

### GetCrossedOk

`func (o *MetricCaseComparison) GetCrossedOk() (*string, bool)`

GetCrossedOk returns a tuple with the Crossed field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetCrossed

`func (o *MetricCaseComparison) SetCrossed(v string)`

SetCrossed sets Crossed field to given value.


### SetCrossedNil

`func (o *MetricCaseComparison) SetCrossedNil(b bool)`

 SetCrossedNil sets the value for Crossed to be an explicit nil

### UnsetCrossed
`func (o *MetricCaseComparison) UnsetCrossed()`

UnsetCrossed ensures that no value is present for Crossed, not even an explicit nil
### GetBaseline

`func (o *MetricCaseComparison) GetBaseline() MetricCaseSide`

GetBaseline returns the Baseline field if non-nil, zero value otherwise.

### GetBaselineOk

`func (o *MetricCaseComparison) GetBaselineOk() (*MetricCaseSide, bool)`

GetBaselineOk returns a tuple with the Baseline field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetBaseline

`func (o *MetricCaseComparison) SetBaseline(v MetricCaseSide)`

SetBaseline sets Baseline field to given value.


### SetBaselineNil

`func (o *MetricCaseComparison) SetBaselineNil(b bool)`

 SetBaselineNil sets the value for Baseline to be an explicit nil

### UnsetBaseline
`func (o *MetricCaseComparison) UnsetBaseline()`

UnsetBaseline ensures that no value is present for Baseline, not even an explicit nil
### GetCandidate

`func (o *MetricCaseComparison) GetCandidate() MetricCaseSide`

GetCandidate returns the Candidate field if non-nil, zero value otherwise.

### GetCandidateOk

`func (o *MetricCaseComparison) GetCandidateOk() (*MetricCaseSide, bool)`

GetCandidateOk returns a tuple with the Candidate field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetCandidate

`func (o *MetricCaseComparison) SetCandidate(v MetricCaseSide)`

SetCandidate sets Candidate field to given value.


### SetCandidateNil

`func (o *MetricCaseComparison) SetCandidateNil(b bool)`

 SetCandidateNil sets the value for Candidate to be an explicit nil

### UnsetCandidate
`func (o *MetricCaseComparison) UnsetCandidate()`

UnsetCandidate ensures that no value is present for Candidate, not even an explicit nil

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


