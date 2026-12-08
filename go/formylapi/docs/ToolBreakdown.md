# ToolBreakdown

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Tool** | **NullableString** |  | 
**PresentIn** | [**PresentIn**](PresentIn.md) |  | 
**Baseline** | [**ToolTotals**](ToolTotals.md) |  | 
**Candidate** | [**ToolTotals**](ToolTotals.md) |  | 
**Duration** | [**NullableVerdict**](Verdict.md) | Per case, its calls&#39; summed time per traced trial, lower is better; null unless both called it. | 

## Methods

### NewToolBreakdown

`func NewToolBreakdown(tool NullableString, presentIn PresentIn, baseline ToolTotals, candidate ToolTotals, duration NullableVerdict, ) *ToolBreakdown`

NewToolBreakdown instantiates a new ToolBreakdown object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewToolBreakdownWithDefaults

`func NewToolBreakdownWithDefaults() *ToolBreakdown`

NewToolBreakdownWithDefaults instantiates a new ToolBreakdown object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetTool

`func (o *ToolBreakdown) GetTool() string`

GetTool returns the Tool field if non-nil, zero value otherwise.

### GetToolOk

`func (o *ToolBreakdown) GetToolOk() (*string, bool)`

GetToolOk returns a tuple with the Tool field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetTool

`func (o *ToolBreakdown) SetTool(v string)`

SetTool sets Tool field to given value.


### SetToolNil

`func (o *ToolBreakdown) SetToolNil(b bool)`

 SetToolNil sets the value for Tool to be an explicit nil

### UnsetTool
`func (o *ToolBreakdown) UnsetTool()`

UnsetTool ensures that no value is present for Tool, not even an explicit nil
### GetPresentIn

`func (o *ToolBreakdown) GetPresentIn() PresentIn`

GetPresentIn returns the PresentIn field if non-nil, zero value otherwise.

### GetPresentInOk

`func (o *ToolBreakdown) GetPresentInOk() (*PresentIn, bool)`

GetPresentInOk returns a tuple with the PresentIn field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetPresentIn

`func (o *ToolBreakdown) SetPresentIn(v PresentIn)`

SetPresentIn sets PresentIn field to given value.


### GetBaseline

`func (o *ToolBreakdown) GetBaseline() ToolTotals`

GetBaseline returns the Baseline field if non-nil, zero value otherwise.

### GetBaselineOk

`func (o *ToolBreakdown) GetBaselineOk() (*ToolTotals, bool)`

GetBaselineOk returns a tuple with the Baseline field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetBaseline

`func (o *ToolBreakdown) SetBaseline(v ToolTotals)`

SetBaseline sets Baseline field to given value.


### GetCandidate

`func (o *ToolBreakdown) GetCandidate() ToolTotals`

GetCandidate returns the Candidate field if non-nil, zero value otherwise.

### GetCandidateOk

`func (o *ToolBreakdown) GetCandidateOk() (*ToolTotals, bool)`

GetCandidateOk returns a tuple with the Candidate field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetCandidate

`func (o *ToolBreakdown) SetCandidate(v ToolTotals)`

SetCandidate sets Candidate field to given value.


### GetDuration

`func (o *ToolBreakdown) GetDuration() Verdict`

GetDuration returns the Duration field if non-nil, zero value otherwise.

### GetDurationOk

`func (o *ToolBreakdown) GetDurationOk() (*Verdict, bool)`

GetDurationOk returns a tuple with the Duration field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetDuration

`func (o *ToolBreakdown) SetDuration(v Verdict)`

SetDuration sets Duration field to given value.


### SetDurationNil

`func (o *ToolBreakdown) SetDurationNil(b bool)`

 SetDurationNil sets the value for Duration to be an explicit nil

### UnsetDuration
`func (o *ToolBreakdown) UnsetDuration()`

UnsetDuration ensures that no value is present for Duration, not even an explicit nil

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


