# TraceSummary

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**trace_id** | **String** |  | 
**project_id** | **uuid::Uuid** |  | 
**start_us** | **i64** | The first span's start. | 
**end_us** | **i64** | The last span's end. | 
**duration_ms** | **f64** |  | 
**status** | **Status** | error when any span is in error. (enum: ok, error) | 
**root_name** | Option<**String**> | The root span's (null parent) name; null with no root yet. | 
**root_status** | Option<**RootStatus**> |  (enum: ok, error, unset, ) | 
**root_duration_us** | Option<**i64**> |  | 
**span_count** | **i64** |  | 
**error_count** | **i64** |  | 
**calls** | **i64** | Model calls. | 
**cost_micros** | Option<**i64**> | The priced calls' cost, in millionths of a dollar; null when every call is unpriced. | 
**unpriced_count** | **i64** | Model calls with no known price. | 
**input_tokens** | **i64** |  | 
**output_tokens** | **i64** |  | 
**models** | [**Vec<models::ModelUsage>**](ModelUsage.md) |  | 
**tools** | [**Vec<models::TraceSummaryToolsInner>**](TraceSummaryToolsInner.md) |  | 
**conversation_id** | Option<**String**> |  | 
**formyl_run** | Option<**String**> |  | 
**formyl_output** | Option<**String**> |  | 
**metadata** | **std::collections::HashMap<String, String>** | The root span's string attributes and formyl.metadata.* ones: at most 50 keys and 4 KiB. | 
**service_name** | Option<**String**> |  | 
**environment** | Option<**String**> |  | 

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


