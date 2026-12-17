# EstimateRepeat

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Trials** | **int64** |  | 
**Cases** | [**EstimateCount**](EstimateCount.md) |  | 
**CostMicros** | [**NullableEstimateRange**](EstimateRange.md) | The run&#39;s cost at these trials, in millionths of a dollar; null when the cost is. | 

## Methods

### NewEstimateRepeat

`func NewEstimateRepeat(trials int64, cases EstimateCount, costMicros NullableEstimateRange, ) *EstimateRepeat`

NewEstimateRepeat instantiates a new EstimateRepeat object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewEstimateRepeatWithDefaults

`func NewEstimateRepeatWithDefaults() *EstimateRepeat`

NewEstimateRepeatWithDefaults instantiates a new EstimateRepeat object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetTrials

`func (o *EstimateRepeat) GetTrials() int64`

GetTrials returns the Trials field if non-nil, zero value otherwise.

### GetTrialsOk

`func (o *EstimateRepeat) GetTrialsOk() (*int64, bool)`

GetTrialsOk returns a tuple with the Trials field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetTrials

`func (o *EstimateRepeat) SetTrials(v int64)`

SetTrials sets Trials field to given value.


### GetCases

`func (o *EstimateRepeat) GetCases() EstimateCount`

GetCases returns the Cases field if non-nil, zero value otherwise.

### GetCasesOk

`func (o *EstimateRepeat) GetCasesOk() (*EstimateCount, bool)`

GetCasesOk returns a tuple with the Cases field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetCases

`func (o *EstimateRepeat) SetCases(v EstimateCount)`

SetCases sets Cases field to given value.


### GetCostMicros

`func (o *EstimateRepeat) GetCostMicros() EstimateRange`

GetCostMicros returns the CostMicros field if non-nil, zero value otherwise.

### GetCostMicrosOk

`func (o *EstimateRepeat) GetCostMicrosOk() (*EstimateRange, bool)`

GetCostMicrosOk returns a tuple with the CostMicros field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetCostMicros

`func (o *EstimateRepeat) SetCostMicros(v EstimateRange)`

SetCostMicros sets CostMicros field to given value.


### SetCostMicrosNil

`func (o *EstimateRepeat) SetCostMicrosNil(b bool)`

 SetCostMicrosNil sets the value for CostMicros to be an explicit nil

### UnsetCostMicros
`func (o *EstimateRepeat) UnsetCostMicros()`

UnsetCostMicros ensures that no value is present for CostMicros, not even an explicit nil

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


