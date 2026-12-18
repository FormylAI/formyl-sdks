# OrderEffect

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Mean** | **float64** |  | 
**Low** | **float64** | The 95% interval&#39;s low end. | 
**High** | **float64** | The 95% interval&#39;s high end. | 
**CasesFirst** | **int64** | Usable cases where the candidate ran first. | 
**CasesSecond** | **int64** | Usable cases where the candidate ran second. | 

## Methods

### NewOrderEffect

`func NewOrderEffect(mean float64, low float64, high float64, casesFirst int64, casesSecond int64, ) *OrderEffect`

NewOrderEffect instantiates a new OrderEffect object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewOrderEffectWithDefaults

`func NewOrderEffectWithDefaults() *OrderEffect`

NewOrderEffectWithDefaults instantiates a new OrderEffect object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetMean

`func (o *OrderEffect) GetMean() float64`

GetMean returns the Mean field if non-nil, zero value otherwise.

### GetMeanOk

`func (o *OrderEffect) GetMeanOk() (*float64, bool)`

GetMeanOk returns a tuple with the Mean field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetMean

`func (o *OrderEffect) SetMean(v float64)`

SetMean sets Mean field to given value.


### GetLow

`func (o *OrderEffect) GetLow() float64`

GetLow returns the Low field if non-nil, zero value otherwise.

### GetLowOk

`func (o *OrderEffect) GetLowOk() (*float64, bool)`

GetLowOk returns a tuple with the Low field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetLow

`func (o *OrderEffect) SetLow(v float64)`

SetLow sets Low field to given value.


### GetHigh

`func (o *OrderEffect) GetHigh() float64`

GetHigh returns the High field if non-nil, zero value otherwise.

### GetHighOk

`func (o *OrderEffect) GetHighOk() (*float64, bool)`

GetHighOk returns a tuple with the High field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetHigh

`func (o *OrderEffect) SetHigh(v float64)`

SetHigh sets High field to given value.


### GetCasesFirst

`func (o *OrderEffect) GetCasesFirst() int64`

GetCasesFirst returns the CasesFirst field if non-nil, zero value otherwise.

### GetCasesFirstOk

`func (o *OrderEffect) GetCasesFirstOk() (*int64, bool)`

GetCasesFirstOk returns a tuple with the CasesFirst field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetCasesFirst

`func (o *OrderEffect) SetCasesFirst(v int64)`

SetCasesFirst sets CasesFirst field to given value.


### GetCasesSecond

`func (o *OrderEffect) GetCasesSecond() int64`

GetCasesSecond returns the CasesSecond field if non-nil, zero value otherwise.

### GetCasesSecondOk

`func (o *OrderEffect) GetCasesSecondOk() (*int64, bool)`

GetCasesSecondOk returns a tuple with the CasesSecond field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetCasesSecond

`func (o *OrderEffect) SetCasesSecond(v int64)`

SetCasesSecond sets CasesSecond field to given value.



[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


