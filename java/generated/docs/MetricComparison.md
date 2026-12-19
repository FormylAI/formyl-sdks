

# MetricComparison


## Properties

| Name | Type | Description | Notes |
|------------ | ------------- | ------------- | -------------|
|**metric** | **String** |  |  |
|**builtIn** | **Boolean** | True for &#x60;agent_error_rate&#x60;, formyl&#39;s own (per matched case, the share of its trials whose agent failed), listed first; false for a metric of the outputs. |  |
|**direction** | [**DirectionEnum**](#DirectionEnum) | Which way is better. For an informational or unset metric (1.51.0), which gets no verdict, the direction 1.50.0 gave the name, so a client that predates &#x60;directionSource&#x60; reads what it read before: read &#x60;directionSource&#x60; and &#x60;informational&#x60; before showing it. |  |
|**directionSource** | **String** | 1.51.0. Where &#x60;direction&#x60; comes from: &#x60;fixed&#x60; (&#x60;agent_error_rate&#x60;), &#x60;declared&#x60; (the project&#39;s declaration, &#x60;setMetric&#x60;), &#x60;name&#x60; (a guess from the name&#39;s words) or &#x60;unset&#x60; (no declaration and no clear guess: no verdict until one is declared). A plain string, not an enum, so it can gain values; always answered by 1.51.0, absent from an older api. |  [optional] |
|**informational** | **Boolean** | 1.51.0. Declared informational: shown with its numbers, never given a verdict. Absent from an older api. |  [optional] |
|**unit** | **String** | 1.51.0. The declared unit, for display only (no conversion); null when none. |  [optional] |
|**presentIn** | **PresentIn** |  |  |
|**verdict** | [**Verdict**](Verdict.md) | For a metric both runs&#39; outputs carry; null otherwise, and (1.51.0) for an informational or unset metric, whose numbers are in &#x60;difference&#x60;. |  |
|**difference** | [**MetricDifference**](MetricDifference.md) | 1.51.0. The numbers of a metric both runs carry whose &#x60;verdict&#x60; is null because it is informational or unset: the mean difference (candidate minus baseline), its 95% interval and the cases compared, from the same seeded computation a verdict would use. Null otherwise; absent from an older api. |  [optional] |
|**missing** | **Long** | Trials of the matched cases completed &#x60;ok&#x60; without the metric, both runs together. |  |
|**orderEffect** | [**OrderEffect**](OrderEffect.md) | 1.55.0. For a metric both runs carry (informational and unset ones too), when they are a run pair: how much more the candidate measured where it ran second than where it ran first. Null when the runs aren&#39;t a pair, when either order has fewer than 5 usable cases, or when it would take the comparison past its case verdicts limit (a run pair&#39;s order effects are counted before the breakdown). Absent from an older api. |  [optional] |
|**pooled** | [**MetricPooled**](MetricPooled.md) | 1.56.0. For a metric declared a ratio (&#x60;setMetric&#x60;): each run&#39;s total over the matched cases both completed, and the candidate&#39;s change and difference with their intervals. Never a verdict. Null for every other metric. Absent from an older api. |  [optional] |



## Enum: DirectionEnum

| Name | Value |
|---- | -----|
| HIGHER_IS_BETTER | &quot;higher_is_better&quot; |
| LOWER_IS_BETTER | &quot;lower_is_better&quot; |
| UNKNOWN_DEFAULT_OPEN_API | &quot;unknown_default_open_api&quot; |



