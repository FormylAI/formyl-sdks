# ComparisonEstimate

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Target** | [**ComparisonEstimateTarget**](ComparisonEstimateTarget.md) |  | 
**Pilot** | [**ComparisonEstimatePilot**](ComparisonEstimatePilot.md) |  | 
**Assumed** | [**ComparisonEstimateAssumed**](ComparisonEstimateAssumed.md) |  | 
**Status** | **string** | &#x60;ok&#x60;, &#x60;not_comparable&#x60;, &#x60;too_few_cases&#x60;, &#x60;no_spread&#x60; or &#x60;effect_beyond_limit&#x60; (m ≤ 0, or a margin so small no countable size proves it; see the operation). A string, so later values don&#39;t break a client: treat one you don&#39;t know as no estimate. | 
**Provable** | Pointer to **bool** | 1.61.0. Whether a run of the target can prove the limit: true for a target with a known range, whose cases needed plan for its limit bound; false for one with no known range (or a pilot case score outside it), whose &#x60;casesNeeded&#x60; are the cases for its 95% interval to fit, which passes it gray. Absent from an older api: read that as true. | [optional] 
**CasesNeeded** | [**NullableEstimateCases**](EstimateCases.md) | The cases a run needs at the planned trials; null unless &#x60;ok&#x60;. | 
**SmallestLimit** | [**NullableEstimateLimits**](EstimateLimits.md) | The smallest limit provable at the planned trials; null unless &#x60;ok&#x60;, and for a range (&#x60;gain&#x60;). | 
**Repeats** | [**NullableEstimateRepeats**](EstimateRepeats.md) | The cases needed at 1 to 10 trials a case; null unless &#x60;ok&#x60;. | 
**Cost** | [**NullableEstimateCost**](EstimateCost.md) | What the planned run would cost; null unless &#x60;ok&#x60;. | 

## Methods

### NewComparisonEstimate

`func NewComparisonEstimate(target ComparisonEstimateTarget, pilot ComparisonEstimatePilot, assumed ComparisonEstimateAssumed, status string, casesNeeded NullableEstimateCases, smallestLimit NullableEstimateLimits, repeats NullableEstimateRepeats, cost NullableEstimateCost, ) *ComparisonEstimate`

NewComparisonEstimate instantiates a new ComparisonEstimate object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewComparisonEstimateWithDefaults

`func NewComparisonEstimateWithDefaults() *ComparisonEstimate`

NewComparisonEstimateWithDefaults instantiates a new ComparisonEstimate object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetTarget

`func (o *ComparisonEstimate) GetTarget() ComparisonEstimateTarget`

GetTarget returns the Target field if non-nil, zero value otherwise.

### GetTargetOk

`func (o *ComparisonEstimate) GetTargetOk() (*ComparisonEstimateTarget, bool)`

GetTargetOk returns a tuple with the Target field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetTarget

`func (o *ComparisonEstimate) SetTarget(v ComparisonEstimateTarget)`

SetTarget sets Target field to given value.


### GetPilot

`func (o *ComparisonEstimate) GetPilot() ComparisonEstimatePilot`

GetPilot returns the Pilot field if non-nil, zero value otherwise.

### GetPilotOk

`func (o *ComparisonEstimate) GetPilotOk() (*ComparisonEstimatePilot, bool)`

GetPilotOk returns a tuple with the Pilot field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetPilot

`func (o *ComparisonEstimate) SetPilot(v ComparisonEstimatePilot)`

SetPilot sets Pilot field to given value.


### GetAssumed

`func (o *ComparisonEstimate) GetAssumed() ComparisonEstimateAssumed`

GetAssumed returns the Assumed field if non-nil, zero value otherwise.

### GetAssumedOk

`func (o *ComparisonEstimate) GetAssumedOk() (*ComparisonEstimateAssumed, bool)`

GetAssumedOk returns a tuple with the Assumed field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetAssumed

`func (o *ComparisonEstimate) SetAssumed(v ComparisonEstimateAssumed)`

SetAssumed sets Assumed field to given value.


### GetStatus

`func (o *ComparisonEstimate) GetStatus() string`

GetStatus returns the Status field if non-nil, zero value otherwise.

### GetStatusOk

`func (o *ComparisonEstimate) GetStatusOk() (*string, bool)`

