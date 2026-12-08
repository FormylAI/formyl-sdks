# PriceChangeTiersInner

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**InputPerMTok** | **float64** |  | 
**CachedInputPerMTok** | Pointer to **NullableFloat64** | Cached input tokens. Without it, cached input is priced at the input price. | [optional] 
**CacheWritePerMTok** | Pointer to **NullableFloat64** | Writing to the prompt cache. Kept, but not used yet (spans carry no count of cache writes). | [optional] 
**OutputPerMTok** | **float64** |  | 
**AboveInputTokens** | **int64** |  | 

## Methods

### NewPriceChangeTiersInner

`func NewPriceChangeTiersInner(inputPerMTok float64, outputPerMTok float64, aboveInputTokens int64, ) *PriceChangeTiersInner`

NewPriceChangeTiersInner instantiates a new PriceChangeTiersInner object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewPriceChangeTiersInnerWithDefaults

`func NewPriceChangeTiersInnerWithDefaults() *PriceChangeTiersInner`

NewPriceChangeTiersInnerWithDefaults instantiates a new PriceChangeTiersInner object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetInputPerMTok

`func (o *PriceChangeTiersInner) GetInputPerMTok() float64`

GetInputPerMTok returns the InputPerMTok field if non-nil, zero value otherwise.

### GetInputPerMTokOk

`func (o *PriceChangeTiersInner) GetInputPerMTokOk() (*float64, bool)`

GetInputPerMTokOk returns a tuple with the InputPerMTok field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetInputPerMTok

`func (o *PriceChangeTiersInner) SetInputPerMTok(v float64)`

SetInputPerMTok sets InputPerMTok field to given value.


### GetCachedInputPerMTok

`func (o *PriceChangeTiersInner) GetCachedInputPerMTok() float64`

GetCachedInputPerMTok returns the CachedInputPerMTok field if non-nil, zero value otherwise.

### GetCachedInputPerMTokOk

`func (o *PriceChangeTiersInner) GetCachedInputPerMTokOk() (*float64, bool)`

GetCachedInputPerMTokOk returns a tuple with the CachedInputPerMTok field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetCachedInputPerMTok

`func (o *PriceChangeTiersInner) SetCachedInputPerMTok(v float64)`

SetCachedInputPerMTok sets CachedInputPerMTok field to given value.

### HasCachedInputPerMTok

`func (o *PriceChangeTiersInner) HasCachedInputPerMTok() bool`

HasCachedInputPerMTok returns a boolean if a field has been set.

### SetCachedInputPerMTokNil

`func (o *PriceChangeTiersInner) SetCachedInputPerMTokNil(b bool)`

 SetCachedInputPerMTokNil sets the value for CachedInputPerMTok to be an explicit nil

### UnsetCachedInputPerMTok
`func (o *PriceChangeTiersInner) UnsetCachedInputPerMTok()`

UnsetCachedInputPerMTok ensures that no value is present for CachedInputPerMTok, not even an explicit nil
### GetCacheWritePerMTok

`func (o *PriceChangeTiersInner) GetCacheWritePerMTok() float64`

GetCacheWritePerMTok returns the CacheWritePerMTok field if non-nil, zero value otherwise.

### GetCacheWritePerMTokOk

`func (o *PriceChangeTiersInner) GetCacheWritePerMTokOk() (*float64, bool)`

GetCacheWritePerMTokOk returns a tuple with the CacheWritePerMTok field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetCacheWritePerMTok

`func (o *PriceChangeTiersInner) SetCacheWritePerMTok(v float64)`

SetCacheWritePerMTok sets CacheWritePerMTok field to given value.

### HasCacheWritePerMTok

`func (o *PriceChangeTiersInner) HasCacheWritePerMTok() bool`

HasCacheWritePerMTok returns a boolean if a field has been set.

### SetCacheWritePerMTokNil

`func (o *PriceChangeTiersInner) SetCacheWritePerMTokNil(b bool)`

 SetCacheWritePerMTokNil sets the value for CacheWritePerMTok to be an explicit nil

### UnsetCacheWritePerMTok
`func (o *PriceChangeTiersInner) UnsetCacheWritePerMTok()`

UnsetCacheWritePerMTok ensures that no value is present for CacheWritePerMTok, not even an explicit nil
### GetOutputPerMTok

`func (o *PriceChangeTiersInner) GetOutputPerMTok() float64`

GetOutputPerMTok returns the OutputPerMTok field if non-nil, zero value otherwise.

### GetOutputPerMTokOk

`func (o *PriceChangeTiersInner) GetOutputPerMTokOk() (*float64, bool)`

GetOutputPerMTokOk returns a tuple with the OutputPerMTok field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetOutputPerMTok

`func (o *PriceChangeTiersInner) SetOutputPerMTok(v float64)`

SetOutputPerMTok sets OutputPerMTok field to given value.


### GetAboveInputTokens

`func (o *PriceChangeTiersInner) GetAboveInputTokens() int64`

GetAboveInputTokens returns the AboveInputTokens field if non-nil, zero value otherwise.

### GetAboveInputTokensOk

`func (o *PriceChangeTiersInner) GetAboveInputTokensOk() (*int64, bool)`

GetAboveInputTokensOk returns a tuple with the AboveInputTokens field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetAboveInputTokens

`func (o *PriceChangeTiersInner) SetAboveInputTokens(v int64)`

SetAboveInputTokens sets AboveInputTokens field to given value.



[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


