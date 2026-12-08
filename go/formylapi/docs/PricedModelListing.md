# PricedModelListing

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Models** | [**[]PricedModel**](PricedModel.md) | By name, at most 1,200 (a workspace&#39;s 1,000 own models and a provider&#39;s built-in ones fit). | 

## Methods

### NewPricedModelListing

`func NewPricedModelListing(models []PricedModel, ) *PricedModelListing`

NewPricedModelListing instantiates a new PricedModelListing object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewPricedModelListingWithDefaults

`func NewPricedModelListingWithDefaults() *PricedModelListing`

NewPricedModelListingWithDefaults instantiates a new PricedModelListing object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetModels

`func (o *PricedModelListing) GetModels() []PricedModel`

GetModels returns the Models field if non-nil, zero value otherwise.

### GetModelsOk

`func (o *PricedModelListing) GetModelsOk() (*[]PricedModel, bool)`

GetModelsOk returns a tuple with the Models field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetModels

`func (o *PricedModelListing) SetModels(v []PricedModel)`

SetModels sets Models field to given value.



[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


