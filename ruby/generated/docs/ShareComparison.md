# Formyl::ShareComparison

## Properties

| Name | Type | Description | Notes |
| ---- | ---- | ----------- | ----- |
| **metric** | **String** |  |  |
| **side** | [**ShareComparisonSide**](ShareComparisonSide.md) |  |  |
| **threshold** | **Float** | The threshold, in the metric&#39;s own units. |  |
| **present_in** | [**ShareComparisonPresentIn**](ShareComparisonPresentIn.md) |  |  |
| **baseline** | **Float** | The baseline&#39;s share, the mean of its cases&#39; shares over the cases compared; null with none. |  |
| **candidate** | **Float** | The candidate&#39;s share, as &#x60;baseline&#x60;; null with none. |  |
| **verdict** | [**Verdict**](Verdict.md) | Lower is better (more cases past the threshold is &#x60;worse&#x60;), at &#x60;level&#x60;, with its &#x60;limitBound&#x60; as &#x60;agent_error_rate&#x60;&#39;s. Null unless &#x60;presentIn&#x60; is &#x60;both&#x60;. |  |
| **missing** | **Integer** | Trials completed &#x60;ok&#x60; without the metric, in both runs. |  |

