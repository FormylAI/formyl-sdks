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
**VarEnvironment** | [**RunEnvironment**](RunEnvironment.md) | 1.53.0. The environment the run recorded in its metadata under &#x60;formyl.environment&#x60;, normalised (unknown top-level keys dropped, &#x60;formyl&#x60; defaulted to &#x60;{}&#x60;, team keys that break the name rule or are formyl&#39;s own dropped), or null when it has none (made before #508) or the record isn&#39;t a valid version 1. | [optional] 
**Flags** | [**List&lt;RunFlag&gt;**](RunFlag.md) | 1.57.0. What the run&#39;s completed outputs&#39; own times say about how it ran, empty when nothing is flagged: &#x60;duration_drift&#x60;, then &#x60;trials_overlapped&#x60;, or &#x60;timing_not_recorded&#x60; alone. Absent when the run&#39;s flags couldn&#39;t be computed in time or the run has more than 150,000 completed outputs, and from an older api. | [optional] 

[[Back to Model list]](../../README.md#documentation-for-models) [[Back to API list]](../../README.md#documentation-for-api-endpoints) [[Back to README]](../../README.md)

