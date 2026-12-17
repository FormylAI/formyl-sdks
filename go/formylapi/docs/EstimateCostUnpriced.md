# EstimateCostUnpriced

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**AgentRuns** | [**NullableEstimateCount**](EstimateCount.md) | Agent trials with an unpriced call; with &#x60;no_traces&#x60;, every completed agent trial of a run with no matched case traced (none can be priced). Null when traces couldn&#39;t be read (&#x60;unavailable&#x60;). | 
**JudgeCalls** | [**EstimateCount**](EstimateCount.md) |  | 

## Methods

### NewEstimateCostUnpriced

`func NewEstimateCostUnpriced(agentRuns NullableEstimateCount, judgeCalls EstimateCount, ) *EstimateCostUnpriced`

NewEstimateCostUnpriced instantiates a new EstimateCostUnpriced object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewEstimateCostUnpricedWithDefaults

`func NewEstimateCostUnpricedWithDefaults() *EstimateCostUnpriced`

NewEstimateCostUnpricedWithDefaults instantiates a new EstimateCostUnpriced object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetAgentRuns

`func (o *EstimateCostUnpriced) GetAgentRuns() EstimateCount`

GetAgentRuns returns the AgentRuns field if non-nil, zero value otherwise.

### GetAgentRunsOk

`func (o *EstimateCostUnpriced) GetAgentRunsOk() (*EstimateCount, bool)`

GetAgentRunsOk returns a tuple with the AgentRuns field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetAgentRuns

`func (o *EstimateCostUnpriced) SetAgentRuns(v EstimateCount)`

SetAgentRuns sets AgentRuns field to given value.


### SetAgentRunsNil

`func (o *EstimateCostUnpriced) SetAgentRunsNil(b bool)`

 SetAgentRunsNil sets the value for AgentRuns to be an explicit nil

### UnsetAgentRuns
`func (o *EstimateCostUnpriced) UnsetAgentRuns()`

UnsetAgentRuns ensures that no value is present for AgentRuns, not even an explicit nil
### GetJudgeCalls

`func (o *EstimateCostUnpriced) GetJudgeCalls() EstimateCount`

GetJudgeCalls returns the JudgeCalls field if non-nil, zero value otherwise.

### GetJudgeCallsOk

`func (o *EstimateCostUnpriced) GetJudgeCallsOk() (*EstimateCount, bool)`

GetJudgeCallsOk returns a tuple with the JudgeCalls field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetJudgeCalls

`func (o *EstimateCostUnpriced) SetJudgeCalls(v EstimateCount)`

SetJudgeCalls sets JudgeCalls field to given value.



[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


