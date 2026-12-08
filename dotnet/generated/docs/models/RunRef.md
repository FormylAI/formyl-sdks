# Formyl.Model.RunRef

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Id** | **Guid** |  | 
**Name** | **string** |  | 
**Status** | **RunStatus** |  | 
**Trials** | **long** |  | 
**Git** | [**RunGit**](RunGit.md) |  | 
**StartedAt** | **DateTimeOffset** |  | 
**Unfinished** | **bool** | The run is not &#x60;finished&#x60;, or lacks a completed output of some case and trial of its version: it is compared over the cases it has. | 
**FinishedAt** | **DateTimeOffset** |  | 
**JudgeCost** | [**JudgeCost**](JudgeCost.md) |  | [optional] 
**PromptVersionId** | **Guid** | 1.24.0. The prompt version the run used, or null, as getRun answers it. | [optional] 

[[Back to Model list]](../../README.md#documentation-for-models) [[Back to API list]](../../README.md#documentation-for-api-endpoints) [[Back to README]](../../README.md)

