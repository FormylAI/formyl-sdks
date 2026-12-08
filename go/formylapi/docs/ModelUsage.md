# ModelUsage

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Provider** | **NullableString** |  | 
**Model** | **NullableString** |  | 
**Calls** | **int64** |  | 
**CostMicros** | **NullableInt64** | Null when every call is unpriced. | 
**UnpricedCalls** | **int64** |  | 
**DurationUsSum** | **int64** |  | 

## Methods

### NewModelUsage

`func NewModelUsage(provider NullableString, model NullableString, calls int64, costMicros NullableInt64, unpricedCalls int64, durationUsSum int64, ) *ModelUsage`

NewModelUsage instantiates a new ModelUsage object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewModelUsageWithDefaults

`func NewModelUsageWithDefaults() *ModelUsage`

NewModelUsageWithDefaults instantiates a new ModelUsage object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetProvider

`func (o *ModelUsage) GetProvider() string`

GetProvider returns the Provider field if non-nil, zero value otherwise.

### GetProviderOk

`func (o *ModelUsage) GetProviderOk() (*string, bool)`

GetProviderOk returns a tuple with the Provider field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetProvider

`func (o *ModelUsage) SetProvider(v string)`

SetProvider sets Provider field to given value.


### SetProviderNil

`func (o *ModelUsage) SetProviderNil(b bool)`

 SetProviderNil sets the value for Provider to be an explicit nil

### UnsetProvider
`func (o *ModelUsage) UnsetProvider()`

UnsetProvider ensures that no value is present for Provider, not even an explicit nil
### GetModel

`func (o *ModelUsage) GetModel() string`

GetModel returns the Model field if non-nil, zero value otherwise.

### GetModelOk

`func (o *ModelUsage) GetModelOk() (*string, bool)`

GetModelOk returns a tuple with the Model field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetModel

`func (o *ModelUsage) SetModel(v string)`

SetModel sets Model field to given value.


### SetModelNil

`func (o *ModelUsage) SetModelNil(b bool)`

 SetModelNil sets the value for Model to be an explicit nil

### UnsetModel
`func (o *ModelUsage) UnsetModel()`

UnsetModel ensures that no value is present for Model, not even an explicit nil
### GetCalls

`func (o *ModelUsage) GetCalls() int64`

GetCalls returns the Calls field if non-nil, zero value otherwise.

### GetCallsOk

`func (o *ModelUsage) GetCallsOk() (*int64, bool)`

GetCallsOk returns a tuple with the Calls field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetCalls

`func (o *ModelUsage) SetCalls(v int64)`

SetCalls sets Calls field to given value.


### GetCostMicros

`func (o *ModelUsage) GetCostMicros() int64`

GetCostMicros returns the CostMicros field if non-nil, zero value otherwise.

### GetCostMicrosOk

`func (o *ModelUsage) GetCostMicrosOk() (*int64, bool)`

GetCostMicrosOk returns a tuple with the CostMicros field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetCostMicros

`func (o *ModelUsage) SetCostMicros(v int64)`

SetCostMicros sets CostMicros field to given value.


### SetCostMicrosNil

`func (o *ModelUsage) SetCostMicrosNil(b bool)`

 SetCostMicrosNil sets the value for CostMicros to be an explicit nil

### UnsetCostMicros
`func (o *ModelUsage) UnsetCostMicros()`

UnsetCostMicros ensures that no value is present for CostMicros, not even an explicit nil
### GetUnpricedCalls

`func (o *ModelUsage) GetUnpricedCalls() int64`

GetUnpricedCalls returns the UnpricedCalls field if non-nil, zero value otherwise.

### GetUnpricedCallsOk

`func (o *ModelUsage) GetUnpricedCallsOk() (*int64, bool)`

GetUnpricedCallsOk returns a tuple with the UnpricedCalls field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetUnpricedCalls

`func (o *ModelUsage) SetUnpricedCalls(v int64)`

SetUnpricedCalls sets UnpricedCalls field to given value.


### GetDurationUsSum

`func (o *ModelUsage) GetDurationUsSum() int64`

GetDurationUsSum returns the DurationUsSum field if non-nil, zero value otherwise.

### GetDurationUsSumOk

`func (o *ModelUsage) GetDurationUsSumOk() (*int64, bool)`

GetDurationUsSumOk returns a tuple with the DurationUsSum field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetDurationUsSum

`func (o *ModelUsage) SetDurationUsSum(v int64)`

SetDurationUsSum sets DurationUsSum field to given value.



[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


