# ComparisonGroup

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Label** | **string** | The value as written (&#x60;4&#x60;, &#x60;true&#x60;, &#x60;search&#x60;), a bin&#39;s range (&#x60;&lt; 11&#x60;, &#x60;11 to &lt; 21&#x60;, &#x60;≥ 21&#x60;), or &#x60;(not set)&#x60;. | 
**Value** | [**NullableComparisonGroupValue**](ComparisonGroupValue.md) |  | 
**Range** | [**NullableComparisonGroupRange**](ComparisonGroupRange.md) |  | 
**Cases** | **int64** | The candidate&#39;s matched cases in the group. | 
**Metrics** | [**[]GroupMetric**](GroupMetric.md) | Each output metric both runs carry and each declared ratio, by name; never &#x60;agent_error_rate&#x60;. | 

## Methods

### NewComparisonGroup

`func NewComparisonGroup(label string, value NullableComparisonGroupValue, range_ NullableComparisonGroupRange, cases int64, metrics []GroupMetric, ) *ComparisonGroup`

NewComparisonGroup instantiates a new ComparisonGroup object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewComparisonGroupWithDefaults

`func NewComparisonGroupWithDefaults() *ComparisonGroup`

NewComparisonGroupWithDefaults instantiates a new ComparisonGroup object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetLabel

`func (o *ComparisonGroup) GetLabel() string`

GetLabel returns the Label field if non-nil, zero value otherwise.

### GetLabelOk

`func (o *ComparisonGroup) GetLabelOk() (*string, bool)`

GetLabelOk returns a tuple with the Label field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetLabel

`func (o *ComparisonGroup) SetLabel(v string)`

SetLabel sets Label field to given value.


### GetValue

`func (o *ComparisonGroup) GetValue() ComparisonGroupValue`

GetValue returns the Value field if non-nil, zero value otherwise.

### GetValueOk

`func (o *ComparisonGroup) GetValueOk() (*ComparisonGroupValue, bool)`

GetValueOk returns a tuple with the Value field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetValue

`func (o *ComparisonGroup) SetValue(v ComparisonGroupValue)`

SetValue sets Value field to given value.


### SetValueNil

`func (o *ComparisonGroup) SetValueNil(b bool)`

 SetValueNil sets the value for Value to be an explicit nil

### UnsetValue
`func (o *ComparisonGroup) UnsetValue()`

UnsetValue ensures that no value is present for Value, not even an explicit nil
### GetRange

`func (o *ComparisonGroup) GetRange() ComparisonGroupRange`

GetRange returns the Range field if non-nil, zero value otherwise.

### GetRangeOk

`func (o *ComparisonGroup) GetRangeOk() (*ComparisonGroupRange, bool)`

GetRangeOk returns a tuple with the Range field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetRange

`func (o *ComparisonGroup) SetRange(v ComparisonGroupRange)`

SetRange sets Range field to given value.


### SetRangeNil

`func (o *ComparisonGroup) SetRangeNil(b bool)`

 SetRangeNil sets the value for Range to be an explicit nil

### UnsetRange
`func (o *ComparisonGroup) UnsetRange()`

UnsetRange ensures that no value is present for Range, not even an explicit nil
### GetCases

`func (o *ComparisonGroup) GetCases() int64`

GetCases returns the Cases field if non-nil, zero value otherwise.

### GetCasesOk

`func (o *ComparisonGroup) GetCasesOk() (*int64, bool)`

GetCasesOk returns a tuple with the Cases field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetCases

`func (o *ComparisonGroup) SetCases(v int64)`

SetCases sets Cases field to given value.


### GetMetrics

`func (o *ComparisonGroup) GetMetrics() []GroupMetric`

GetMetrics returns the Metrics field if non-nil, zero value otherwise.

### GetMetricsOk

`func (o *ComparisonGroup) GetMetricsOk() (*[]GroupMetric, bool)`

GetMetricsOk returns a tuple with the Metrics field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetMetrics

`func (o *ComparisonGroup) SetMetrics(v []GroupMetric)`

SetMetrics sets Metrics field to given value.



[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


