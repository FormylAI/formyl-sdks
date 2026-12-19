# MetricComparison

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Metric** | **string** |  | 
**BuiltIn** | **bool** | True for &#x60;agent_error_rate&#x60;, formyl&#39;s own (per matched case, the share of its trials whose agent failed), listed first; false for a metric of the outputs. | 
**Direction** | **string** | Which way is better. For an informational or unset metric (1.51.0), which gets no verdict, the direction 1.50.0 gave the name, so a client that predates &#x60;directionSource&#x60; reads what it read before: read &#x60;directionSource&#x60; and &#x60;informational&#x60; before showing it. | 
**DirectionSource** | Pointer to **string** | 1.51.0. Where &#x60;direction&#x60; comes from: &#x60;fixed&#x60; (&#x60;agent_error_rate&#x60;), &#x60;declared&#x60; (the project&#39;s declaration, &#x60;setMetric&#x60;), &#x60;name&#x60; (a guess from the name&#39;s words) or &#x60;unset&#x60; (no declaration and no clear guess: no verdict until one is declared). A plain string, not an enum, so it can gain values; always answered by 1.51.0, absent from an older api. | [optional] 
**Informational** | Pointer to **bool** | 1.51.0. Declared informational: shown with its numbers, never given a verdict. Absent from an older api. | [optional] 
**Unit** | Pointer to **NullableString** | 1.51.0. The declared unit, for display only (no conversion); null when none. | [optional] 
**PresentIn** | [**PresentIn**](PresentIn.md) |  | 
**Verdict** | [**NullableVerdict**](Verdict.md) | For a metric both runs&#39; outputs carry; null otherwise, and (1.51.0) for an informational or unset metric, whose numbers are in &#x60;difference&#x60;. | 
**Difference** | Pointer to [**NullableMetricDifference**](MetricDifference.md) | 1.51.0. The numbers of a metric both runs carry whose &#x60;verdict&#x60; is null because it is informational or unset: the mean difference (candidate minus baseline), its 95% interval and the cases compared, from the same seeded computation a verdict would use. Null otherwise; absent from an older api. | [optional] 
**Missing** | **int64** | Trials of the matched cases completed &#x60;ok&#x60; without the metric, both runs together. | 
**OrderEffect** | Pointer to [**NullableOrderEffect**](OrderEffect.md) | 1.55.0. For a metric both runs carry (informational and unset ones too), when they are a run pair: how much more the candidate measured where it ran second than where it ran first. Null when the runs aren&#39;t a pair, when either order has fewer than 5 usable cases, or when it would take the comparison past its case verdicts limit (a run pair&#39;s order effects are counted before the breakdown). Absent from an older api. | [optional] 
**Pooled** | Pointer to [**NullableMetricPooled**](MetricPooled.md) | 1.56.0. For a metric declared a ratio (&#x60;setMetric&#x60;): each run&#39;s total over the matched cases both completed, and the candidate&#39;s change and difference with their intervals. Never a verdict. Null for every other metric. Absent from an older api. | [optional] 

## Methods

### NewMetricComparison

`func NewMetricComparison(metric string, builtIn bool, direction string, presentIn PresentIn, verdict NullableVerdict, missing int64, ) *MetricComparison`

NewMetricComparison instantiates a new MetricComparison object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewMetricComparisonWithDefaults

`func NewMetricComparisonWithDefaults() *MetricComparison`

NewMetricComparisonWithDefaults instantiates a new MetricComparison object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetMetric

`func (o *MetricComparison) GetMetric() string`

GetMetric returns the Metric field if non-nil, zero value otherwise.

### GetMetricOk

`func (o *MetricComparison) GetMetricOk() (*string, bool)`

GetMetricOk returns a tuple with the Metric field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetMetric

`func (o *MetricComparison) SetMetric(v string)`

SetMetric sets Metric field to given value.


### GetBuiltIn

`func (o *MetricComparison) GetBuiltIn() bool`

GetBuiltIn returns the BuiltIn field if non-nil, zero value otherwise.

### GetBuiltInOk

`func (o *MetricComparison) GetBuiltInOk() (*bool, bool)`

GetBuiltInOk returns a tuple with the BuiltIn field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetBuiltIn

`func (o *MetricComparison) SetBuiltIn(v bool)`

SetBuiltIn sets BuiltIn field to given value.


### GetDirection

`func (o *MetricComparison) GetDirection() string`

GetDirection returns the Direction field if non-nil, zero value otherwise.

### GetDirectionOk

`func (o *MetricComparison) GetDirectionOk() (*string, bool)`

GetDirectionOk returns a tuple with the Direction field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetDirection

`func (o *MetricComparison) SetDirection(v string)`

SetDirection sets Direction field to given value.


### GetDirectionSource

`func (o *MetricComparison) GetDirectionSource() string`

GetDirectionSource returns the DirectionSource field if non-nil, zero value otherwise.

### GetDirectionSourceOk

`func (o *MetricComparison) GetDirectionSourceOk() (*string, bool)`

GetDirectionSourceOk returns a tuple with the DirectionSource field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetDirectionSource

`func (o *MetricComparison) SetDirectionSource(v string)`

SetDirectionSource sets DirectionSource field to given value.

### HasDirectionSource

`func (o *MetricComparison) HasDirectionSource() bool`

HasDirectionSource returns a boolean if a field has been set.

### GetInformational

`func (o *MetricComparison) GetInformational() bool`

GetInformational returns the Informational field if non-nil, zero value otherwise.

### GetInformationalOk

`func (o *MetricComparison) GetInformationalOk() (*bool, bool)`

GetInformationalOk returns a tuple with the Informational field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetInformational

`func (o *MetricComparison) SetInformational(v bool)`

SetInformational sets Informational field to given value.

### HasInformational

`func (o *MetricComparison) HasInformational() bool`

HasInformational returns a boolean if a field has been set.

### GetUnit

`func (o *MetricComparison) GetUnit() string`

GetUnit returns the Unit field if non-nil, zero value otherwise.

### GetUnitOk

`func (o *MetricComparison) GetUnitOk() (*string, bool)`

GetUnitOk returns a tuple with the Unit field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetUnit

`func (o *MetricComparison) SetUnit(v string)`

SetUnit sets Unit field to given value.

### HasUnit

`func (o *MetricComparison) HasUnit() bool`

HasUnit returns a boolean if a field has been set.

### SetUnitNil

`func (o *MetricComparison) SetUnitNil(b bool)`

 SetUnitNil sets the value for Unit to be an explicit nil

### UnsetUnit
`func (o *MetricComparison) UnsetUnit()`

UnsetUnit ensures that no value is present for Unit, not even an explicit nil
### GetPresentIn

`func (o *MetricComparison) GetPresentIn() PresentIn`

GetPresentIn returns the PresentIn field if non-nil, zero value otherwise.

### GetPresentInOk

`func (o *MetricComparison) GetPresentInOk() (*PresentIn, bool)`

GetPresentInOk returns a tuple with the PresentIn field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetPresentIn

`func (o *MetricComparison) SetPresentIn(v PresentIn)`

SetPresentIn sets PresentIn field to given value.


### GetVerdict

`func (o *MetricComparison) GetVerdict() Verdict`

GetVerdict returns the Verdict field if non-nil, zero value otherwise.

### GetVerdictOk

`func (o *MetricComparison) GetVerdictOk() (*Verdict, bool)`

GetVerdictOk returns a tuple with the Verdict field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetVerdict

`func (o *MetricComparison) SetVerdict(v Verdict)`

SetVerdict sets Verdict field to given value.


### SetVerdictNil

`func (o *MetricComparison) SetVerdictNil(b bool)`

 SetVerdictNil sets the value for Verdict to be an explicit nil

### UnsetVerdict
`func (o *MetricComparison) UnsetVerdict()`

UnsetVerdict ensures that no value is present for Verdict, not even an explicit nil
### GetDifference

`func (o *MetricComparison) GetDifference() MetricDifference`

GetDifference returns the Difference field if non-nil, zero value otherwise.

### GetDifferenceOk

`func (o *MetricComparison) GetDifferenceOk() (*MetricDifference, bool)`

GetDifferenceOk returns a tuple with the Difference field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetDifference

`func (o *MetricComparison) SetDifference(v MetricDifference)`

SetDifference sets Difference field to given value.

### HasDifference

`func (o *MetricComparison) HasDifference() bool`

HasDifference returns a boolean if a field has been set.

### SetDifferenceNil

`func (o *MetricComparison) SetDifferenceNil(b bool)`

 SetDifferenceNil sets the value for Difference to be an explicit nil

### UnsetDifference
`func (o *MetricComparison) UnsetDifference()`

UnsetDifference ensures that no value is present for Difference, not even an explicit nil
### GetMissing

`func (o *MetricComparison) GetMissing() int64`

GetMissing returns the Missing field if non-nil, zero value otherwise.

### GetMissingOk

`func (o *MetricComparison) GetMissingOk() (*int64, bool)`

GetMissingOk returns a tuple with the Missing field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetMissing

`func (o *MetricComparison) SetMissing(v int64)`

SetMissing sets Missing field to given value.


### GetOrderEffect

`func (o *MetricComparison) GetOrderEffect() OrderEffect`

GetOrderEffect returns the OrderEffect field if non-nil, zero value otherwise.

### GetOrderEffectOk

`func (o *MetricComparison) GetOrderEffectOk() (*OrderEffect, bool)`

GetOrderEffectOk returns a tuple with the OrderEffect field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetOrderEffect

`func (o *MetricComparison) SetOrderEffect(v OrderEffect)`

SetOrderEffect sets OrderEffect field to given value.

### HasOrderEffect

`func (o *MetricComparison) HasOrderEffect() bool`

HasOrderEffect returns a boolean if a field has been set.

### SetOrderEffectNil

`func (o *MetricComparison) SetOrderEffectNil(b bool)`

 SetOrderEffectNil sets the value for OrderEffect to be an explicit nil

### UnsetOrderEffect
`func (o *MetricComparison) UnsetOrderEffect()`

UnsetOrderEffect ensures that no value is present for OrderEffect, not even an explicit nil
### GetPooled

`func (o *MetricComparison) GetPooled() MetricPooled`

GetPooled returns the Pooled field if non-nil, zero value otherwise.

### GetPooledOk

`func (o *MetricComparison) GetPooledOk() (*MetricPooled, bool)`

GetPooledOk returns a tuple with the Pooled field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetPooled

`func (o *MetricComparison) SetPooled(v MetricPooled)`

SetPooled sets Pooled field to given value.

### HasPooled

`func (o *MetricComparison) HasPooled() bool`

HasPooled returns a boolean if a field has been set.

### SetPooledNil

`func (o *MetricComparison) SetPooledNil(b bool)`

 SetPooledNil sets the value for Pooled to be an explicit nil

### UnsetPooled
`func (o *MetricComparison) UnsetPooled()`

UnsetPooled ensures that no value is present for Pooled, not even an explicit nil

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


