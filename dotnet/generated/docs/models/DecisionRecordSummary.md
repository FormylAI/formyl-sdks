# Formyl.Model.DecisionRecordSummary
1.64.0. A decision record without its comparison's body or its policy files' text, as listDecisions lists it and createDecision answers it: getDecision answers the rest.

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Id** | **Guid** |  | 
**RunId** | **Guid** |  | 
**V** | **long** |  | 
**Colour** | **DecisionColour** |  | 
**Why** | **string** |  | 
**Policy** | [**DecisionPolicySummary**](DecisionPolicySummary.md) |  | 
**VarClient** | [**DecisionClient**](DecisionClient.md) |  | 
**Verification** | [**DecisionVerification**](DecisionVerification.md) |  | 
**Runs** | [**DecisionRuns**](DecisionRuns.md) |  | 
**Api** | [**DecisionApi**](DecisionApi.md) |  | 
**Stripped** | **bool** |  | 
**CreatedAt** | **DateTimeOffset** |  | 
**By** | [**DecisionRecordBy**](DecisionRecordBy.md) |  | 
**Result** | **Dictionary&lt;string, Object&gt;** |  | 
**Error** | [**DecisionError**](DecisionError.md) |  | 
**Comparison** | [**DecisionComparisonSummary**](DecisionComparisonSummary.md) |  | 
**Inputs** | **Dictionary&lt;string, Object&gt;** |  | 
**PullRequest** | [**DecisionPullRequest**](DecisionPullRequest.md) |  | 
**BaselineRunId** | **Guid** |  | 
**KeyId** | **Guid** |  | 
**StrippedAt** | **DateTimeOffset** |  | 

[[Back to Model list]](../../README.md#documentation-for-models) [[Back to API list]](../../README.md#documentation-for-api-endpoints) [[Back to README]](../../README.md)

