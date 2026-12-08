# Scorer

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**id** | **string** |  |
**project_id** | **string** |  |
**name** | **string** |  |
**kind** | [**\Formyl\Model\ScorerKind**](ScorerKind.md) |  |
**config** | **array<string,mixed>** |  |
**value_type** | [**\Formyl\Model\ScoreValueType**](ScoreValueType.md) |  |
**config_hash** | **string** | The SHA-256 of the definition&#39;s canonical JSON (name, kind, value type and config). |
**created_at** | **\DateTime** |  |
**archived_at** | **\DateTime** | When an owner archived it, or null (1.14.0). An archived scorer is left out of listScorers unless asked for, and new runs can&#39;t use it; the runs made before keep it. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
