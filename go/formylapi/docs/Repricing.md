# Repricing

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Id** | **string** |  | 
**Provider** | **string** |  | 
**Model** | **string** | The model whose price changed; its aliases&#39; calls are repriced too. | 
**AppliesFrom** | **time.Time** | The spans that start from then on (within the retention) are priced again. | 
**PriceVersion** | **NullableInt64** | The version of the price that changed; null for a deleted price. | 
**Cause** | **string** | &#x60;set_price&#x60; and &#x60;delete_price&#x60; (the workspace&#39;s own price set or deleted), &#x60;builtin&#x60; (formyl&#39;s table changed), or &#x60;seed&#x60; (a price set before repricing existed, repriced once). | 
**Status** | **string** |  | 
**SpansRepriced** | **NullableInt64** | The spans whose price changed, across the workspace&#39;s projects, once complete; null while pending, and always null for a key limited to a project. | 
**CreatedAt** | **time.Time** |  | 
**CompletedAt** | **NullableTime** |  | 
**Change** | Pointer to [**NullableRepricingChange**](RepricingChange.md) | 1.30.0. The price the model&#39;s calls were priced at before the repricing and after it; null when the version it names can&#39;t be read. Every 1.30.0 api answers it; absent from an older api, which a client reads as not known. | [optional] 

## Methods

### NewRepricing

`func NewRepricing(id string, provider string, model string, appliesFrom time.Time, priceVersion NullableInt64, cause string, status string, spansRepriced NullableInt64, createdAt time.Time, completedAt NullableTime, ) *Repricing`

NewRepricing instantiates a new Repricing object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewRepricingWithDefaults

`func NewRepricingWithDefaults() *Repricing`

NewRepricingWithDefaults instantiates a new Repricing object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetId

`func (o *Repricing) GetId() string`

GetId returns the Id field if non-nil, zero value otherwise.

### GetIdOk

`func (o *Repricing) GetIdOk() (*string, bool)`

GetIdOk returns a tuple with the Id field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetId

`func (o *Repricing) SetId(v string)`

SetId sets Id field to given value.


### GetProvider

`func (o *Repricing) GetProvider() string`

GetProvider returns the Provider field if non-nil, zero value otherwise.

### GetProviderOk

`func (o *Repricing) GetProviderOk() (*string, bool)`

GetProviderOk returns a tuple with the Provider field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetProvider

`func (o *Repricing) SetProvider(v string)`

SetProvider sets Provider field to given value.


### GetModel

`func (o *Repricing) GetModel() string`

GetModel returns the Model field if non-nil, zero value otherwise.

### GetModelOk

`func (o *Repricing) GetModelOk() (*string, bool)`

GetModelOk returns a tuple with the Model field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetModel

`func (o *Repricing) SetModel(v string)`

SetModel sets Model field to given value.


### GetAppliesFrom

`func (o *Repricing) GetAppliesFrom() time.Time`

GetAppliesFrom returns the AppliesFrom field if non-nil, zero value otherwise.

### GetAppliesFromOk

`func (o *Repricing) GetAppliesFromOk() (*time.Time, bool)`

GetAppliesFromOk returns a tuple with the AppliesFrom field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetAppliesFrom

`func (o *Repricing) SetAppliesFrom(v time.Time)`

SetAppliesFrom sets AppliesFrom field to given value.


### GetPriceVersion

`func (o *Repricing) GetPriceVersion() int64`

GetPriceVersion returns the PriceVersion field if non-nil, zero value otherwise.

### GetPriceVersionOk

`func (o *Repricing) GetPriceVersionOk() (*int64, bool)`

GetPriceVersionOk returns a tuple with the PriceVersion field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetPriceVersion

`func (o *Repricing) SetPriceVersion(v int64)`

SetPriceVersion sets PriceVersion field to given value.


### SetPriceVersionNil

`func (o *Repricing) SetPriceVersionNil(b bool)`

 SetPriceVersionNil sets the value for PriceVersion to be an explicit nil

