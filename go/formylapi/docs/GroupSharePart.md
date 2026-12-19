# GroupSharePart

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Numerator** | **NullableFloat64** | The group&#39;s numerator sum over the whole&#39;s; null unless the whole comparison&#39;s sum is above 0 and the share is finite. | 
**Denominator** | **NullableFloat64** | The group&#39;s denominator sum over the whole&#39;s; null unless the whole comparison&#39;s sum is above 0 and the share is finite. | 

## Methods

### NewGroupSharePart

`func NewGroupSharePart(numerator NullableFloat64, denominator NullableFloat64, ) *GroupSharePart`

NewGroupSharePart instantiates a new GroupSharePart object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewGroupSharePartWithDefaults

`func NewGroupSharePartWithDefaults() *GroupSharePart`

NewGroupSharePartWithDefaults instantiates a new GroupSharePart object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetNumerator

`func (o *GroupSharePart) GetNumerator() float64`

GetNumerator returns the Numerator field if non-nil, zero value otherwise.

### GetNumeratorOk

`func (o *GroupSharePart) GetNumeratorOk() (*float64, bool)`

GetNumeratorOk returns a tuple with the Numerator field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetNumerator

`func (o *GroupSharePart) SetNumerator(v float64)`

SetNumerator sets Numerator field to given value.


### SetNumeratorNil

`func (o *GroupSharePart) SetNumeratorNil(b bool)`

 SetNumeratorNil sets the value for Numerator to be an explicit nil

### UnsetNumerator
`func (o *GroupSharePart) UnsetNumerator()`

UnsetNumerator ensures that no value is present for Numerator, not even an explicit nil
### GetDenominator

`func (o *GroupSharePart) GetDenominator() float64`

GetDenominator returns the Denominator field if non-nil, zero value otherwise.

### GetDenominatorOk

`func (o *GroupSharePart) GetDenominatorOk() (*float64, bool)`

GetDenominatorOk returns a tuple with the Denominator field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetDenominator

`func (o *GroupSharePart) SetDenominator(v float64)`

SetDenominator sets Denominator field to given value.


### SetDenominatorNil

`func (o *GroupSharePart) SetDenominatorNil(b bool)`

 SetDenominatorNil sets the value for Denominator to be an explicit nil

### UnsetDenominator
`func (o *GroupSharePart) UnsetDenominator()`

UnsetDenominator ensures that no value is present for Denominator, not even an explicit nil

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


