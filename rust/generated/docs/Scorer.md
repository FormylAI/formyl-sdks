# Scorer

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**id** | **uuid::Uuid** |  | 
**project_id** | **uuid::Uuid** |  | 
**name** | **String** |  | 
**kind** | [**models::ScorerKind**](ScorerKind.md) |  | 
**config** | **std::collections::HashMap<String, serde_json::Value>** |  | 
**value_type** | [**models::ScoreValueType**](ScoreValueType.md) |  | 
**config_hash** | **String** | The SHA-256 of the definition's canonical JSON (name, kind, value type and config). | 
**created_at** | **chrono::DateTime<chrono::FixedOffset>** |  | 
**archived_at** | Option<**chrono::DateTime<chrono::FixedOffset>**> | When an owner archived it, or null (1.14.0). An archived scorer is left out of listScorers unless asked for, and new runs can't use it; the runs made before keep it. | [optional]

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


