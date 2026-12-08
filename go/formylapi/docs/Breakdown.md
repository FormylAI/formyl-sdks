# Breakdown

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Cases** | **int64** | Matched cases with a traced output in both runs. | 
**Traces** | [**BreakdownTraces**](BreakdownTraces.md) |  | 
**CostPerCase** | [**BreakdownCostPerCase**](BreakdownCostPerCase.md) |  | 
**DurationPerCase** | [**TraceMetric**](TraceMetric.md) | A case&#39;s traced trials&#39; mean duration (first start to last end), in µs. | 
**Models** | [**[]ModelBreakdown**](ModelBreakdown.md) | The models either run called (the 20 with the most calls), in a fixed order (by provider, then model). | 
**Tools** | [**[]ToolBreakdown**](ToolBreakdown.md) | The tools either run called (the 20 with the most calls), by name. | 
**Omitted** | [**BreakdownOmitted**](BreakdownOmitted.md) |  | 

## Methods

### NewBreakdown

`func NewBreakdown(cases int64, traces BreakdownTraces, costPerCase BreakdownCostPerCase, durationPerCase TraceMetric, models []ModelBreakdown, tools []ToolBreakdown, omitted BreakdownOmitted, ) *Breakdown`

NewBreakdown instantiates a new Breakdown object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewBreakdownWithDefaults

`func NewBreakdownWithDefaults() *Breakdown`

NewBreakdownWithDefaults instantiates a new Breakdown object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetCases

`func (o *Breakdown) GetCases() int64`

GetCases returns the Cases field if non-nil, zero value otherwise.

### GetCasesOk

`func (o *Breakdown) GetCasesOk() (*int64, bool)`

GetCasesOk returns a tuple with the Cases field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetCases

`func (o *Breakdown) SetCases(v int64)`

SetCases sets Cases field to given value.


### GetTraces

`func (o *Breakdown) GetTraces() BreakdownTraces`

GetTraces returns the Traces field if non-nil, zero value otherwise.

### GetTracesOk

`func (o *Breakdown) GetTracesOk() (*BreakdownTraces, bool)`

GetTracesOk returns a tuple with the Traces field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetTraces

`func (o *Breakdown) SetTraces(v BreakdownTraces)`

SetTraces sets Traces field to given value.


### GetCostPerCase

`func (o *Breakdown) GetCostPerCase() BreakdownCostPerCase`

GetCostPerCase returns the CostPerCase field if non-nil, zero value otherwise.

### GetCostPerCaseOk

`func (o *Breakdown) GetCostPerCaseOk() (*BreakdownCostPerCase, bool)`

GetCostPerCaseOk returns a tuple with the CostPerCase field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetCostPerCase

`func (o *Breakdown) SetCostPerCase(v BreakdownCostPerCase)`

SetCostPerCase sets CostPerCase field to given value.


### GetDurationPerCase

`func (o *Breakdown) GetDurationPerCase() TraceMetric`

GetDurationPerCase returns the DurationPerCase field if non-nil, zero value otherwise.

### GetDurationPerCaseOk

`func (o *Breakdown) GetDurationPerCaseOk() (*TraceMetric, bool)`

GetDurationPerCaseOk returns a tuple with the DurationPerCase field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetDurationPerCase

`func (o *Breakdown) SetDurationPerCase(v TraceMetric)`

SetDurationPerCase sets DurationPerCase field to given value.


### GetModels

`func (o *Breakdown) GetModels() []ModelBreakdown`

GetModels returns the Models field if non-nil, zero value otherwise.

### GetModelsOk

`func (o *Breakdown) GetModelsOk() (*[]ModelBreakdown, bool)`

GetModelsOk returns a tuple with the Models field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetModels

`func (o *Breakdown) SetModels(v []ModelBreakdown)`

SetModels sets Models field to given value.


### GetTools

`func (o *Breakdown) GetTools() []ToolBreakdown`

GetTools returns the Tools field if non-nil, zero value otherwise.

### GetToolsOk

`func (o *Breakdown) GetToolsOk() (*[]ToolBreakdown, bool)`

GetToolsOk returns a tuple with the Tools field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetTools

`func (o *Breakdown) SetTools(v []ToolBreakdown)`

SetTools sets Tools field to given value.


### GetOmitted

`func (o *Breakdown) GetOmitted() BreakdownOmitted`

GetOmitted returns the Omitted field if non-nil, zero value otherwise.

### GetOmittedOk

`func (o *Breakdown) GetOmittedOk() (*BreakdownOmitted, bool)`

GetOmittedOk returns a tuple with the Omitted field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetOmitted

`func (o *Breakdown) SetOmitted(v BreakdownOmitted)`

SetOmitted sets Omitted field to given value.



[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


