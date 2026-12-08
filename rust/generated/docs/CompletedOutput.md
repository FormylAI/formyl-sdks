# CompletedOutput

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**case_key** | **String** |  | 
**trial** | **i64** |  | 
**outcome** | Option<**serde_json::Value**> | What the agent answered: any JSON value. Null or left out for none. | [optional]
**status** | **Status** |  (enum: ok, error) | 
**error** | Option<**String**> | What went wrong, with status `error` only. | [optional]
**started_at** | **chrono::DateTime<chrono::FixedOffset>** | ISO 8601 with a zone. | 
**finished_at** | **chrono::DateTime<chrono::FixedOffset>** | ISO 8601 with a zone; not before `startedAt`. | 
**metrics** | Option<**std::collections::HashMap<String, f64>**> | Numbers by name (latency, cost, tokens…), each finite. `{}` when left out. | [optional]

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


