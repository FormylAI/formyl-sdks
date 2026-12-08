

# Scorer


## Properties

| Name | Type | Description | Notes |
|------------ | ------------- | ------------- | -------------|
|**id** | **UUID** |  |  |
|**projectId** | **UUID** |  |  |
|**name** | **String** |  |  |
|**kind** | **ScorerKind** |  |  |
|**config** | **Map&lt;String, Object&gt;** |  |  |
|**valueType** | **ScoreValueType** |  |  |
|**configHash** | **String** | The SHA-256 of the definition&#39;s canonical JSON (name, kind, value type and config). |  |
|**createdAt** | **OffsetDateTime** |  |  |
|**archivedAt** | **OffsetDateTime** | When an owner archived it, or null (1.14.0). An archived scorer is left out of listScorers unless asked for, and new runs can&#39;t use it; the runs made before keep it. |  [optional] |



