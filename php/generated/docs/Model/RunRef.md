# RunRef

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**id** | **string** |  |
**name** | **string** |  |
**status** | [**\Formyl\Model\RunStatus**](RunStatus.md) |  |
**trials** | **int** |  |
**git** | [**\Formyl\Model\RunGit**](RunGit.md) |  |
**started_at** | **\DateTime** |  |
**finished_at** | **\DateTime** |  |
**unfinished** | **bool** | The run is not &#x60;finished&#x60;, or lacks a completed output of some case and trial of its version: it is compared over the cases it has. |
**judge_cost** | [**\Formyl\Model\JudgeCost**](JudgeCost.md) |  | [optional]
**prompt_version_id** | **string** | 1.24.0. The prompt version the run used, or null, as getRun answers it. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
