# MetricPooled

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Numerator** | **string** | The metric the ratio is the sum of. | 
**Denominator** | **string** | The metric the ratio is the sum over. | 
**Cases** | **int64** | The matched cases used: both runs have a usable trial of them. | 
**LeftOut** | **int64** | Trials of the matched cases that weren&#39;t usable, both runs together. | 
**Baseline** | [**NullablePooledSums**](PooledSums.md) | The baseline&#39;s sums and total; null when &#x60;reason&#x60; is &#x60;too_large&#x60;. | 
**Candidate** | [**NullablePooledSums**](PooledSums.md) | The candidate&#39;s sums and total; null when &#x60;reason&#x60; is &#x60;too_large&#x60;. | 
**Change** | [**PooledEstimate**](PooledEstimate.md) | The candidate&#39;s total over the baseline&#39;s, less 1. | 
**Difference** | [**PooledEstimate**](PooledEstimate.md) | The candidate&#39;s total less the baseline&#39;s. | 
**EffectiveCases** | **NullableFloat64** | The number of equal-denominator cases that would give the same spread, the smaller of the two runs&#39;; never over &#x60;cases&#x60;. Null when it is undefined (&#x60;reason&#x60; says why). | 
**Reason** | **NullableString** | Null when the totals and intervals are all given. Else why something is missing: &#x60;no_cases&#x60; (no case used), &#x60;no_denominator&#x60; (a run&#39;s denominators sum to 0), &#x60;too_few&#x60; (under 10 cases: the totals, no interval), &#x60;few_denominators&#x60; (a resample left a quantity with a value undefined: a run&#39;s Σd of 0, or for &#x60;change&#x60; a baseline total of 0, as with a rare numerator), &#x60;too_large&#x60; (past the comparison&#39;s case-verdict limit, or values too large to total). A plain string, not an enum, so it can gain values. | 

## Methods

### NewMetricPooled

`func NewMetricPooled(numerator string, denominator string, cases int64, leftOut int64, baseline NullablePooledSums, candidate NullablePooledSums, change PooledEstimate, difference PooledEstimate, effectiveCases NullableFloat64, reason NullableString, ) *MetricPooled`

NewMetricPooled instantiates a new MetricPooled object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewMetricPooledWithDefaults

`func NewMetricPooledWithDefaults() *MetricPooled`

NewMetricPooledWithDefaults instantiates a new MetricPooled object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetNumerator

`func (o *MetricPooled) GetNumerator() string`

GetNumerator returns the Numerator field if non-nil, zero value otherwise.

### GetNumeratorOk

`func (o *MetricPooled) GetNumeratorOk() (*string, bool)`

GetNumeratorOk returns a tuple with the Numerator field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetNumerator

`func (o *MetricPooled) SetNumerator(v string)`

SetNumerator sets Numerator field to given value.


### GetDenominator

`func (o *MetricPooled) GetDenominator() string`

GetDenominator returns the Denominator field if non-nil, zero value otherwise.

### GetDenominatorOk

`func (o *MetricPooled) GetDenominatorOk() (*string, bool)`

GetDenominatorOk returns a tuple with the Denominator field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetDenominator

`func (o *MetricPooled) SetDenominator(v string)`

SetDenominator sets Denominator field to given value.


### GetCases

`func (o *MetricPooled) GetCases() int64`

GetCases returns the Cases field if non-nil, zero value otherwise.

### GetCasesOk

`func (o *MetricPooled) GetCasesOk() (*int64, bool)`

GetCasesOk returns a tuple with the Cases field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetCases

`func (o *MetricPooled) SetCases(v int64)`

SetCases sets Cases field to given value.


### GetLeftOut

`func (o *MetricPooled) GetLeftOut() int64`

GetLeftOut returns the LeftOut field if non-nil, zero value otherwise.

### GetLeftOutOk

`func (o *MetricPooled) GetLeftOutOk() (*int64, bool)`

GetLeftOutOk returns a tuple with the LeftOut field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetLeftOut

`func (o *MetricPooled) SetLeftOut(v int64)`

