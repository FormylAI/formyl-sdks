# MetricComparison

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Metric** | **string** |  | 
**BuiltIn** | **bool** | True for &#x60;agent_error_rate&#x60;, formyl&#39;s own (per matched case, the share of its trials whose agent failed), listed first; false for a metric of the outputs. | 
**Direction** | **string** |  | 
**PresentIn** | [**PresentIn**](PresentIn.md) |  | 
**Verdict** | [**NullableVerdict**](Verdict.md) | For a metric both runs&#39; outputs carry; null otherwise. | 
**Missing** | **int64** | Trials of the matched cases completed &#x60;ok&#x60; without the metric, both runs together. | 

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



[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


