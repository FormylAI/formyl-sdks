# Formyl.Model.AcceptanceInput
1.38.0. An acceptance, as `createAcceptance` takes it. `by`, `pullRequest` and `baselineRunId` left out are null.

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Why** | **AcceptanceWhy** |  | 
**Failures** | [**List&lt;AcceptanceFailure&gt;**](AcceptanceFailure.md) |  | 
**By** | [**AcceptanceInputBy**](AcceptanceInputBy.md) |  | [optional] 
**PullRequest** | [**AcceptancePullRequest**](AcceptancePullRequest.md) |  | [optional] 
**BaselineRunId** | **Guid** | Kept, and answered, in lowercase. | [optional] 

[[Back to Model list]](../../README.md#documentation-for-models) [[Back to API list]](../../README.md#documentation-for-api-endpoints) [[Back to README]](../../README.md)

