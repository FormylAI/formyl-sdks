# Price

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Provider** | **string** |  | 
**Model** | **string** |  | 
**Aliases** | **[]string** |  | 
**InputPerMTok** | **float64** |  | 
**CachedInputPerMTok** | **float64** | Cached input; a workspace price set without one shows its input price. | 
**CacheWritePerMTok** | **NullableFloat64** |  | 
**OutputPerMTok** | **float64** |  | 
**Tiers** | [**[]PriceTier**](PriceTier.md) |  | 
**Version** | **NullableInt64** | A workspace price&#39;s version (1, 2, ...), which the spans it prices record; null for a built-in price without one. | 
**EffectiveFrom** | **NullableTime** |  | 
**CheckedAt** | **string** | The day a built-in price was read from the vendor&#39;s page, or a workspace price was set. | 
**SourceUrl** | **NullableString** | The page a built-in price was read from. | 

## Methods

### NewPrice

`func NewPrice(provider string, model string, aliases []string, inputPerMTok float64, cachedInputPerMTok float64, cacheWritePerMTok NullableFloat64, outputPerMTok float64, tiers []PriceTier, version NullableInt64, effectiveFrom NullableTime, checkedAt string, sourceUrl NullableString, ) *Price`

NewPrice instantiates a new Price object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewPriceWithDefaults

`func NewPriceWithDefaults() *Price`

NewPriceWithDefaults instantiates a new Price object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetProvider

`func (o *Price) GetProvider() string`

GetProvider returns the Provider field if non-nil, zero value otherwise.

### GetProviderOk

`func (o *Price) GetProviderOk() (*string, bool)`

GetProviderOk returns a tuple with the Provider field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetProvider

`func (o *Price) SetProvider(v string)`

SetProvider sets Provider field to given value.


### GetModel

`func (o *Price) GetModel() string`

GetModel returns the Model field if non-nil, zero value otherwise.

### GetModelOk

`func (o *Price) GetModelOk() (*string, bool)`

GetModelOk returns a tuple with the Model field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetModel

`func (o *Price) SetModel(v string)`

SetModel sets Model field to given value.


### GetAliases

`func (o *Price) GetAliases() []string`

GetAliases returns the Aliases field if non-nil, zero value otherwise.

### GetAliasesOk

`func (o *Price) GetAliasesOk() (*[]string, bool)`

GetAliasesOk returns a tuple with the Aliases field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetAliases

`func (o *Price) SetAliases(v []string)`

SetAliases sets Aliases field to given value.


### GetInputPerMTok

`func (o *Price) GetInputPerMTok() float64`

GetInputPerMTok returns the InputPerMTok field if non-nil, zero value otherwise.

### GetInputPerMTokOk

`func (o *Price) GetInputPerMTokOk() (*float64, bool)`

GetInputPerMTokOk returns a tuple with the InputPerMTok field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetInputPerMTok

`func (o *Price) SetInputPerMTok(v float64)`

SetInputPerMTok sets InputPerMTok field to given value.


### GetCachedInputPerMTok

`func (o *Price) GetCachedInputPerMTok() float64`

GetCachedInputPerMTok returns the CachedInputPerMTok field if non-nil, zero value otherwise.

### GetCachedInputPerMTokOk

`func (o *Price) GetCachedInputPerMTokOk() (*float64, bool)`

GetCachedInputPerMTokOk returns a tuple with the CachedInputPerMTok field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetCachedInputPerMTok

`func (o *Price) SetCachedInputPerMTok(v float64)`

SetCachedInputPerMTok sets CachedInputPerMTok field to given value.


### GetCacheWritePerMTok

`func (o *Price) GetCacheWritePerMTok() float64`

GetCacheWritePerMTok returns the CacheWritePerMTok field if non-nil, zero value otherwise.

### GetCacheWritePerMTokOk

`func (o *Price) GetCacheWritePerMTokOk() (*float64, bool)`

GetCacheWritePerMTokOk returns a tuple with the CacheWritePerMTok field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetCacheWritePerMTok

`func (o *Price) SetCacheWritePerMTok(v float64)`

SetCacheWritePerMTok sets CacheWritePerMTok field to given value.


### SetCacheWritePerMTokNil

`func (o *Price) SetCacheWritePerMTokNil(b bool)`

 SetCacheWritePerMTokNil sets the value for CacheWritePerMTok to be an explicit nil

