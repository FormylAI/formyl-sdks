# MetricCaseComparisonPageMetric

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Name** | **string** |  | 
**BuiltIn** | **bool** | True for &#x60;agent_error_rate&#x60;, formyl&#39;s own. | 
**Direction** | **string** | Which way is better, as the comparison&#39;s &#x60;MetricComparison.direction&#x60; gives it. | 
**DirectionSource** | **string** | As &#x60;MetricComparison.directionSource&#x60;. A plain string, not an enum, so it can gain values. | 
**Unit** | **NullableString** |  | 

## Methods

### NewMetricCaseComparisonPageMetric

`func NewMetricCaseComparisonPageMetric(name string, builtIn bool, direction string, directionSource string, unit NullableString, ) *MetricCaseComparisonPageMetric`

NewMetricCaseComparisonPageMetric instantiates a new MetricCaseComparisonPageMetric object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewMetricCaseComparisonPageMetricWithDefaults

`func NewMetricCaseComparisonPageMetricWithDefaults() *MetricCaseComparisonPageMetric`

NewMetricCaseComparisonPageMetricWithDefaults instantiates a new MetricCaseComparisonPageMetric object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetName

`func (o *MetricCaseComparisonPageMetric) GetName() string`

GetName returns the Name field if non-nil, zero value otherwise.

### GetNameOk

`func (o *MetricCaseComparisonPageMetric) GetNameOk() (*string, bool)`

GetNameOk returns a tuple with the Name field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetName

`func (o *MetricCaseComparisonPageMetric) SetName(v string)`

SetName sets Name field to given value.


### GetBuiltIn

`func (o *MetricCaseComparisonPageMetric) GetBuiltIn() bool`

GetBuiltIn returns the BuiltIn field if non-nil, zero value otherwise.

### GetBuiltInOk

`func (o *MetricCaseComparisonPageMetric) GetBuiltInOk() (*bool, bool)`

GetBuiltInOk returns a tuple with the BuiltIn field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetBuiltIn

`func (o *MetricCaseComparisonPageMetric) SetBuiltIn(v bool)`

SetBuiltIn sets BuiltIn field to given value.


### GetDirection

`func (o *MetricCaseComparisonPageMetric) GetDirection() string`

GetDirection returns the Direction field if non-nil, zero value otherwise.

### GetDirectionOk

`func (o *MetricCaseComparisonPageMetric) GetDirectionOk() (*string, bool)`

GetDirectionOk returns a tuple with the Direction field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetDirection

`func (o *MetricCaseComparisonPageMetric) SetDirection(v string)`

SetDirection sets Direction field to given value.


### GetDirectionSource

`func (o *MetricCaseComparisonPageMetric) GetDirectionSource() string`

GetDirectionSource returns the DirectionSource field if non-nil, zero value otherwise.

### GetDirectionSourceOk

`func (o *MetricCaseComparisonPageMetric) GetDirectionSourceOk() (*string, bool)`

GetDirectionSourceOk returns a tuple with the DirectionSource field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetDirectionSource

`func (o *MetricCaseComparisonPageMetric) SetDirectionSource(v string)`

SetDirectionSource sets DirectionSource field to given value.


### GetUnit

`func (o *MetricCaseComparisonPageMetric) GetUnit() string`

GetUnit returns the Unit field if non-nil, zero value otherwise.

### GetUnitOk

`func (o *MetricCaseComparisonPageMetric) GetUnitOk() (*string, bool)`

GetUnitOk returns a tuple with the Unit field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetUnit

`func (o *MetricCaseComparisonPageMetric) SetUnit(v string)`

SetUnit sets Unit field to given value.


### SetUnitNil

`func (o *MetricCaseComparisonPageMetric) SetUnitNil(b bool)`

 SetUnitNil sets the value for Unit to be an explicit nil

### UnsetUnit
`func (o *MetricCaseComparisonPageMetric) UnsetUnit()`

UnsetUnit ensures that no value is present for Unit, not even an explicit nil

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


