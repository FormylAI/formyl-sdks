

# RunRef


## Properties

| Name | Type | Description | Notes |
|------------ | ------------- | ------------- | -------------|
|**id** | **UUID** |  |  |
|**name** | **String** |  |  |
|**status** | **RunStatus** |  |  |
|**trials** | **Long** |  |  |
|**git** | [**RunGit**](RunGit.md) |  |  |
|**startedAt** | **OffsetDateTime** |  |  |
|**finishedAt** | **OffsetDateTime** |  |  |
|**unfinished** | **Boolean** | The run is not &#x60;finished&#x60;, or lacks a completed output of some case and trial of its version: it is compared over the cases it has. |  |
|**judgeCost** | [**JudgeCost**](JudgeCost.md) |  |  [optional] |
|**promptVersionId** | **UUID** | 1.24.0. The prompt version the run used, or null, as getRun answers it. |  [optional] |
|**environment** | [**RunEnvironment**](RunEnvironment.md) | 1.53.0. The environment the run recorded in its metadata under &#x60;formyl.environment&#x60;, normalised (unknown top-level keys dropped, &#x60;formyl&#x60; defaulted to &#x60;{}&#x60;, team keys that break the name rule or are formyl&#39;s own dropped), or null when it has none (made before #508) or the record isn&#39;t a valid version 1. |  [optional] |



