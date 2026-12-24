# Formyl::RunDetail

## Properties

| Name | Type | Description | Notes |
| ---- | ---- | ----------- | ----- |
| **id** | **String** |  |  |
| **project_id** | **String** |  |  |
| **name** | **String** |  |  |
| **dataset** | [**RunDataset**](RunDataset.md) |  |  |
| **trials** | **Integer** |  |  |
| **scorers** | **Array&lt;String&gt;** | The scorers the run is scored by, by id. |  |
| **metadata** | **Hash&lt;String, Object&gt;** |  |  |
| **git** | [**RunGit**](RunGit.md) |  |  |
| **source** | [**RunSource**](RunSource.md) |  |  |
| **status** | [**RunStatus**](RunStatus.md) |  |  |
| **started_at** | **Time** |  |  |
| **finished_at** | **Time** |  |  |
| **prompt_version_id** | **String** | 1.24.0. The prompt version the run used (createRun&#39;s &#x60;promptVersion&#x60;), or null. Always answered from 1.24.0; a client that meets an older api reads its absence as none. | [optional] |
| **outputs** | [**RunDetailAllOfOutputs**](RunDetailAllOfOutputs.md) |  |  |
| **judge_cost** | [**JudgeCost**](JudgeCost.md) |  | [optional] |
| **trace_links** | [**TraceLinks**](TraceLinks.md) |  | [optional] |

