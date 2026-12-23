# DecisionRecordSummary

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**id** | **uuid::Uuid** |  | 
**run_id** | **uuid::Uuid** |  | 
**v** | **i64** |  | 
**colour** | [**models::DecisionColour**](DecisionColour.md) |  | 
**why** | **String** |  | 
**by** | Option<[**models::DecisionRecordBy**](DecisionRecordBy.md)> |  | 
**result** | Option<**std::collections::HashMap<String, serde_json::Value>**> |  | 
**error** | Option<[**models::DecisionError**](DecisionError.md)> |  | 
**comparison** | Option<[**models::DecisionComparisonSummary**](DecisionComparisonSummary.md)> |  | 
**policy** | [**models::DecisionPolicySummary**](DecisionPolicySummary.md) |  | 
**inputs** | Option<**std::collections::HashMap<String, serde_json::Value>**> |  | 
**pull_request** | Option<[**models::DecisionPullRequest**](DecisionPullRequest.md)> |  | 
**baseline_run_id** | Option<**uuid::Uuid**> |  | 
**client** | [**models::DecisionClient**](DecisionClient.md) |  | 
**key_id** | Option<**uuid::Uuid**> |  | 
**verification** | [**models::DecisionVerification**](DecisionVerification.md) |  | 
**runs** | [**models::DecisionRuns**](DecisionRuns.md) |  | 
**api** | [**models::DecisionApi**](DecisionApi.md) |  | 
**stripped** | **bool** |  | 
**stripped_at** | Option<**chrono::DateTime<chrono::FixedOffset>**> |  | 
**created_at** | **chrono::DateTime<chrono::FixedOffset>** |  | 

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


