# PriceChange

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Provider** | **string** | Lowercased when kept. | 
**Model** | **string** |  | 
**Aliases** | Pointer to **[]string** | Other model names its calls go by (a deployment&#39;s name, say). | [optional] 
**Prices** | [**Rates**](Rates.md) |  | 
**Tiers** | Pointer to [**[]PriceChangeTiersInner**](PriceChangeTiersInner.md) | Prices by prompt length: a call with more input tokens than a tier&#39;s &#x60;aboveInputTokens&#x60; is priced at the highest such tier&#39;s rates. Thresholds are distinct. | [optional] 
**EffectiveFrom** | Pointer to **string** | An ISO 8601 date-time with a zone, or a date (midnight UTC): the earliest start of a call it prices. See setPrice for the default. It is kept to the millisecond (finer digits are dropped), and \&quot;the same &#x60;effectiveFrom&#x60;\&quot;, which replaces a version, means the same millisecond: send a version&#39;s &#x60;effectiveFrom&#x60; as setPrice or listPrices answered it. | [optional] 

## Methods

### NewPriceChange

`func NewPriceChange(provider string, model string, prices Rates, ) *PriceChange`

NewPriceChange instantiates a new PriceChange object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewPriceChangeWithDefaults

`func NewPriceChangeWithDefaults() *PriceChange`

NewPriceChangeWithDefaults instantiates a new PriceChange object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetProvider

`func (o *PriceChange) GetProvider() string`

GetProvider returns the Provider field if non-nil, zero value otherwise.

### GetProviderOk

`func (o *PriceChange) GetProviderOk() (*string, bool)`

GetProviderOk returns a tuple with the Provider field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetProvider

`func (o *PriceChange) SetProvider(v string)`

SetProvider sets Provider field to given value.


### GetModel

`func (o *PriceChange) GetModel() string`

GetModel returns the Model field if non-nil, zero value otherwise.

### GetModelOk

`func (o *PriceChange) GetModelOk() (*string, bool)`

GetModelOk returns a tuple with the Model field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetModel

`func (o *PriceChange) SetModel(v string)`

SetModel sets Model field to given value.


### GetAliases

`func (o *PriceChange) GetAliases() []string`

GetAliases returns the Aliases field if non-nil, zero value otherwise.

### GetAliasesOk

`func (o *PriceChange) GetAliasesOk() (*[]string, bool)`

GetAliasesOk returns a tuple with the Aliases field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetAliases

`func (o *PriceChange) SetAliases(v []string)`

SetAliases sets Aliases field to given value.

### HasAliases

`func (o *PriceChange) HasAliases() bool`

HasAliases returns a boolean if a field has been set.

### GetPrices

`func (o *PriceChange) GetPrices() Rates`

GetPrices returns the Prices field if non-nil, zero value otherwise.

### GetPricesOk

`func (o *PriceChange) GetPricesOk() (*Rates, bool)`

GetPricesOk returns a tuple with the Prices field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetPrices

`func (o *PriceChange) SetPrices(v Rates)`

SetPrices sets Prices field to given value.


### GetTiers

`func (o *PriceChange) GetTiers() []PriceChangeTiersInner`

GetTiers returns the Tiers field if non-nil, zero value otherwise.

### GetTiersOk

`func (o *PriceChange) GetTiersOk() (*[]PriceChangeTiersInner, bool)`

GetTiersOk returns a tuple with the Tiers field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetTiers

`func (o *PriceChange) SetTiers(v []PriceChangeTiersInner)`

SetTiers sets Tiers field to given value.

### HasTiers

`func (o *PriceChange) HasTiers() bool`

HasTiers returns a boolean if a field has been set.

### SetTiersNil

`func (o *PriceChange) SetTiersNil(b bool)`

 SetTiersNil sets the value for Tiers to be an explicit nil

### UnsetTiers
`func (o *PriceChange) UnsetTiers()`

UnsetTiers ensures that no value is present for Tiers, not even an explicit nil
### GetEffectiveFrom

`func (o *PriceChange) GetEffectiveFrom() string`

GetEffectiveFrom returns the EffectiveFrom field if non-nil, zero value otherwise.

### GetEffectiveFromOk

`func (o *PriceChange) GetEffectiveFromOk() (*string, bool)`

GetEffectiveFromOk returns a tuple with the EffectiveFrom field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetEffectiveFrom

`func (o *PriceChange) SetEffectiveFrom(v string)`

SetEffectiveFrom sets EffectiveFrom field to given value.

### HasEffectiveFrom

`func (o *PriceChange) HasEffectiveFrom() bool`

HasEffectiveFrom returns a boolean if a field has been set.


[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


