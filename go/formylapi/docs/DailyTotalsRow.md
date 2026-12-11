# DailyTotalsRow

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Day** | Pointer to **string** |  | [optional] 
**Model** | Pointer to **string** |  | [optional] 
**Provider** | Pointer to **NullableString** |  | [optional] 
**Spans** | **int64** |  | 
**ModelSpans** | **int64** | Model calls. | 
**InputTokens** | **int64** |  | 
**OutputTokens** | **int64** |  | 
**CostMicros** | **int64** |  | 
**UnpricedSpans** | **int64** | Model calls with no known price. | 
**Errors** | **int64** |  | 
**LatencyP50Us** | **int64** |  | 
**LatencyP95Us** | **int64** |  | 
**LatencyP99Us** | **int64** |  | 

## Methods

### NewDailyTotalsRow

`func NewDailyTotalsRow(spans int64, modelSpans int64, inputTokens int64, outputTokens int64, costMicros int64, unpricedSpans int64, errors int64, latencyP50Us int64, latencyP95Us int64, latencyP99Us int64, ) *DailyTotalsRow`

NewDailyTotalsRow instantiates a new DailyTotalsRow object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewDailyTotalsRowWithDefaults

`func NewDailyTotalsRowWithDefaults() *DailyTotalsRow`

NewDailyTotalsRowWithDefaults instantiates a new DailyTotalsRow object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetDay

`func (o *DailyTotalsRow) GetDay() string`

GetDay returns the Day field if non-nil, zero value otherwise.

### GetDayOk

`func (o *DailyTotalsRow) GetDayOk() (*string, bool)`

GetDayOk returns a tuple with the Day field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetDay

`func (o *DailyTotalsRow) SetDay(v string)`

SetDay sets Day field to given value.

### HasDay

`func (o *DailyTotalsRow) HasDay() bool`

HasDay returns a boolean if a field has been set.

### GetModel

`func (o *DailyTotalsRow) GetModel() string`

GetModel returns the Model field if non-nil, zero value otherwise.

### GetModelOk

`func (o *DailyTotalsRow) GetModelOk() (*string, bool)`

GetModelOk returns a tuple with the Model field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetModel

`func (o *DailyTotalsRow) SetModel(v string)`

SetModel sets Model field to given value.

### HasModel

`func (o *DailyTotalsRow) HasModel() bool`

HasModel returns a boolean if a field has been set.

### GetProvider

`func (o *DailyTotalsRow) GetProvider() string`

GetProvider returns the Provider field if non-nil, zero value otherwise.

### GetProviderOk

`func (o *DailyTotalsRow) GetProviderOk() (*string, bool)`

GetProviderOk returns a tuple with the Provider field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetProvider

`func (o *DailyTotalsRow) SetProvider(v string)`

SetProvider sets Provider field to given value.

### HasProvider

`func (o *DailyTotalsRow) HasProvider() bool`

HasProvider returns a boolean if a field has been set.

### SetProviderNil

`func (o *DailyTotalsRow) SetProviderNil(b bool)`

 SetProviderNil sets the value for Provider to be an explicit nil

### UnsetProvider
`func (o *DailyTotalsRow) UnsetProvider()`

UnsetProvider ensures that no value is present for Provider, not even an explicit nil
### GetSpans

`func (o *DailyTotalsRow) GetSpans() int64`

GetSpans returns the Spans field if non-nil, zero value otherwise.

### GetSpansOk

`func (o *DailyTotalsRow) GetSpansOk() (*int64, bool)`

GetSpansOk returns a tuple with the Spans field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetSpans

`func (o *DailyTotalsRow) SetSpans(v int64)`

SetSpans sets Spans field to given value.


### GetModelSpans

`func (o *DailyTotalsRow) GetModelSpans() int64`

GetModelSpans returns the ModelSpans field if non-nil, zero value otherwise.

### GetModelSpansOk

`func (o *DailyTotalsRow) GetModelSpansOk() (*int64, bool)`

GetModelSpansOk returns a tuple with the ModelSpans field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetModelSpans

`func (o *DailyTotalsRow) SetModelSpans(v int64)`

SetModelSpans sets ModelSpans field to given value.


### GetInputTokens

