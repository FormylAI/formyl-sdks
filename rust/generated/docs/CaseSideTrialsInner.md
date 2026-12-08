# CaseSideTrialsInner

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**trial** | **i64** |  | 
**status** | **Status** |  (enum: ok, error) | 
**outcome** | Option<**serde_json::Value**> | What the agent answered: any JSON value, or null. | 
**error** | Option<**String**> | The agent's error, with status `error`. | 
**trace_id** | Option<**String**> | 1.15.0. The trial's trace, as `listOutputs`' `traceId`: null until it is resolved, or once that trace is deleted. Always answered by 1.15.0; absent from an older api. | [optional]
**scores** | [**Vec<models::CaseSideTrialsInnerScoresInner>**](CaseSideTrialsInnerScoresInner.md) | The scorer's scores of this trial, by judge trial; none when it was never scored. | 

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


