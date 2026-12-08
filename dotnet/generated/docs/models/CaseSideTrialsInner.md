# Formyl.Model.CaseSideTrialsInner

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Trial** | **long** |  | 
**Status** | **string** |  | 
**Scores** | [**List&lt;CaseSideTrialsInnerScoresInner&gt;**](CaseSideTrialsInnerScoresInner.md) | The scorer&#39;s scores of this trial, by judge trial; none when it was never scored. | 
**Outcome** | **Object** | What the agent answered: any JSON value, or null. | 
**Error** | **string** | The agent&#39;s error, with status &#x60;error&#x60;. | 
**TraceId** | **string** | 1.15.0. The trial&#39;s trace, as &#x60;listOutputs&#x60;&#39; &#x60;traceId&#x60;: null until it is resolved, or once that trace is deleted. Always answered by 1.15.0; absent from an older api. | [optional] 

[[Back to Model list]](../../README.md#documentation-for-models) [[Back to API list]](../../README.md#documentation-for-api-endpoints) [[Back to README]](../../README.md)

