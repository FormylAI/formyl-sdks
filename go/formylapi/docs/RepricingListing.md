# RepricingListing

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Truncated** | **bool** | More repricings than the answer holds (200, pending first). | 
**BuiltinPending** | Pointer to **int64** | 1.30.0. The workspace&#39;s &#x60;builtin&#x60; repricings pending, which aren&#39;t listed: a client showing the list may read it again until none is, so one that finishes having changed spans shows. 0 for a key limited to a project. Absent from an older api. | [optional] 
**Repricings** | [**[]Repricing**](Repricing.md) |  | 

## Methods

### NewRepricingListing

`func NewRepricingListing(truncated bool, repricings []Repricing, ) *RepricingListing`

NewRepricingListing instantiates a new RepricingListing object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewRepricingListingWithDefaults

`func NewRepricingListingWithDefaults() *RepricingListing`

NewRepricingListingWithDefaults instantiates a new RepricingListing object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetTruncated

`func (o *RepricingListing) GetTruncated() bool`

GetTruncated returns the Truncated field if non-nil, zero value otherwise.

### GetTruncatedOk

`func (o *RepricingListing) GetTruncatedOk() (*bool, bool)`

GetTruncatedOk returns a tuple with the Truncated field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetTruncated

`func (o *RepricingListing) SetTruncated(v bool)`

SetTruncated sets Truncated field to given value.


### GetBuiltinPending

`func (o *RepricingListing) GetBuiltinPending() int64`

GetBuiltinPending returns the BuiltinPending field if non-nil, zero value otherwise.

### GetBuiltinPendingOk

`func (o *RepricingListing) GetBuiltinPendingOk() (*int64, bool)`

GetBuiltinPendingOk returns a tuple with the BuiltinPending field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetBuiltinPending

`func (o *RepricingListing) SetBuiltinPending(v int64)`

SetBuiltinPending sets BuiltinPending field to given value.

### HasBuiltinPending

`func (o *RepricingListing) HasBuiltinPending() bool`

HasBuiltinPending returns a boolean if a field has been set.

### GetRepricings

`func (o *RepricingListing) GetRepricings() []Repricing`

GetRepricings returns the Repricings field if non-nil, zero value otherwise.

### GetRepricingsOk

`func (o *RepricingListing) GetRepricingsOk() (*[]Repricing, bool)`

GetRepricingsOk returns a tuple with the Repricings field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetRepricings

`func (o *RepricingListing) SetRepricings(v []Repricing)`

SetRepricings sets Repricings field to given value.



[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


