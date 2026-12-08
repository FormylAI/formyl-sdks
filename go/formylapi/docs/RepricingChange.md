# RepricingChange

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Before** | [**RepricingPrice**](RepricingPrice.md) |  | 
**After** | [**RepricingPrice**](RepricingPrice.md) |  | 
**Deleted** | Pointer to [**[]Price**](Price.md) | A deleted price&#39;s only: its versions that priced calls the repricing reached (from &#x60;appliesFrom&#x60;, or the start of the workspace&#39;s retention when later, to the deletion), earliest first (the highest, when all were set for later); the latest 5 of them. &#x60;before&#x60; is the last. | [optional] 
**DeletedMore** | Pointer to **int64** | A deleted price&#39;s only, with &#x60;deleted&#x60;: how many more of those versions there were, before them. | [optional] 

## Methods

### NewRepricingChange

`func NewRepricingChange(before RepricingPrice, after RepricingPrice, ) *RepricingChange`

NewRepricingChange instantiates a new RepricingChange object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewRepricingChangeWithDefaults

`func NewRepricingChangeWithDefaults() *RepricingChange`

NewRepricingChangeWithDefaults instantiates a new RepricingChange object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetBefore

`func (o *RepricingChange) GetBefore() RepricingPrice`

GetBefore returns the Before field if non-nil, zero value otherwise.

### GetBeforeOk

`func (o *RepricingChange) GetBeforeOk() (*RepricingPrice, bool)`

GetBeforeOk returns a tuple with the Before field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetBefore

`func (o *RepricingChange) SetBefore(v RepricingPrice)`

SetBefore sets Before field to given value.


### GetAfter

`func (o *RepricingChange) GetAfter() RepricingPrice`

GetAfter returns the After field if non-nil, zero value otherwise.

### GetAfterOk

`func (o *RepricingChange) GetAfterOk() (*RepricingPrice, bool)`

GetAfterOk returns a tuple with the After field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetAfter

`func (o *RepricingChange) SetAfter(v RepricingPrice)`

SetAfter sets After field to given value.


### GetDeleted

`func (o *RepricingChange) GetDeleted() []Price`

GetDeleted returns the Deleted field if non-nil, zero value otherwise.

### GetDeletedOk

`func (o *RepricingChange) GetDeletedOk() (*[]Price, bool)`

GetDeletedOk returns a tuple with the Deleted field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetDeleted

`func (o *RepricingChange) SetDeleted(v []Price)`

SetDeleted sets Deleted field to given value.

### HasDeleted

`func (o *RepricingChange) HasDeleted() bool`

HasDeleted returns a boolean if a field has been set.

### GetDeletedMore

`func (o *RepricingChange) GetDeletedMore() int64`

GetDeletedMore returns the DeletedMore field if non-nil, zero value otherwise.

### GetDeletedMoreOk

`func (o *RepricingChange) GetDeletedMoreOk() (*int64, bool)`

GetDeletedMoreOk returns a tuple with the DeletedMore field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetDeletedMore

`func (o *RepricingChange) SetDeletedMore(v int64)`

SetDeletedMore sets DeletedMore field to given value.

### HasDeletedMore

`func (o *RepricingChange) HasDeletedMore() bool`

HasDeletedMore returns a boolean if a field has been set.


[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


