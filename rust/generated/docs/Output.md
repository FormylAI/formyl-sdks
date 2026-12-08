# Output

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**id** | **uuid::Uuid** |  | 
**case_key** | **String** |  | 
**trial** | **i64** |  | 
**status** | Option<**Status**> | Null while reserved and not completed. (enum: ok, error, ) | 
**outcome** | Option<**serde_json::Value**> | Any JSON value; null until completed. | 
**error** | Option<**String**> |  | 
**started_at** | Option<**chrono::DateTime<chrono::FixedOffset>**> |  | 
**finished_at** | Option<**chrono::DateTime<chrono::FixedOffset>**> |  | 
**metrics** | Option<**std::collections::HashMap<String, f64>**> |  | 
**trace_id** | Option<**String**> | The output's trace: the newest trace that named the run and the output (`formyl.run`, `formyl.output`), resolved when the run finishes, 5 minutes and an hour later (and 5 minutes after outputs are completed, the run's last pass at least an hour after its last); null until then, or once that trace is deleted (1.9.0). | 

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


