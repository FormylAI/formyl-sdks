# Formyl::GetComparison422Response

## Properties

| Name | Type | Description | Notes |
| ---- | ---- | ----------- | ----- |
| **error** | **String** |  |  |
| **candidates** | **Array&lt;String&gt;** | For &#x60;dataset_versions_differ&#x60;, the candidates whose version is not the baseline&#39;s. | [optional] |
| **runs** | [**Array&lt;RefusedRun&gt;**](RefusedRun.md) | 1.58.0. For &#x60;dataset_versions_differ&#x60;, the baseline first, then each candidate whose version is not the baseline&#39;s, each with its dataset, version, case count and &#x60;reasons&#x60;. | [optional] |
| **limit** | **Integer** | For &#x60;too_many_groups&#x60;, the most groups of values. | [optional] |
| **size** | **Integer** | For &#x60;comparison_too_large&#x60; and &#x60;too_many_metrics&#x60;, what was asked; for &#x60;case_verdicts&#x60;, the count when the limit was passed, so at least that many. | [optional] |
| **unit** | [**ComparisonRefusedUnit**](ComparisonRefusedUnit.md) |  | [optional] |
| **narrow_with** | [**Array&lt;ComparisonRefusedNarrowWithInner&gt;**](ComparisonRefusedNarrowWithInner.md) | For the limits, the ways to ask for less: fewer &#x60;candidate&#x60;s, only some &#x60;scorer&#x60;s, or &#x60;metrics&#x3D;none&#x60;. | [optional] |
| **scorers** | **Array&lt;String&gt;** | For &#x60;unknown_scorer&#x60; and &#x60;scorer_not_compared&#x60;, the scorers as sent that are not the runs&#39;. | [optional] |
| **group_by** | **String** | For &#x60;unknown_group_key&#x60;, the key as sent. | [optional] |

