# PriceListing

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Days** | **int64** | How far back the models used are read (30). | 
**Truncated** | **bool** | More models than the answer holds (1,000, unpriced first): the rest are left out. | 
**Models** | [**[]ModelPrice**](ModelPrice.md) |  | 

## Methods

### NewPriceListing

`func NewPriceListing(days int64, truncated bool, models []ModelPrice, ) *PriceListing`

NewPriceListing instantiates a new PriceListing object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewPriceListingWithDefaults

`func NewPriceListingWithDefaults() *PriceListing`

NewPriceListingWithDefaults instantiates a new PriceListing object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetDays

`func (o *PriceListing) GetDays() int64`

GetDays returns the Days field if non-nil, zero value otherwise.

### GetDaysOk

`func (o *PriceListing) GetDaysOk() (*int64, bool)`

GetDaysOk returns a tuple with the Days field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetDays

`func (o *PriceListing) SetDays(v int64)`

SetDays sets Days field to given value.


### GetTruncated

`func (o *PriceListing) GetTruncated() bool`

GetTruncated returns the Truncated field if non-nil, zero value otherwise.

### GetTruncatedOk

`func (o *PriceListing) GetTruncatedOk() (*bool, bool)`

GetTruncatedOk returns a tuple with the Truncated field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetTruncated

`func (o *PriceListing) SetTruncated(v bool)`

SetTruncated sets Truncated field to given value.


### GetModels

`func (o *PriceListing) GetModels() []ModelPrice`

GetModels returns the Models field if non-nil, zero value otherwise.

### GetModelsOk

`func (o *PriceListing) GetModelsOk() (*[]ModelPrice, bool)`

GetModelsOk returns a tuple with the Models field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetModels

`func (o *PriceListing) SetModels(v []ModelPrice)`

SetModels sets Models field to given value.



[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


