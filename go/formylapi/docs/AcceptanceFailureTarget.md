# AcceptanceFailureTarget

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Scorer** | **string** | The scorer&#39;s name, as the check named it. | 
**Metric** | **string** | The metric&#39;s name. | 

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



[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


