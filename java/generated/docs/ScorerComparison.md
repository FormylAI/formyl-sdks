

# ScorerComparison


## Properties

| Name | Type | Description | Notes |
|------------ | ------------- | ------------- | -------------|
|**scorer** | [**PairwiseComparisonScorer**](PairwiseComparisonScorer.md) |  |  |
|**valueType** | **ScoreValueType** |  |  |
|**presentIn** | **PresentIn** |  |  |
|**verdict** | [**Verdict**](Verdict.md) | For a &#x60;number&#x60; or &#x60;boolean&#x60; scorer both runs have; null otherwise. |  |
|**labels** | **Map&lt;String, List&lt;Long&gt;&gt;** | For a &#x60;label&#x60; scorer both runs have: each label&#39;s count of usable scores, &#x60;[baseline, candidate]&#x60;, over the cases both runs have one for. Keys in code-unit order. |  [optional] |
|**judgeNoise** | **BigDecimal** | Of the trials a judge scored more than once (both runs), the share whose scores disagree; null when there were none. |  |
|**missing** | **Long** | Trials of the matched cases completed &#x60;ok&#x60; that the scorer never scored, both runs together. |  |
|**errored** | **Long** | Trials of the matched cases whose scores from the scorer are errors, both runs together. |  |



