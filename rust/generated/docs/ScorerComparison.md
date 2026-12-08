# ScorerComparison

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**scorer** | [**models::PairwiseComparisonScorer**](PairwiseComparisonScorer.md) |  | 
**value_type** | [**models::ScoreValueType**](ScoreValueType.md) |  | 
**present_in** | [**models::PresentIn**](PresentIn.md) |  | 
**verdict** | Option<[**models::Verdict**](Verdict.md)> | For a `number` or `boolean` scorer both runs have; null otherwise. | 
**labels** | Option<[**std::collections::HashMap<String, Vec<i64>>**](Vec.md)> | For a `label` scorer both runs have: each label's count of usable scores, `[baseline, candidate]`, over the cases both runs have one for. Keys in code-unit order. | [optional]
**judge_noise** | Option<**f64**> | Of the trials a judge scored more than once (both runs), the share whose scores disagree; null when there were none. | 
**missing** | **i64** | Trials of the matched cases completed `ok` that the scorer never scored, both runs together. | 
**errored** | **i64** | Trials of the matched cases whose scores from the scorer are errors, both runs together. | 

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


