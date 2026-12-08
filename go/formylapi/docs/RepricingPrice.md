# RepricingPrice

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Source** | [**PriceSource**](PriceSource.md) |  | 
**Price** | [**NullablePrice**](Price.md) | The price, null when none applied (&#x60;source&#x60; none). | 

## Methods

### NewRepricingPrice

`func NewRepricingPrice(source PriceSource, price NullablePrice, ) *RepricingPrice`

NewRepricingPrice instantiates a new RepricingPrice object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewRepricingPriceWithDefaults

`func NewRepricingPriceWithDefaults() *RepricingPrice`

NewRepricingPriceWithDefaults instantiates a new RepricingPrice object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetSource

`func (o *RepricingPrice) GetSource() PriceSource`

GetSource returns the Source field if non-nil, zero value otherwise.

### GetSourceOk

`func (o *RepricingPrice) GetSourceOk() (*PriceSource, bool)`

GetSourceOk returns a tuple with the Source field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetSource

`func (o *RepricingPrice) SetSource(v PriceSource)`

SetSource sets Source field to given value.


### GetPrice

`func (o *RepricingPrice) GetPrice() Price`

GetPrice returns the Price field if non-nil, zero value otherwise.

### GetPriceOk

`func (o *RepricingPrice) GetPriceOk() (*Price, bool)`

GetPriceOk returns a tuple with the Price field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetPrice

`func (o *RepricingPrice) SetPrice(v Price)`

SetPrice sets Price field to given value.


### SetPriceNil

`func (o *RepricingPrice) SetPriceNil(b bool)`

 SetPriceNil sets the value for Price to be an explicit nil

### UnsetPrice
`func (o *RepricingPrice) UnsetPrice()`

UnsetPrice ensures that no value is present for Price, not even an explicit nil

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


