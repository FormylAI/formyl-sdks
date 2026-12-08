# CaseSideTrialsInner

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**trial** | **int** |  |
**status** | **string** |  |
**outcome** | **mixed** | What the agent answered: any JSON value, or null. |
**error** | **string** | The agent&#39;s error, with status &#x60;error&#x60;. |
**trace_id** | **string** | 1.15.0. The trial&#39;s trace, as &#x60;listOutputs&#x60;&#39; &#x60;traceId&#x60;: null until it is resolved, or once that trace is deleted. Always answered by 1.15.0; absent from an older api. | [optional]
**scores** | [**\Formyl\Model\CaseSideTrialsInnerScoresInner[]**](CaseSideTrialsInnerScoresInner.md) | The scorer&#39;s scores of this trial, by judge trial; none when it was never scored. |

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
