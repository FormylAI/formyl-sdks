# CaseChange

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Key** | **string** | The case&#39;s key. | 
**Change** | **NullableFloat64** | The candidate&#39;s value minus the baseline&#39;s, as &#x60;getCaseComparison&#x60; or &#x60;getMetricCaseComparison&#x60; answers it; null unless both runs have one, and for a label scorer. | 
**Side** | **NullableString** | &#x60;worse&#x60;, &#x60;better&#x60; or &#x60;same&#x60;, as &#x60;listCaseChanges&#x60; describes; null when the case has no change. A plain string, not an enum: show one you don&#39;t know as it is. | 

## Methods

### NewCaseChange

`func NewCaseChange(key string, change NullableFloat64, side NullableString, ) *CaseChange`

NewCaseChange instantiates a new CaseChange object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewCaseChangeWithDefaults

`func NewCaseChangeWithDefaults() *CaseChange`

NewCaseChangeWithDefaults instantiates a new CaseChange object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetKey

`func (o *CaseChange) GetKey() string`

GetKey returns the Key field if non-nil, zero value otherwise.

### GetKeyOk

`func (o *CaseChange) GetKeyOk() (*string, bool)`

GetKeyOk returns a tuple with the Key field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetKey

`func (o *CaseChange) SetKey(v string)`

SetKey sets Key field to given value.


### GetChange

`func (o *CaseChange) GetChange() float64`

GetChange returns the Change field if non-nil, zero value otherwise.

### GetChangeOk

`func (o *CaseChange) GetChangeOk() (*float64, bool)`

GetChangeOk returns a tuple with the Change field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetChange

`func (o *CaseChange) SetChange(v float64)`

SetChange sets Change field to given value.


### SetChangeNil

`func (o *CaseChange) SetChangeNil(b bool)`

 SetChangeNil sets the value for Change to be an explicit nil

### UnsetChange
`func (o *CaseChange) UnsetChange()`

UnsetChange ensures that no value is present for Change, not even an explicit nil
### GetSide

`func (o *CaseChange) GetSide() string`

GetSide returns the Side field if non-nil, zero value otherwise.

### GetSideOk

`func (o *CaseChange) GetSideOk() (*string, bool)`

GetSideOk returns a tuple with the Side field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetSide

`func (o *CaseChange) SetSide(v string)`

SetSide sets Side field to given value.


### SetSideNil

`func (o *CaseChange) SetSideNil(b bool)`

 SetSideNil sets the value for Side to be an explicit nil

### UnsetSide
`func (o *CaseChange) UnsetSide()`

UnsetSide ensures that no value is present for Side, not even an explicit nil

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


