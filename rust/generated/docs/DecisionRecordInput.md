# DecisionRecordInput

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**v** | **i64** | The record's format: 1 (any other is 400). | 
**colour** | [**models::DecisionColour**](DecisionColour.md) |  | 
**why** | **String** | Why it is that colour: `passed`, `no_baseline`, `accepted`, `exception`, `warn_mode`, `failed`, `policy_error` or `not_provable`; for an `error`, its step. A documented string, not an enum. | 
**by** | Option<[**models::DecisionRecordInputBy**](DecisionRecordInputBy.md)> |  | 
**result** | Option<**std::collections::HashMap<String, serde_json::Value>**> | The decision as the client's rules made it: its colour, `why`, gate, limits, failures, what exceptions let pass, expired and unused exceptions, `acceptedBy`, the policy's error and path, and its notes, with their text. Null for an `error`. | 
**error** | Option<[**models::DecisionError**](DecisionError.md)> | Where the check ended, for an `error`; null otherwise. | 
**comparison** | Option<[**models::DecisionComparisonInput**](DecisionComparisonInput.md)> | The comparison it was decided on; null for an `error` before one was read. | 
**policy** | [**models::DecisionPolicy**](DecisionPolicy.md) |  | 
**inputs** | Option<**std::collections::HashMap<String, serde_json::Value>**> | What else the decision was made on, so it can be made again: the scorers named, the missing scores, the day exceptions were dated by, a sequential run's look and why it stopped, and the like. Null for an `error`. | 
**pull_request** | Option<[**models::DecisionPullRequest**](DecisionPullRequest.md)> | The pull request and its commits, when there is one. | 
**baseline_run_id** | Option<**uuid::Uuid**> | The run it was compared with, if any; a run of the workspace's. Kept, and answered, in lowercase. | 
**client** | [**models::DecisionClient**](DecisionClient.md) |  | 

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


