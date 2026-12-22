# CandidateComparison

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**run** | [**models::RunRef**](RunRef.md) |  | 
**unfinished** | **bool** | The candidate or the baseline is unfinished, so this compares only the cases both have. | 
**cases** | [**models::CandidateComparisonCases**](CandidateComparisonCases.md) |  | 
**agent_errors** | [**models::CandidateComparisonAgentErrors**](CandidateComparisonAgentErrors.md) |  | 
**scorers** | [**Vec<models::ScorerComparison>**](ScorerComparison.md) | Each of either run's scorers, by name (then ID). | 
**pairwise** | Option<[**Vec<models::PairwiseComparison>**](PairwiseComparison.md)> | 1.18.0. Each pairwise scorer of the project (value type `preference`), by name (then ID), with its pairing of the baseline and this candidate. Every 1.18.0 api answers it, empty when the project has none; absent from an older api, which a client reads as none. | [optional]
**metrics** | [**Vec<models::MetricComparison>**](MetricComparison.md) | The built-in `agent_error_rate`, then each numeric metric of either run's outputs, by name. | 
**breakdown** | Option<[**models::Breakdown**](Breakdown.md)> | Cost and time per case and by model and tool, from the traces both runs linked (1.9.0); null when it can't be given, `breakdownReason` saying why. | 
**breakdown_reason** | Option<**BreakdownReason**> | 1.9.0, always answered: null with a breakdown; else why there is none. `no_traces`: no matched case has a traced output in both runs (yet). `unavailable`: query did not answer, or not within 20 seconds. `slow`: the traces were still being read 5 seconds after the runs were. `too_large`: the breakdown would take the comparison past its size or case verdicts. `busy`: the comparison pool is full. (enum: no_traces, unavailable, slow, too_large, busy, ) | [optional]
**environment_differs** | Option<[**Vec<models::EnvironmentDifference>**](EnvironmentDifference.md)> | 1.53.0. The environment keys that differ from the baseline's (formyl's in their own order, then the team's by name), each with `warns`; an empty list when none differ; null when the baseline or this run has no valid record. | [optional]
**order_controlled** | Option<**bool**> | 1.55.0. True when the baseline and this candidate are the two roles of one run pair (their `formyl.pairing` records share `id`, `rule` and `seed`, the baseline's role `baseline` and this run's `candidate`): each case ran in a known order, alternating, so each scorer and metric has its `orderEffect`. False otherwise. Absent from an older api. | [optional]
**groups** | Option<[**Vec<models::ComparisonGroup>**](ComparisonGroup.md)> | 1.56.0. With `groupBy`, this candidate's matched cases in groups of the key's values, in value order and `(not set)` last; a group none of them is in is not shown, and a candidate whose cases never set the key has `(not set)` alone. Null without `groupBy`, and when the comparison's case verdicts leave no room for them (`groupsReason`). Absent from an older api. | [optional]
**groups_reason** | Option<**String**> | 1.56.0. Null with `groups`, and without `groupBy`; `too_large` when the groups would take the comparison past its case verdicts limit. A plain string, not an enum, so it can gain values. Absent from an older api. | [optional]
**shares** | Option<[**Vec<models::ShareComparison>**](ShareComparison.md)> | 1.63.0. One per share asked with `over` or `under`, each `over` then each `under` in the order asked. Absent when none is asked, and from an older api. | [optional]

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


