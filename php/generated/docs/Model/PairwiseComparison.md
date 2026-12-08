# PairwiseComparison

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**scorer** | [**\Formyl\Model\PairwiseComparisonScorer**](PairwiseComparisonScorer.md) |  |
**pairing_id** | **string** | The pairing of the baseline and this candidate by the scorer; null while there is none. |
**state** | **string** | &#x60;not_judged&#x60; with no pairing; &#x60;judging&#x60; while a pair waits for a judgement or either run is still running; &#x60;judged&#x60; once every pair is in. |
**verdict** | [**\Formyl\Model\Verdict**](Verdict.md) | Over each judged case&#39;s outcome for the candidate (win 1, tie 0, loss -1), as a scorer&#39;s; null without a pairing. &#x60;better&#x60; means the candidate is preferred. |
**win_rate** | [**\Formyl\Model\WinRate**](WinRate.md) | The verdict&#39;s mean and interval rescaled to (x + 1) / 2: the candidate&#39;s win rate, a tie counting half, 0.5 no preference; null without a pairing or with no case judged. |
**counts** | [**\Formyl\Model\PairCounts**](PairCounts.md) |  |
**judge_cost** | [**\Formyl\Model\JudgeCost**](JudgeCost.md) |  | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
