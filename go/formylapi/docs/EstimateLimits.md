# EstimateLimits

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**AtCases** | [**NullableEstimateRange**](EstimateRange.md) | At &#x60;assumed.cases&#x60;; null under 10. | 
**AtPilot** | [**NullableEstimateRange**](EstimateRange.md) | At the pilot&#39;s cases and its own trials; null under 10. | 

## Methods

### NewEstimateLimits

`func NewEstimateLimits(atCases NullableEstimateRange, atPilot NullableEstimateRange, ) *EstimateLimits`

NewEstimateLimits instantiates a new EstimateLimits object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewEstimateLimitsWithDefaults

`func NewEstimateLimitsWithDefaults() *EstimateLimits`

NewEstimateLimitsWithDefaults instantiates a new EstimateLimits object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetAtCases

`func (o *EstimateLimits) GetAtCases() EstimateRange`

GetAtCases returns the AtCases field if non-nil, zero value otherwise.

### GetAtCasesOk

`func (o *EstimateLimits) GetAtCasesOk() (*EstimateRange, bool)`

GetAtCasesOk returns a tuple with the AtCases field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetAtCases

`func (o *EstimateLimits) SetAtCases(v EstimateRange)`

SetAtCases sets AtCases field to given value.


### SetAtCasesNil

`func (o *EstimateLimits) SetAtCasesNil(b bool)`

 SetAtCasesNil sets the value for AtCases to be an explicit nil

### UnsetAtCases
`func (o *EstimateLimits) UnsetAtCases()`

UnsetAtCases ensures that no value is present for AtCases, not even an explicit nil
### GetAtPilot

`func (o *EstimateLimits) GetAtPilot() EstimateRange`

GetAtPilot returns the AtPilot field if non-nil, zero value otherwise.

### GetAtPilotOk

`func (o *EstimateLimits) GetAtPilotOk() (*EstimateRange, bool)`

GetAtPilotOk returns a tuple with the AtPilot field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetAtPilot

`func (o *EstimateLimits) SetAtPilot(v EstimateRange)`

SetAtPilot sets AtPilot field to given value.


### SetAtPilotNil

`func (o *EstimateLimits) SetAtPilotNil(b bool)`

 SetAtPilotNil sets the value for AtPilot to be an explicit nil

### UnsetAtPilot
`func (o *EstimateLimits) UnsetAtPilot()`

UnsetAtPilot ensures that no value is present for AtPilot, not even an explicit nil

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


