# ProviderKeyInput

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Name** | **string** | Unique in the workspace, such as \&quot;Anthropic, judges\&quot;. No control characters. | 
**Provider** | [**ProviderName**](ProviderName.md) |  | 
**Key** | **string** | The provider&#39;s API key. Never answered after it is saved. | 
**BaseUrl** | Pointer to **string** | &#x60;openai_compatible&#x60; only, and required there: the HTTPS endpoint the OpenAI paths go under, such as &#x60;https://models.example.com/v1&#x60;. Kept without a trailing slash. | [optional] 

## Methods

### NewProviderKeyInput

`func NewProviderKeyInput(name string, provider ProviderName, key string, ) *ProviderKeyInput`

NewProviderKeyInput instantiates a new ProviderKeyInput object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewProviderKeyInputWithDefaults

`func NewProviderKeyInputWithDefaults() *ProviderKeyInput`

NewProviderKeyInputWithDefaults instantiates a new ProviderKeyInput object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetName

`func (o *ProviderKeyInput) GetName() string`

GetName returns the Name field if non-nil, zero value otherwise.

### GetNameOk

`func (o *ProviderKeyInput) GetNameOk() (*string, bool)`

GetNameOk returns a tuple with the Name field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetName

`func (o *ProviderKeyInput) SetName(v string)`

SetName sets Name field to given value.


### GetProvider

`func (o *ProviderKeyInput) GetProvider() ProviderName`

GetProvider returns the Provider field if non-nil, zero value otherwise.

### GetProviderOk

`func (o *ProviderKeyInput) GetProviderOk() (*ProviderName, bool)`

GetProviderOk returns a tuple with the Provider field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetProvider

`func (o *ProviderKeyInput) SetProvider(v ProviderName)`

SetProvider sets Provider field to given value.


### GetKey

`func (o *ProviderKeyInput) GetKey() string`

GetKey returns the Key field if non-nil, zero value otherwise.

### GetKeyOk

`func (o *ProviderKeyInput) GetKeyOk() (*string, bool)`

GetKeyOk returns a tuple with the Key field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetKey

`func (o *ProviderKeyInput) SetKey(v string)`

SetKey sets Key field to given value.


### GetBaseUrl

`func (o *ProviderKeyInput) GetBaseUrl() string`

GetBaseUrl returns the BaseUrl field if non-nil, zero value otherwise.

### GetBaseUrlOk

`func (o *ProviderKeyInput) GetBaseUrlOk() (*string, bool)`

GetBaseUrlOk returns a tuple with the BaseUrl field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetBaseUrl

`func (o *ProviderKeyInput) SetBaseUrl(v string)`

SetBaseUrl sets BaseUrl field to given value.

### HasBaseUrl

`func (o *ProviderKeyInput) HasBaseUrl() bool`

HasBaseUrl returns a boolean if a field has been set.


[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


