# ModelBreakdown

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Provider** | **NullableString** |  | 
**Model** | **NullableString** |  | 
**PresentIn** | [**PresentIn**](PresentIn.md) |  | 
**Baseline** | [**ModelTotals**](ModelTotals.md) |  | 
**Candidate** | [**ModelTotals**](ModelTotals.md) |  | 
**Cost** | [**NullableVerdict**](Verdict.md) | Per case, its calls&#39; cost per traced trial (0 in a trial that didn&#39;t call it; a trial whose calls of it are unpriced left out), lower is better; for a model both runs called, else null. | 
**Duration** | [**NullableVerdict**](Verdict.md) | Per case, its calls&#39; summed time per traced trial, lower is better; null unless both called it. | 

## Methods

### NewModelBreakdown

`func NewModelBreakdown(provider NullableString, model NullableString, presentIn PresentIn, baseline ModelTotals, candidate ModelTotals, cost NullableVerdict, duration NullableVerdict, ) *ModelBreakdown`

NewModelBreakdown instantiates a new ModelBreakdown object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewModelBreakdownWithDefaults

`func NewModelBreakdownWithDefaults() *ModelBreakdown`

NewModelBreakdownWithDefaults instantiates a new ModelBreakdown object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetProvider

`func (o *ModelBreakdown) GetProvider() string`

GetProvider returns the Provider field if non-nil, zero value otherwise.

### GetProviderOk

`func (o *ModelBreakdown) GetProviderOk() (*string, bool)`

GetProviderOk returns a tuple with the Provider field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetProvider

`func (o *ModelBreakdown) SetProvider(v string)`

SetProvider sets Provider field to given value.


### SetProviderNil

`func (o *ModelBreakdown) SetProviderNil(b bool)`

 SetProviderNil sets the value for Provider to be an explicit nil

### UnsetProvider
`func (o *ModelBreakdown) UnsetProvider()`

UnsetProvider ensures that no value is present for Provider, not even an explicit nil
### GetModel

`func (o *ModelBreakdown) GetModel() string`

GetModel returns the Model field if non-nil, zero value otherwise.

### GetModelOk

`func (o *ModelBreakdown) GetModelOk() (*string, bool)`

GetModelOk returns a tuple with the Model field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetModel

`func (o *ModelBreakdown) SetModel(v string)`

SetModel sets Model field to given value.


### SetModelNil

`func (o *ModelBreakdown) SetModelNil(b bool)`

 SetModelNil sets the value for Model to be an explicit nil

### UnsetModel
`func (o *ModelBreakdown) UnsetModel()`

UnsetModel ensures that no value is present for Model, not even an explicit nil
### GetPresentIn

`func (o *ModelBreakdown) GetPresentIn() PresentIn`

GetPresentIn returns the PresentIn field if non-nil, zero value otherwise.

### GetPresentInOk

`func (o *ModelBreakdown) GetPresentInOk() (*PresentIn, bool)`

GetPresentInOk returns a tuple with the PresentIn field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetPresentIn

`func (o *ModelBreakdown) SetPresentIn(v PresentIn)`

SetPresentIn sets PresentIn field to given value.


### GetBaseline

`func (o *ModelBreakdown) GetBaseline() ModelTotals`

GetBaseline returns the Baseline field if non-nil, zero value otherwise.

### GetBaselineOk

`func (o *ModelBreakdown) GetBaselineOk() (*ModelTotals, bool)`

GetBaselineOk returns a tuple with the Baseline field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetBaseline

`func (o *ModelBreakdown) SetBaseline(v ModelTotals)`

SetBaseline sets Baseline field to given value.


### GetCandidate

`func (o *ModelBreakdown) GetCandidate() ModelTotals`

GetCandidate returns the Candidate field if non-nil, zero value otherwise.

### GetCandidateOk

`func (o *ModelBreakdown) GetCandidateOk() (*ModelTotals, bool)`

GetCandidateOk returns a tuple with the Candidate field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetCandidate

`func (o *ModelBreakdown) SetCandidate(v ModelTotals)`

SetCandidate sets Candidate field to given value.


### GetCost

`func (o *ModelBreakdown) GetCost() Verdict`

GetCost returns the Cost field if non-nil, zero value otherwise.

### GetCostOk

`func (o *ModelBreakdown) GetCostOk() (*Verdict, bool)`

GetCostOk returns a tuple with the Cost field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetCost

`func (o *ModelBreakdown) SetCost(v Verdict)`

SetCost sets Cost field to given value.


### SetCostNil

`func (o *ModelBreakdown) SetCostNil(b bool)`

 SetCostNil sets the value for Cost to be an explicit nil

### UnsetCost
`func (o *ModelBreakdown) UnsetCost()`

UnsetCost ensures that no value is present for Cost, not even an explicit nil
### GetDuration

`func (o *ModelBreakdown) GetDuration() Verdict`

GetDuration returns the Duration field if non-nil, zero value otherwise.

### GetDurationOk

`func (o *ModelBreakdown) GetDurationOk() (*Verdict, bool)`

GetDurationOk returns a tuple with the Duration field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetDuration

`func (o *ModelBreakdown) SetDuration(v Verdict)`

SetDuration sets Duration field to given value.


### SetDurationNil

`func (o *ModelBreakdown) SetDurationNil(b bool)`

 SetDurationNil sets the value for Duration to be an explicit nil

### UnsetDuration
`func (o *ModelBreakdown) UnsetDuration()`

UnsetDuration ensures that no value is present for Duration, not even an explicit nil

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


