# ComparisonEstimateAssumed

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Limit** | **float64** |  | 
**Effect** | **float64** |  | 
**Power** | **float64** |  | 
**Trials** | **int64** |  | 
**Cases** | **int64** |  | 
**Arms** | **string** | &#x60;both&#x60; or &#x60;candidate&#x60;. | 
**Gain** | Pointer to **NullableFloat64** | The range&#39;s second end as sent (1.60.0), null for a one-sided limit. Optional: missing from an older api, whose answer is a one-sided limit&#39;s. | [optional] 

## Methods

### NewComparisonEstimateAssumed

`func NewComparisonEstimateAssumed(limit float64, effect float64, power float64, trials int64, cases int64, arms string, ) *ComparisonEstimateAssumed`

NewComparisonEstimateAssumed instantiates a new ComparisonEstimateAssumed object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewComparisonEstimateAssumedWithDefaults

`func NewComparisonEstimateAssumedWithDefaults() *ComparisonEstimateAssumed`

NewComparisonEstimateAssumedWithDefaults instantiates a new ComparisonEstimateAssumed object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetLimit

`func (o *ComparisonEstimateAssumed) GetLimit() float64`

GetLimit returns the Limit field if non-nil, zero value otherwise.

### GetLimitOk

`func (o *ComparisonEstimateAssumed) GetLimitOk() (*float64, bool)`

GetLimitOk returns a tuple with the Limit field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetLimit

`func (o *ComparisonEstimateAssumed) SetLimit(v float64)`

SetLimit sets Limit field to given value.


### GetEffect

`func (o *ComparisonEstimateAssumed) GetEffect() float64`

GetEffect returns the Effect field if non-nil, zero value otherwise.

### GetEffectOk

`func (o *ComparisonEstimateAssumed) GetEffectOk() (*float64, bool)`

GetEffectOk returns a tuple with the Effect field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetEffect

`func (o *ComparisonEstimateAssumed) SetEffect(v float64)`

SetEffect sets Effect field to given value.


### GetPower

`func (o *ComparisonEstimateAssumed) GetPower() float64`

GetPower returns the Power field if non-nil, zero value otherwise.

### GetPowerOk

`func (o *ComparisonEstimateAssumed) GetPowerOk() (*float64, bool)`

GetPowerOk returns a tuple with the Power field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetPower

`func (o *ComparisonEstimateAssumed) SetPower(v float64)`

SetPower sets Power field to given value.


### GetTrials

`func (o *ComparisonEstimateAssumed) GetTrials() int64`

GetTrials returns the Trials field if non-nil, zero value otherwise.

### GetTrialsOk

`func (o *ComparisonEstimateAssumed) GetTrialsOk() (*int64, bool)`

GetTrialsOk returns a tuple with the Trials field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetTrials

`func (o *ComparisonEstimateAssumed) SetTrials(v int64)`

SetTrials sets Trials field to given value.


### GetCases

`func (o *ComparisonEstimateAssumed) GetCases() int64`

GetCases returns the Cases field if non-nil, zero value otherwise.

### GetCasesOk

`func (o *ComparisonEstimateAssumed) GetCasesOk() (*int64, bool)`

GetCasesOk returns a tuple with the Cases field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetCases

`func (o *ComparisonEstimateAssumed) SetCases(v int64)`

SetCases sets Cases field to given value.


### GetArms

`func (o *ComparisonEstimateAssumed) GetArms() string`

GetArms returns the Arms field if non-nil, zero value otherwise.

### GetArmsOk

`func (o *ComparisonEstimateAssumed) GetArmsOk() (*string, bool)`

GetArmsOk returns a tuple with the Arms field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetArms

`func (o *ComparisonEstimateAssumed) SetArms(v string)`

SetArms sets Arms field to given value.


### GetGain

`func (o *ComparisonEstimateAssumed) GetGain() float64`

GetGain returns the Gain field if non-nil, zero value otherwise.

### GetGainOk

`func (o *ComparisonEstimateAssumed) GetGainOk() (*float64, bool)`

GetGainOk returns a tuple with the Gain field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetGain

`func (o *ComparisonEstimateAssumed) SetGain(v float64)`

SetGain sets Gain field to given value.

### HasGain

`func (o *ComparisonEstimateAssumed) HasGain() bool`

HasGain returns a boolean if a field has been set.

### SetGainNil

`func (o *ComparisonEstimateAssumed) SetGainNil(b bool)`

 SetGainNil sets the value for Gain to be an explicit nil

### UnsetGain
`func (o *ComparisonEstimateAssumed) UnsetGain()`

UnsetGain ensures that no value is present for Gain, not even an explicit nil

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


