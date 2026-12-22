# AcceptanceFailureTarget

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Scorer** | **string** | The scorer&#39;s name, as the check named it. | 
**Metric** | **string** | The metric&#39;s name. | 
**Over** | Pointer to **float64** | 1.63.0. A share limit&#39;s threshold: the share above it. | [optional] 
**Under** | Pointer to **float64** | 1.63.0. A share limit&#39;s threshold: the share below it. | [optional] 

## Methods

### NewAcceptanceFailureTarget

`func NewAcceptanceFailureTarget(scorer string, metric string, ) *AcceptanceFailureTarget`

NewAcceptanceFailureTarget instantiates a new AcceptanceFailureTarget object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewAcceptanceFailureTargetWithDefaults

`func NewAcceptanceFailureTargetWithDefaults() *AcceptanceFailureTarget`

NewAcceptanceFailureTargetWithDefaults instantiates a new AcceptanceFailureTarget object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetScorer

`func (o *AcceptanceFailureTarget) GetScorer() string`

GetScorer returns the Scorer field if non-nil, zero value otherwise.

### GetScorerOk

`func (o *AcceptanceFailureTarget) GetScorerOk() (*string, bool)`

GetScorerOk returns a tuple with the Scorer field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetScorer

`func (o *AcceptanceFailureTarget) SetScorer(v string)`

SetScorer sets Scorer field to given value.


### GetMetric

`func (o *AcceptanceFailureTarget) GetMetric() string`

GetMetric returns the Metric field if non-nil, zero value otherwise.

### GetMetricOk

`func (o *AcceptanceFailureTarget) GetMetricOk() (*string, bool)`

GetMetricOk returns a tuple with the Metric field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetMetric

`func (o *AcceptanceFailureTarget) SetMetric(v string)`

SetMetric sets Metric field to given value.


### GetOver

`func (o *AcceptanceFailureTarget) GetOver() float64`

GetOver returns the Over field if non-nil, zero value otherwise.

### GetOverOk

`func (o *AcceptanceFailureTarget) GetOverOk() (*float64, bool)`

GetOverOk returns a tuple with the Over field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetOver

`func (o *AcceptanceFailureTarget) SetOver(v float64)`

SetOver sets Over field to given value.

### HasOver

`func (o *AcceptanceFailureTarget) HasOver() bool`

HasOver returns a boolean if a field has been set.

### GetUnder

`func (o *AcceptanceFailureTarget) GetUnder() float64`

GetUnder returns the Under field if non-nil, zero value otherwise.

### GetUnderOk

`func (o *AcceptanceFailureTarget) GetUnderOk() (*float64, bool)`

GetUnderOk returns a tuple with the Under field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetUnder

`func (o *AcceptanceFailureTarget) SetUnder(v float64)`

SetUnder sets Under field to given value.

### HasUnder

`func (o *AcceptanceFailureTarget) HasUnder() bool`

HasUnder returns a boolean if a field has been set.


[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


