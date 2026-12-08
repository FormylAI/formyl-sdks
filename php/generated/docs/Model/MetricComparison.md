# MetricComparison

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**metric** | **string** |  |
**built_in** | **bool** | True for &#x60;agent_error_rate&#x60;, formyl&#39;s own (per matched case, the share of its trials whose agent failed), listed first; false for a metric of the outputs. |
**direction** | **string** |  |
**present_in** | [**\Formyl\Model\PresentIn**](PresentIn.md) |  |
**verdict** | [**\Formyl\Model\Verdict**](Verdict.md) | For a metric both runs&#39; outputs carry; null otherwise. |
**missing** | **int** | Trials of the matched cases completed &#x60;ok&#x60; without the metric, both runs together. |

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
