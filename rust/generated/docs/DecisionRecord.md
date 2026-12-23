# DecisionRecord

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**id** | **uuid::Uuid** |  | 
**run_id** | **uuid::Uuid** | The candidate run it was recorded on. | 
**v** | **i64** | The record's format. A client refuses to replay one it doesn't know. | 
**colour** | [**models::DecisionColour**](DecisionColour.md) |  | 
**why** | **String** | As createDecision took it. | 
**by** | Option<[**models::DecisionRecordBy**](DecisionRecordBy.md)> |  | 
**result** | Option<**std::collections::HashMap<String, serde_json::Value>**> | As createDecision took it. | 
**error** | Option<[**models::DecisionError**](DecisionError.md)> |  | 
**comparison** | Option<[**models::DecisionComparison**](DecisionComparison.md)> | The comparison it was decided on; null for an `error` before one was read, or once stripped. | 
**policy** | [**models::DecisionPolicy**](DecisionPolicy.md) |  | 
**inputs** | Option<**std::collections::HashMap<String, serde_json::Value>**> | As createDecision took it. | 
**pull_request** | Option<[**models::DecisionPullRequest**](DecisionPullRequest.md)> |  | 
**baseline_run_id** | Option<**uuid::Uuid**> | The run it was compared with, in lowercase; null without one, or once stripped. | 
**client** | [**models::DecisionClient**](DecisionClient.md) |  | 
**key_id** | Option<**uuid::Uuid**> | The API key that recorded it; null when a person did. | 
**verification** | [**models::DecisionVerification**](DecisionVerification.md) |  | 
**runs** | [**models::DecisionRuns**](DecisionRuns.md) |  | 
**api** | [**models::DecisionApi**](DecisionApi.md) |  | 
**stripped** | **bool** | Whether its baseline run has been deleted since: then its comparison, its baseline and `runs.baseline` are null, and what was decided stays. | 
**stripped_at** | Option<**chrono::DateTime<chrono::FixedOffset>**> | When it was stripped; null when it wasn't. | 
**created_at** | **chrono::DateTime<chrono::FixedOffset>** |  | 

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


