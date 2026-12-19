# PooledSums

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Numerator** | **float64** | Σ of the cases&#39; mean numerators. | 
**Denominator** | **float64** | Σ of the cases&#39; mean denominators. | 
**Total** | **NullableFloat64** | Σ numerator / Σ denominator; null when the denominator sums to 0. | 

## Methods

### NewPooledSums

`func NewPooledSums(numerator float64, denominator float64, total NullableFloat64, ) *PooledSums`

NewPooledSums instantiates a new PooledSums object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewPooledSumsWithDefaults

`func NewPooledSumsWithDefaults() *PooledSums`

NewPooledSumsWithDefaults instantiates a new PooledSums object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetNumerator

`func (o *PooledSums) GetNumerator() float64`

GetNumerator returns the Numerator field if non-nil, zero value otherwise.

### GetNumeratorOk

`func (o *PooledSums) GetNumeratorOk() (*float64, bool)`

GetNumeratorOk returns a tuple with the Numerator field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetNumerator

`func (o *PooledSums) SetNumerator(v float64)`

SetNumerator sets Numerator field to given value.


### GetDenominator

`func (o *PooledSums) GetDenominator() float64`

GetDenominator returns the Denominator field if non-nil, zero value otherwise.

### GetDenominatorOk

`func (o *PooledSums) GetDenominatorOk() (*float64, bool)`

GetDenominatorOk returns a tuple with the Denominator field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetDenominator

`func (o *PooledSums) SetDenominator(v float64)`

SetDenominator sets Denominator field to given value.


### GetTotal

`func (o *PooledSums) GetTotal() float64`

GetTotal returns the Total field if non-nil, zero value otherwise.

### GetTotalOk

`func (o *PooledSums) GetTotalOk() (*float64, bool)`

GetTotalOk returns a tuple with the Total field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetTotal

`func (o *PooledSums) SetTotal(v float64)`

SetTotal sets Total field to given value.


### SetTotalNil

`func (o *PooledSums) SetTotalNil(b bool)`

 SetTotalNil sets the value for Total to be an explicit nil

### UnsetTotal
`func (o *PooledSums) UnsetTotal()`

UnsetTotal ensures that no value is present for Total, not even an explicit nil

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