### UnsetPriceVersion
`func (o *Repricing) UnsetPriceVersion()`

UnsetPriceVersion ensures that no value is present for PriceVersion, not even an explicit nil
### GetCause

`func (o *Repricing) GetCause() string`

GetCause returns the Cause field if non-nil, zero value otherwise.

### GetCauseOk

`func (o *Repricing) GetCauseOk() (*string, bool)`

GetCauseOk returns a tuple with the Cause field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetCause

`func (o *Repricing) SetCause(v string)`

SetCause sets Cause field to given value.


### GetStatus

`func (o *Repricing) GetStatus() string`

GetStatus returns the Status field if non-nil, zero value otherwise.

### GetStatusOk

`func (o *Repricing) GetStatusOk() (*string, bool)`

GetStatusOk returns a tuple with the Status field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetStatus

`func (o *Repricing) SetStatus(v string)`

SetStatus sets Status field to given value.


### GetSpansRepriced

`func (o *Repricing) GetSpansRepriced() int64`

GetSpansRepriced returns the SpansRepriced field if non-nil, zero value otherwise.

### GetSpansRepricedOk

`func (o *Repricing) GetSpansRepricedOk() (*int64, bool)`

GetSpansRepricedOk returns a tuple with the SpansRepriced field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetSpansRepriced

`func (o *Repricing) SetSpansRepriced(v int64)`

SetSpansRepriced sets SpansRepriced field to given value.


### SetSpansRepricedNil

`func (o *Repricing) SetSpansRepricedNil(b bool)`

 SetSpansRepricedNil sets the value for SpansRepriced to be an explicit nil

### UnsetSpansRepriced
`func (o *Repricing) UnsetSpansRepriced()`

UnsetSpansRepriced ensures that no value is present for SpansRepriced, not even an explicit nil
### GetCreatedAt

`func (o *Repricing) GetCreatedAt() time.Time`

GetCreatedAt returns the CreatedAt field if non-nil, zero value otherwise.

### GetCreatedAtOk

`func (o *Repricing) GetCreatedAtOk() (*time.Time, bool)`

GetCreatedAtOk returns a tuple with the CreatedAt field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetCreatedAt

`func (o *Repricing) SetCreatedAt(v time.Time)`

SetCreatedAt sets CreatedAt field to given value.


### GetCompletedAt

`func (o *Repricing) GetCompletedAt() time.Time`

GetCompletedAt returns the CompletedAt field if non-nil, zero value otherwise.

### GetCompletedAtOk

`func (o *Repricing) GetCompletedAtOk() (*time.Time, bool)`

GetCompletedAtOk returns a tuple with the CompletedAt field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetCompletedAt

`func (o *Repricing) SetCompletedAt(v time.Time)`

SetCompletedAt sets CompletedAt field to given value.


### SetCompletedAtNil

`func (o *Repricing) SetCompletedAtNil(b bool)`

 SetCompletedAtNil sets the value for CompletedAt to be an explicit nil

### UnsetCompletedAt
`func (o *Repricing) UnsetCompletedAt()`

UnsetCompletedAt ensures that no value is present for CompletedAt, not even an explicit nil
### GetChange

`func (o *Repricing) GetChange() RepricingChange`

GetChange returns the Change field if non-nil, zero value otherwise.

### GetChangeOk

`func (o *Repricing) GetChangeOk() (*RepricingChange, bool)`

GetChangeOk returns a tuple with the Change field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetChange

`func (o *Repricing) SetChange(v RepricingChange)`

SetChange sets Change field to given value.

### HasChange

`func (o *Repricing) HasChange() bool`

HasChange returns a boolean if a field has been set.

### SetChangeNil

`func (o *Repricing) SetChangeNil(b bool)`

 SetChangeNil sets the value for Change to be an explicit nil

### UnsetChange
`func (o *Repricing) UnsetChange()`

UnsetChange ensures that no value is present for Change, not even an explicit nil

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