GetStatusOk returns a tuple with the Status field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetStatus

`func (o *ComparisonEstimate) SetStatus(v string)`

SetStatus sets Status field to given value.


### GetProvable

`func (o *ComparisonEstimate) GetProvable() bool`

GetProvable returns the Provable field if non-nil, zero value otherwise.

### GetProvableOk

`func (o *ComparisonEstimate) GetProvableOk() (*bool, bool)`

GetProvableOk returns a tuple with the Provable field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetProvable

`func (o *ComparisonEstimate) SetProvable(v bool)`

SetProvable sets Provable field to given value.

### HasProvable

`func (o *ComparisonEstimate) HasProvable() bool`

HasProvable returns a boolean if a field has been set.

### GetCasesNeeded

`func (o *ComparisonEstimate) GetCasesNeeded() EstimateCases`

GetCasesNeeded returns the CasesNeeded field if non-nil, zero value otherwise.

### GetCasesNeededOk

`func (o *ComparisonEstimate) GetCasesNeededOk() (*EstimateCases, bool)`

GetCasesNeededOk returns a tuple with the CasesNeeded field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetCasesNeeded

`func (o *ComparisonEstimate) SetCasesNeeded(v EstimateCases)`

SetCasesNeeded sets CasesNeeded field to given value.


### SetCasesNeededNil

`func (o *ComparisonEstimate) SetCasesNeededNil(b bool)`

 SetCasesNeededNil sets the value for CasesNeeded to be an explicit nil

### UnsetCasesNeeded
`func (o *ComparisonEstimate) UnsetCasesNeeded()`

UnsetCasesNeeded ensures that no value is present for CasesNeeded, not even an explicit nil
### GetSmallestLimit

`func (o *ComparisonEstimate) GetSmallestLimit() EstimateLimits`

GetSmallestLimit returns the SmallestLimit field if non-nil, zero value otherwise.

### GetSmallestLimitOk

`func (o *ComparisonEstimate) GetSmallestLimitOk() (*EstimateLimits, bool)`

GetSmallestLimitOk returns a tuple with the SmallestLimit field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetSmallestLimit

`func (o *ComparisonEstimate) SetSmallestLimit(v EstimateLimits)`

SetSmallestLimit sets SmallestLimit field to given value.


### SetSmallestLimitNil

`func (o *ComparisonEstimate) SetSmallestLimitNil(b bool)`

 SetSmallestLimitNil sets the value for SmallestLimit to be an explicit nil

### UnsetSmallestLimit
`func (o *ComparisonEstimate) UnsetSmallestLimit()`

UnsetSmallestLimit ensures that no value is present for SmallestLimit, not even an explicit nil
### GetRepeats

`func (o *ComparisonEstimate) GetRepeats() EstimateRepeats`

GetRepeats returns the Repeats field if non-nil, zero value otherwise.

### GetRepeatsOk

`func (o *ComparisonEstimate) GetRepeatsOk() (*EstimateRepeats, bool)`

GetRepeatsOk returns a tuple with the Repeats field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetRepeats

`func (o *ComparisonEstimate) SetRepeats(v EstimateRepeats)`

SetRepeats sets Repeats field to given value.


### SetRepeatsNil

`func (o *ComparisonEstimate) SetRepeatsNil(b bool)`

 SetRepeatsNil sets the value for Repeats to be an explicit nil

### UnsetRepeats
`func (o *ComparisonEstimate) UnsetRepeats()`

UnsetRepeats ensures that no value is present for Repeats, not even an explicit nil
### GetCost

`func (o *ComparisonEstimate) GetCost() EstimateCost`

GetCost returns the Cost field if non-nil, zero value otherwise.

### GetCostOk

`func (o *ComparisonEstimate) GetCostOk() (*EstimateCost, bool)`

GetCostOk returns a tuple with the Cost field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetCost

`func (o *ComparisonEstimate) SetCost(v EstimateCost)`

SetCost sets Cost field to given value.


### SetCostNil

`func (o *ComparisonEstimate) SetCostNil(b bool)`

 SetCostNil sets the value for Cost to be an explicit nil

### UnsetCost
`func (o *ComparisonEstimate) UnsetCost()`

UnsetCost ensures that no value is present for Cost, not even an explicit nil

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


