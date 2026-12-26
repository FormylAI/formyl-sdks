

# CaseChangesRefused

1.67.0. Why `listCaseChanges` can't list the cases: `dataset_versions_differ`, `unknown_scorer`, `scorer_not_compared`, `unknown_metric`, `metric_not_compared`, `invalid_threshold` or `comparison_too_large`. `error` is a plain string, not an enum, so it can gain values.

## Properties

| Name | Type | Description | Notes |
|------------ | ------------- | ------------- | -------------|
|**error** | **String** |  |  |
|**scorers** | **List&lt;String&gt;** | For &#x60;unknown_scorer&#x60; and &#x60;scorer_not_compared&#x60;, the scorer as sent. |  [optional] |
|**metric** | **String** | For &#x60;unknown_metric&#x60; and &#x60;metric_not_compared&#x60;, the metric asked. |  [optional] |
|**parameter** | **String** | For &#x60;invalid_threshold&#x60;, &#x60;over&#x60; or &#x60;under&#x60;. |  [optional] |
|**candidates** | **List&lt;UUID&gt;** | For &#x60;dataset_versions_differ&#x60;, as &#x60;ComparisonRefused.candidates&#x60;. |  [optional] |
|**runs** | [**List&lt;RefusedRun&gt;**](RefusedRun.md) | For &#x60;dataset_versions_differ&#x60;, as &#x60;ComparisonRefused.runs&#x60;. |  [optional] |
|**limit** | **Long** | For &#x60;comparison_too_large&#x60;, the limit. |  [optional] |
|**size** | **Long** | For &#x60;comparison_too_large&#x60;, what was asked. |  [optional] |
|**unit** | **String** | For &#x60;comparison_too_large&#x60;, what &#x60;limit&#x60; and &#x60;size&#x60; count: &#x60;trial_values&#x60;, or &#x60;case_changes_bytes&#x60;, the answer&#39;s bytes. A plain string, not an enum. |  [optional] |
|**narrowWith** | **List&lt;String&gt;** | For &#x60;comparison_too_large&#x60;, as &#x60;ComparisonRefused.narrowWith&#x60;; empty for a metric&#39;s cases or the byte budget. |  [optional] |