### UnsetCacheWritePerMTok
`func (o *Price) UnsetCacheWritePerMTok()`

UnsetCacheWritePerMTok ensures that no value is present for CacheWritePerMTok, not even an explicit nil
### GetOutputPerMTok

`func (o *Price) GetOutputPerMTok() float64`

GetOutputPerMTok returns the OutputPerMTok field if non-nil, zero value otherwise.

### GetOutputPerMTokOk

`func (o *Price) GetOutputPerMTokOk() (*float64, bool)`

GetOutputPerMTokOk returns a tuple with the OutputPerMTok field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetOutputPerMTok

`func (o *Price) SetOutputPerMTok(v float64)`

SetOutputPerMTok sets OutputPerMTok field to given value.


### GetTiers

`func (o *Price) GetTiers() []PriceTier`

GetTiers returns the Tiers field if non-nil, zero value otherwise.

### GetTiersOk

`func (o *Price) GetTiersOk() (*[]PriceTier, bool)`

GetTiersOk returns a tuple with the Tiers field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetTiers

`func (o *Price) SetTiers(v []PriceTier)`

SetTiers sets Tiers field to given value.


### SetTiersNil

`func (o *Price) SetTiersNil(b bool)`

 SetTiersNil sets the value for Tiers to be an explicit nil

### UnsetTiers
`func (o *Price) UnsetTiers()`

UnsetTiers ensures that no value is present for Tiers, not even an explicit nil
### GetVersion

`func (o *Price) GetVersion() int64`

GetVersion returns the Version field if non-nil, zero value otherwise.

### GetVersionOk

`func (o *Price) GetVersionOk() (*int64, bool)`

GetVersionOk returns a tuple with the Version field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetVersion

`func (o *Price) SetVersion(v int64)`

SetVersion sets Version field to given value.


### SetVersionNil

`func (o *Price) SetVersionNil(b bool)`

 SetVersionNil sets the value for Version to be an explicit nil

### UnsetVersion
`func (o *Price) UnsetVersion()`

UnsetVersion ensures that no value is present for Version, not even an explicit nil
### GetEffectiveFrom

`func (o *Price) GetEffectiveFrom() time.Time`

GetEffectiveFrom returns the EffectiveFrom field if non-nil, zero value otherwise.

### GetEffectiveFromOk

`func (o *Price) GetEffectiveFromOk() (*time.Time, bool)`

GetEffectiveFromOk returns a tuple with the EffectiveFrom field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetEffectiveFrom

`func (o *Price) SetEffectiveFrom(v time.Time)`

SetEffectiveFrom sets EffectiveFrom field to given value.


### SetEffectiveFromNil

`func (o *Price) SetEffectiveFromNil(b bool)`

 SetEffectiveFromNil sets the value for EffectiveFrom to be an explicit nil

### UnsetEffectiveFrom
`func (o *Price) UnsetEffectiveFrom()`

UnsetEffectiveFrom ensures that no value is present for EffectiveFrom, not even an explicit nil
### GetCheckedAt

`func (o *Price) GetCheckedAt() string`

GetCheckedAt returns the CheckedAt field if non-nil, zero value otherwise.

### GetCheckedAtOk

`func (o *Price) GetCheckedAtOk() (*string, bool)`

GetCheckedAtOk returns a tuple with the CheckedAt field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetCheckedAt

`func (o *Price) SetCheckedAt(v string)`

SetCheckedAt sets CheckedAt field to given value.


### GetSourceUrl

`func (o *Price) GetSourceUrl() string`

GetSourceUrl returns the SourceUrl field if non-nil, zero value otherwise.

### GetSourceUrlOk

`func (o *Price) GetSourceUrlOk() (*string, bool)`

GetSourceUrlOk returns a tuple with the SourceUrl field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetSourceUrl

`func (o *Price) SetSourceUrl(v string)`

SetSourceUrl sets SourceUrl field to given value.


### SetSourceUrlNil

`func (o *Price) SetSourceUrlNil(b bool)`

 SetSourceUrlNil sets the value for SourceUrl to be an explicit nil

### UnsetSourceUrl
`func (o *Price) UnsetSourceUrl()`

UnsetSourceUrl ensures that no value is present for SourceUrl, not even an explicit nil

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


