# ComparisonEstimateTarget

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Scorer** | [**NullableEstimateScorer**](EstimateScorer.md) | The scorer sized; null for a metric. | 
**Metric** | **NullableString** | The metric sized; null for a scorer. | 
**Direction** | **string** | &#x60;higher_is_better&#x60; or &#x60;lower_is_better&#x60;, as &#x60;getComparison&#x60; gives it. | 
**ValueType** | **string** | The scorer&#39;s value type; &#x60;number&#x60; for a metric. | 
**Over** | Pointer to **float64** | 1.63.0. The threshold of a share target asked with &#x60;over&#x60;. | [optional] 
**Under** | Pointer to **float64** | 1.63.0. The threshold of a share target asked with &#x60;under&#x60;. | [optional] 

## Methods

### NewComparisonEstimateTarget

`func NewComparisonEstimateTarget(scorer NullableEstimateScorer, metric NullableString, direction string, valueType string, ) *ComparisonEstimateTarget`

NewComparisonEstimateTarget instantiates a new ComparisonEstimateTarget object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewComparisonEstimateTargetWithDefaults

`func NewComparisonEstimateTargetWithDefaults() *ComparisonEstimateTarget`

NewComparisonEstimateTargetWithDefaults instantiates a new ComparisonEstimateTarget object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetScorer

`func (o *ComparisonEstimateTarget) GetScorer() EstimateScorer`

GetScorer returns the Scorer field if non-nil, zero value otherwise.

### GetScorerOk

`func (o *ComparisonEstimateTarget) GetScorerOk() (*EstimateScorer, bool)`

GetScorerOk returns a tuple with the Scorer field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetScorer

`func (o *ComparisonEstimateTarget) SetScorer(v EstimateScorer)`

SetScorer sets Scorer field to given value.


### SetScorerNil

`func (o *ComparisonEstimateTarget) SetScorerNil(b bool)`

 SetScorerNil sets the value for Scorer to be an explicit nil

### UnsetScorer
`func (o *ComparisonEstimateTarget) UnsetScorer()`

UnsetScorer ensures that no value is present for Scorer, not even an explicit nil
### GetMetric

`func (o *ComparisonEstimateTarget) GetMetric() string`

GetMetric returns the Metric field if non-nil, zero value otherwise.

### GetMetricOk

`func (o *ComparisonEstimateTarget) GetMetricOk() (*string, bool)`

GetMetricOk returns a tuple with the Metric field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetMetric

`func (o *ComparisonEstimateTarget) SetMetric(v string)`

SetMetric sets Metric field to given value.


### SetMetricNil

`func (o *ComparisonEstimateTarget) SetMetricNil(b bool)`

 SetMetricNil sets the value for Metric to be an explicit nil

### UnsetMetric
`func (o *ComparisonEstimateTarget) UnsetMetric()`

UnsetMetric ensures that no value is present for Metric, not even an explicit nil
### GetDirection

`func (o *ComparisonEstimateTarget) GetDirection() string`

GetDirection returns the Direction field if non-nil, zero value otherwise.

### GetDirectionOk

`func (o *ComparisonEstimateTarget) GetDirectionOk() (*string, bool)`

GetDirectionOk returns a tuple with the Direction field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetDirection

`func (o *ComparisonEstimateTarget) SetDirection(v string)`

SetDirection sets Direction field to given value.


### GetValueType

`func (o *ComparisonEstimateTarget) GetValueType() string`

GetValueType returns the ValueType field if non-nil, zero value otherwise.

### GetValueTypeOk

`func (o *ComparisonEstimateTarget) GetValueTypeOk() (*string, bool)`

GetValueTypeOk returns a tuple with the ValueType field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetValueType

`func (o *ComparisonEstimateTarget) SetValueType(v string)`

SetValueType sets ValueType field to given value.


### GetOver

`func (o *ComparisonEstimateTarget) GetOver() float64`

GetOver returns the Over field if non-nil, zero value otherwise.

### GetOverOk

`func (o *ComparisonEstimateTarget) GetOverOk() (*float64, bool)`

GetOverOk returns a tuple with the Over field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetOver

`func (o *ComparisonEstimateTarget) SetOver(v float64)`

SetOver sets Over field to given value.

### HasOver

`func (o *ComparisonEstimateTarget) HasOver() bool`

HasOver returns a boolean if a field has been set.

### GetUnder

`func (o *ComparisonEstimateTarget) GetUnder() float64`

GetUnder returns the Under field if non-nil, zero value otherwise.

### GetUnderOk

`func (o *ComparisonEstimateTarget) GetUnderOk() (*float64, bool)`

GetUnderOk returns a tuple with the Under field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetUnder

`func (o *ComparisonEstimateTarget) SetUnder(v float64)`

SetUnder sets Under field to given value.

### HasUnder

`func (o *ComparisonEstimateTarget) HasUnder() bool`

HasUnder returns a boolean if a field has been set.


[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


