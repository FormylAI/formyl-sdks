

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



