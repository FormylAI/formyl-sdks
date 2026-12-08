# RunRef

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**id** | **uuid::Uuid** |  | 
**name** | **String** |  | 
**status** | [**models::RunStatus**](RunStatus.md) |  | 
**trials** | **i64** |  | 
**git** | [**models::RunGit**](RunGit.md) |  | 
**started_at** | **chrono::DateTime<chrono::FixedOffset>** |  | 
**finished_at** | Option<**chrono::DateTime<chrono::FixedOffset>**> |  | 
**unfinished** | **bool** | The run is not `finished`, or lacks a completed output of some case and trial of its version: it is compared over the cases it has. | 
**judge_cost** | Option<[**models::JudgeCost**](JudgeCost.md)> |  | [optional]
**prompt_version_id** | Option<**uuid::Uuid**> | 1.24.0. The prompt version the run used, or null, as getRun answers it. | [optional]

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


