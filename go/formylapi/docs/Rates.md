# Rates

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**InputPerMTok** | **float64** |  | 
**CachedInputPerMTok** | Pointer to **NullableFloat64** | Cached input tokens. Without it, cached input is priced at the input price. | [optional] 
**CacheWritePerMTok** | Pointer to **NullableFloat64** | Writing to the prompt cache. Kept, but not used yet (spans carry no count of cache writes). | [optional] 
**OutputPerMTok** | **float64** |  | 

## Methods

### NewRates

`func NewRates(inputPerMTok float64, outputPerMTok float64, ) *Rates`

NewRates instantiates a new Rates object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewRatesWithDefaults

`func NewRatesWithDefaults() *Rates`

NewRatesWithDefaults instantiates a new Rates object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetInputPerMTok

`func (o *Rates) GetInputPerMTok() float64`

GetInputPerMTok returns the InputPerMTok field if non-nil, zero value otherwise.

### GetInputPerMTokOk

`func (o *Rates) GetInputPerMTokOk() (*float64, bool)`

GetInputPerMTokOk returns a tuple with the InputPerMTok field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetInputPerMTok

`func (o *Rates) SetInputPerMTok(v float64)`

SetInputPerMTok sets InputPerMTok field to given value.


### GetCachedInputPerMTok

`func (o *Rates) GetCachedInputPerMTok() float64`

GetCachedInputPerMTok returns the CachedInputPerMTok field if non-nil, zero value otherwise.

### GetCachedInputPerMTokOk

`func (o *Rates) GetCachedInputPerMTokOk() (*float64, bool)`

GetCachedInputPerMTokOk returns a tuple with the CachedInputPerMTok field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetCachedInputPerMTok

`func (o *Rates) SetCachedInputPerMTok(v float64)`

SetCachedInputPerMTok sets CachedInputPerMTok field to given value.

### HasCachedInputPerMTok

`func (o *Rates) HasCachedInputPerMTok() bool`

HasCachedInputPerMTok returns a boolean if a field has been set.

### SetCachedInputPerMTokNil

`func (o *Rates) SetCachedInputPerMTokNil(b bool)`

 SetCachedInputPerMTokNil sets the value for CachedInputPerMTok to be an explicit nil

### UnsetCachedInputPerMTok
`func (o *Rates) UnsetCachedInputPerMTok()`

UnsetCachedInputPerMTok ensures that no value is present for CachedInputPerMTok, not even an explicit nil
### GetCacheWritePerMTok

`func (o *Rates) GetCacheWritePerMTok() float64`

GetCacheWritePerMTok returns the CacheWritePerMTok field if non-nil, zero value otherwise.

### GetCacheWritePerMTokOk

`func (o *Rates) GetCacheWritePerMTokOk() (*float64, bool)`

GetCacheWritePerMTokOk returns a tuple with the CacheWritePerMTok field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetCacheWritePerMTok

`func (o *Rates) SetCacheWritePerMTok(v float64)`

SetCacheWritePerMTok sets CacheWritePerMTok field to given value.

### HasCacheWritePerMTok

`func (o *Rates) HasCacheWritePerMTok() bool`

HasCacheWritePerMTok returns a boolean if a field has been set.

### SetCacheWritePerMTokNil

`func (o *Rates) SetCacheWritePerMTokNil(b bool)`

 SetCacheWritePerMTokNil sets the value for CacheWritePerMTok to be an explicit nil

### UnsetCacheWritePerMTok
`func (o *Rates) UnsetCacheWritePerMTok()`

UnsetCacheWritePerMTok ensures that no value is present for CacheWritePerMTok, not even an explicit nil
### GetOutputPerMTok

`func (o *Rates) GetOutputPerMTok() float64`

GetOutputPerMTok returns the OutputPerMTok field if non-nil, zero value otherwise.

### GetOutputPerMTokOk

`func (o *Rates) GetOutputPerMTokOk() (*float64, bool)`

GetOutputPerMTokOk returns a tuple with the OutputPerMTok field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetOutputPerMTok

`func (o *Rates) SetOutputPerMTok(v float64)`

SetOutputPerMTok sets OutputPerMTok field to given value.



[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


