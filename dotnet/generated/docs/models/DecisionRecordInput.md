# Formyl.Model.DecisionRecordInput
1.64.0. A decision, as createDecision takes it, in the record's format `v` 1. `result`, `inputs` and the policy's `parsed` and `error` are open objects in the shape the format gives them: a later client may add to them, and a record is read back whole.

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**V** | **long** | The record&#39;s format: 1 (any other is 400). | 
**Colour** | **DecisionColour** |  | 
**Why** | **string** | Why it is that colour: &#x60;passed&#x60;, &#x60;no_baseline&#x60;, &#x60;accepted&#x60;, &#x60;exception&#x60;, &#x60;warn_mode&#x60;, &#x60;failed&#x60;, &#x60;policy_error&#x60; or &#x60;not_provable&#x60;; for an &#x60;error&#x60;, its step. A documented string, not an enum. | 
**Policy** | [**DecisionPolicy**](DecisionPolicy.md) |  | 
**VarClient** | [**DecisionClient**](DecisionClient.md) |  | 
**By** | [**DecisionRecordInputBy**](DecisionRecordInputBy.md) |  | 
**Result** | **Dictionary&lt;string, Object&gt;** | The decision as the client&#39;s rules made it: its colour, &#x60;why&#x60;, gate, limits, failures, what exceptions let pass, expired and unused exceptions, &#x60;acceptedBy&#x60;, the policy&#39;s error and path, and its notes, with their text. Null for an &#x60;error&#x60;. | 
**Error** | [**DecisionError**](DecisionError.md) | Where the check ended, for an &#x60;error&#x60;; null otherwise. | 
**Comparison** | [**DecisionComparisonInput**](DecisionComparisonInput.md) | The comparison it was decided on; null for an &#x60;error&#x60; before one was read. | 
**Inputs** | **Dictionary&lt;string, Object&gt;** | What else the decision was made on, so it can be made again: the scorers named, the missing scores, the day exceptions were dated by, a sequential run&#39;s look and why it stopped, and the like. Null for an &#x60;error&#x60;. | 
**PullRequest** | [**DecisionPullRequest**](DecisionPullRequest.md) | The pull request and its commits, when there is one. | 
**BaselineRunId** | **Guid** | The run it was compared with, if any; a run of the workspace&#39;s. Kept, and answered, in lowercase. | 

[[Back to Model list]](../../README.md#documentation-for-models) [[Back to API list]](../../README.md#documentation-for-api-endpoints) [[Back to README]](../../README.md)

