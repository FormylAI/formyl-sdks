# GroupMetric

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Metric** | **string** |  | 
**Cases** | **int64** | The group&#39;s cases that have the metric in both runs (a ratio&#39;s: those both runs have a usable trial of). | 
**Baseline** | **NullableFloat64** | The baseline&#39;s mean, or total for a ratio; null when undefined or too large. | 
**Candidate** | **NullableFloat64** | The candidate&#39;s mean, or total for a ratio; null when undefined or too large. | 
**Change** | [**PooledEstimate**](PooledEstimate.md) | A plain metric: the mean paired difference (candidate less baseline) in &#x60;value&#x60;. A ratio: the candidate&#39;s total over the baseline&#39;s, less 1. &#x60;low&#x60; and &#x60;high&#x60; are null without an interval (&#x60;reason&#x60;). | 
**Difference** | [**NullablePooledEstimate**](PooledEstimate.md) | A ratio&#39;s candidate total less the baseline&#39;s; null for a plain metric. | 
**Share** | [**NullableGroupShare**](GroupShare.md) | A ratio&#39;s parts in this group as a share of the whole comparison&#39;s sums (the group&#39;s Σ over all matched cases&#39; Σ), for each run; null for a plain metric and for a ratio too large to total. A part is null unless the whole comparison&#39;s sum is above 0 and the share is finite. | 
**Level** | **NullableFloat64** | The interval&#39;s level, 1 − 0.05 / k for this candidate&#39;s groups (k: the groups it shows, so candidates of one comparison can differ). Null only when no interval was attempted (&#x60;reason&#x60; &#x60;too_few&#x60; or &#x60;too_large&#x60;); set with the ends null when the attempt left them undefined (&#x60;few_denominators&#x60;). | 
**Reason** | **NullableString** | Null with an interval. &#x60;too_few&#x60;: under 10 cases, the values without an interval. &#x60;too_large&#x60;: values too large to total. A ratio under 10 cases (usable ones: 0, or a zero denominator, included) is &#x60;too_few&#x60;; with 10 or more it also has &#x60;no_denominator&#x60; and &#x60;few_denominators&#x60;, as &#x60;MetricPooled.reason&#x60;; &#x60;no_cases&#x60; is never a group&#39;s. A plain string, not an enum, so it can gain values. | 

## Methods

### NewGroupMetric

`func NewGroupMetric(metric string, cases int64, baseline NullableFloat64, candidate NullableFloat64, change PooledEstimate, difference NullablePooledEstimate, share NullableGroupShare, level NullableFloat64, reason NullableString, ) *GroupMetric`

NewGroupMetric instantiates a new GroupMetric object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewGroupMetricWithDefaults

`func NewGroupMetricWithDefaults() *GroupMetric`

NewGroupMetricWithDefaults instantiates a new GroupMetric object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetMetric

`func (o *GroupMetric) GetMetric() string`

GetMetric returns the Metric field if non-nil, zero value otherwise.

### GetMetricOk

`func (o *GroupMetric) GetMetricOk() (*string, bool)`

GetMetricOk returns a tuple with the Metric field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetMetric

`func (o *GroupMetric) SetMetric(v string)`

SetMetric sets Metric field to given value.


### GetCases

`func (o *GroupMetric) GetCases() int64`

GetCases returns the Cases field if non-nil, zero value otherwise.

### GetCasesOk

`func (o *GroupMetric) GetCasesOk() (*int64, bool)`

GetCasesOk returns a tuple with the Cases field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetCases

`func (o *GroupMetric) SetCases(v int64)`

SetCases sets Cases field to given value.


### GetBaseline

`func (o *GroupMetric) GetBaseline() float64`

GetBaseline returns the Baseline field if non-nil, zero value otherwise.

### GetBaselineOk

`func (o *GroupMetric) GetBaselineOk() (*float64, bool)`

GetBaselineOk returns a tuple with the Baseline field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetBaseline

`func (o *GroupMetric) SetBaseline(v float64)`

SetBaseline sets Baseline field to given value.


### SetBaselineNil

`func (o *GroupMetric) SetBaselineNil(b bool)`

 SetBaselineNil sets the value for Baseline to be an explicit nil

