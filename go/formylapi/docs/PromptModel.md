# PromptModel

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Provider** | [**ProviderName**](ProviderName.md) |  | 
**Model** | **string** |  | 
**Temperature** | Pointer to **float64** |  | [optional] 
**TopP** | Pointer to **float64** |  | [optional] 
**MaxTokens** | Pointer to **int64** |  | [optional] 
**Stop** | Pointer to **[]string** |  | [optional] 
**Thinking** | Pointer to [**Thinking**](Thinking.md) |  | [optional] 

## Methods

### NewPromptModel

`func NewPromptModel(provider ProviderName, model string, ) *PromptModel`

NewPromptModel instantiates a new PromptModel object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewPromptModelWithDefaults

`func NewPromptModelWithDefaults() *PromptModel`

NewPromptModelWithDefaults instantiates a new PromptModel object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetProvider

`func (o *PromptModel) GetProvider() ProviderName`

GetProvider returns the Provider field if non-nil, zero value otherwise.

### GetProviderOk

`func (o *PromptModel) GetProviderOk() (*ProviderName, bool)`

GetProviderOk returns a tuple with the Provider field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetProvider

`func (o *PromptModel) SetProvider(v ProviderName)`

SetProvider sets Provider field to given value.


### GetModel

`func (o *PromptModel) GetModel() string`

GetModel returns the Model field if non-nil, zero value otherwise.

### GetModelOk

`func (o *PromptModel) GetModelOk() (*string, bool)`

GetModelOk returns a tuple with the Model field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetModel

`func (o *PromptModel) SetModel(v string)`

SetModel sets Model field to given value.


### GetTemperature

`func (o *PromptModel) GetTemperature() float64`

GetTemperature returns the Temperature field if non-nil, zero value otherwise.

### GetTemperatureOk

`func (o *PromptModel) GetTemperatureOk() (*float64, bool)`

GetTemperatureOk returns a tuple with the Temperature field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetTemperature

`func (o *PromptModel) SetTemperature(v float64)`

SetTemperature sets Temperature field to given value.

### HasTemperature

`func (o *PromptModel) HasTemperature() bool`

HasTemperature returns a boolean if a field has been set.

### GetTopP

`func (o *PromptModel) GetTopP() float64`

GetTopP returns the TopP field if non-nil, zero value otherwise.

### GetTopPOk

`func (o *PromptModel) GetTopPOk() (*float64, bool)`

GetTopPOk returns a tuple with the TopP field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetTopP

`func (o *PromptModel) SetTopP(v float64)`

SetTopP sets TopP field to given value.

### HasTopP

`func (o *PromptModel) HasTopP() bool`

HasTopP returns a boolean if a field has been set.

### GetMaxTokens

`func (o *PromptModel) GetMaxTokens() int64`

GetMaxTokens returns the MaxTokens field if non-nil, zero value otherwise.

### GetMaxTokensOk

`func (o *PromptModel) GetMaxTokensOk() (*int64, bool)`

GetMaxTokensOk returns a tuple with the MaxTokens field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetMaxTokens

`func (o *PromptModel) SetMaxTokens(v int64)`

SetMaxTokens sets MaxTokens field to given value.

### HasMaxTokens

`func (o *PromptModel) HasMaxTokens() bool`

HasMaxTokens returns a boolean if a field has been set.

### GetStop

`func (o *PromptModel) GetStop() []string`

GetStop returns the Stop field if non-nil, zero value otherwise.

### GetStopOk

`func (o *PromptModel) GetStopOk() (*[]string, bool)`

GetStopOk returns a tuple with the Stop field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetStop

`func (o *PromptModel) SetStop(v []string)`

SetStop sets Stop field to given value.

### HasStop

`func (o *PromptModel) HasStop() bool`

HasStop returns a boolean if a field has been set.

### GetThinking

`func (o *PromptModel) GetThinking() Thinking`

GetThinking returns the Thinking field if non-nil, zero value otherwise.

### GetThinkingOk

`func (o *PromptModel) GetThinkingOk() (*Thinking, bool)`

GetThinkingOk returns a tuple with the Thinking field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetThinking

`func (o *PromptModel) SetThinking(v Thinking)`

SetThinking sets Thinking field to given value.

### HasThinking

`func (o *PromptModel) HasThinking() bool`

HasThinking returns a boolean if a field has been set.


[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


