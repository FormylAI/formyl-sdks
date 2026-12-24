

# RunDetail


## Properties

| Name | Type | Description | Notes |
|------------ | ------------- | ------------- | -------------|
|**id** | **UUID** |  |  |
|**projectId** | **UUID** |  |  |
|**name** | **String** |  |  |
|**dataset** | [**RunDataset**](RunDataset.md) |  |  |
|**trials** | **Long** |  |  |
|**scorers** | **List&lt;UUID&gt;** | The scorers the run is scored by, by id. |  |
|**metadata** | **Map&lt;String, Object&gt;** |  |  |
|**git** | [**RunGit**](RunGit.md) |  |  |
|**source** | **RunSource** |  |  |
|**status** | **RunStatus** |  |  |
|**startedAt** | **OffsetDateTime** |  |  |
|**finishedAt** | **OffsetDateTime** |  |  |
|**promptVersionId** | **UUID** | 1.24.0. The prompt version the run used (createRun&#39;s &#x60;promptVersion&#x60;), or null. Always answered from 1.24.0; a client that meets an older api reads its absence as none. |  [optional] |
|**outputs** | [**RunDetailAllOfOutputs**](RunDetailAllOfOutputs.md) |  |  |
|**judgeCost** | [**JudgeCost**](JudgeCost.md) |  |  [optional] |
|**traceLinks** | [**TraceLinks**](TraceLinks.md) |  |  [optional] |



