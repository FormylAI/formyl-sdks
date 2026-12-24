# MetricCaseSideTrialsInner

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**trial** | **i64** |  | 
**status** | **Status** |  (enum: ok, error) | 
**outcome** | Option<**serde_json::Value**> | What the agent answered: any JSON value, or null. | 
**error** | Option<**String**> | The agent's error, with status `error`. | 
**trace_id** | Option<**String**> | The trial's trace, as `listOutputs`' `traceId`. | 
**value** | Option<**f64**> | The trial's value of the metric; null for `agent_error_rate`, a failed trial, or an `ok` one without the metric. | 
**past** | Option<**bool**> | For a share, whether the value is past the threshold; null without a value, and for a metric. | 

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


