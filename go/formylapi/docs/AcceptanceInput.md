# AcceptanceInput

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Why** | [**AcceptanceWhy**](AcceptanceWhy.md) |  | 
**By** | Pointer to [**NullableAcceptanceInputBy**](AcceptanceInputBy.md) |  | [optional] 
**PullRequest** | Pointer to [**NullableAcceptancePullRequest**](AcceptancePullRequest.md) |  | [optional] 
**BaselineRunId** | Pointer to **NullableString** | Kept, and answered, in lowercase. | [optional] 
**Failures** | [**[]AcceptanceFailure**](AcceptanceFailure.md) |  | 

## Methods

### NewAcceptanceInput

`func NewAcceptanceInput(why AcceptanceWhy, failures []AcceptanceFailure, ) *AcceptanceInput`

NewAcceptanceInput instantiates a new AcceptanceInput object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewAcceptanceInputWithDefaults

`func NewAcceptanceInputWithDefaults() *AcceptanceInput`

NewAcceptanceInputWithDefaults instantiates a new AcceptanceInput object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetWhy

`func (o *AcceptanceInput) GetWhy() AcceptanceWhy`

GetWhy returns the Why field if non-nil, zero value otherwise.

### GetWhyOk

`func (o *AcceptanceInput) GetWhyOk() (*AcceptanceWhy, bool)`

GetWhyOk returns a tuple with the Why field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetWhy

`func (o *AcceptanceInput) SetWhy(v AcceptanceWhy)`

SetWhy sets Why field to given value.


### GetBy

`func (o *AcceptanceInput) GetBy() AcceptanceInputBy`

GetBy returns the By field if non-nil, zero value otherwise.

### GetByOk

`func (o *AcceptanceInput) GetByOk() (*AcceptanceInputBy, bool)`

GetByOk returns a tuple with the By field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetBy

`func (o *AcceptanceInput) SetBy(v AcceptanceInputBy)`

SetBy sets By field to given value.

### HasBy

`func (o *AcceptanceInput) HasBy() bool`

HasBy returns a boolean if a field has been set.

### SetByNil

`func (o *AcceptanceInput) SetByNil(b bool)`

 SetByNil sets the value for By to be an explicit nil

### UnsetBy
`func (o *AcceptanceInput) UnsetBy()`

UnsetBy ensures that no value is present for By, not even an explicit nil
### GetPullRequest

`func (o *AcceptanceInput) GetPullRequest() AcceptancePullRequest`

GetPullRequest returns the PullRequest field if non-nil, zero value otherwise.

### GetPullRequestOk

`func (o *AcceptanceInput) GetPullRequestOk() (*AcceptancePullRequest, bool)`

GetPullRequestOk returns a tuple with the PullRequest field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetPullRequest

`func (o *AcceptanceInput) SetPullRequest(v AcceptancePullRequest)`

SetPullRequest sets PullRequest field to given value.

### HasPullRequest

`func (o *AcceptanceInput) HasPullRequest() bool`

HasPullRequest returns a boolean if a field has been set.

### SetPullRequestNil

`func (o *AcceptanceInput) SetPullRequestNil(b bool)`

 SetPullRequestNil sets the value for PullRequest to be an explicit nil

### UnsetPullRequest
`func (o *AcceptanceInput) UnsetPullRequest()`

UnsetPullRequest ensures that no value is present for PullRequest, not even an explicit nil
### GetBaselineRunId

`func (o *AcceptanceInput) GetBaselineRunId() string`

GetBaselineRunId returns the BaselineRunId field if non-nil, zero value otherwise.

### GetBaselineRunIdOk

`func (o *AcceptanceInput) GetBaselineRunIdOk() (*string, bool)`

GetBaselineRunIdOk returns a tuple with the BaselineRunId field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetBaselineRunId

`func (o *AcceptanceInput) SetBaselineRunId(v string)`

SetBaselineRunId sets BaselineRunId field to given value.

### HasBaselineRunId

`func (o *AcceptanceInput) HasBaselineRunId() bool`

HasBaselineRunId returns a boolean if a field has been set.

### SetBaselineRunIdNil

`func (o *AcceptanceInput) SetBaselineRunIdNil(b bool)`

 SetBaselineRunIdNil sets the value for BaselineRunId to be an explicit nil

### UnsetBaselineRunId
`func (o *AcceptanceInput) UnsetBaselineRunId()`

UnsetBaselineRunId ensures that no value is present for BaselineRunId, not even an explicit nil
### GetFailures

`func (o *AcceptanceInput) GetFailures() []AcceptanceFailure`

GetFailures returns the Failures field if non-nil, zero value otherwise.

### GetFailuresOk

`func (o *AcceptanceInput) GetFailuresOk() (*[]AcceptanceFailure, bool)`

GetFailuresOk returns a tuple with the Failures field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetFailures

`func (o *AcceptanceInput) SetFailures(v []AcceptanceFailure)`

SetFailures sets Failures field to given value.



[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


