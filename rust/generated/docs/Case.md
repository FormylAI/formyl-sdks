# Case

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**key** | **String** |  | 
**input** | Option<**serde_json::Value**> | Any JSON value. | 
**expected** | Option<**serde_json::Value**> | Any JSON value, or null when there is none. | 
**metadata** | **std::collections::HashMap<String, serde_json::Value>** |  | 
**source** | **Source** | `trace` for a case made from a trace (then `traceId` is set). (enum: trace, upload, written) | 
**trace_id** | Option<**String**> |  | 
**created_at** | **chrono::DateTime<chrono::FixedOffset>** |  | 

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


