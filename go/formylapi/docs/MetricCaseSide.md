# MetricCaseSide

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Value** | **NullableFloat64** | The case&#39;s value as its verdict computes it; null with no usable trial. | 
**Trials** | [**[]MetricCaseSideTrialsInner**](MetricCaseSideTrialsInner.md) | Each completed trial, by trial. | 

## Methods

### NewMetricCaseSide

`func NewMetricCaseSide(value NullableFloat64, trials []MetricCaseSideTrialsInner, ) *MetricCaseSide`

NewMetricCaseSide instantiates a new MetricCaseSide object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewMetricCaseSideWithDefaults

`func NewMetricCaseSideWithDefaults() *MetricCaseSide`

NewMetricCaseSideWithDefaults instantiates a new MetricCaseSide object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetValue

`func (o *MetricCaseSide) GetValue() float64`

GetValue returns the Value field if non-nil, zero value otherwise.

### GetValueOk

`func (o *MetricCaseSide) GetValueOk() (*float64, bool)`

GetValueOk returns a tuple with the Value field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetValue

`func (o *MetricCaseSide) SetValue(v float64)`

SetValue sets Value field to given value.


### SetValueNil

`func (o *MetricCaseSide) SetValueNil(b bool)`

 SetValueNil sets the value for Value to be an explicit nil

### UnsetValue
`func (o *MetricCaseSide) UnsetValue()`

UnsetValue ensures that no value is present for Value, not even an explicit nil
### GetTrials

`func (o *MetricCaseSide) GetTrials() []MetricCaseSideTrialsInner`

GetTrials returns the Trials field if non-nil, zero value otherwise.

### GetTrialsOk

`func (o *MetricCaseSide) GetTrialsOk() (*[]MetricCaseSideTrialsInner, bool)`

GetTrialsOk returns a tuple with the Trials field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetTrials

`func (o *MetricCaseSide) SetTrials(v []MetricCaseSideTrialsInner)`

SetTrials sets Trials field to given value.



[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


