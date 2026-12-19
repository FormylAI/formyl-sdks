# MetricComparison

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**metric** | **String** |  | 
**built_in** | **bool** | True for `agent_error_rate`, formyl's own (per matched case, the share of its trials whose agent failed), listed first; false for a metric of the outputs. | 
**direction** | **Direction** | Which way is better. For an informational or unset metric (1.51.0), which gets no verdict, the direction 1.50.0 gave the name, so a client that predates `directionSource` reads what it read before: read `directionSource` and `informational` before showing it. (enum: higher_is_better, lower_is_better) | 
**direction_source** | Option<**String**> | 1.51.0. Where `direction` comes from: `fixed` (`agent_error_rate`), `declared` (the project's declaration, `setMetric`), `name` (a guess from the name's words) or `unset` (no declaration and no clear guess: no verdict until one is declared). A plain string, not an enum, so it can gain values; always answered by 1.51.0, absent from an older api. | [optional]
**informational** | Option<**bool**> | 1.51.0. Declared informational: shown with its numbers, never given a verdict. Absent from an older api. | [optional]
**unit** | Option<**String**> | 1.51.0. The declared unit, for display only (no conversion); null when none. | [optional]
**present_in** | [**models::PresentIn**](PresentIn.md) |  | 
**verdict** | Option<[**models::Verdict**](Verdict.md)> | For a metric both runs' outputs carry; null otherwise, and (1.51.0) for an informational or unset metric, whose numbers are in `difference`. | 
**difference** | Option<[**models::MetricDifference**](MetricDifference.md)> | 1.51.0. The numbers of a metric both runs carry whose `verdict` is null because it is informational or unset: the mean difference (candidate minus baseline), its 95% interval and the cases compared, from the same seeded computation a verdict would use. Null otherwise; absent from an older api. | [optional]
**missing** | **i64** | Trials of the matched cases completed `ok` without the metric, both runs together. | 
**order_effect** | Option<[**models::OrderEffect**](OrderEffect.md)> | 1.55.0. For a metric both runs carry (informational and unset ones too), when they are a run pair: how much more the candidate measured where it ran second than where it ran first. Null when the runs aren't a pair, when either order has fewer than 5 usable cases, or when it would take the comparison past its case verdicts limit (a run pair's order effects are counted before the breakdown). Absent from an older api. | [optional]
**pooled** | Option<[**models::MetricPooled**](MetricPooled.md)> | 1.56.0. For a metric declared a ratio (`setMetric`): each run's total over the matched cases both completed, and the candidate's change and difference with their intervals. Never a verdict. Null for every other metric. Absent from an older api. | [optional]

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


