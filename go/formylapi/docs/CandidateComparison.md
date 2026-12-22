# CandidateComparison

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Run** | [**RunRef**](RunRef.md) |  | 
**Unfinished** | **bool** | The candidate or the baseline is unfinished, so this compares only the cases both have. | 
**Cases** | [**CandidateComparisonCases**](CandidateComparisonCases.md) |  | 
**AgentErrors** | [**CandidateComparisonAgentErrors**](CandidateComparisonAgentErrors.md) |  | 
**Scorers** | [**[]ScorerComparison**](ScorerComparison.md) | Each of either run&#39;s scorers, by name (then ID). | 
**Pairwise** | Pointer to [**[]PairwiseComparison**](PairwiseComparison.md) | 1.18.0. Each pairwise scorer of the project (value type &#x60;preference&#x60;), by name (then ID), with its pairing of the baseline and this candidate. Every 1.18.0 api answers it, empty when the project has none; absent from an older api, which a client reads as none. | [optional] 
**Metrics** | [**[]MetricComparison**](MetricComparison.md) | The built-in &#x60;agent_error_rate&#x60;, then each numeric metric of either run&#39;s outputs, by name. | 
**Breakdown** | [**NullableBreakdown**](Breakdown.md) | Cost and time per case and by model and tool, from the traces both runs linked (1.9.0); null when it can&#39;t be given, &#x60;breakdownReason&#x60; saying why. | 
**BreakdownReason** | Pointer to **NullableString** | 1.9.0, always answered: null with a breakdown; else why there is none. &#x60;no_traces&#x60;: no matched case has a traced output in both runs (yet). &#x60;unavailable&#x60;: query did not answer, or not within 20 seconds. &#x60;slow&#x60;: the traces were still being read 5 seconds after the runs were. &#x60;too_large&#x60;: the breakdown would take the comparison past its size or case verdicts. &#x60;busy&#x60;: the comparison pool is full. | [optional] 
**EnvironmentDiffers** | Pointer to [**[]EnvironmentDifference**](EnvironmentDifference.md) | 1.53.0. The environment keys that differ from the baseline&#39;s (formyl&#39;s in their own order, then the team&#39;s by name), each with &#x60;warns&#x60;; an empty list when none differ; null when the baseline or this run has no valid record. | [optional] 
**OrderControlled** | Pointer to **bool** | 1.55.0. True when the baseline and this candidate are the two roles of one run pair (their &#x60;formyl.pairing&#x60; records share &#x60;id&#x60;, &#x60;rule&#x60; and &#x60;seed&#x60;, the baseline&#39;s role &#x60;baseline&#x60; and this run&#39;s &#x60;candidate&#x60;): each case ran in a known order, alternating, so each scorer and metric has its &#x60;orderEffect&#x60;. False otherwise. Absent from an older api. | [optional] 
**Groups** | Pointer to [**[]ComparisonGroup**](ComparisonGroup.md) | 1.56.0. With &#x60;groupBy&#x60;, this candidate&#39;s matched cases in groups of the key&#39;s values, in value order and &#x60;(not set)&#x60; last; a group none of them is in is not shown, and a candidate whose cases never set the key has &#x60;(not set)&#x60; alone. Null without &#x60;groupBy&#x60;, and when the comparison&#39;s case verdicts leave no room for them (&#x60;groupsReason&#x60;). Absent from an older api. | [optional] 
**GroupsReason** | Pointer to **NullableString** | 1.56.0. Null with &#x60;groups&#x60;, and without &#x60;groupBy&#x60;; &#x60;too_large&#x60; when the groups would take the comparison past its case verdicts limit. A plain string, not an enum, so it can gain values. Absent from an older api. | [optional] 
**Shares** | Pointer to [**[]ShareComparison**](ShareComparison.md) | 1.63.0. One per share asked with &#x60;over&#x60; or &#x60;under&#x60;, each &#x60;over&#x60; then each &#x60;under&#x60; in the order asked. Absent when none is asked, and from an older api. | [optional] 

## Methods

### NewCandidateComparison

`func NewCandidateComparison(run RunRef, unfinished bool, cases CandidateComparisonCases, agentErrors CandidateComparisonAgentErrors, scorers []ScorerComparison, metrics []MetricComparison, breakdown NullableBreakdown, ) *CandidateComparison`

NewCandidateComparison instantiates a new CandidateComparison object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewCandidateComparisonWithDefaults

`func NewCandidateComparisonWithDefaults() *CandidateComparison`

NewCandidateComparisonWithDefaults instantiates a new CandidateComparison object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetRun

`func (o *CandidateComparison) GetRun() RunRef`

GetRun returns the Run field if non-nil, zero value otherwise.

### GetRunOk

`func (o *CandidateComparison) GetRunOk() (*RunRef, bool)`

GetRunOk returns a tuple with the Run field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetRun

`func (o *CandidateComparison) SetRun(v RunRef)`

SetRun sets Run field to given value.


### GetUnfinished

`func (o *CandidateComparison) GetUnfinished() bool`

GetUnfinished returns the Unfinished field if non-nil, zero value otherwise.

### GetUnfinishedOk

`func (o *CandidateComparison) GetUnfinishedOk() (*bool, bool)`

GetUnfinishedOk returns a tuple with the Unfinished field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetUnfinished

`func (o *CandidateComparison) SetUnfinished(v bool)`

SetUnfinished sets Unfinished field to given value.


### GetCases

`func (o *CandidateComparison) GetCases() CandidateComparisonCases`

GetCases returns the Cases field if non-nil, zero value otherwise.

### GetCasesOk

`func (o *CandidateComparison) GetCasesOk() (*CandidateComparisonCases, bool)`

GetCasesOk returns a tuple with the Cases field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetCases

`func (o *CandidateComparison) SetCases(v CandidateComparisonCases)`

SetCases sets Cases field to given value.


### GetAgentErrors

`func (o *CandidateComparison) GetAgentErrors() CandidateComparisonAgentErrors`

GetAgentErrors returns the AgentErrors field if non-nil, zero value otherwise.

### GetAgentErrorsOk

`func (o *CandidateComparison) GetAgentErrorsOk() (*CandidateComparisonAgentErrors, bool)`

GetAgentErrorsOk returns a tuple with the AgentErrors field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetAgentErrors

`func (o *CandidateComparison) SetAgentErrors(v CandidateComparisonAgentErrors)`

SetAgentErrors sets AgentErrors field to given value.


### GetScorers

`func (o *CandidateComparison) GetScorers() []ScorerComparison`

GetScorers returns the Scorers field if non-nil, zero value otherwise.

### GetScorersOk

`func (o *CandidateComparison) GetScorersOk() (*[]ScorerComparison, bool)`

GetScorersOk returns a tuple with the Scorers field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetScorers

`func (o *CandidateComparison) SetScorers(v []ScorerComparison)`

SetScorers sets Scorers field to given value.


### GetPairwise

`func (o *CandidateComparison) GetPairwise() []PairwiseComparison`

GetPairwise returns the Pairwise field if non-nil, zero value otherwise.

### GetPairwiseOk

`func (o *CandidateComparison) GetPairwiseOk() (*[]PairwiseComparison, bool)`

GetPairwiseOk returns a tuple with the Pairwise field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetPairwise

`func (o *CandidateComparison) SetPairwise(v []PairwiseComparison)`

SetPairwise sets Pairwise field to given value.

### HasPairwise

`func (o *CandidateComparison) HasPairwise() bool`

HasPairwise returns a boolean if a field has been set.

### GetMetrics

`func (o *CandidateComparison) GetMetrics() []MetricComparison`

GetMetrics returns the Metrics field if non-nil, zero value otherwise.

### GetMetricsOk

`func (o *CandidateComparison) GetMetricsOk() (*[]MetricComparison, bool)`

GetMetricsOk returns a tuple with the Metrics field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetMetrics

`func (o *CandidateComparison) SetMetrics(v []MetricComparison)`

SetMetrics sets Metrics field to given value.


### GetBreakdown

`func (o *CandidateComparison) GetBreakdown() Breakdown`

GetBreakdown returns the Breakdown field if non-nil, zero value otherwise.

### GetBreakdownOk

`func (o *CandidateComparison) GetBreakdownOk() (*Breakdown, bool)`

GetBreakdownOk returns a tuple with the Breakdown field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetBreakdown

`func (o *CandidateComparison) SetBreakdown(v Breakdown)`

SetBreakdown sets Breakdown field to given value.


### SetBreakdownNil

`func (o *CandidateComparison) SetBreakdownNil(b bool)`

 SetBreakdownNil sets the value for Breakdown to be an explicit nil

### UnsetBreakdown
`func (o *CandidateComparison) UnsetBreakdown()`

UnsetBreakdown ensures that no value is present for Breakdown, not even an explicit nil
### GetBreakdownReason

`func (o *CandidateComparison) GetBreakdownReason() string`

GetBreakdownReason returns the BreakdownReason field if non-nil, zero value otherwise.

### GetBreakdownReasonOk

`func (o *CandidateComparison) GetBreakdownReasonOk() (*string, bool)`

GetBreakdownReasonOk returns a tuple with the BreakdownReason field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetBreakdownReason

`func (o *CandidateComparison) SetBreakdownReason(v string)`

SetBreakdownReason sets BreakdownReason field to given value.

### HasBreakdownReason

`func (o *CandidateComparison) HasBreakdownReason() bool`

HasBreakdownReason returns a boolean if a field has been set.

### SetBreakdownReasonNil

`func (o *CandidateComparison) SetBreakdownReasonNil(b bool)`

 SetBreakdownReasonNil sets the value for BreakdownReason to be an explicit nil

### UnsetBreakdownReason
`func (o *CandidateComparison) UnsetBreakdownReason()`

UnsetBreakdownReason ensures that no value is present for BreakdownReason, not even an explicit nil
### GetEnvironmentDiffers

`func (o *CandidateComparison) GetEnvironmentDiffers() []EnvironmentDifference`

GetEnvironmentDiffers returns the EnvironmentDiffers field if non-nil, zero value otherwise.

### GetEnvironmentDiffersOk

`func (o *CandidateComparison) GetEnvironmentDiffersOk() (*[]EnvironmentDifference, bool)`

GetEnvironmentDiffersOk returns a tuple with the EnvironmentDiffers field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetEnvironmentDiffers

`func (o *CandidateComparison) SetEnvironmentDiffers(v []EnvironmentDifference)`

SetEnvironmentDiffers sets EnvironmentDiffers field to given value.

### HasEnvironmentDiffers

`func (o *CandidateComparison) HasEnvironmentDiffers() bool`

HasEnvironmentDiffers returns a boolean if a field has been set.

### SetEnvironmentDiffersNil

`func (o *CandidateComparison) SetEnvironmentDiffersNil(b bool)`

 SetEnvironmentDiffersNil sets the value for EnvironmentDiffers to be an explicit nil

### UnsetEnvironmentDiffers
`func (o *CandidateComparison) UnsetEnvironmentDiffers()`

UnsetEnvironmentDiffers ensures that no value is present for EnvironmentDiffers, not even an explicit nil
### GetOrderControlled

`func (o *CandidateComparison) GetOrderControlled() bool`

GetOrderControlled returns the OrderControlled field if non-nil, zero value otherwise.

### GetOrderControlledOk

`func (o *CandidateComparison) GetOrderControlledOk() (*bool, bool)`

GetOrderControlledOk returns a tuple with the OrderControlled field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetOrderControlled

`func (o *CandidateComparison) SetOrderControlled(v bool)`

SetOrderControlled sets OrderControlled field to given value.

### HasOrderControlled

`func (o *CandidateComparison) HasOrderControlled() bool`

HasOrderControlled returns a boolean if a field has been set.

### GetGroups

`func (o *CandidateComparison) GetGroups() []ComparisonGroup`

GetGroups returns the Groups field if non-nil, zero value otherwise.

### GetGroupsOk

`func (o *CandidateComparison) GetGroupsOk() (*[]ComparisonGroup, bool)`

GetGroupsOk returns a tuple with the Groups field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetGroups

`func (o *CandidateComparison) SetGroups(v []ComparisonGroup)`

SetGroups sets Groups field to given value.

### HasGroups

`func (o *CandidateComparison) HasGroups() bool`

HasGroups returns a boolean if a field has been set.

### SetGroupsNil

`func (o *CandidateComparison) SetGroupsNil(b bool)`

 SetGroupsNil sets the value for Groups to be an explicit nil

### UnsetGroups
`func (o *CandidateComparison) UnsetGroups()`

UnsetGroups ensures that no value is present for Groups, not even an explicit nil
### GetGroupsReason

`func (o *CandidateComparison) GetGroupsReason() string`

GetGroupsReason returns the GroupsReason field if non-nil, zero value otherwise.

### GetGroupsReasonOk

`func (o *CandidateComparison) GetGroupsReasonOk() (*string, bool)`

GetGroupsReasonOk returns a tuple with the GroupsReason field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetGroupsReason

`func (o *CandidateComparison) SetGroupsReason(v string)`

SetGroupsReason sets GroupsReason field to given value.

### HasGroupsReason

`func (o *CandidateComparison) HasGroupsReason() bool`

HasGroupsReason returns a boolean if a field has been set.

### SetGroupsReasonNil

`func (o *CandidateComparison) SetGroupsReasonNil(b bool)`

 SetGroupsReasonNil sets the value for GroupsReason to be an explicit nil

### UnsetGroupsReason
`func (o *CandidateComparison) UnsetGroupsReason()`

UnsetGroupsReason ensures that no value is present for GroupsReason, not even an explicit nil
### GetShares

`func (o *CandidateComparison) GetShares() []ShareComparison`

GetShares returns the Shares field if non-nil, zero value otherwise.

### GetSharesOk

`func (o *CandidateComparison) GetSharesOk() (*[]ShareComparison, bool)`

GetSharesOk returns a tuple with the Shares field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetShares

`func (o *CandidateComparison) SetShares(v []ShareComparison)`

SetShares sets Shares field to given value.

### HasShares

`func (o *CandidateComparison) HasShares() bool`

HasShares returns a boolean if a field has been set.


[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


