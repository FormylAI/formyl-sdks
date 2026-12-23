# Formyl.Model.DecisionRecord
1.64.0. A decision record, whole: what createDecision took (the comparison's body stored parsed, without each candidate's `breakdown`), and what the api added.

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Id** | **Guid** |  | 
**RunId** | **Guid** | The candidate run it was recorded on. | 
**V** | **long** | The record&#39;s format. A client refuses to replay one it doesn&#39;t know. | 
**Colour** | **DecisionColour** |  | 
**Why** | **string** | As createDecision took it. | 
**Policy** | [**DecisionPolicy**](DecisionPolicy.md) |  | 
**VarClient** | [**DecisionClient**](DecisionClient.md) |  | 
**Verification** | [**DecisionVerification**](DecisionVerification.md) |  | 
**Runs** | [**DecisionRuns**](DecisionRuns.md) |  | 
**Api** | [**DecisionApi**](DecisionApi.md) |  | 
**Stripped** | **bool** | Whether its baseline run has been deleted since: then its comparison, its baseline and &#x60;runs.baseline&#x60; are null, and what was decided stays. | 
**CreatedAt** | **DateTimeOffset** |  | 
**By** | [**DecisionRecordBy**](DecisionRecordBy.md) |  | 
**Result** | **Dictionary&lt;string, Object&gt;** | As createDecision took it. | 
**Error** | [**DecisionError**](DecisionError.md) |  | 
**Comparison** | [**DecisionComparison**](DecisionComparison.md) | The comparison it was decided on; null for an &#x60;error&#x60; before one was read, or once stripped. | 
**Inputs** | **Dictionary&lt;string, Object&gt;** | As createDecision took it. | 
**PullRequest** | [**DecisionPullRequest**](DecisionPullRequest.md) |  | 
**BaselineRunId** | **Guid** | The run it was compared with, in lowercase; null without one, or once stripped. | 
**KeyId** | **Guid** | The API key that recorded it; null when a person did. | 
**StrippedAt** | **DateTimeOffset** | When it was stripped; null when it wasn&#39;t. | 

[[Back to Model list]](../../README.md#documentation-for-models) [[Back to API list]](../../README.md#documentation-for-api-endpoints) [[Back to README]](../../README.md)

