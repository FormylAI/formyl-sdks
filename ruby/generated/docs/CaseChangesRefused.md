# Formyl::CaseChangesRefused

## Properties

| Name | Type | Description | Notes |
| ---- | ---- | ----------- | ----- |
| **error** | **String** |  |  |
| **scorers** | **Array&lt;String&gt;** | For &#x60;unknown_scorer&#x60; and &#x60;scorer_not_compared&#x60;, the scorer as sent. | [optional] |
| **metric** | **String** | For &#x60;unknown_metric&#x60; and &#x60;metric_not_compared&#x60;, the metric asked. | [optional] |
| **parameter** | **String** | For &#x60;invalid_threshold&#x60;, &#x60;over&#x60; or &#x60;under&#x60;. | [optional] |
| **candidates** | **Array&lt;String&gt;** | For &#x60;dataset_versions_differ&#x60;, as &#x60;ComparisonRefused.candidates&#x60;. | [optional] |
| **runs** | [**Array&lt;RefusedRun&gt;**](RefusedRun.md) | For &#x60;dataset_versions_differ&#x60;, as &#x60;ComparisonRefused.runs&#x60;. | [optional] |
| **limit** | **Integer** | For &#x60;comparison_too_large&#x60;, the limit. | [optional] |
| **size** | **Integer** | For &#x60;comparison_too_large&#x60;, what was asked. | [optional] |
| **unit** | **String** | For &#x60;comparison_too_large&#x60;, what &#x60;limit&#x60; and &#x60;size&#x60; count: &#x60;trial_values&#x60;, or &#x60;case_changes_bytes&#x60;, the answer&#39;s bytes. A plain string, not an enum. | [optional] |
| **narrow_with** | **Array&lt;String&gt;** | For &#x60;comparison_too_large&#x60;, as &#x60;ComparisonRefused.narrowWith&#x60;; empty for a metric&#39;s cases or the byte budget. | [optional] |

