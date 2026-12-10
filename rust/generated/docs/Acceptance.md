# Acceptance

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**id** | **uuid::Uuid** |  | 
**run_id** | **uuid::Uuid** |  | 
**why** | [**models::AcceptanceWhy**](AcceptanceWhy.md) |  | 
**by** | Option<[**models::AcceptanceBy**](AcceptanceBy.md)> |  | 
**pull_request** | Option<[**models::AcceptancePullRequest**](AcceptancePullRequest.md)> | The pull request and its head commit, when there is one. | 
**baseline_run_id** | Option<**uuid::Uuid**> | The run it was compared with, if any, in lowercase. The baseline run may since have been deleted. | 
**failures** | [**Vec<models::AcceptanceFailure>**](AcceptanceFailure.md) | What failed and was let pass. | 
**key_id** | Option<**uuid::Uuid**> | The API key that recorded it; null when a person did. | 
**created_at** | **chrono::DateTime<chrono::FixedOffset>** |  | 

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


