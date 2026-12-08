# Formyl.Model.ScorerComparison

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Scorer** | [**PairwiseComparisonScorer**](PairwiseComparisonScorer.md) |  | 
**ValueType** | **ScoreValueType** |  | 
**PresentIn** | **PresentIn** |  | 
**Missing** | **long** | Trials of the matched cases completed &#x60;ok&#x60; that the scorer never scored, both runs together. | 
**Errored** | **long** | Trials of the matched cases whose scores from the scorer are errors, both runs together. | 
**Verdict** | [**Verdict**](Verdict.md) | For a &#x60;number&#x60; or &#x60;boolean&#x60; scorer both runs have; null otherwise. | 
**Labels** | **Dictionary&lt;string, List&lt;long&gt;&gt;** | For a &#x60;label&#x60; scorer both runs have: each label&#39;s count of usable scores, &#x60;[baseline, candidate]&#x60;, over the cases both runs have one for. Keys in code-unit order. | [optional] 
**JudgeNoise** | **double** | Of the trials a judge scored more than once (both runs), the share whose scores disagree; null when there were none. | 

[[Back to Model list]](../../README.md#documentation-for-models) [[Back to API list]](../../README.md#documentation-for-api-endpoints) [[Back to README]](../../README.md)

