# AcceptanceInput

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**why** | [**models::AcceptanceWhy**](AcceptanceWhy.md) |  | 
**by** | Option<[**models::AcceptanceInputBy**](AcceptanceInputBy.md)> |  | [optional]
**pull_request** | Option<[**models::AcceptancePullRequest**](AcceptancePullRequest.md)> |  | [optional]
**baseline_run_id** | Option<**uuid::Uuid**> | Kept, and answered, in lowercase. | [optional]
**failures** | [**Vec<models::AcceptanceFailure>**](AcceptanceFailure.md) |  | 

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


