# RunDetail

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**id** | **string** |  |
**project_id** | **string** |  |
**name** | **string** |  |
**dataset** | [**\Formyl\Model\RunDataset**](RunDataset.md) |  |
**trials** | **int** |  |
**scorers** | **string[]** | The scorers the run is scored by, by id. |
**metadata** | **array<string,mixed>** |  |
**git** | [**\Formyl\Model\RunGit**](RunGit.md) |  |
**source** | [**\Formyl\Model\RunSource**](RunSource.md) |  |
**status** | [**\Formyl\Model\RunStatus**](RunStatus.md) |  |
**started_at** | **\DateTime** |  |
**finished_at** | **\DateTime** |  |
**prompt_version_id** | **string** | 1.24.0. The prompt version the run used (createRun&#39;s &#x60;promptVersion&#x60;), or null. Always answered from 1.24.0; a client that meets an older api reads its absence as none. | [optional]
**outputs** | [**\Formyl\Model\RunDetailAllOfOutputs**](RunDetailAllOfOutputs.md) |  |
**judge_cost** | [**\Formyl\Model\JudgeCost**](JudgeCost.md) |  | [optional]
**trace_links** | [**\Formyl\Model\TraceLinks**](TraceLinks.md) |  | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
