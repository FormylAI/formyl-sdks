# RunDetail

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**id** | **uuid::Uuid** |  | 
**project_id** | **uuid::Uuid** |  | 
**name** | **String** |  | 
**dataset** | [**models::RunDataset**](RunDataset.md) |  | 
**trials** | **i64** |  | 
**scorers** | **Vec<uuid::Uuid>** | The scorers the run is scored by, by id. | 
**metadata** | **std::collections::HashMap<String, serde_json::Value>** |  | 
**git** | [**models::RunGit**](RunGit.md) |  | 
**source** | [**models::RunSource**](RunSource.md) |  | 
**status** | [**models::RunStatus**](RunStatus.md) |  | 
**started_at** | **chrono::DateTime<chrono::FixedOffset>** |  | 
**finished_at** | Option<**chrono::DateTime<chrono::FixedOffset>**> |  | 
**prompt_version_id** | Option<**uuid::Uuid**> | 1.24.0. The prompt version the run used (createRun's `promptVersion`), or null. Always answered from 1.24.0; a client that meets an older api reads its absence as none. | [optional]
**outputs** | [**models::RunDetailAllOfOutputs**](RunDetailAllOfOutputs.md) |  | 
**judge_cost** | Option<[**models::JudgeCost**](JudgeCost.md)> |  | [optional]
**trace_links** | Option<[**models::TraceLinks**](TraceLinks.md)> |  | [optional]

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


