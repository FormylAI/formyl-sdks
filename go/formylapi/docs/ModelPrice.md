# ModelPrice

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Provider** | **NullableString** | As the calls named it; null when they named none. | 
**Model** | **NullableString** |  | 
**Calls** | **int64** | Its calls in the last &#x60;days&#x60; days; 0 for a workspace price not used. | 
**UnpricedCalls** | **int64** | Of those, the calls priced by nothing when they arrived. | 
**LastSeenUs** | **NullableInt64** | The latest start of a trace part that called it (UTC microseconds); null when not used. | 
**Source** | [**PriceSource**](PriceSource.md) |  | 
**Price** | [**NullablePrice**](Price.md) | The price a call of it would be priced by now; null when none applies. | 
**Upcoming** | [**[]Price**](Price.md) | The workspace&#39;s own versions set for a later date that will price a call of the model, each from its &#x60;effectiveFrom&#x60;, soonest first. | 
**Machines** | Pointer to [**[]ModelMachine**](ModelMachine.md) | (1.50.0) The workspace&#39;s live machines serving the model by the prices rule (listComputeMachines), by name: while one runs, a call of the model is priced by its time once its hour settles, not by &#x60;price&#x60; (which prices the calls outside every period). Absent when no machine serves it. | [optional] 

## Methods

### NewModelPrice

`func NewModelPrice(provider NullableString, model NullableString, calls int64, unpricedCalls int64, lastSeenUs NullableInt64, source PriceSource, price NullablePrice, upcoming []Price, ) *ModelPrice`

NewModelPrice instantiates a new ModelPrice object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewModelPriceWithDefaults

`func NewModelPriceWithDefaults() *ModelPrice`

NewModelPriceWithDefaults instantiates a new ModelPrice object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetProvider

`func (o *ModelPrice) GetProvider() string`

GetProvider returns the Provider field if non-nil, zero value otherwise.

### GetProviderOk

`func (o *ModelPrice) GetProviderOk() (*string, bool)`

GetProviderOk returns a tuple with the Provider field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetProvider

`func (o *ModelPrice) SetProvider(v string)`

SetProvider sets Provider field to given value.


### SetProviderNil

`func (o *ModelPrice) SetProviderNil(b bool)`

 SetProviderNil sets the value for Provider to be an explicit nil

### UnsetProvider
`func (o *ModelPrice) UnsetProvider()`

UnsetProvider ensures that no value is present for Provider, not even an explicit nil
### GetModel

`func (o *ModelPrice) GetModel() string`

GetModel returns the Model field if non-nil, zero value otherwise.

### GetModelOk

`func (o *ModelPrice) GetModelOk() (*string, bool)`

GetModelOk returns a tuple with the Model field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetModel

`func (o *ModelPrice) SetModel(v string)`

SetModel sets Model field to given value.


### SetModelNil

`func (o *ModelPrice) SetModelNil(b bool)`

 SetModelNil sets the value for Model to be an explicit nil

### UnsetModel
`func (o *ModelPrice) UnsetModel()`

UnsetModel ensures that no value is present for Model, not even an explicit nil
### GetCalls

`func (o *ModelPrice) GetCalls() int64`

GetCalls returns the Calls field if non-nil, zero value otherwise.

### GetCallsOk

`func (o *ModelPrice) GetCallsOk() (*int64, bool)`

GetCallsOk returns a tuple with the Calls field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetCalls

`func (o *ModelPrice) SetCalls(v int64)`

SetCalls sets Calls field to given value.


### GetUnpricedCalls

`func (o *ModelPrice) GetUnpricedCalls() int64`

GetUnpricedCalls returns the UnpricedCalls field if non-nil, zero value otherwise.

### GetUnpricedCallsOk

`func (o *ModelPrice) GetUnpricedCallsOk() (*int64, bool)`

GetUnpricedCallsOk returns a tuple with the UnpricedCalls field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetUnpricedCalls

`func (o *ModelPrice) SetUnpricedCalls(v int64)`

SetUnpricedCalls sets UnpricedCalls field to given value.


### GetLastSeenUs

`func (o *ModelPrice) GetLastSeenUs() int64`

GetLastSeenUs returns the LastSeenUs field if non-nil, zero value otherwise.

### GetLastSeenUsOk

`func (o *ModelPrice) GetLastSeenUsOk() (*int64, bool)`

GetLastSeenUsOk returns a tuple with the LastSeenUs field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetLastSeenUs

`func (o *ModelPrice) SetLastSeenUs(v int64)`

SetLastSeenUs sets LastSeenUs field to given value.


### SetLastSeenUsNil

`func (o *ModelPrice) SetLastSeenUsNil(b bool)`

 SetLastSeenUsNil sets the value for LastSeenUs to be an explicit nil

### UnsetLastSeenUs
`func (o *ModelPrice) UnsetLastSeenUs()`

UnsetLastSeenUs ensures that no value is present for LastSeenUs, not even an explicit nil
### GetSource

`func (o *ModelPrice) GetSource() PriceSource`

GetSource returns the Source field if non-nil, zero value otherwise.

### GetSourceOk

`func (o *ModelPrice) GetSourceOk() (*PriceSource, bool)`

GetSourceOk returns a tuple with the Source field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetSource

`func (o *ModelPrice) SetSource(v PriceSource)`

SetSource sets Source field to given value.


### GetPrice

`func (o *ModelPrice) GetPrice() Price`

GetPrice returns the Price field if non-nil, zero value otherwise.

### GetPriceOk

`func (o *ModelPrice) GetPriceOk() (*Price, bool)`

GetPriceOk returns a tuple with the Price field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetPrice

`func (o *ModelPrice) SetPrice(v Price)`

SetPrice sets Price field to given value.


### SetPriceNil

`func (o *ModelPrice) SetPriceNil(b bool)`

 SetPriceNil sets the value for Price to be an explicit nil

### UnsetPrice
`func (o *ModelPrice) UnsetPrice()`

UnsetPrice ensures that no value is present for Price, not even an explicit nil
### GetUpcoming

`func (o *ModelPrice) GetUpcoming() []Price`

GetUpcoming returns the Upcoming field if non-nil, zero value otherwise.

### GetUpcomingOk

`func (o *ModelPrice) GetUpcomingOk() (*[]Price, bool)`

GetUpcomingOk returns a tuple with the Upcoming field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetUpcoming

`func (o *ModelPrice) SetUpcoming(v []Price)`

SetUpcoming sets Upcoming field to given value.


### GetMachines

`func (o *ModelPrice) GetMachines() []ModelMachine`

GetMachines returns the Machines field if non-nil, zero value otherwise.

### GetMachinesOk

`func (o *ModelPrice) GetMachinesOk() (*[]ModelMachine, bool)`

GetMachinesOk returns a tuple with the Machines field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetMachines

`func (o *ModelPrice) SetMachines(v []ModelMachine)`

SetMachines sets Machines field to given value.

### HasMachines

`func (o *ModelPrice) HasMachines() bool`

HasMachines returns a boolean if a field has been set.


[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


