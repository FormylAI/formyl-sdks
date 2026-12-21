# Verdict

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Kind** | **string** |  | 
**Mean** | **NullableFloat64** | The mean difference; null with no cases. | 
**Low** | **NullableFloat64** | The interval&#39;s low end (95%, or the request&#39;s &#x60;level&#x60;); null with no cases. | 
**High** | **NullableFloat64** | The interval&#39;s high end (95%, or the request&#39;s &#x60;level&#x60;); null with no cases. | 
**N** | **int64** | The cases compared, unchanged ones included. | 
**SignTest** | [**VerdictSignTest**](VerdictSignTest.md) |  | 
**NoiseBecause** | Pointer to **[]string** | 1.54.0. Why a &#x60;within_noise&#x60; verdict isn&#39;t better or worse, never null: &#x60;interval&#x60; (the 95% interval includes zero; an end exactly at zero includes it), &#x60;sign_test&#x60; (p ≥ 0.05, or more changed cases moved against the interval), or both, in that order. Empty for every other kind. Each a string (more values may come). Always answered by 1.54.0; absent from an older api. | [optional] 
**LimitBound** | Pointer to [**NullableVerdictLimitBound**](VerdictLimitBound.md) |  | [optional] 
**LimitBoundBecause** | Pointer to **NullableString** | 1.61.0. Why a score with a known range has no &#x60;limitBound&#x60;: &#x60;too_many_values&#x60; (more distinct values than its bound can be computed for within the comparison&#39;s time, its own or what the comparison&#39;s other bounds, cheaper ones first, leave of it); &#x60;values_out_of_range&#x60; (1.61.1: a stored trial of a compared case lies outside the scorer&#39;s scale, possible only for scores stored before 1.61.0). At a &#x60;level&#x60; of 0.99 or more (1.62.0), &#x60;too_many_values&#x60; also when the bound would have fewer than 10,000 draws. Null otherwise. Each a string (more values may come). | [optional] 

## Methods

### NewVerdict

`func NewVerdict(kind string, mean NullableFloat64, low NullableFloat64, high NullableFloat64, n int64, signTest VerdictSignTest, ) *Verdict`

NewVerdict instantiates a new Verdict object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewVerdictWithDefaults

`func NewVerdictWithDefaults() *Verdict`

NewVerdictWithDefaults instantiates a new Verdict object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetKind

`func (o *Verdict) GetKind() string`

GetKind returns the Kind field if non-nil, zero value otherwise.

### GetKindOk

`func (o *Verdict) GetKindOk() (*string, bool)`

GetKindOk returns a tuple with the Kind field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetKind

`func (o *Verdict) SetKind(v string)`

SetKind sets Kind field to given value.


### GetMean

`func (o *Verdict) GetMean() float64`

GetMean returns the Mean field if non-nil, zero value otherwise.

### GetMeanOk

`func (o *Verdict) GetMeanOk() (*float64, bool)`

GetMeanOk returns a tuple with the Mean field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetMean

`func (o *Verdict) SetMean(v float64)`

SetMean sets Mean field to given value.


### SetMeanNil

`func (o *Verdict) SetMeanNil(b bool)`

 SetMeanNil sets the value for Mean to be an explicit nil

### UnsetMean
`func (o *Verdict) UnsetMean()`

UnsetMean ensures that no value is present for Mean, not even an explicit nil
### GetLow

`func (o *Verdict) GetLow() float64`

GetLow returns the Low field if non-nil, zero value otherwise.

### GetLowOk

`func (o *Verdict) GetLowOk() (*float64, bool)`

GetLowOk returns a tuple with the Low field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetLow

`func (o *Verdict) SetLow(v float64)`

SetLow sets Low field to given value.


### SetLowNil

`func (o *Verdict) SetLowNil(b bool)`

 SetLowNil sets the value for Low to be an explicit nil

### UnsetLow
`func (o *Verdict) UnsetLow()`

UnsetLow ensures that no value is present for Low, not even an explicit nil
### GetHigh

`func (o *Verdict) GetHigh() float64`

GetHigh returns the High field if non-nil, zero value otherwise.

