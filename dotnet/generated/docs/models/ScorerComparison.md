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
**OrderEffect** | [**OrderEffect**](OrderEffect.md) | 1.55.0. For a &#x60;number&#x60; or &#x60;boolean&#x60; scorer both runs have, when they are a run pair: how much more the candidate scored where it ran second than where it ran first. Null when the runs aren&#39;t a pair, when either order has fewer than 5 usable cases, or when it would take the comparison past its case verdicts limit (a run pair&#39;s order effects are counted before the breakdown). Absent from an older api. | [optional] 

[[Back to Model list]](../../README.md#documentation-for-models) [[Back to API list]](../../README.md#documentation-for-api-endpoints) [[Back to README]](../../README.md)

