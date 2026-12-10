# Formyl.Model.Acceptance
1.38.0. A result of the run that passed without being proven, and why: what `createAcceptance` recorded.

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Id** | **Guid** |  | 
**RunId** | **Guid** |  | 
**Why** | **AcceptanceWhy** |  | 
**Failures** | [**List&lt;AcceptanceFailure&gt;**](AcceptanceFailure.md) | What failed and was let pass. | 
**CreatedAt** | **DateTimeOffset** |  | 
**By** | [**AcceptanceBy**](AcceptanceBy.md) |  | 
**PullRequest** | [**AcceptancePullRequest**](AcceptancePullRequest.md) | The pull request and its head commit, when there is one. | 
**BaselineRunId** | **Guid** | The run it was compared with, if any, in lowercase. The baseline run may since have been deleted. | 
**KeyId** | **Guid** | The API key that recorded it; null when a person did. | 

[[Back to Model list]](../../README.md#documentation-for-models) [[Back to API list]](../../README.md#documentation-for-api-endpoints) [[Back to README]](../../README.md)

