# Formyl::RunRef

## Properties

| Name | Type | Description | Notes |
| ---- | ---- | ----------- | ----- |
| **id** | **String** |  |  |
| **name** | **String** |  |  |
| **status** | [**RunStatus**](RunStatus.md) |  |  |
| **trials** | **Integer** |  |  |
| **git** | [**RunGit**](RunGit.md) |  |  |
| **started_at** | **Time** |  |  |
| **finished_at** | **Time** |  |  |
| **unfinished** | **Boolean** | The run is not &#x60;finished&#x60;, or lacks a completed output of some case and trial of its version: it is compared over the cases it has. |  |
| **judge_cost** | [**JudgeCost**](JudgeCost.md) |  | [optional] |
| **prompt_version_id** | **String** | 1.24.0. The prompt version the run used, or null, as getRun answers it. | [optional] |