### UnsetBaseline
`func (o *GroupMetric) UnsetBaseline()`

UnsetBaseline ensures that no value is present for Baseline, not even an explicit nil
### GetCandidate

`func (o *GroupMetric) GetCandidate() float64`

GetCandidate returns the Candidate field if non-nil, zero value otherwise.

### GetCandidateOk

`func (o *GroupMetric) GetCandidateOk() (*float64, bool)`

GetCandidateOk returns a tuple with the Candidate field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetCandidate

`func (o *GroupMetric) SetCandidate(v float64)`

SetCandidate sets Candidate field to given value.


### SetCandidateNil

`func (o *GroupMetric) SetCandidateNil(b bool)`

 SetCandidateNil sets the value for Candidate to be an explicit nil

### UnsetCandidate
`func (o *GroupMetric) UnsetCandidate()`

UnsetCandidate ensures that no value is present for Candidate, not even an explicit nil
### GetChange

`func (o *GroupMetric) GetChange() PooledEstimate`

GetChange returns the Change field if non-nil, zero value otherwise.

### GetChangeOk

`func (o *GroupMetric) GetChangeOk() (*PooledEstimate, bool)`

GetChangeOk returns a tuple with the Change field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetChange

`func (o *GroupMetric) SetChange(v PooledEstimate)`

SetChange sets Change field to given value.


### GetDifference

`func (o *GroupMetric) GetDifference() PooledEstimate`

GetDifference returns the Difference field if non-nil, zero value otherwise.

### GetDifferenceOk

`func (o *GroupMetric) GetDifferenceOk() (*PooledEstimate, bool)`

GetDifferenceOk returns a tuple with the Difference field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetDifference

`func (o *GroupMetric) SetDifference(v PooledEstimate)`

SetDifference sets Difference field to given value.


### SetDifferenceNil

`func (o *GroupMetric) SetDifferenceNil(b bool)`

 SetDifferenceNil sets the value for Difference to be an explicit nil

### UnsetDifference
`func (o *GroupMetric) UnsetDifference()`

UnsetDifference ensures that no value is present for Difference, not even an explicit nil
### GetShare

`func (o *GroupMetric) GetShare() GroupShare`

GetShare returns the Share field if non-nil, zero value otherwise.

### GetShareOk

`func (o *GroupMetric) GetShareOk() (*GroupShare, bool)`

GetShareOk returns a tuple with the Share field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetShare

`func (o *GroupMetric) SetShare(v GroupShare)`

SetShare sets Share field to given value.


### SetShareNil

`func (o *GroupMetric) SetShareNil(b bool)`

 SetShareNil sets the value for Share to be an explicit nil

### UnsetShare
`func (o *GroupMetric) UnsetShare()`

UnsetShare ensures that no value is present for Share, not even an explicit nil
### GetLevel

`func (o *GroupMetric) GetLevel() float64`

GetLevel returns the Level field if non-nil, zero value otherwise.

### GetLevelOk

`func (o *GroupMetric) GetLevelOk() (*float64, bool)`

GetLevelOk returns a tuple with the Level field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetLevel

`func (o *GroupMetric) SetLevel(v float64)`

SetLevel sets Level field to given value.


### SetLevelNil

`func (o *GroupMetric) SetLevelNil(b bool)`

 SetLevelNil sets the value for Level to be an explicit nil

### UnsetLevel
`func (o *GroupMetric) UnsetLevel()`

UnsetLevel ensures that no value is present for Level, not even an explicit nil
### GetReason

`func (o *GroupMetric) GetReason() string`

GetReason returns the Reason field if non-nil, zero value otherwise.

### GetReasonOk

`func (o *GroupMetric) GetReasonOk() (*string, bool)`

GetReasonOk returns a tuple with the Reason field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetReason

`func (o *GroupMetric) SetReason(v string)`

SetReason sets Reason field to given value.


### SetReasonNil

`func (o *GroupMetric) SetReasonNil(b bool)`

 SetReasonNil sets the value for Reason to be an explicit nil

### UnsetReason
`func (o *GroupMetric) UnsetReason()`

UnsetReason ensures that no value is present for Reason, not even an explicit nil

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


