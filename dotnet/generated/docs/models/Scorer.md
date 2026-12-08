# Formyl.Model.Scorer

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Id** | **Guid** |  | 
**ProjectId** | **Guid** |  | 
**Name** | **string** |  | 
**Kind** | **ScorerKind** |  | 
**Config** | **Dictionary&lt;string, Object&gt;** |  | 
**ValueType** | **ScoreValueType** |  | 
**ConfigHash** | **string** | The SHA-256 of the definition&#39;s canonical JSON (name, kind, value type and config). | 
**CreatedAt** | **DateTimeOffset** |  | 
**ArchivedAt** | **DateTimeOffset** | When an owner archived it, or null (1.14.0). An archived scorer is left out of listScorers unless asked for, and new runs can&#39;t use it; the runs made before keep it. | [optional] 

[[Back to Model list]](../../README.md#documentation-for-models) [[Back to API list]](../../README.md#documentation-for-api-endpoints) [[Back to README]](../../README.md)

