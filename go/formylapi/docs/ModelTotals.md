# ModelTotals

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Calls** | **int64** |  | 
**CostMicros** | **int64** | The priced calls&#39; cost. | 
**Unpriced** | **int64** | Calls with no price. | 
**DurationUs** | **int64** | The calls&#39; durations summed. | 

## Methods

### NewModelTotals

`func NewModelTotals(calls int64, costMicros int64, unpriced int64, durationUs int64, ) *ModelTotals`

NewModelTotals instantiates a new ModelTotals object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewModelTotalsWithDefaults

`func NewModelTotalsWithDefaults() *ModelTotals`

NewModelTotalsWithDefaults instantiates a new ModelTotals object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetCalls

`func (o *ModelTotals) GetCalls() int64`

GetCalls returns the Calls field if non-nil, zero value otherwise.

### GetCallsOk

`func (o *ModelTotals) GetCallsOk() (*int64, bool)`

GetCallsOk returns a tuple with the Calls field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetCalls

`func (o *ModelTotals) SetCalls(v int64)`

SetCalls sets Calls field to given value.


### GetCostMicros

`func (o *ModelTotals) GetCostMicros() int64`

GetCostMicros returns the CostMicros field if non-nil, zero value otherwise.

### GetCostMicrosOk

`func (o *ModelTotals) GetCostMicrosOk() (*int64, bool)`

GetCostMicrosOk returns a tuple with the CostMicros field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetCostMicros

`func (o *ModelTotals) SetCostMicros(v int64)`

SetCostMicros sets CostMicros field to given value.


### GetUnpriced

`func (o *ModelTotals) GetUnpriced() int64`

GetUnpriced returns the Unpriced field if non-nil, zero value otherwise.

### GetUnpricedOk

`func (o *ModelTotals) GetUnpricedOk() (*int64, bool)`

GetUnpricedOk returns a tuple with the Unpriced field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetUnpriced

`func (o *ModelTotals) SetUnpriced(v int64)`

SetUnpriced sets Unpriced field to given value.


### GetDurationUs

`func (o *ModelTotals) GetDurationUs() int64`

GetDurationUs returns the DurationUs field if non-nil, zero value otherwise.

### GetDurationUsOk

`func (o *ModelTotals) GetDurationUsOk() (*int64, bool)`

GetDurationUsOk returns a tuple with the DurationUs field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetDurationUs

`func (o *ModelTotals) SetDurationUs(v int64)`

SetDurationUs sets DurationUs field to given value.



[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


