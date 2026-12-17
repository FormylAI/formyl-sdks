# ComparisonEstimatePilot

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Cases** | **int64** | Cases compared (both runs have a usable trial). | 
**Trials** | [**ComparisonEstimatePilotTrials**](ComparisonEstimatePilotTrials.md) |  | 
**Estimate** | **NullableFloat64** | The mean difference, candidate minus baseline. | 
**Low** | **NullableFloat64** | Its 95% interval&#39;s low end, as &#x60;getComparison&#x60;&#39;s verdict. | 
**High** | **NullableFloat64** | Its 95% interval&#39;s high end. | 
**Sd** | **NullableFloat64** | The differences&#39; standard deviation; null under 2 cases. | 
**SdLow** | **NullableFloat64** | Its 80% bootstrap interval&#39;s low end, floored at the spread one disagreeing case gives at this size when the interval&#39;s is 0. | 
**SdHigh** | **NullableFloat64** | Its 80% bootstrap interval&#39;s high end. | 
**TopCaseShare** | **NullableFloat64** | The largest single case&#39;s share of the differences&#39; squared deviations from their mean, 0 to 1 (0 when every case agreed); null under 2 cases. Over 1/3, &#x60;roughBecause&#x60; has &#x60;one_case_dominates&#x60;. | 
**RoughBecause** | **[]string** | Why the estimate is rough, never null: empty when it isn&#39;t. Each a string (more values may come): &#x60;few_cases&#x60; (under 30 pilot cases, none compared included), &#x60;one_case_dominates&#x60; (&#x60;topCaseShare&#x60; over 1/3). | 
**Rough** | **bool** | Exactly when &#x60;roughBecause&#x60; isn&#39;t empty. | 

## Methods

### NewComparisonEstimatePilot

`func NewComparisonEstimatePilot(cases int64, trials ComparisonEstimatePilotTrials, estimate NullableFloat64, low NullableFloat64, high NullableFloat64, sd NullableFloat64, sdLow NullableFloat64, sdHigh NullableFloat64, topCaseShare NullableFloat64, roughBecause []string, rough bool, ) *ComparisonEstimatePilot`

NewComparisonEstimatePilot instantiates a new ComparisonEstimatePilot object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewComparisonEstimatePilotWithDefaults

`func NewComparisonEstimatePilotWithDefaults() *ComparisonEstimatePilot`

NewComparisonEstimatePilotWithDefaults instantiates a new ComparisonEstimatePilot object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetCases

`func (o *ComparisonEstimatePilot) GetCases() int64`

GetCases returns the Cases field if non-nil, zero value otherwise.

### GetCasesOk

`func (o *ComparisonEstimatePilot) GetCasesOk() (*int64, bool)`

GetCasesOk returns a tuple with the Cases field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetCases

`func (o *ComparisonEstimatePilot) SetCases(v int64)`

SetCases sets Cases field to given value.


### GetTrials

`func (o *ComparisonEstimatePilot) GetTrials() ComparisonEstimatePilotTrials`

GetTrials returns the Trials field if non-nil, zero value otherwise.

### GetTrialsOk

`func (o *ComparisonEstimatePilot) GetTrialsOk() (*ComparisonEstimatePilotTrials, bool)`

GetTrialsOk returns a tuple with the Trials field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetTrials

`func (o *ComparisonEstimatePilot) SetTrials(v ComparisonEstimatePilotTrials)`

SetTrials sets Trials field to given value.


### GetEstimate

`func (o *ComparisonEstimatePilot) GetEstimate() float64`

GetEstimate returns the Estimate field if non-nil, zero value otherwise.

### GetEstimateOk

`func (o *ComparisonEstimatePilot) GetEstimateOk() (*float64, bool)`

GetEstimateOk returns a tuple with the Estimate field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetEstimate

`func (o *ComparisonEstimatePilot) SetEstimate(v float64)`

SetEstimate sets Estimate field to given value.


### SetEstimateNil

`func (o *ComparisonEstimatePilot) SetEstimateNil(b bool)`

 SetEstimateNil sets the value for Estimate to be an explicit nil

### UnsetEstimate
`func (o *ComparisonEstimatePilot) UnsetEstimate()`

UnsetEstimate ensures that no value is present for Estimate, not even an explicit nil
### GetLow

`func (o *ComparisonEstimatePilot) GetLow() float64`

GetLow returns the Low field if non-nil, zero value otherwise.

### GetLowOk

`func (o *ComparisonEstimatePilot) GetLowOk() (*float64, bool)`

GetLowOk returns a tuple with the Low field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetLow

`func (o *ComparisonEstimatePilot) SetLow(v float64)`

SetLow sets Low field to given value.


### SetLowNil

`func (o *ComparisonEstimatePilot) SetLowNil(b bool)`

 SetLowNil sets the value for Low to be an explicit nil

### UnsetLow
`func (o *ComparisonEstimatePilot) UnsetLow()`

UnsetLow ensures that no value is present for Low, not even an explicit nil
### GetHigh

`func (o *ComparisonEstimatePilot) GetHigh() float64`

