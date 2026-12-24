# Formyl.Model.MetricCaseSideTrialsInner

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Trial** | **long** |  | 
**Status** | **string** |  | 
**Outcome** | **Object** | What the agent answered: any JSON value, or null. | 
**Error** | **string** | The agent&#39;s error, with status &#x60;error&#x60;. | 
**TraceId** | **string** | The trial&#39;s trace, as &#x60;listOutputs&#x60;&#39; &#x60;traceId&#x60;. | 
**Value** | **double** | The trial&#39;s value of the metric; null for &#x60;agent_error_rate&#x60;, a failed trial, or an &#x60;ok&#x60; one without the metric. | 
**Past** | **bool** | For a share, whether the value is past the threshold; null without a value, and for a metric. | 

[[Back to Model list]](../../README.md#documentation-for-models) [[Back to API list]](../../README.md#documentation-for-api-endpoints) [[Back to README]](../../README.md)

