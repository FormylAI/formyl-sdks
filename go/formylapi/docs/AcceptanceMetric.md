# AcceptanceMetric

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Metric** | **string** | The metric&#39;s name. | 
**Over** | Pointer to **float64** | 1.63.0. A share limit&#39;s threshold: the share above it. | [optional] 
**Under** | Pointer to **float64** | 1.63.0. A share limit&#39;s threshold: the share below it. | [optional] 

## Methods

### NewAcceptanceMetric

`func NewAcceptanceMetric(metric string, ) *AcceptanceMetric`

NewAcceptanceMetric instantiates a new AcceptanceMetric object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewAcceptanceMetricWithDefaults

`func NewAcceptanceMetricWithDefaults() *AcceptanceMetric`

NewAcceptanceMetricWithDefaults instantiates a new AcceptanceMetric object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetMetric

`func (o *AcceptanceMetric) GetMetric() string`

GetMetric returns the Metric field if non-nil, zero value otherwise.

### GetMetricOk

`func (o *AcceptanceMetric) GetMetricOk() (*string, bool)`

GetMetricOk returns a tuple with the Metric field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetMetric

`func (o *AcceptanceMetric) SetMetric(v string)`

SetMetric sets Metric field to given value.


### GetOver

`func (o *AcceptanceMetric) GetOver() float64`

GetOver returns the Over field if non-nil, zero value otherwise.

### GetOverOk

`func (o *AcceptanceMetric) GetOverOk() (*float64, bool)`

GetOverOk returns a tuple with the Over field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetOver

`func (o *AcceptanceMetric) SetOver(v float64)`

SetOver sets Over field to given value.

### HasOver

`func (o *AcceptanceMetric) HasOver() bool`

HasOver returns a boolean if a field has been set.

### GetUnder

`func (o *AcceptanceMetric) GetUnder() float64`

GetUnder returns the Under field if non-nil, zero value otherwise.

### GetUnderOk

`func (o *AcceptanceMetric) GetUnderOk() (*float64, bool)`

GetUnderOk returns a tuple with the Under field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetUnder

`func (o *AcceptanceMetric) SetUnder(v float64)`

SetUnder sets Under field to given value.

### HasUnder

`func (o *AcceptanceMetric) HasUnder() bool`

HasUnder returns a boolean if a field has been set.


[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


