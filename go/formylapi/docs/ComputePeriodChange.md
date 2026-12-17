# ComputePeriodChange

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Period** | [**ComputePeriod**](ComputePeriod.md) |  | 
**Resettles** | [**NullableResettles**](Resettles.md) | Null when the change prices no call differently. | 

## Methods

### NewComputePeriodChange

`func NewComputePeriodChange(period ComputePeriod, resettles NullableResettles, ) *ComputePeriodChange`

NewComputePeriodChange instantiates a new ComputePeriodChange object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewComputePeriodChangeWithDefaults

`func NewComputePeriodChangeWithDefaults() *ComputePeriodChange`

NewComputePeriodChangeWithDefaults instantiates a new ComputePeriodChange object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetPeriod

`func (o *ComputePeriodChange) GetPeriod() ComputePeriod`

GetPeriod returns the Period field if non-nil, zero value otherwise.

### GetPeriodOk

`func (o *ComputePeriodChange) GetPeriodOk() (*ComputePeriod, bool)`

GetPeriodOk returns a tuple with the Period field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetPeriod

`func (o *ComputePeriodChange) SetPeriod(v ComputePeriod)`

SetPeriod sets Period field to given value.


### GetResettles

`func (o *ComputePeriodChange) GetResettles() Resettles`

GetResettles returns the Resettles field if non-nil, zero value otherwise.

### GetResettlesOk

`func (o *ComputePeriodChange) GetResettlesOk() (*Resettles, bool)`

GetResettlesOk returns a tuple with the Resettles field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetResettles

`func (o *ComputePeriodChange) SetResettles(v Resettles)`

SetResettles sets Resettles field to given value.


### SetResettlesNil

`func (o *ComputePeriodChange) SetResettlesNil(b bool)`

 SetResettlesNil sets the value for Resettles to be an explicit nil

### UnsetResettles
`func (o *ComputePeriodChange) UnsetResettles()`

UnsetResettles ensures that no value is present for Resettles, not even an explicit nil

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


