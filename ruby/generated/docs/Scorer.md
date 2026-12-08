# Formyl::Scorer

## Properties

| Name | Type | Description | Notes |
| ---- | ---- | ----------- | ----- |
| **id** | **String** |  |  |
| **project_id** | **String** |  |  |
| **name** | **String** |  |  |
| **kind** | [**ScorerKind**](ScorerKind.md) |  |  |
| **config** | **Hash&lt;String, Object&gt;** |  |  |
| **value_type** | [**ScoreValueType**](ScoreValueType.md) |  |  |
| **config_hash** | **String** | The SHA-256 of the definition&#39;s canonical JSON (name, kind, value type and config). |  |
| **created_at** | **Time** |  |  |
| **archived_at** | **Time** | When an owner archived it, or null (1.14.0). An archived scorer is left out of listScorers unless asked for, and new runs can&#39;t use it; the runs made before keep it. | [optional] |

