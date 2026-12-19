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
**environment** | Option<[**models::RunEnvironment**](RunEnvironment.md)> | 1.53.0. The environment the run recorded in its metadata under `formyl.environment`, normalised (unknown top-level keys dropped, `formyl` defaulted to `{}`, team keys that break the name rule or are formyl's own dropped), or null when it has none (made before #508) or the record isn't a valid version 1. | [optional]
**flags** | Option<[**Vec<models::RunFlag>**](RunFlag.md)> | 1.57.0. What the run's completed outputs' own times say about how it ran, empty when nothing is flagged: `duration_drift`, then `trials_overlapped`, or `timing_not_recorded` alone. Absent when the run's flags couldn't be computed in time or the run has more than 150,000 completed outputs, and from an older api. | [optional]

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


