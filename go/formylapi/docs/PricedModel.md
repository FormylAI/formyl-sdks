# PricedModel

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Model** | **string** |  | 
**Aliases** | **[]string** | Other names a call of it is priced by, as its price in force lists them (at most 20). | 
**Source** | **string** | Whose price a call of it starting now is priced by, by the prices rule: &#x60;workspace&#x60; when it is one of the workspace&#39;s own (its own price of the model, or of another model that names it as an alias), else &#x60;builtin&#x60;. | 

## Methods

### NewPricedModel

`func NewPricedModel(model string, aliases []string, source string, ) *PricedModel`

NewPricedModel instantiates a new PricedModel object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewPricedModelWithDefaults

`func NewPricedModelWithDefaults() *PricedModel`

NewPricedModelWithDefaults instantiates a new PricedModel object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetModel

`func (o *PricedModel) GetModel() string`

GetModel returns the Model field if non-nil, zero value otherwise.

### GetModelOk

`func (o *PricedModel) GetModelOk() (*string, bool)`

GetModelOk returns a tuple with the Model field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetModel

`func (o *PricedModel) SetModel(v string)`

SetModel sets Model field to given value.


### GetAliases

`func (o *PricedModel) GetAliases() []string`

GetAliases returns the Aliases field if non-nil, zero value otherwise.

### GetAliasesOk

`func (o *PricedModel) GetAliasesOk() (*[]string, bool)`

GetAliasesOk returns a tuple with the Aliases field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetAliases

`func (o *PricedModel) SetAliases(v []string)`

SetAliases sets Aliases field to given value.


### GetSource

`func (o *PricedModel) GetSource() string`

GetSource returns the Source field if non-nil, zero value otherwise.

### GetSourceOk

`func (o *PricedModel) GetSourceOk() (*string, bool)`

GetSourceOk returns a tuple with the Source field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetSource

`func (o *PricedModel) SetSource(v string)`

SetSource sets Source field to given value.



[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


