# MetricDifference

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Mean** | **NullableFloat64** | The mean difference; null with no cases. | 
**Low** | **NullableFloat64** | The 95% interval&#39;s low end; null with no cases. | 
**High** | **NullableFloat64** | The 95% interval&#39;s high end; null with no cases. | 
**N** | **int64** | The cases compared, unchanged ones included. | 

## Methods

### NewMetricDifference

`func NewMetricDifference(mean NullableFloat64, low NullableFloat64, high NullableFloat64, n int64, ) *MetricDifference`

NewMetricDifference instantiates a new MetricDifference object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewMetricDifferenceWithDefaults

`func NewMetricDifferenceWithDefaults() *MetricDifference`

NewMetricDifferenceWithDefaults instantiates a new MetricDifference object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetMean

`func (o *MetricDifference) GetMean() float64`

GetMean returns the Mean field if non-nil, zero value otherwise.

### GetMeanOk

`func (o *MetricDifference) GetMeanOk() (*float64, bool)`

GetMeanOk returns a tuple with the Mean field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetMean

`func (o *MetricDifference) SetMean(v float64)`

SetMean sets Mean field to given value.


### SetMeanNil

`func (o *MetricDifference) SetMeanNil(b bool)`

 SetMeanNil sets the value for Mean to be an explicit nil

### UnsetMean
`func (o *MetricDifference) UnsetMean()`

UnsetMean ensures that no value is present for Mean, not even an explicit nil
### GetLow

`func (o *MetricDifference) GetLow() float64`

GetLow returns the Low field if non-nil, zero value otherwise.

### GetLowOk

`func (o *MetricDifference) GetLowOk() (*float64, bool)`

GetLowOk returns a tuple with the Low field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetLow

`func (o *MetricDifference) SetLow(v float64)`

SetLow sets Low field to given value.


### SetLowNil

`func (o *MetricDifference) SetLowNil(b bool)`

 SetLowNil sets the value for Low to be an explicit nil

### UnsetLow
`func (o *MetricDifference) UnsetLow()`

UnsetLow ensures that no value is present for Low, not even an explicit nil
### GetHigh

`func (o *MetricDifference) GetHigh() float64`

GetHigh returns the High field if non-nil, zero value otherwise.

### GetHighOk

`func (o *MetricDifference) GetHighOk() (*float64, bool)`

GetHighOk returns a tuple with the High field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetHigh

`func (o *MetricDifference) SetHigh(v float64)`

SetHigh sets High field to given value.


### SetHighNil

`func (o *MetricDifference) SetHighNil(b bool)`

 SetHighNil sets the value for High to be an explicit nil

### UnsetHigh
`func (o *MetricDifference) UnsetHigh()`

UnsetHigh ensures that no value is present for High, not even an explicit nil
### GetN

`func (o *MetricDifference) GetN() int64`

GetN returns the N field if non-nil, zero value otherwise.

### GetNOk

`func (o *MetricDifference) GetNOk() (*int64, bool)`

GetNOk returns a tuple with the N field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetN

`func (o *MetricDifference) SetN(v int64)`

SetN sets N field to given value.



[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


