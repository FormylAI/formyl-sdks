

# CandidateComparison


## Properties

| Name | Type | Description | Notes |
|------------ | ------------- | ------------- | -------------|
|**run** | [**RunRef**](RunRef.md) |  |  |
|**unfinished** | **Boolean** | The candidate or the baseline is unfinished, so this compares only the cases both have. |  |
|**cases** | [**CandidateComparisonCases**](CandidateComparisonCases.md) |  |  |
|**agentErrors** | [**CandidateComparisonAgentErrors**](CandidateComparisonAgentErrors.md) |  |  |
|**scorers** | [**List&lt;ScorerComparison&gt;**](ScorerComparison.md) | Each of either run&#39;s scorers, by name (then ID). |  |
|**pairwise** | [**List&lt;PairwiseComparison&gt;**](PairwiseComparison.md) | 1.18.0. Each pairwise scorer of the project (value type &#x60;preference&#x60;), by name (then ID), with its pairing of the baseline and this candidate. Every 1.18.0 api answers it, empty when the project has none; absent from an older api, which a client reads as none. |  [optional] |
|**metrics** | [**List&lt;MetricComparison&gt;**](MetricComparison.md) | The built-in &#x60;agent_error_rate&#x60;, then each numeric metric of either run&#39;s outputs, by name. |  |
|**breakdown** | [**Breakdown**](Breakdown.md) | Cost and time per case and by model and tool, from the traces both runs linked (1.9.0); null when it can&#39;t be given, &#x60;breakdownReason&#x60; saying why. |  |
|**breakdownReason** | [**BreakdownReasonEnum**](#BreakdownReasonEnum) | 1.9.0, always answered: null with a breakdown; else why there is none. &#x60;no_traces&#x60;: no matched case has a traced output in both runs (yet). &#x60;unavailable&#x60;: query did not answer, or not within 20 seconds. &#x60;slow&#x60;: the traces were still being read 5 seconds after the runs were. &#x60;too_large&#x60;: the breakdown would take the comparison past its size or case verdicts. &#x60;busy&#x60;: the comparison pool is full. |  [optional] |
|**environmentDiffers** | [**List&lt;EnvironmentDifference&gt;**](EnvironmentDifference.md) | 1.53.0. The environment keys that differ from the baseline&#39;s (formyl&#39;s in their own order, then the team&#39;s by name), each with &#x60;warns&#x60;; an empty list when none differ; null when the baseline or this run has no valid record. |  [optional] |
|**orderControlled** | **Boolean** | 1.55.0. True when the baseline and this candidate are the two roles of one run pair (their &#x60;formyl.pairing&#x60; records share &#x60;id&#x60;, &#x60;rule&#x60; and &#x60;seed&#x60;, the baseline&#39;s role &#x60;baseline&#x60; and this run&#39;s &#x60;candidate&#x60;): each case ran in a known order, alternating, so each scorer and metric has its &#x60;orderEffect&#x60;. False otherwise. Absent from an older api. |  [optional] |
|**groups** | [**List&lt;ComparisonGroup&gt;**](ComparisonGroup.md) | 1.56.0. With &#x60;groupBy&#x60;, this candidate&#39;s matched cases in groups of the key&#39;s values, in value order and &#x60;(not set)&#x60; last; a group none of them is in is not shown, and a candidate whose cases never set the key has &#x60;(not set)&#x60; alone. Null without &#x60;groupBy&#x60;, and when the comparison&#39;s case verdicts leave no room for them (&#x60;groupsReason&#x60;). Absent from an older api. |  [optional] |
|**groupsReason** | **String** | 1.56.0. Null with &#x60;groups&#x60;, and without &#x60;groupBy&#x60;; &#x60;too_large&#x60; when the groups would take the comparison past its case verdicts limit. A plain string, not an enum, so it can gain values. Absent from an older api. |  [optional] |
|**shares** | [**List&lt;ShareComparison&gt;**](ShareComparison.md) | 1.63.0. One per share asked with &#x60;over&#x60; or &#x60;under&#x60;, each &#x60;over&#x60; then each &#x60;under&#x60; in the order asked. Absent when none is asked, and from an older api. |  [optional] |



## Enum: BreakdownReasonEnum

| Name | Value |
|---- | -----|
| NO_TRACES | &quot;no_traces&quot; |
| UNAVAILABLE | &quot;unavailable&quot; |
| SLOW | &quot;slow&quot; |
| TOO_LARGE | &quot;too_large&quot; |
| BUSY | &quot;busy&quot; |
| UNKNOWN_DEFAULT_OPEN_API | &quot;unknown_default_open_api&quot; |



