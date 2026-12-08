# JudgeCost

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Micros** | **int64** | The sum of the priced judge scores&#39; &#x60;costMicros&#x60;, in millionths of a dollar. | 
**Calls** | **int64** | The judge scores whose calls spent tokens (those carrying &#x60;tokens&#x60;): every judge verdict, and an error score after a call (&#x60;judge_unparseable&#x60;); not an error score that called nothing (&#x60;provider_key_missing&#x60;). | 
**Unpriced** | **int64** | Of &#x60;calls&#x60;, those with no price for their model (&#x60;costMicros&#x60; null): &#x60;micros&#x60; leaves them out, never as 0. | 

## Methods

### NewJudgeCost

`func NewJudgeCost(micros int64, calls int64, unpriced int64, ) *JudgeCost`

NewJudgeCost instantiates a new JudgeCost object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewJudgeCostWithDefaults

`func NewJudgeCostWithDefaults() *JudgeCost`

NewJudgeCostWithDefaults instantiates a new JudgeCost object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetMicros

`func (o *JudgeCost) GetMicros() int64`

GetMicros returns the Micros field if non-nil, zero value otherwise.

### GetMicrosOk

`func (o *JudgeCost) GetMicrosOk() (*int64, bool)`

GetMicrosOk returns a tuple with the Micros field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetMicros

`func (o *JudgeCost) SetMicros(v int64)`

SetMicros sets Micros field to given value.


### GetCalls

`func (o *JudgeCost) GetCalls() int64`

GetCalls returns the Calls field if non-nil, zero value otherwise.

### GetCallsOk

`func (o *JudgeCost) GetCallsOk() (*int64, bool)`

GetCallsOk returns a tuple with the Calls field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetCalls

`func (o *JudgeCost) SetCalls(v int64)`

SetCalls sets Calls field to given value.


### GetUnpriced

`func (o *JudgeCost) GetUnpriced() int64`

GetUnpriced returns the Unpriced field if non-nil, zero value otherwise.

### GetUnpricedOk

`func (o *JudgeCost) GetUnpricedOk() (*int64, bool)`

GetUnpricedOk returns a tuple with the Unpriced field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetUnpriced

`func (o *JudgeCost) SetUnpriced(v int64)`

SetUnpriced sets Unpriced field to given value.



[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