GetHigh returns the High field if non-nil, zero value otherwise.

### GetHighOk

`func (o *ComparisonEstimatePilot) GetHighOk() (*float64, bool)`

GetHighOk returns a tuple with the High field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetHigh

`func (o *ComparisonEstimatePilot) SetHigh(v float64)`

SetHigh sets High field to given value.


### SetHighNil

`func (o *ComparisonEstimatePilot) SetHighNil(b bool)`

 SetHighNil sets the value for High to be an explicit nil

### UnsetHigh
`func (o *ComparisonEstimatePilot) UnsetHigh()`

UnsetHigh ensures that no value is present for High, not even an explicit nil
### GetSd

`func (o *ComparisonEstimatePilot) GetSd() float64`

GetSd returns the Sd field if non-nil, zero value otherwise.

### GetSdOk

`func (o *ComparisonEstimatePilot) GetSdOk() (*float64, bool)`

GetSdOk returns a tuple with the Sd field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetSd

`func (o *ComparisonEstimatePilot) SetSd(v float64)`

SetSd sets Sd field to given value.


### SetSdNil

`func (o *ComparisonEstimatePilot) SetSdNil(b bool)`

 SetSdNil sets the value for Sd to be an explicit nil

### UnsetSd
`func (o *ComparisonEstimatePilot) UnsetSd()`

UnsetSd ensures that no value is present for Sd, not even an explicit nil
### GetSdLow

`func (o *ComparisonEstimatePilot) GetSdLow() float64`

GetSdLow returns the SdLow field if non-nil, zero value otherwise.

### GetSdLowOk

`func (o *ComparisonEstimatePilot) GetSdLowOk() (*float64, bool)`

GetSdLowOk returns a tuple with the SdLow field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetSdLow

`func (o *ComparisonEstimatePilot) SetSdLow(v float64)`

SetSdLow sets SdLow field to given value.


### SetSdLowNil

`func (o *ComparisonEstimatePilot) SetSdLowNil(b bool)`

 SetSdLowNil sets the value for SdLow to be an explicit nil

### UnsetSdLow
`func (o *ComparisonEstimatePilot) UnsetSdLow()`

UnsetSdLow ensures that no value is present for SdLow, not even an explicit nil
### GetSdHigh

`func (o *ComparisonEstimatePilot) GetSdHigh() float64`

GetSdHigh returns the SdHigh field if non-nil, zero value otherwise.

### GetSdHighOk

`func (o *ComparisonEstimatePilot) GetSdHighOk() (*float64, bool)`

GetSdHighOk returns a tuple with the SdHigh field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetSdHigh

`func (o *ComparisonEstimatePilot) SetSdHigh(v float64)`

SetSdHigh sets SdHigh field to given value.


### SetSdHighNil

`func (o *ComparisonEstimatePilot) SetSdHighNil(b bool)`

 SetSdHighNil sets the value for SdHigh to be an explicit nil

### UnsetSdHigh
`func (o *ComparisonEstimatePilot) UnsetSdHigh()`

UnsetSdHigh ensures that no value is present for SdHigh, not even an explicit nil
### GetTopCaseShare

`func (o *ComparisonEstimatePilot) GetTopCaseShare() float64`

GetTopCaseShare returns the TopCaseShare field if non-nil, zero value otherwise.

### GetTopCaseShareOk

`func (o *ComparisonEstimatePilot) GetTopCaseShareOk() (*float64, bool)`

GetTopCaseShareOk returns a tuple with the TopCaseShare field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetTopCaseShare

`func (o *ComparisonEstimatePilot) SetTopCaseShare(v float64)`

SetTopCaseShare sets TopCaseShare field to given value.


### SetTopCaseShareNil

`func (o *ComparisonEstimatePilot) SetTopCaseShareNil(b bool)`

 SetTopCaseShareNil sets the value for TopCaseShare to be an explicit nil

### UnsetTopCaseShare
`func (o *ComparisonEstimatePilot) UnsetTopCaseShare()`

UnsetTopCaseShare ensures that no value is present for TopCaseShare, not even an explicit nil
### GetRoughBecause

`func (o *ComparisonEstimatePilot) GetRoughBecause() []string`

GetRoughBecause returns the RoughBecause field if non-nil, zero value otherwise.

### GetRoughBecauseOk

`func (o *ComparisonEstimatePilot) GetRoughBecauseOk() (*[]string, bool)`

GetRoughBecauseOk returns a tuple with the RoughBecause field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetRoughBecause

`func (o *ComparisonEstimatePilot) SetRoughBecause(v []string)`

SetRoughBecause sets RoughBecause field to given value.


### GetRough

`func (o *ComparisonEstimatePilot) GetRough() bool`

GetRough returns the Rough field if non-nil, zero value otherwise.

### GetRoughOk

`func (o *ComparisonEstimatePilot) GetRoughOk() (*bool, bool)`

GetRoughOk returns a tuple with the Rough field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetRough

`func (o *ComparisonEstimatePilot) SetRough(v bool)`

SetRough sets Rough field to given value.



[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