### GetHighOk

`func (o *Verdict) GetHighOk() (*float64, bool)`

GetHighOk returns a tuple with the High field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetHigh

`func (o *Verdict) SetHigh(v float64)`

SetHigh sets High field to given value.


### SetHighNil

`func (o *Verdict) SetHighNil(b bool)`

 SetHighNil sets the value for High to be an explicit nil

### UnsetHigh
`func (o *Verdict) UnsetHigh()`

UnsetHigh ensures that no value is present for High, not even an explicit nil
### GetN

`func (o *Verdict) GetN() int64`

GetN returns the N field if non-nil, zero value otherwise.

### GetNOk

`func (o *Verdict) GetNOk() (*int64, bool)`

GetNOk returns a tuple with the N field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetN

`func (o *Verdict) SetN(v int64)`

SetN sets N field to given value.


### GetSignTest

`func (o *Verdict) GetSignTest() VerdictSignTest`

GetSignTest returns the SignTest field if non-nil, zero value otherwise.

### GetSignTestOk

`func (o *Verdict) GetSignTestOk() (*VerdictSignTest, bool)`

GetSignTestOk returns a tuple with the SignTest field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetSignTest

`func (o *Verdict) SetSignTest(v VerdictSignTest)`

SetSignTest sets SignTest field to given value.


### GetNoiseBecause

`func (o *Verdict) GetNoiseBecause() []string`

GetNoiseBecause returns the NoiseBecause field if non-nil, zero value otherwise.

### GetNoiseBecauseOk

`func (o *Verdict) GetNoiseBecauseOk() (*[]string, bool)`

GetNoiseBecauseOk returns a tuple with the NoiseBecause field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetNoiseBecause

`func (o *Verdict) SetNoiseBecause(v []string)`

SetNoiseBecause sets NoiseBecause field to given value.

### HasNoiseBecause

`func (o *Verdict) HasNoiseBecause() bool`

HasNoiseBecause returns a boolean if a field has been set.

### GetLimitBound

`func (o *Verdict) GetLimitBound() VerdictLimitBound`

GetLimitBound returns the LimitBound field if non-nil, zero value otherwise.

### GetLimitBoundOk

`func (o *Verdict) GetLimitBoundOk() (*VerdictLimitBound, bool)`

GetLimitBoundOk returns a tuple with the LimitBound field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetLimitBound

`func (o *Verdict) SetLimitBound(v VerdictLimitBound)`

SetLimitBound sets LimitBound field to given value.

### HasLimitBound

`func (o *Verdict) HasLimitBound() bool`

HasLimitBound returns a boolean if a field has been set.

### SetLimitBoundNil

`func (o *Verdict) SetLimitBoundNil(b bool)`

 SetLimitBoundNil sets the value for LimitBound to be an explicit nil

### UnsetLimitBound
`func (o *Verdict) UnsetLimitBound()`

UnsetLimitBound ensures that no value is present for LimitBound, not even an explicit nil
### GetLimitBoundBecause

`func (o *Verdict) GetLimitBoundBecause() string`

GetLimitBoundBecause returns the LimitBoundBecause field if non-nil, zero value otherwise.

### GetLimitBoundBecauseOk

`func (o *Verdict) GetLimitBoundBecauseOk() (*string, bool)`

GetLimitBoundBecauseOk returns a tuple with the LimitBoundBecause field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetLimitBoundBecause

`func (o *Verdict) SetLimitBoundBecause(v string)`

SetLimitBoundBecause sets LimitBoundBecause field to given value.

### HasLimitBoundBecause

`func (o *Verdict) HasLimitBoundBecause() bool`

HasLimitBoundBecause returns a boolean if a field has been set.

### SetLimitBoundBecauseNil

`func (o *Verdict) SetLimitBoundBecauseNil(b bool)`

 SetLimitBoundBecauseNil sets the value for LimitBoundBecause to be an explicit nil

### UnsetLimitBoundBecause
`func (o *Verdict) UnsetLimitBoundBecause()`

UnsetLimitBoundBecause ensures that no value is present for LimitBoundBecause, not even an explicit nil

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


