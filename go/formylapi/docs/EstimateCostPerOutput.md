# EstimateCostPerOutput

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**AgentMicros** | [**NullableEstimateCostPart**](EstimateCostPart.md) | The agent&#39;s, from its traces; null when they can&#39;t be read. | 
**JudgeMicros** | [**EstimateCostPart**](EstimateCostPart.md) |  | 

## Methods

### NewEstimateCostPerOutput

`func NewEstimateCostPerOutput(agentMicros NullableEstimateCostPart, judgeMicros EstimateCostPart, ) *EstimateCostPerOutput`

NewEstimateCostPerOutput instantiates a new EstimateCostPerOutput object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewEstimateCostPerOutputWithDefaults

`func NewEstimateCostPerOutputWithDefaults() *EstimateCostPerOutput`

NewEstimateCostPerOutputWithDefaults instantiates a new EstimateCostPerOutput object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetAgentMicros

`func (o *EstimateCostPerOutput) GetAgentMicros() EstimateCostPart`

GetAgentMicros returns the AgentMicros field if non-nil, zero value otherwise.

### GetAgentMicrosOk

`func (o *EstimateCostPerOutput) GetAgentMicrosOk() (*EstimateCostPart, bool)`

GetAgentMicrosOk returns a tuple with the AgentMicros field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetAgentMicros

`func (o *EstimateCostPerOutput) SetAgentMicros(v EstimateCostPart)`

SetAgentMicros sets AgentMicros field to given value.


### SetAgentMicrosNil

`func (o *EstimateCostPerOutput) SetAgentMicrosNil(b bool)`

 SetAgentMicrosNil sets the value for AgentMicros to be an explicit nil

### UnsetAgentMicros
`func (o *EstimateCostPerOutput) UnsetAgentMicros()`

UnsetAgentMicros ensures that no value is present for AgentMicros, not even an explicit nil
### GetJudgeMicros

`func (o *EstimateCostPerOutput) GetJudgeMicros() EstimateCostPart`

GetJudgeMicros returns the JudgeMicros field if non-nil, zero value otherwise.

### GetJudgeMicrosOk

`func (o *EstimateCostPerOutput) GetJudgeMicrosOk() (*EstimateCostPart, bool)`

GetJudgeMicrosOk returns a tuple with the JudgeMicros field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetJudgeMicros

`func (o *EstimateCostPerOutput) SetJudgeMicros(v EstimateCostPart)`

SetJudgeMicros sets JudgeMicros field to given value.



[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