SetLeftOut sets LeftOut field to given value.


### GetBaseline

`func (o *MetricPooled) GetBaseline() PooledSums`

GetBaseline returns the Baseline field if non-nil, zero value otherwise.

### GetBaselineOk

`func (o *MetricPooled) GetBaselineOk() (*PooledSums, bool)`

GetBaselineOk returns a tuple with the Baseline field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetBaseline

`func (o *MetricPooled) SetBaseline(v PooledSums)`

SetBaseline sets Baseline field to given value.


### SetBaselineNil

`func (o *MetricPooled) SetBaselineNil(b bool)`

 SetBaselineNil sets the value for Baseline to be an explicit nil

### UnsetBaseline
`func (o *MetricPooled) UnsetBaseline()`

UnsetBaseline ensures that no value is present for Baseline, not even an explicit nil
### GetCandidate

`func (o *MetricPooled) GetCandidate() PooledSums`

GetCandidate returns the Candidate field if non-nil, zero value otherwise.

### GetCandidateOk

`func (o *MetricPooled) GetCandidateOk() (*PooledSums, bool)`

GetCandidateOk returns a tuple with the Candidate field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetCandidate

`func (o *MetricPooled) SetCandidate(v PooledSums)`

SetCandidate sets Candidate field to given value.


### SetCandidateNil

`func (o *MetricPooled) SetCandidateNil(b bool)`

 SetCandidateNil sets the value for Candidate to be an explicit nil

### UnsetCandidate
`func (o *MetricPooled) UnsetCandidate()`

UnsetCandidate ensures that no value is present for Candidate, not even an explicit nil
### GetChange

`func (o *MetricPooled) GetChange() PooledEstimate`

GetChange returns the Change field if non-nil, zero value otherwise.

### GetChangeOk

`func (o *MetricPooled) GetChangeOk() (*PooledEstimate, bool)`

GetChangeOk returns a tuple with the Change field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetChange

`func (o *MetricPooled) SetChange(v PooledEstimate)`

SetChange sets Change field to given value.


### GetDifference

`func (o *MetricPooled) GetDifference() PooledEstimate`

GetDifference returns the Difference field if non-nil, zero value otherwise.

### GetDifferenceOk

`func (o *MetricPooled) GetDifferenceOk() (*PooledEstimate, bool)`

GetDifferenceOk returns a tuple with the Difference field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetDifference

`func (o *MetricPooled) SetDifference(v PooledEstimate)`

SetDifference sets Difference field to given value.


### GetEffectiveCases

`func (o *MetricPooled) GetEffectiveCases() float64`

GetEffectiveCases returns the EffectiveCases field if non-nil, zero value otherwise.

### GetEffectiveCasesOk

`func (o *MetricPooled) GetEffectiveCasesOk() (*float64, bool)`

GetEffectiveCasesOk returns a tuple with the EffectiveCases field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetEffectiveCases

`func (o *MetricPooled) SetEffectiveCases(v float64)`

SetEffectiveCases sets EffectiveCases field to given value.


### SetEffectiveCasesNil

`func (o *MetricPooled) SetEffectiveCasesNil(b bool)`

 SetEffectiveCasesNil sets the value for EffectiveCases to be an explicit nil

### UnsetEffectiveCases
`func (o *MetricPooled) UnsetEffectiveCases()`

UnsetEffectiveCases ensures that no value is present for EffectiveCases, not even an explicit nil
### GetReason

`func (o *MetricPooled) GetReason() string`

GetReason returns the Reason field if non-nil, zero value otherwise.

### GetReasonOk

`func (o *MetricPooled) GetReasonOk() (*string, bool)`

GetReasonOk returns a tuple with the Reason field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetReason

`func (o *MetricPooled) SetReason(v string)`

SetReason sets Reason field to given value.


### SetReasonNil

`func (o *MetricPooled) SetReasonNil(b bool)`

 SetReasonNil sets the value for Reason to be an explicit nil

### UnsetReason
`func (o *MetricPooled) UnsetReason()`

UnsetReason ensures that no value is present for Reason, not even an explicit nil

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


