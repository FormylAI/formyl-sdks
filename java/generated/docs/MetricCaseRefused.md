

# MetricCaseRefused

1.65.0. Why `getMetricCaseComparison` can't list the cases: `dataset_versions_differ`, `unknown_metric`, `metric_not_compared`, `invalid_threshold` or `comparison_too_large`. `error` is a plain string, not an enum, so it can gain values.

## Properties

| Name | Type | Description | Notes |
|------------ | ------------- | ------------- | -------------|
|**error** | **String** |  |  |
|**metric** | **String** | For &#x60;unknown_metric&#x60; and &#x60;metric_not_compared&#x60;, the metric asked. |  [optional] |
|**parameter** | **String** | For &#x60;invalid_threshold&#x60;, &#x60;over&#x60; or &#x60;under&#x60;. |  [optional] |
|**candidates** | **List&lt;UUID&gt;** | For &#x60;dataset_versions_differ&#x60;, as &#x60;ComparisonRefused.candidates&#x60;. |  [optional] |
|**runs** | [**List&lt;RefusedRun&gt;**](RefusedRun.md) | For &#x60;dataset_versions_differ&#x60;, as &#x60;ComparisonRefused.runs&#x60;. |  [optional] |
|**limit** | **Long** | For &#x60;comparison_too_large&#x60;, the limit. |  [optional] |
|**size** | **Long** | For &#x60;comparison_too_large&#x60;, what was asked. |  [optional] |
|**unit** | **String** | For &#x60;comparison_too_large&#x60;, what &#x60;limit&#x60; and &#x60;size&#x60; count. |  [optional] |
|**narrowWith** | **List&lt;String&gt;** | For &#x60;comparison_too_large&#x60;, always empty here: a metric&#39;s cases can&#39;t be narrowed. |  [optional] |



