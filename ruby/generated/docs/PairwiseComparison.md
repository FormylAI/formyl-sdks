# Formyl::PairwiseComparison

## Properties

| Name | Type | Description | Notes |
| ---- | ---- | ----------- | ----- |
| **scorer** | [**PairwiseComparisonScorer**](PairwiseComparisonScorer.md) |  |  |
| **pairing_id** | **String** | The pairing of the baseline and this candidate by the scorer; null while there is none. |  |
| **state** | [**PairwiseComparisonState**](PairwiseComparisonState.md) |  |  |
| **verdict** | [**Verdict**](Verdict.md) | Over each judged case&#39;s outcome for the candidate (win 1, tie 0, loss -1), as a scorer&#39;s; null without a pairing. &#x60;better&#x60; means the candidate is preferred. |  |
| **win_rate** | [**WinRate**](WinRate.md) | The verdict&#39;s mean and interval rescaled to (x + 1) / 2: the candidate&#39;s win rate, a tie counting half, 0.5 no preference; null without a pairing or with no case judged. |  |
| **counts** | [**PairCounts**](PairCounts.md) |  |  |
| **judge_cost** | [**JudgeCost**](JudgeCost.md) |  | [optional] |

