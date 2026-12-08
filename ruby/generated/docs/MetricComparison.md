# Formyl::MetricComparison

## Properties

| Name | Type | Description | Notes |
| ---- | ---- | ----------- | ----- |
| **metric** | **String** |  |  |
| **built_in** | **Boolean** | True for &#x60;agent_error_rate&#x60;, formyl&#39;s own (per matched case, the share of its trials whose agent failed), listed first; false for a metric of the outputs. |  |
| **direction** | [**MetricComparisonDirection**](MetricComparisonDirection.md) |  |  |
| **present_in** | [**PresentIn**](PresentIn.md) |  |  |
| **verdict** | [**Verdict**](Verdict.md) | For a metric both runs&#39; outputs carry; null otherwise. |  |
| **missing** | **Integer** | Trials of the matched cases completed &#x60;ok&#x60; without the metric, both runs together. |  |