`func (o *DailyTotalsRow) GetInputTokens() int64`

GetInputTokens returns the InputTokens field if non-nil, zero value otherwise.

### GetInputTokensOk

`func (o *DailyTotalsRow) GetInputTokensOk() (*int64, bool)`

GetInputTokensOk returns a tuple with the InputTokens field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetInputTokens

`func (o *DailyTotalsRow) SetInputTokens(v int64)`

SetInputTokens sets InputTokens field to given value.


### GetOutputTokens

`func (o *DailyTotalsRow) GetOutputTokens() int64`

GetOutputTokens returns the OutputTokens field if non-nil, zero value otherwise.

### GetOutputTokensOk

`func (o *DailyTotalsRow) GetOutputTokensOk() (*int64, bool)`

GetOutputTokensOk returns a tuple with the OutputTokens field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetOutputTokens

`func (o *DailyTotalsRow) SetOutputTokens(v int64)`

SetOutputTokens sets OutputTokens field to given value.


### GetCostMicros

`func (o *DailyTotalsRow) GetCostMicros() int64`

GetCostMicros returns the CostMicros field if non-nil, zero value otherwise.

### GetCostMicrosOk

`func (o *DailyTotalsRow) GetCostMicrosOk() (*int64, bool)`

GetCostMicrosOk returns a tuple with the CostMicros field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetCostMicros

`func (o *DailyTotalsRow) SetCostMicros(v int64)`

SetCostMicros sets CostMicros field to given value.


### GetUnpricedSpans

`func (o *DailyTotalsRow) GetUnpricedSpans() int64`

GetUnpricedSpans returns the UnpricedSpans field if non-nil, zero value otherwise.

### GetUnpricedSpansOk

`func (o *DailyTotalsRow) GetUnpricedSpansOk() (*int64, bool)`

GetUnpricedSpansOk returns a tuple with the UnpricedSpans field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetUnpricedSpans

`func (o *DailyTotalsRow) SetUnpricedSpans(v int64)`

SetUnpricedSpans sets UnpricedSpans field to given value.


### GetErrors

`func (o *DailyTotalsRow) GetErrors() int64`

GetErrors returns the Errors field if non-nil, zero value otherwise.

### GetErrorsOk

`func (o *DailyTotalsRow) GetErrorsOk() (*int64, bool)`

GetErrorsOk returns a tuple with the Errors field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetErrors

`func (o *DailyTotalsRow) SetErrors(v int64)`

SetErrors sets Errors field to given value.


### GetLatencyP50Us

`func (o *DailyTotalsRow) GetLatencyP50Us() int64`

GetLatencyP50Us returns the LatencyP50Us field if non-nil, zero value otherwise.

### GetLatencyP50UsOk

`func (o *DailyTotalsRow) GetLatencyP50UsOk() (*int64, bool)`

GetLatencyP50UsOk returns a tuple with the LatencyP50Us field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetLatencyP50Us

`func (o *DailyTotalsRow) SetLatencyP50Us(v int64)`

SetLatencyP50Us sets LatencyP50Us field to given value.


### GetLatencyP95Us

`func (o *DailyTotalsRow) GetLatencyP95Us() int64`

GetLatencyP95Us returns the LatencyP95Us field if non-nil, zero value otherwise.

### GetLatencyP95UsOk

`func (o *DailyTotalsRow) GetLatencyP95UsOk() (*int64, bool)`

GetLatencyP95UsOk returns a tuple with the LatencyP95Us field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetLatencyP95Us

`func (o *DailyTotalsRow) SetLatencyP95Us(v int64)`

SetLatencyP95Us sets LatencyP95Us field to given value.


### GetLatencyP99Us

`func (o *DailyTotalsRow) GetLatencyP99Us() int64`

GetLatencyP99Us returns the LatencyP99Us field if non-nil, zero value otherwise.

### GetLatencyP99UsOk

`func (o *DailyTotalsRow) GetLatencyP99UsOk() (*int64, bool)`

GetLatencyP99UsOk returns a tuple with the LatencyP99Us field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetLatencyP99Us

`func (o *DailyTotalsRow) SetLatencyP99Us(v int64)`

SetLatencyP99Us sets LatencyP99Us field to given value.



[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


