# CaseChangesRefused

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**error** | **string** |  |
**scorers** | **string[]** | For &#x60;unknown_scorer&#x60; and &#x60;scorer_not_compared&#x60;, the scorer as sent. | [optional]
**metric** | **string** | For &#x60;unknown_metric&#x60; and &#x60;metric_not_compared&#x60;, the metric asked. | [optional]
**parameter** | **string** | For &#x60;invalid_threshold&#x60;, &#x60;over&#x60; or &#x60;under&#x60;. | [optional]
**candidates** | **string[]** | For &#x60;dataset_versions_differ&#x60;, as &#x60;ComparisonRefused.candidates&#x60;. | [optional]
**runs** | [**\Formyl\Model\RefusedRun[]**](RefusedRun.md) | For &#x60;dataset_versions_differ&#x60;, as &#x60;ComparisonRefused.runs&#x60;. | [optional]
**limit** | **int** | For &#x60;comparison_too_large&#x60;, the limit. | [optional]
**size** | **int** | For &#x60;comparison_too_large&#x60;, what was asked. | [optional]
**unit** | **string** | For &#x60;comparison_too_large&#x60;, what &#x60;limit&#x60; and &#x60;size&#x60; count: &#x60;trial_values&#x60;, or &#x60;case_changes_bytes&#x60;, the answer&#39;s bytes. A plain string, not an enum. | [optional]
**narrow_with** | **string[]** | For &#x60;comparison_too_large&#x60;, as &#x60;ComparisonRefused.narrowWith&#x60;; empty for a metric&#39;s cases or the byte budget. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
