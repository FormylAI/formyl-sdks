# Formyl.Model.RunDetail

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Id** | **Guid** |  | 
**ProjectId** | **Guid** |  | 
**Name** | **string** |  | 
**Dataset** | [**RunDataset**](RunDataset.md) |  | 
**Trials** | **long** |  | 
**Scorers** | **List&lt;Guid&gt;** | The scorers the run is scored by, by id. | 
**Metadata** | **Dictionary&lt;string, Object&gt;** |  | 
**Git** | [**RunGit**](RunGit.md) |  | 
**Source** | **RunSource** |  | 
**Status** | **RunStatus** |  | 
**StartedAt** | **DateTimeOffset** |  | 
**Outputs** | [**RunDetailAllOfOutputs**](RunDetailAllOfOutputs.md) |  | 
**FinishedAt** | **DateTimeOffset** |  | 
**PromptVersionId** | **Guid** | 1.24.0. The prompt version the run used (createRun&#39;s &#x60;promptVersion&#x60;), or null. Always answered from 1.24.0; a client that meets an older api reads its absence as none. | [optional] 
**JudgeCost** | [**JudgeCost**](JudgeCost.md) |  | [optional] 
**TraceLinks** | [**TraceLinks**](TraceLinks.md) |  | [optional] 

[[Back to Model list]](../../README.md#documentation-for-models) [[Back to API list]](../../README.md#documentation-for-api-endpoints) [[Back to README]](../../README.md)

